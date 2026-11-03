@extends('layouts.app2')

@section('content')
<div class="space-y-6">

    <!-- Hero Welcome Banner Interaktif -->
    <div class="relative overflow-hidden bg-gradient-to-r from-brand-600 via-indigo-600 to-blue-600 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-brand-500/20">
        <!-- Glow Effect Elements -->
        <div class="absolute -top-16 -right-16 w-80 h-80 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-80 h-80 bg-indigo-400/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <!-- Text & Welcome Area -->
            <div class="max-w-2xl">
                <!-- Top Badges Row -->
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/15 text-white backdrop-blur-md border border-white/20">
                        <i class="fa-solid fa-clipboard-check text-amber-300"></i> PANEL OPERASIONAL PETUGAS
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-400/20 text-emerald-200 backdrop-blur-md border border-emerald-400/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Sistem Live
                    </span>
                </div>

                <!-- Greeting Header -->
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                    Selamat Datang, <span class="text-amber-300 underline decoration-amber-300/40 decoration-wavy decoration-2">{{ Auth::user()->name ?? 'Petugas Inventaris' }}</span>! 👋
                </h1>

                <p class="text-sm text-indigo-100 mt-2.5 leading-relaxed">
                    Kelola registrasi barang baru, verifikasi permohonan peminjaman dari guru & siswa, serta pantau pengembalian inventaris sekolah secara cepat dan teratur.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 mt-6">
                    <a href="#" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold bg-white text-brand-600 hover:bg-slate-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-boxes-packing mr-2 text-sm"></i> Input Barang Masuk
                    </a>
                    <a href="#" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold bg-white/15 hover:bg-white/25 text-white backdrop-blur-md transition-all border border-white/20">
                        <i class="fa-solid fa-clock-rotate-left mr-2 text-sm"></i> Verifikasi Pinjaman
                    </a>
                </div>
            </div>

            <!-- Right Quick Info Widget -->
            <div class="lg:shrink-0 flex flex-row lg:flex-col gap-3 justify-between bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/15 text-xs">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center text-amber-300 font-bold">
                        <i class="fa-solid fa-calendar-day"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-indigo-200 block font-medium">HARI & TANGGAL</span>
                        <span class="font-bold text-white">{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</span>
                    </div>
                </div>
                <div class="hidden sm:block lg:block border-t border-white/10 my-0.5"></div>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center text-emerald-300 font-bold">
                        <i class="fa-solid fa-id-badge"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-indigo-200 block font-medium">HAK AKSES</span>
                        <span class="font-bold text-white capitalize">{{ Auth::user()->role->nama ?? 'Petugas Lapangan' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Watermark Background Icon -->
        <i class="fa-solid fa-clipboard-check absolute -bottom-10 -right-8 text-9xl text-white/10 pointer-events-none transform -rotate-12"></i>
    </div>

    <!-- Ringkasan Kartu Statistik (4 Key Stat Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- Card 1: Total Barang -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">TOTAL BARANG</span>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ $stats['total_barang'] ?? 128 }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="font-medium text-brand-600 flex items-center gap-1">
                    <i class="fa-solid fa-circle-check"></i> Tersedia
                </span>
                <span class="text-slate-400">Di Sistem</span>
            </div>
        </div>

        <!-- Card 2: Peminjaman Aktif -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">PEMINJAMAN AKTIF</span>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ $stats['total_pinjam'] ?? 24 }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-hand-holding"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="font-medium text-amber-600 flex items-center gap-1">
                    <i class="fa-solid fa-clock"></i> Dipinjam
                </span>
                <span class="text-slate-400">Belum Kembali</span>
            </div>
        </div>

        <!-- Card 3: Perlu Verifikasi -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">PERLU VERIFIKASI</span>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ $stats['perlu_proses'] ?? 5 }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="font-medium text-rose-600 flex items-center gap-1">
                    <i class="fa-solid fa-triangle-exclamation"></i> Menunggu
                </span>
                <span class="text-slate-400">Persetujuan</span>
            </div>
        </div>

        <!-- Card 4: Selesai / Pengembalian -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">PENGEMBALIAN</span>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ $stats['selesai'] ?? 89 }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="font-medium text-emerald-600 flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i> Selesai
                </span>
                <span class="text-slate-400">Transaksi</span>
            </div>
        </div>

    </div>

    <!-- Quick Menu Shortcut Bar (Petugas Actions) -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
            <i class="fa-solid fa-bolt text-amber-500"></i> Pintasan Operasional
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <a href="#" class="p-3.5 rounded-xl bg-slate-50 hover:bg-brand-50 border border-slate-200/70 hover:border-brand-200 transition-all flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-boxes-packing text-sm"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-700 group-hover:text-brand-600 transition-colors">Barang Masuk</p>
                    <p class="text-[10px] text-slate-400">Catat item baru</p>
                </div>
            </a>

            <a href="#" class="p-3.5 rounded-xl bg-slate-50 hover:bg-brand-50 border border-slate-200/70 hover:border-brand-200 transition-all flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-clipboard-list text-sm"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-700 group-hover:text-brand-600 transition-colors">Verifikasi Pinjam</p>
                    <p class="text-[10px] text-slate-400">Setujui/Tolak</p>
                </div>
            </a>

            <a href="#" class="p-3.5 rounded-xl bg-slate-50 hover:bg-brand-50 border border-slate-200/70 hover:border-brand-200 transition-all flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-right-left text-sm"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-700 group-hover:text-brand-600 transition-colors">Pengembalian</p>
                    <p class="text-[10px] text-slate-400">Terima fisik barang</p>
                </div>
            </a>

            <a href="#" class="p-3.5 rounded-xl bg-slate-50 hover:bg-brand-50 border border-slate-200/70 hover:border-brand-200 transition-all flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-wrench text-sm"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-700 group-hover:text-brand-600 transition-colors">Pemeliharaan</p>
                    <p class="text-[10px] text-slate-400">Cek barang rusak</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Tabel Permohonan / Permintaan Terbaru -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-clock-rotate-left text-base"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Permohonan Peminjaman Terbaru</h2>
                    <p class="text-xs text-slate-400">Daftar transaksi yang perlu segera ditindaklanjuti</p>
                </div>
            </div>
            <a href="#" class="inline-flex items-center text-xs font-bold text-brand-600 hover:text-brand-700 gap-1.5 transition">
                <span>Lihat Semua</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-3.5">Kode / Peminjam</th>
                        <th class="px-6 py-3.5">Barang</th>
                        <th class="px-6 py-3.5">Tanggal Pinjam</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800">REQ-001</div>
                            <div class="text-xs text-slate-400">Ahmad Dahlan (Siswa)</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-700">Laptop Asus ProBook</div>
                            <div class="text-xs text-slate-400">Jumlah: 1 Unit</div>
                        </td>
                        <td class="px-6 py-4 text-xs font-medium text-slate-500">
                            15 Okt 2026
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold text-amber-700 bg-amber-50 rounded-full border border-amber-200/60">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Menunggu
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center space-x-1.5">
                                <button type="button" title="Setujui" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-colors flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-check text-xs"></i>
                                </button>
                                <button type="button" title="Tolak" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-colors flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-xmark text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection