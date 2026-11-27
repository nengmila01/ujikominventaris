<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KondisiBarang;
use Illuminate\Http\Request;

class KondisiBarangController extends Controller
{
     // Menampilkan daftar kondisi barang
    public function index()
    {
        $kondisiBarang = KondisiBarang::latest()->paginate(10);

        return view('admin.kondisi_barang.index', compact('kondisiBarang'));
    }

    // Menampilkan form tambah kondisi barang
    public function create()
    {
        return view('admin.kondisi_barang.create');
    }

    // Menyimpan kondisi barang baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kondisi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        KondisiBarang::create([
            'nama_kondisi' => $request->nama_kondisi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.kondisi_barang.index')
            ->with('success', 'Kondisi barang berhasil ditambahkan.');
    }

    // Menampilkan form edit kondisi barang
    public function edit(string $id)
    {
        $kondisiBarang = KondisiBarang::findOrFail($id);

        return view('admin.kondisi_barang.edit', compact('kondisiBarang'));
    }

    // Memperbarui data kondisi barang
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kondisi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $kondisiBarang = KondisiBarang::findOrFail($id);

        $kondisiBarang->update([
            'nama_kondisi' => $request->nama_kondisi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.kondisi_barang.index')
            ->with('success', 'Kondisi barang berhasil diperbarui.');
    }

    // Menghapus kondisi barang
    public function destroy(string $id)
    {
        $kondisiBarang = KondisiBarang::findOrFail($id);

        $kondisiBarang->delete();

        return redirect()
            ->route('admin.kondisi_barang.index')
            ->with('success', 'Kondisi barang berhasil dihapus.');
    }
}