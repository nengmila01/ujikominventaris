<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\KondisiBarang;
use App\Models\TarifDenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    /**
     * Helper untuk mendeteksi route redirect tujuan setelah simpan/edit/hapus
     */
    private function getRedirectRoute()
    {
        if (request()->routeIs('petugas.*')) {
            return 'petugas.pengembalians.index';
        }
        return 'admin.pengembalians.index';
    }

    /**
     * Helper untuk mendeteksi folder view yang digunakan
     * (Disamakan ke Admin.Pengembalians agar Petugas bisa sharing view yang sama)
     */
    private function getViewPath($viewName)
    {
           if (request()->routeIs('petugas.*')) {
            return 'petugas.Pengembalians.' . $viewName;
        }
        return 'Admin.Pengembalians.' . $viewName;
    }

    // Menampilkan daftar pengembalian
    public function index()
    {
        $pengembalians = Pengembalian::with([
            'peminjaman.barang',
            'kondisi'
        ])->latest()->get();

        return view($this->getViewPath('index'), compact('pengembalians'));
    }

    // Menampilkan form tambah pengembalian
    public function create()
    {
        $peminjamans = Peminjaman::with('barang')
            ->where('status', 'Dipinjam')
            ->whereNotIn('id', Pengembalian::select('peminjaman_id'))
            ->get();

        $kondisis = KondisiBarang::all();
        $tarifs = TarifDenda::all();

        return view($this->getViewPath('create'), compact(
            'peminjamans',
            'kondisis',
            'tarifs'
        ));
    }

    // Menghitung denda otomatis
    private function hitungDenda($peminjaman, $tanggalKembali, $kondisi)
    {
        $barang = Barang::findOrFail($peminjaman->barang_id);

        // Menghitung keterlambatan
        $tanggalRencana = Carbon::parse(
            $peminjaman->tanggal_rencana_kembali
        )->startOfDay();

        $tanggalAktual = Carbon::parse($tanggalKembali)->startOfDay();

        $hariTerlambat = $tanggalAktual->greaterThan($tanggalRencana)
            ? (int) $tanggalRencana->diffInDays($tanggalAktual)
            : 0;

        // Denda keterlambatan Rp20.000 per hari
        $dendaKeterlambatan = $hariTerlambat * 20000;

        // Menghitung denda kerusakan berdasarkan kondisi
        $namaKondisi = strtolower(trim($kondisi->nama_kondisi));

        // Kondisi baik tidak dikenakan denda kerusakan
        if ($namaKondisi === 'baik') {
            $dendaKerusakan = 0;
        } else {
            // Mengambil tarif berdasarkan kategori dan kondisi
            $tarif = TarifDenda::where('kategori_id', $barang->kategori_id)
                ->where('kondisi_id', $kondisi->id)
                ->first();

            // Jika tarif belum diatur, hentikan penyimpanan
            if (!$tarif) {
                throw ValidationException::withMessages([
                    'kondisi_id' => 'Tarif denda untuk kategori dan kondisi barang ini belum diatur. Silakan atur di menu Kelola Tarif Denda.',
                ]);
            }

            // Rumus: harga barang x persentase x jumlah
            $dendaKerusakan = (int) round(
                $barang->harga_perolehan 
                * ($tarif->persentase_denda / 100) 
                * $peminjaman->jumlah
            );
        }

        return [
            'denda_keterlambatan' => $dendaKeterlambatan,
            'denda_kerusakan' => $dendaKerusakan,
            'total_denda' => $dendaKeterlambatan + $dendaKerusakan,
        ];
    }

    // Menyimpan data pengembalian
    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjamans,id',
            'tanggal_kembali' => 'required|date',
            'kondisi_id' => 'required|exists:kondisi_barang,id',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {

            $peminjaman = Peminjaman::whereKey($request->peminjaman_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status !== 'Dipinjam') {
                throw ValidationException::withMessages([
                    'peminjaman_id' => 'Peminjaman ini sudah dikembalikan.',
                ]);
            }

            if (Pengembalian::where('peminjaman_id', $peminjaman->id)->exists()) {
                throw ValidationException::withMessages([
                    'peminjaman_id' => 'Data pengembalian sudah tersedia.',
                ]);
            }

            $barang = Barang::whereKey($peminjaman->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            $kondisi = KondisiBarang::findOrFail($request->kondisi_id);

            // Menghitung denda otomatis
            $denda = $this->hitungDenda(
                $peminjaman,
                $request->tanggal_kembali,
                $kondisi
            );

            // Menyimpan pengembalian beserta denda
            Pengembalian::create(array_merge(
                $request->only([
                    'peminjaman_id',
                    'tanggal_kembali',
                    'kondisi_id',
                    'keterangan',
                ]),
                $denda
            ));

            // Mengembalikan stok barang
            $barang->increment('stok', $peminjaman->jumlah);

            // Mengubah status peminjaman
            $peminjaman->update([
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'Dikembalikan',
            ]);
        });

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data pengembalian berhasil ditambahkan!');
    }

    // Menampilkan detail pengembalian
    public function show($id)
    {
        $pengembalian = Pengembalian::with([
            'peminjaman.barang.kategori',
            'kondisi'
        ])->findOrFail($id);

        return view($this->getViewPath('show'), compact('pengembalian'));
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $pengembalian = Pengembalian::with([
            'peminjaman.barang.kategori',
            'kondisi'
        ])->findOrFail($id);

        $kondisis = KondisiBarang::all();
        $tarifs = TarifDenda::all();

        return view($this->getViewPath('edit'), compact(
            'pengembalian',
            'kondisis',
            'tarifs'
        ));
    }

    // Memperbarui data pengembalian
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date',
            'kondisi_id' => 'required|exists:kondisi_barang,id',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $id) {
            $pengembalian = Pengembalian::with('peminjaman')->findOrFail($id);
            $peminjaman = $pengembalian->peminjaman;
            $kondisi = KondisiBarang::findOrFail($request->kondisi_id);

            // Hitung ulang denda jika tanggal atau kondisi berubah
            $denda = $this->hitungDenda(
                $peminjaman,
                $request->tanggal_kembali,
                $kondisi
            );

            $pengembalian->update(array_merge(
                $request->only([
                    'tanggal_kembali',
                    'kondisi_id',
                    'keterangan',
                ]),
                $denda
            ));

            $peminjaman->update([
                'tanggal_kembali' => $request->tanggal_kembali,
            ]);
        });

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data pengembalian berhasil diperbarui!');
    }

    // Menghapus data pengembalian
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $pengembalian = Pengembalian::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $peminjaman = Peminjaman::whereKey($pengembalian->peminjaman_id)
                ->lockForUpdate()
                ->firstOrFail();

            $barang = Barang::whereKey($peminjaman->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($barang->stok < $peminjaman->jumlah) {
                throw ValidationException::withMessages([
                    'pengembalian' => 'Pengembalian tidak dapat dihapus karena stok barang tidak mencukupi.',
                ]);
            }

            // Mengurangi stok karena barang dianggap dipinjam kembali
            $barang->decrement('stok', $peminjaman->jumlah);

            // Mengembalikan status peminjaman
            $peminjaman->update([
                'tanggal_kembali' => null,
                'status' => 'Dipinjam',
            ]);

            $pengembalian->delete();
        });

        return redirect()->route($this->getRedirectRoute())
            ->with('success', 'Data pengembalian berhasil dihapus!');
    }
}