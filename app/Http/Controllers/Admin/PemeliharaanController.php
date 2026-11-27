<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemeliharaan;
use App\Models\Barang;
use App\Models\KondisiBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PemeliharaanController extends Controller
{
    /**
     * Helper untuk mendeteksi route redirect tujuan setelah simpan/edit/hapus
     */
    private function getRedirectRoute()
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.pemeliharaans.index';
        }
        return 'admin.pemeliharaans.index';
    }

    /**
     * Helper untuk mendeteksi folder view yang digunakan
     * (Disamakan ke Admin.Pemeliharaans agar Petugas bisa sharing view yang sama)
     */
    private function getViewPath($viewName)
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.Pemeliharaans.' . $viewName;
        }
        return 'Admin.Pemeliharaans.' . $viewName;
    }

    public function index()
    {
        $pemeliharaans = Pemeliharaan::with([
            'barang',
            'kondisiSesudah'
        ])->latest()->paginate(10);

        return view($this->getViewPath('index'), compact('pemeliharaans'));
    }

    public function create()
    {
        $barangs = Barang::all();
        $kondisis = KondisiBarang::all();

        return view($this->getViewPath('create'), compact(
            'barangs',
            'kondisis'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'kondisi_pemeliharaan' => 'required|string|max:255',
            'nama_teknisi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'biaya' => 'required|numeric|min:0',
            'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'kondisi_sesudah_id' => 'nullable|exists:kondisi_barang,id',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            $validated['bukti_pembayaran'] = $request
                ->file('bukti_pembayaran')
                ->store('bukti_pemeliharaan', 'public');
        }

        Pemeliharaan::create($validated);

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data pemeliharaan berhasil ditambahkan.');
    }

    public function show(Pemeliharaan $pemeliharaan)
    {
        // Jika ingin mengaktifkan halaman detail (show.blade.php), ubah baris di bawah:
        // return view($this->getViewPath('show'), compact('pemeliharaan'));
        
        return redirect()->route($this->getRedirectRoute());
    }

    public function edit(Pemeliharaan $pemeliharaan)
    {
        $barangs = Barang::all();
        $kondisis = KondisiBarang::all();

        return view($this->getViewPath('edit'), compact(
            'pemeliharaan',
            'barangs',
            'kondisis'
        ));
    }

    public function update(Request $request, Pemeliharaan $pemeliharaan)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'kondisi_pemeliharaan' => 'required|string|max:255',
            'nama_teknisi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'biaya' => 'required|numeric|min:0',
            'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'kondisi_sesudah_id' => 'nullable|exists:kondisi_barang,id',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            if ($pemeliharaan->bukti_pembayaran) {
                Storage::disk('public')->delete($pemeliharaan->bukti_pembayaran);
            }

            $validated['bukti_pembayaran'] = $request
                ->file('bukti_pembayaran')
                ->store('bukti_pemeliharaan', 'public');
        }

        $pemeliharaan->update($validated);

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data pemeliharaan berhasil diperbarui.');
    }

    public function destroy(Pemeliharaan $pemeliharaan)
    {
        if ($pemeliharaan->bukti_pembayaran) {
            Storage::disk('public')->delete($pemeliharaan->bukti_pembayaran);
        }

        $pemeliharaan->delete();

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data pemeliharaan berhasil dihapus.');
    }
}