<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanInventaris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanInventarisController extends Controller
{
    /**
     * Helper untuk mendeteksi route redirect tujuan setelah simpan/edit/hapus
     */
    private function getRedirectRoute()
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.laporan_inventaris.index';
        }
        return 'admin.laporan_inventaris.index';
    }

    /**
     * Helper untuk mendeteksi folder view yang digunakan (disamakan jadi huruf kecil)
     */
    private function getViewPath($viewName)
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.laporan_inventaris.' . $viewName;
        }
        return 'admin.laporan_inventaris.' . $viewName;
    }

    public function index()
    {
        $laporans = LaporanInventaris::with('user')
            ->latest()
            ->paginate(10);

        return view($this->getViewPath('index'), compact('laporans'));
    }

    public function create()
    {
        return view($this->getViewPath('create'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_laporan' => 'required|string|max:255',
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
            'format_file' => 'required|in:PDF,Excel',
            'keterangan' => 'nullable|string',
        ]);

        $validated['kode_laporan'] = 'LAP-' . now()->format('YmdHis');
        $validated['user_id'] = Auth::id();

        LaporanInventaris::create($validated);

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Laporan inventaris berhasil ditambahkan.');
    }

    public function show(LaporanInventaris $laporan_inventari)
    {
        return redirect()->route($this->getRedirectRoute());
    }

    public function edit(LaporanInventaris $laporan_inventari)
    {
        return view($this->getViewPath('edit'), [
            'laporan' => $laporan_inventari
        ]);
    }

    public function update(Request $request, LaporanInventaris $laporan_inventari)
    {
        $validated = $request->validate([
            'jenis_laporan' => 'required|string|max:255',
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
            'format_file' => 'required|in:PDF,Excel',
            'keterangan' => 'nullable|string',
        ]);

        $laporan_inventari->update($validated);

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Laporan inventaris berhasil diperbarui.');
    }

    public function destroy(LaporanInventaris $laporan_inventari)
    {
        $laporan_inventari->delete();

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Laporan inventaris berhasil dihapus.');
    }
}