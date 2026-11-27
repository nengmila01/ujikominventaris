<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama dashboard admin.
     */
      public function index()
    {
        // Ringkasan data
        $totalBarang = Barang::count();

        $totalPeminjaman = Peminjaman::count();

        $sedangDipinjam = Peminjaman::where('status', 'Dipinjam')->count();

        $totalPengguna = User::count();

        // Menghitung barang dengan kondisi rusak
        $barangRusak = DB::table('barangs')
            ->join('kondisi_barang', 'barangs.kondisi_id', '=', 'kondisi_barang.id')
            ->where('kondisi_barang.nama_kondisi', 'like', '%rusak%')
            ->count();

        // Aktivitas peminjaman terbaru
        $aktivitasTerbaru = Peminjaman::with('barang')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalPeminjaman',
            'sedangDipinjam',
            'totalPengguna',
            'barangRusak',
            'aktivitasTerbaru'
        ));
    }
}