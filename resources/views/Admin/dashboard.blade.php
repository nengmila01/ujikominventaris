@extends('layouts.app')

@section('content')
    <div class="space-y-6">

        <!-- Main Banner Info (Hero Welcome Banner) -->
        <div
            class="relative overflow-hidden bg-gradient-to-r from-brand-600 via-indigo-600 to-blue-600 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-brand-500/20">
            <!-- Glow Effect Elements -->
            <div class="absolute -top-16 -right-16 w-80 h-80 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-80 h-80 bg-indigo-400/20 rounded-full blur-3xl pointer-events-none">
            </div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <!-- Text & Welcome Area -->
                <div class="max-w-2xl">
                    <!-- Top Badges Row -->
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/15 text-white backdrop-blur-md border border-white/20">
                            <i class="fa-regular fa-star text-amber-300"></i> SMAKNIS INVENTORY V1.0
                        </span>
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-400/20 text-emerald-200 backdrop-blur-md border border-emerald-400/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Sistem Live
                        </span>
                    </div>

                    <!-- Greeting Header -->
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                        Selamat Datang, <span
                            class="text-amber-300 underline decoration-amber-300/40 decoration-wavy decoration-2">{{ Auth::user()->nama_lengkap ?? '' }}</span>!
                        👋
                    </h1>

                    <p class="text-sm text-indigo-100 mt-2.5 leading-relaxed">
                        Kelola data barang, peminjaman, dan hak akses pengguna dengan praktis. Pantau seluruh aktivitas
                        inventaris sekolah secara real-time dari panel utama ini.
                    </p>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap items-center gap-3 mt-6">
                        <a href="{{ route('admin.users.index') }}"
                            class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold bg-white text-brand-600 hover:bg-slate-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fa-solid fa-users-gear mr-2 text-sm"></i> Kelola Pengguna
                        </a>
                        <a href="#"
                            class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold bg-white/15 hover:bg-white/25 text-white backdrop-blur-md transition-all border border-white/20">
                            <i class="fa-solid fa-file-invoice mr-2 text-sm"></i> Lihat Laporan
                        </a>
                    </div>
                </div>

                <!-- Right Quick Stats Widget (Pengganti area kosong header) -->
                <div
                    class="lg:shrink-0 flex flex-row lg:flex-col gap-3 justify-between bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/15 text-xs">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center text-amber-300 font-bold">
                            <i class="fa-solid fa-calendar-day"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-indigo-200 block font-medium">HARI & TANGGAL</span>
                            <span
                                class="font-bold text-white">{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</span>
                        </div>
                    </div>
                    <div class="hidden sm:block lg:block border-t border-white/10 my-0.5"></div>
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center text-emerald-300 font-bold">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-indigo-200 block font-medium">ROLE AKSES</span>
                            <span
                                class="font-bold text-white capitalize">{{ Auth::user()->role->nama ?? 'Administrator' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Watermark Background Icon -->
            <i
                class="fa-solid fa-boxes-stacked absolute -bottom-10 -right-8 text-9xl text-white/10 pointer-events-none transform -rotate-12"></i>
        </div>

        <!-- 4 Key Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <!-- Card 1: Total Barang -->
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">TOTAL BARANG</span>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-1">128</h3>
                    </div>
                    <div
                        class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="font-medium text-emerald-600 flex items-center gap-1">
                        <i class="fa-solid fa-arrow-trend-up"></i> +12% bulan ini
                    </span>
                    <span class="text-slate-400">Terdaftar</span>
                </div>
            </div>

            <!-- Card 2: Sedang Dipinjam -->
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">SEDANG DIPINJAM</span>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-1">24</h3>
                    </div>
                    <div
                        class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-hand-holding-hand"></i>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="font-medium text-amber-600 flex items-center gap-1">
                        <i class="fa-solid fa-clock"></i> 3 Perlu Konfirmasi
                    </span>
                    <span class="text-slate-400">Aktif</span>
                </div>
            </div>

            <!-- Card 3: Total Pengguna -->
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PENGGUNA</span>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-1">45</h3>
                    </div>
                    <div
                        class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="font-medium text-brand-600 flex items-center gap-1">
                        <i class="fa-solid fa-user-check"></i> 42 Pengguna Aktif
                    </span>
                    <span class="text-slate-400">Sistem</span>
                </div>
            </div>

            <!-- Card 4: Kondisi Rusak -->
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">KONDISI RUSAK</span>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-1">5</h3>
                    </div>
                    <div
                        class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="font-medium text-rose-600 flex items-center gap-1">
                        <i class="fa-solid fa-triangle-exclamation"></i> Perlu Perbaikan
                    </span>
                    <span class="text-slate-400">Unit</span>
                </div>
            </div>

        </div>

        <!-- Quick Menu Shortcut Bar -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                <i class="fa-solid fa-bolt text-amber-500"></i> Aksi Cepat
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <a href="#"
                    class="p-3.5 rounded-xl bg-slate-50 hover:bg-brand-50 border border-slate-200/70 hover:border-brand-200 transition-all flex items-center gap-3 group">
                    <div
                        class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-boxes-packing text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-700 group-hover:text-brand-600 transition-colors">Barang
                            Masuk</p>
                        <p class="text-[10px] text-slate-400">Tambah inventaris</p>
                    </div>
                </a>

                <a href="#"
                    class="p-3.5 rounded-xl bg-slate-50 hover:bg-brand-50 border border-slate-200/70 hover:border-brand-200 transition-all flex items-center gap-3 group">
                    <div
                        class="w-9 h-9 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-hand-holding text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-700 group-hover:text-brand-600 transition-colors">Peminjaman
                        </p>
                        <p class="text-[10px] text-slate-400">Proses peminjaman</p>
                    </div>
                </a>

                <a href="{{ route('admin.users.create') }}"
                    class="p-3.5 rounded-xl bg-slate-50 hover:bg-brand-50 border border-slate-200/70 hover:border-brand-200 transition-all flex items-center gap-3 group">
                    <div
                        class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-screwdriver-wrench text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-700 group-hover:text-brand-600 transition-colors">
                            Pemeliharaan</p>
                        <p class="text-[10px] text-slate-400">Cek Barang Rusak</p>
                    </div>
                </a>

                <a href="#"
                    class="p-3.5 rounded-xl bg-slate-50 hover:bg-brand-50 border border-slate-200/70 hover:border-brand-200 transition-all flex items-center gap-3 group">
                    <div
                        class="w-9 h-9 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-file-export text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-700 group-hover:text-brand-600 transition-colors">Cetak
                            Laporan</p>
                        <p class="text-[10px] text-slate-400">Rekapitulasi data</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Bottom Section: Aktivitas Terbaru & Informasi Sesi -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Left: Recent Activity Stream -->
            <div
                class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                        <div class="flex items-center space-x-2 text-slate-800">
                            <i class="fa-solid fa-clock-rotate-left text-brand-600"></i>
                            <h3 class="text-sm font-bold uppercase tracking-wider">Aktivitas Terbaru</h3>
                        </div>
                        <span class="text-[11px] font-semibold text-brand-600 hover:underline cursor-pointer">Lihat
                            Semua</span>
                    </div>

                    <div class="space-y-4">
                        <!-- Activity Item 1 -->
                        <div class="flex items-start gap-3 text-xs">
                            <div
                                class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-box text-xs"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-bold text-slate-800">Proyektor Epson EB-X400 <span
                                        class="font-normal text-slate-500">telah dikembalikan oleh</span> Ahmad Guru</p>
                                <span class="text-[10px] text-slate-400">10 menit yang lalu</span>
                            </div>
                        </div>

                        <!-- Activity Item 2 -->
                        <div class="flex items-start gap-3 text-xs">
                            <div
                                class="w-8 h-8 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-hand-holding text-xs"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-bold text-slate-800">Pengajuan Peminjaman Baru <span
                                        class="font-normal text-slate-500">oleh</span> Parhan (Siswa)</p>
                                <span class="text-[10px] text-slate-400">45 menit yang lalu</span>
                            </div>
                        </div>

                        <!-- Activity Item 3 -->
                        <div class="flex items-start gap-3 text-xs">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-user-plus text-xs"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-bold text-slate-800">Akun Petugas Baru <span
                                        class="font-normal text-slate-500">berhasil ditambahkan</span></p>
                                <span class="text-[10px] text-slate-400">2 jam yang lalu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Session Info Card -->
            <div
                class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-2 text-slate-800 pb-4 border-b border-slate-100 mb-4">
                        <i class="fa-solid fa-shield-halved text-brand-600"></i>
                        <h3 class="text-sm font-bold uppercase tracking-wider">Informasi Sesi Login</h3>
                    </div>

                    <div class="space-y-3">
                        <!-- Identifier -->
                        <div
                            class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/60 flex items-center justify-between">
                            <div>
                                <span
                                    class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Username</span>
                                <span
                                    class="text-xs font-bold text-slate-800 mt-0.5 block">{{ Auth::user()->username ?? 'Parhanzz' }}</span>
                            </div>
                            <i class="fa-solid fa-id-badge text-slate-300 text-lg"></i>
                        </div>

                        <!-- Email -->
                        <div
                            class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/60 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Email
                                    Terdaftar</span>
                                <span
                                    class="text-xs font-bold text-slate-800 mt-0.5 block">{{ Auth::user()->email ?? 'parhan@gmail.com' }}</span>
                            </div>
                            <i class="fa-solid fa-envelope text-slate-300 text-lg"></i>
                        </div>

                        <!-- Account Status -->
                        <div
                            class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/60 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Status
                                    Akun</span>
                                <div class="mt-0.5 flex items-center space-x-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span class="text-xs font-bold text-emerald-600">Aktif (Verified)</span>
                                </div>
                            </div>
                            <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
