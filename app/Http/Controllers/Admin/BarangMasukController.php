<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangMasuk;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\KondisiBarang;
use App\Models\PenanggungJawab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    /**
     * Helper untuk mendeteksi route redirect tujuan setelah simpan/edit/hapus
     */
    private function getRedirectRoute()
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.barangmasuks.index'; // Sesuaikan dengan nama route di grup petugas
        }
        return 'admin.barang_masuks.index'; // Nama route untuk admin
    }

    /**
     * Helper untuk mendeteksi folder view yang digunakan
     */
    private function getViewPath($viewName)
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.barangmasuks.' . $viewName;
        }
        return 'admin.barangmasuks.' . $viewName;
    }

    // Menampilkan daftar barang masuk
    public function index()
    {
        $barangMasuks = BarangMasuk::with([
            'barang',
            'supplier',
            'kondisi',
            'penanggungJawab'
        ])->latest()->get();

        return view($this->getViewPath('index'), compact('barangMasuks'));
    }

    // Menampilkan form tambah barang masuk
    public function create()
    {
        $barangs = Barang::all();
        $suppliers = Supplier::all();
        $kondisis = KondisiBarang::all();
        $penanggungJawabs = PenanggungJawab::all();

        return view($this->getViewPath('create'), compact(
            'barangs',
            'suppliers',
            'kondisis',
            'penanggungJawabs'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_transaksi' => 'required|unique:barang_masuks,no_transaksi',
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_masuk' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'no_nota' => 'nullable|string|max:255',
            'kondisi_id' => 'required|exists:kondisi_barang,id',
            'masa_akhir_garansi' => 'nullable|date',
            'penanggung_jawab_id' => 'required|exists:penanggung_jawab,id',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {

            // Menghitung total harga
            $validated['total_harga'] =
                $validated['jumlah'] * $validated['harga_satuan'];

            // Menyimpan transaksi barang masuk
            BarangMasuk::create($validated);

            // Menambahkan stok barang
            $barang = Barang::findOrFail($validated['barang_id']);
            $barang->increment('stok', $validated['jumlah']);
        });

        return redirect()
            ->route($this->getRedirectRoute())
            ->with('success', 'Data barang masuk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    // Menampilkan form edit barang masuk
    public function edit(string $id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);

        $barangs = Barang::all();
        $suppliers = Supplier::all();
        $kondisis = KondisiBarang::all();
        $penanggungJawabs = PenanggungJawab::all();

        return view($this->getViewPath('edit'), compact(
            'barangMasuk',
            'barangs',
            'suppliers',
            'kondisis',
            'penanggungJawabs'
        ));
    }

    // Memperbarui data barang masuk
    public function update(Request $request, string $id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);

        $validated = $request->validate([
            'no_transaksi' => 'required|unique:barang_masuks,no_transaksi,' . $id,
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_masuk' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'no_nota' => 'nullable|string|max:255',
            'kondisi_id' => 'required|exists:kondisi_barang,id',
            'masa_akhir_garansi' => 'nullable|date',
            'penanggung_jawab_id' => 'required|exists:penanggung_jawab,id',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($barangMasuk, $validated) {

            // Mengurangi stok lama
            $barangLama = Barang::findOrFail($barangMasuk->barang_id);
            $barangLama->decrement('stok', $barangMasuk->jumlah);

            // Menghitung total harga baru
            $validated['total_harga'] =
                $validated['jumlah'] * $validated['harga_satuan'];

            // Menambahkan stok baru
            $barangBaru = Barang::findOrFail($validated['barang_id']);
            $barangBaru->increment('stok', $validated['jumlah']);

            // Memperbarui transaksi
            $barangMasuk->update($validated);
        });

        return redirect()
            ->route($this->getRedirectRoute())
            ->with('success', 'Data barang masuk berhasil diperbarui.');
    }

    // Menghapus data barang masuk
    public function destroy(string $id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);

        DB::transaction(function () use ($barangMasuk) {
            // Mengurangi stok barang
            $barang = Barang::findOrFail($barangMasuk->barang_id);
            $barang->decrement('stok', $barangMasuk->jumlah);

            // Menghapus transaksi barang masuk
            $barangMasuk->delete();
        });

        return redirect()
            ->route($this->getRedirectRoute())
            ->with('success', 'Data barang masuk berhasil dihapus.');
    }
}