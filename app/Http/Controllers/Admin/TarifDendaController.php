<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\KondisiBarang;
use App\Models\TarifDenda;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class TarifDendaController extends Controller
{
    public function index()
    {
        $tarifDendas = TarifDenda::with(['kategori', 'kondisi'])
            ->latest()
            ->get();

        return view('admin.tarif_dendas.index', compact('tarifDendas'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $kondisis = KondisiBarang::all();

        return view('admin.tarif_dendas.create', compact(
            'kategoris',
            'kondisis'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'kondisi_id' => [
                'required',
                'exists:kondisi_barang,id',
                Rule::unique('tarif_dendas')->where(function ($query) use ($request) {
                    return $query->where('kategori_id', $request->kategori_id);
                }),
            ],
            'persentase_denda' => 'required|numeric|min:0|max:100',
        ]);

        TarifDenda::create($request->only([
            'kategori_id',
            'kondisi_id',
            'persentase_denda',
        ]));

        return redirect()
            ->route('admin.tarif-dendas.index')
            ->with('success', 'Tarif denda berhasil ditambahkan.');
    }

    public function edit(TarifDenda $tarifDenda)
    {
        $kategoris = Kategori::all();
        $kondisis = KondisiBarang::all();

        return view('admin.tarif_dendas.edit', compact(
            'tarifDenda',
            'kategoris',
            'kondisis'
        ));
    }

    public function update(Request $request, TarifDenda $tarifDenda)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'kondisi_id' => [
                'required',
                'exists:kondisi_barang,id',
                Rule::unique('tarif_dendas')
                    ->where(function ($query) use ($request) {
                        return $query->where('kategori_id', $request->kategori_id);
                    })
                    ->ignore($tarifDenda->id),
            ],
            'persentase_denda' => 'required|numeric|min:0|max:100',
        ]);

        $tarifDenda->update($request->only([
            'kategori_id',
            'kondisi_id',
            'persentase_denda',
        ]));

        return redirect()
            ->route('admin.tarif-dendas.index')
            ->with('success', 'Tarif denda berhasil diperbarui.');
    }

    public function destroy(TarifDenda $tarifDenda)
    {
        $tarifDenda->delete();

        return redirect()
            ->route('admin.tarif-dendas.index')
            ->with('success', 'Tarif denda berhasil dihapus.');
    }
}