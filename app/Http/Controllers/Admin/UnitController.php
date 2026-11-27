<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\units;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    // Menampilkan daftar unit
    public function index()
    {
        $units = units::latest()->paginate(10);

        return view('admin.units.index', compact('units'));
    }

    // Menampilkan form tambah unit
    public function create()
    {
        return view('admin.units.create');
    }

    // Menyimpan data unit baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        units::create([
            'nama_unit' => $request->nama_unit,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.units.index')
            ->with('success', 'Data unit berhasil ditambahkan.');
    }

    // Menampilkan form edit unit
    public function edit(string $id)
    {
        $unit = units::findOrFail($id);

        return view('admin.units.edit', compact('unit'));
    }

    // Memperbarui data unit
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $unit = units::findOrFail($id);

        $unit->update([
            'nama_unit' => $request->nama_unit,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.units.index')
            ->with('success', 'Data unit berhasil diperbarui.');
    }

    // Menghapus data unit
    public function destroy(string $id)
    {
        $unit = units::findOrFail($id);

        $unit->delete();

        return redirect()
            ->route('admin.units.index')
            ->with('success', 'Data unit berhasil dihapus.');
    }
}
