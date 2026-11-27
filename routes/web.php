<?php

use Illuminate\Support\Facades\Route;

// Controller Admin
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\PenanggungJawabController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\KondisiBarangController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\BarangMasukController;
use App\Http\Controllers\Admin\BarangKeluarController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PemeliharaanController;
use App\Http\Controllers\Admin\LaporanInventarisController;
use App\Http\Controllers\Admin\TarifDendaController;

// Controller Petugas
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;


// ==========================================
// 1. HALAMAN UTAMA
// ==========================================

Route::redirect('/', '/login');

// ==========================================
// 2. ROUTE ADMIN (Akses Penuh + Master Data + Pengguna)
// ==========================================

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function (){

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Pengguna (Hanya Admin)
    Route::resource('users', UserController::class)->names(['users']);

    // Manajemen Master Data (Hanya Admin)
    Route::resource('kategori', KategoriController::class)->names('kategori');
    Route::resource('lokasi', LokasiController::class)->names('lokasi');
    Route::resource('penanggung_jawab', PenanggungJawabController::class)->names('penanggung_jawab');
    Route::resource('units', UnitController::class)->names('units');
    Route::resource('kondisi_barang', KondisiBarangController::class)->names('kondisi_barang');
    Route::resource('suppliers', SupplierController::class)->names('suppliers');
    Route::resource('tarif-dendas', TarifDendaController::class)->except(['show'])->names('tarif-dendas');

    // Manajemen Operasional & Laporan
    Route::resource('barangs', BarangController::class)->names('barangs');
    Route::resource('barang_masuks', BarangMasukController::class)->except(['show'])->names('barang_masuks');
    Route::resource('barang_keluars', BarangKeluarController::class)->names('barang_keluars');
    Route::resource('peminjamans', PeminjamanController::class)->except(['show'])->names('peminjamans');
    Route::resource('pengembalians', PengembalianController::class)->except(['show'])->names('pengembalians');
    Route::resource('pemeliharaans', PemeliharaanController::class)->except(['show'])->names('pemeliharaans');
    Route::resource('laporan_inventaris', LaporanInventarisController::class)->except(['show'])->names('laporan_inventaris');
});

// ==========================================
// 3. ROUTE PETUGAS (7 Menu Operasional Tanpa Master & User)
// ==========================================

// Ubah 'petugas.group.' menjadi 'petugas.' agar sinkron dengan controller
Route::middleware(['auth'])->prefix('petugas')->name('petugas.')->group(function () {
    
    // 1. Dashboard Petugas
    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');

    // 2. Manajemen Barang
    Route::resource('barangs', BarangController::class)->names('barangs');

    // 3. Barang Masuk
    Route::resource('barang_masuks', BarangMasukController::class)->names('barangmasuks');

    // 4. Barang Keluar
    Route::resource('barang_keluars', BarangKeluarController::class)->names('barang_keluars');

    // 5. Peminjaman
    Route::resource('peminjamans', PeminjamanController::class)->names('peminjamans');

    // 6. Pengembalian
    Route::resource('pengembalians', PengembalianController::class)->except(['show'])->names('pengembalians');

    // 7. Pemeliharaan
    Route::resource('pemeliharaans', PemeliharaanController::class)->except(['show'])->names('pemeliharaans');

    // 8. Laporan Inventaris (Menggunakan LaporanInventarisController yang tepat)
    Route::resource('laporan_inventaris', LaporanInventarisController::class)->except(['show'])->names('laporan_inventaris');
});

// ==========================================
// 4. ROUTE PROFIL PENGGUNA
// ==========================================

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.delete-photo');
});

// ==========================================
// 5. ROUTE AUTENTIKASI
// ==========================================

require __DIR__ . '/auth.php';