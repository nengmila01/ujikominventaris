<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    /**
     * Helper untuk mendeteksi route redirect tujuan setelah simpan/edit/hapus
     */
    private function getRedirectRoute()
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.peminjamans.index';
        }
        return 'admin.peminjamans.index';
    }

    /**
     * Helper untuk mendeteksi folder view yang digunakan
     * (Disamakan ke Admin.Peminjamans agar Petugas bisa sharing view yang sama)
     */
    private function getViewPath($viewName)
    {
         if (request()->routeIs('petugas.*')) {
            return 'petugas.Peminjamans.' . $viewName;
        }
        return 'Admin.Peminjamans.' . $viewName;
    }

    // Menampilkan data peminjaman
    public function index()
    {
        $peminjamans = Peminjaman::with('barang')
            ->latest()
            ->get();

        return view($this->getViewPath('index'), compact('peminjamans'));
    }

    // Menampilkan form tambah
    public function create()
    {
        $barangs = Barang::all();

        return view($this->getViewPath('create'), compact('barangs'));
    }

    // Menyimpan data peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'no_transaksi' => 'required|unique:peminjamans,no_transaksi',
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'peminjam' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'lokasi_pinjam' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $barang = Barang::whereKey($request->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($barang->stok < $request->jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah peminjaman melebihi stok tersedia.',
                ]);
            }

            Peminjaman::create([
                ...$request->only([
                    'no_transaksi',
                    'barang_id',
                    'tanggal_pinjam',
                    'tanggal_rencana_kembali',
                    'peminjam',
                    'jumlah',
                    'lokasi_pinjam',
                    'keterangan',
                ]),
                'status' => 'Dipinjam',
            ]);

            $barang->decrement('stok', $request->jumlah);
        });

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data peminjaman berhasil ditambahkan!');
    }

    // Menampilkan detail peminjaman
    public function show($id)
    {
        $peminjaman = Peminjaman::with('barang')->findOrFail($id);

        return view($this->getViewPath('show'), compact('peminjaman'));
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $barangs = Barang::all();

        return view($this->getViewPath('edit'), compact(
            'peminjaman',
            'barangs'
        ));
    }

    // Memperbarui data peminjaman
    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $request->validate([
            'no_transaksi' => 'required|unique:peminjamans,no_transaksi,' . $id,
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'peminjam' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'lokasi_pinjam' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $peminjaman) {
            $barangLamaId = $peminjaman->barang_id;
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
                $stokTersedia += $peminjaman->jumlah;
            }

            if ($stokTersedia < $request->jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah peminjaman melebihi stok tersedia.',
                ]);
            }

            $barangLama->increment('stok', $peminjaman->jumlah);
            $barangBaru->decrement('stok', $request->jumlah);

            $peminjaman->update($request->only([
                'no_transaksi',
                'barang_id',
                'tanggal_pinjam',
                'tanggal_rencana_kembali',
                'peminjam',
                'jumlah',
                'lokasi_pinjam',
                'keterangan',
            ]));
        });

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data peminjaman berhasil diperbarui!');
    }

    // Menghapus data peminjaman
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $peminjaman = Peminjaman::findOrFail($id);

            $barang = Barang::whereKey($peminjaman->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            $barang->increment('stok', $peminjaman->jumlah);

            $peminjaman->delete();
        });

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }
}