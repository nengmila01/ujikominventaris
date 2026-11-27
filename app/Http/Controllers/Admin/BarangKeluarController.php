<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangKeluar;
use App\Models\Barang;
use App\Models\PenanggungJawab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangKeluarController extends Controller
{
    /**
     * Helper untuk mendeteksi route redirect tujuan setelah simpan/edit/hapus
     */
    private function getRedirectRoute()
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.barang_keluars.index';
        }
        return 'admin.barang_keluars.index';
    }

    /**
     * Helper untuk mendeteksi folder view yang digunakan
     * (Disamakan ke Admin.BarangKeluars agar Petugas bisa sharing view yang sama)
     */
    private function getViewPath($viewName)
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.BarangKeluars.' . $viewName;
        }
        return 'Admin.BarangKeluars.' . $viewName;
    }

    // Menampilkan daftar barang keluar
    public function index()
    {
        $barangKeluars = BarangKeluar::with([
            'barang',
            'penanggungJawab'
        ])->latest()->get();

        return view($this->getViewPath('index'), compact('barangKeluars'));
    }

    // Menampilkan form tambah barang keluar
    public function create()
    {
        $barangs = Barang::all();
        $penanggungJawabs = PenanggungJawab::all();

        return view($this->getViewPath('create'), compact(
            'barangs',
            'penanggungJawabs'
        ));
    }

    // Menyimpan barang keluar
    public function store(Request $request)
    {
        $request->validate([
            'no_transaksi' => 'required|unique:barang_keluars,no_transaksi',
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_keluar' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'jenis_keluar' => 'required|string|max:255',
            'penerima' => 'nullable|string|max:255',
            'penanggung_jawab_id' => 'required|exists:penanggung_jawab,id',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $barang = Barang::whereKey($request->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($barang->stok < $request->jumlah) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah' => 'Jumlah barang keluar melebihi stok yang tersedia.',
                ]);
            }

            BarangKeluar::create($request->all());

            $barang->decrement('stok', $request->jumlah);
        });

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data barang keluar berhasil ditambahkan!');
    }

    // Menampilkan detail barang keluar
    public function show($id)
    {
        $barangKeluar = BarangKeluar::with([
            'barang',
            'penanggungJawab'
        ])->findOrFail($id);

        return view($this->getViewPath('show'), compact('barangKeluar'));
    }

    // Menampilkan form edit barang keluar
    public function edit($id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        $barangs = Barang::all();
        $penanggungJawabs = PenanggungJawab::all();

        return view($this->getViewPath('edit'), compact(
            'barangKeluar',
            'barangs',
            'penanggungJawabs'
        ));
    }

    // Memperbarui barang keluar
    public function update(Request $request, $id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);

        $request->validate([
            'no_transaksi' => 'required|unique:barang_keluars,no_transaksi,' . $id,
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_keluar' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'jenis_keluar' => 'required|string|max:255',
            'penerima' => 'nullable|string|max:255',
            'penanggung_jawab_id' => 'required|exists:penanggung_jawab,id',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $barangKeluar) {
            $barangLamaId = $barangKeluar->barang_id;
            $barangBaruId = (int) $request->barang_id;

            $ids = collect([$barangLamaId, $barangBaruId])
                ->unique()
                ->sort()
                ->values();

            $barangs = Barang::whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $barangLama = $barangs->get($barangLamaId);
            $barangBaru = $barangs->get($barangBaruId);

            $stokTersedia = $barangBaru->stok;

            if ($barangLamaId == $barangBaruId) {
                $stokTersedia += $barangKeluar->jumlah;
            }

            if ($stokTersedia < $request->jumlah) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah' => 'Jumlah barang keluar melebihi stok yang tersedia.',
                ]);
            }

            $barangLama->increment('stok', $barangKeluar->jumlah);

            $barangBaru->decrement('stok', $request->jumlah);

            $barangKeluar->update($request->all());
        });

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data barang keluar berhasil diperbarui!');
    }

    // Menghapus barang keluar
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $barangKeluar = BarangKeluar::findOrFail($id);

            $barang = Barang::whereKey($barangKeluar->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            $barang->increment('stok', $barangKeluar->jumlah);

            $barangKeluar->delete();
        });

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data barang keluar berhasil dihapus!');
    }
}