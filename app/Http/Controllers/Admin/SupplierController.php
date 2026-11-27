<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Menampilkan daftar supplier
    public function index()
    {
        $suppliers = Supplier::latest()->paginate(10);

        return view('admin.suppliers.index', compact('suppliers'));
    }

    // Menampilkan form tambah supplier dengan kode otomatis
    public function create()
    {
        $lastSupplier = Supplier::latest('id')->first();

        if ($lastSupplier) {
            $number = (int) substr($lastSupplier->kode_supplier, 3) + 1;
        } else {
            $number = 1;
        }

        $kodeSupplier = 'SUP' . str_pad($number, 3, '0', STR_PAD_LEFT);

        return view('admin.suppliers.create', compact('kodeSupplier'));
    }

    // Menyimpan supplier baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_supplier' => 'required|string|max:255|unique:suppliers,kode_supplier',
            'nama_supplier' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'npwp' => 'nullable|string|max:255',
            'status_pajak' => 'required|string',
            'status' => 'required|string',
        ]);

        Supplier::create($validated);

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    // Menampilkan form edit supplier
    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);

        return view('admin.suppliers.edit', compact('supplier'));
    }

    // Memperbarui data supplier
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'kode_supplier' => 'required|string|max:255|unique:suppliers,kode_supplier,' . $id,
            'nama_supplier' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'npwp' => 'nullable|string|max:255',
            'status_pajak' => 'required|string',
            'status' => 'required|string',
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update($validated);

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    // Menghapus supplier
    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}