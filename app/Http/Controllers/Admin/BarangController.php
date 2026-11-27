<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\units;
use App\Models\KondisiBarang;
use App\Models\PenanggungJawab;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Helper untuk mendeteksi apakah yang mengakses adalah petugas atau admin
     */
    private function getRedirectRoute()
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.barangs.index';
        }
        return 'admin.barangs.index';
    }

    private function getViewPath($viewName)
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.barangs.' . $viewName;
        }
        return 'admin.barangs.' . $viewName;
    }

    // Menampilkan daftar barang
    public function index()
    {
        $barangs = Barang::latest()->paginate(10);

        return view($this->getViewPath('index'), compact('barangs'));
    }

    // Menampilkan form tambah barang
    public function create()
    {
        $kategoris = Kategori::all();
        $lokasis = Lokasi::all();
        $units = units::all();
        $kondisis = KondisiBarang::all();
        $penanggungJawabs = PenanggungJawab::all();

        return view($this->getViewPath('create'), compact(
            'kategoris',
            'lokasis',
            'units',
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
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'no_seri_produk' => 'nullable|string',

            'kategori_id' => 'required|exists:kategori,id',
            'lokasi_id' => 'required|exists:lokasi,id',
            'unit_id' => 'required|exists:units,id',

            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',

            'tanggal_pengadaan' => 'nullable|date',
            'harga_perolehan' => 'required|numeric|min:0',
            'sumber_dana' => 'nullable|string',

            'kondisi_id' => 'required|exists:kondisi_barang,id',
            'umur_ekonomis' => 'nullable|integer|min:0',

            'penanggung_jawab_id' => 'required|exists:penanggung_jawab,id',
            'keterangan' => 'nullable|string',
        ]);

        Barang::create($validated);

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $barang = Barang::with([
            'kategori',
            'lokasi',
            'unit',
            'kondisi',
            'penanggungJawab'
        ])->findOrFail($id);

        return view($this->getViewPath('show'), compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);

        $kategoris = Kategori::all();
        $lokasis = Lokasi::all();
        $units = units::all();
        $kondisis = KondisiBarang::all();
        $penanggungJawabs = PenanggungJawab::all();

        return view($this->getViewPath('edit'), compact(
            'barang',
            'kategoris',
            'lokasis',
            'units',
            'kondisis',
            'penanggungJawabs'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'kode_barang' => 'required|string|unique:barangs,kode_barang,' . $id,
            'nama_barang' => 'required|string|max:255',
            'no_seri_produk' => 'nullable|string',

            'kategori_id' => 'required|exists:kategori,id',
            'lokasi_id' => 'required|exists:lokasi,id',
            'unit_id' => 'required|exists:units,id',

            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',

            'tanggal_pengadaan' => 'nullable|date',
            'harga_perolehan' => 'required|numeric|min:0',
            'sumber_dana' => 'nullable|string',

            'kondisi_id' => 'required|exists:kondisi_barang,id',
            'umur_ekonomis' => 'nullable|integer|min:0',

            'penanggung_jawab_id' => 'required|exists:penanggung_jawab,id',
            'keterangan' => 'nullable|string',
        ]);

        $barang->update($validated);

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data barang berhasil dihapus.');
    }
}