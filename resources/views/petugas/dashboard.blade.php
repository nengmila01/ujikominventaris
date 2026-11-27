@extends('layouts.app2')

@section('content')

    {{-- Tentukan prefix rute secara dinamis (admin atau petugas) --}}
    @php
        $routePrefix = request()->routeIs('petugas.*') ? 'petugas' : 'admin';
    @endphp

    <div class="min-h-screen bg-[#edf2f8] p-4 sm:p-6 lg:p-8">

        {{-- HEADER PUSAT KENDALI --}}
        <div class="relative mb-7 overflow-hidden rounded-[22px] bg-[#101f3c] p-5 text-white shadow-xl sm:p-6">

            <div class="absolute -right-12 -top-24 h-64 w-64 rounded-full border-[30px] border-blue-400/10"></div>
            <div class="absolute -bottom-32 right-40 h-56 w-56 rounded-full bg-blue-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col justify-between gap-5 lg:flex-row lg:items-center">

                <div>
                    <div class="mb-3 flex items-center gap-2">
                        <div class="h-2 w-2 rounded-full bg-cyan-400"></div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-200">
                            SISTEM INVENTARIS SMAKNIS
                        </span>
                    </div>

                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                        Pusat Kendali Petugas<span class="text-cyan-400">.</span>
                    </h1>

                    <p class="mt-2 max-w-lg text-xs leading-relaxed text-slate-300 sm:text-sm">
                        Selamat datang kembali,
                        <span class="font-bold text-white">
                            {{ Auth::user()->nama_lengkap ?? Auth::user()->name ?? 'Petugas' }}
                        </span>.
                        Kelola aktivitas dan pantau kondisi inventaris sekolah melalui halaman operasional.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">

                    <div class="rounded-lg border border-white/10 bg-white/5 px-3 py-2.5 backdrop-blur">
                        <p class="text-[9px] font-semibold uppercase tracking-widest text-blue-200">
                            Tanggal Hari Ini
                        </p>
                        <p class="mt-1 text-sm font-bold">
                            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                        </p>
                        <p class="mt-1 text-[11px] text-slate-400">
                            {{ \Carbon\Carbon::now()->translatedFormat('l') }}
                        </p>
                    </div>

                    <div class="flex h-[58px] w-[58px] items-center justify-center rounded-lg border border-blue-400/20 bg-blue-500/20 text-2xl text-cyan-300">
                        <i class="fa-solid fa-cubes-stacked"></i>
                    </div>

                </div>
            </div>

            <div class="relative z-10 mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-white/10 pt-3">
                <p class="text-[11px] text-slate-400">
                    <i class="fa-solid fa-shield-halved mr-2 text-cyan-400"></i>
                    Sistem Informasi Manajemen Aset Sekolah
                </p>

                <p class="text-[10px] font-semibold tracking-wider text-blue-200">
                    PANEL PETUGAS
                </p>
            </div>
        </div>


        {{-- DASHBOARD UTAMA --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            {{-- PANEL STATISTIK --}}
            <div class="overflow-hidden rounded-[22px] bg-white shadow-sm xl:col-span-2">

                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 p-6 sm:flex-row sm:items-center">

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-600">
                            Ringkasan
                        </p>
                        <h2 class="mt-1 text-xl font-extrabold text-[#172b4d]">
                            Ringkasan Sistem
                        </h2>
                        <p class="mt-1 text-xs text-slate-400">
                            Statistik keseluruhan inventaris sekolah.
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#edf3ff] text-blue-600">
                        <i class="fa-solid fa-chart-pie text-lg"></i>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2">

                    {{-- TOTAL BARANG --}}
                    <div class="border-b border-slate-100 p-6 transition hover:bg-blue-50/40 sm:border-r">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Aset Terdaftar
                            </span>
                            <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                        </div>

                        <div class="mt-5 flex items-end gap-3">
                            <h3 class="text-4xl font-extrabold tracking-tight text-[#172b4d]">
                                {{ number_format($totalBarang ?? 0) }}
                            </h3>
                            <span class="mb-1 text-xs text-slate-400">Barang</span>
                        </div>

                        <div class="mt-5 flex items-center gap-2">
                            <div class="h-1.5 w-1.5 rounded-full bg-blue-500"></div>
                            <p class="text-xs text-slate-400">Total aset dalam database</p>
                        </div>
                    </div>


                    {{-- TOTAL PEMINJAMAN --}}
                    <div class="border-b border-slate-100 p-6 transition hover:bg-indigo-50/40">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Total Transaksi
                            </span>
                            <i class="fa-solid fa-file-invoice text-indigo-600"></i>
                        </div>

                        <div class="mt-5 flex items-end gap-3">
                            <h3 class="text-4xl font-extrabold tracking-tight text-[#172b4d]">
                                {{ number_format($totalPeminjaman ?? 0) }}
                            </h3>
                            <span class="mb-1 text-xs text-slate-400">Peminjaman</span>
                        </div>

                        <div class="mt-5 flex items-center gap-2">
                            <div class="h-1.5 w-1.5 rounded-full bg-indigo-500"></div>
                            <p class="text-xs text-slate-400">Seluruh transaksi tercatat</p>
                        </div>
                    </div>


                    {{-- SEDANG DIPINJAM --}}
                    <div class="p-6 transition hover:bg-amber-50/40 sm:border-r sm:border-slate-100">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Peminjaman Aktif
                            </span>
                            <i class="fa-solid fa-clock text-amber-600"></i>
                        </div>

                        <div class="mt-5 flex items-end gap-3">
                            <h3 class="text-4xl font-extrabold tracking-tight text-amber-600">
                                {{ number_format($sedangDipinjam ?? 0) }}
                            </h3>
                            <span class="mb-1 text-xs text-slate-400">Barang</span>
                        </div>

                        <div class="mt-5 flex items-center gap-2">
                            <div class="h-1.5 w-1.5 rounded-full bg-amber-500"></div>
                            <p class="text-xs text-slate-400">Belum dikembalikan</p>
                        </div>
                    </div>


                    {{-- TOTAL PENGGUNA ATAU OPERASIONAL LAIN --}}
                    <div class="p-6 transition hover:bg-emerald-50/40">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Pengembalian Selesai
                            </span>
                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        </div>

                        <div class="mt-5 flex items-end gap-3">
                            <h3 class="text-4xl font-extrabold tracking-tight text-[#172b4d]">
                                {{ number_format($selesai ?? 0) }}
                            </h3>
                            <span class="mb-1 text-xs text-slate-400">Transaksi</span>
                        </div>

                        <div class="mt-5 flex items-center gap-2">
                            <div class="h-1.5 w-1.5 rounded-full bg-emerald-500"></div>
                            <p class="text-xs text-slate-400">Barang sudah kembali</p>
                        </div>
                    </div>

                </div>

                <div class="border-t border-slate-100 bg-[#f8faff] px-6 py-4">
                    <p class="text-xs text-slate-500">
                        <i class="fa-solid fa-circle-info mr-2 text-blue-500"></i>
                        Data statistik operasional petugas inventaris.
                    </p>
                </div>

            </div>


            {{-- PROFIL DAN KONDISI --}}
            <div class="flex flex-col gap-5">

                {{-- PROFIL PETUGAS --}}
                <div class="overflow-hidden rounded-[22px] bg-white shadow-sm">

                    <div class="bg-[#172b4d] p-5 text-white">
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-200">
                            Informasi Akun
                        </p>

                        <div class="mt-5 flex items-center gap-3">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full border-2 border-white/20 bg-blue-500 text-xl font-bold">
                                {{ strtoupper(substr(Auth::user()->nama_lengkap ?? Auth::user()->name ?? 'P', 0, 1)) }}
                            </div>

                            <div class="min-w-0">
                                <h3 class="truncate font-bold">
                                    {{ Auth::user()->nama_lengkap ?? Auth::user()->name ?? 'Petugas' }}
                                </h3>
                                <p class="mt-1 text-xs text-blue-200">
                                    Petugas Inventaris SMAKNIS
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4 p-5">

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                Nama Pengguna
                            </p>
                            <p class="mt-1 text-sm font-semibold text-slate-700">
                                {{ Auth::user()->username ?? Auth::user()->name ?? '-' }}
                            </p>
                        </div>

                        <div class="border-t border-slate-100 pt-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                Alamat Email
                            </p>
                            <p class="mt-1 break-all text-sm font-semibold text-slate-700">
                                {{ Auth::user()->email ?? '-' }}
                            </p>
                        </div>

                        <div class="border-t border-slate-100 pt-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                Hak Akses
                            </p>
                            <span class="mt-2 inline-flex rounded-md bg-blue-50 px-3 py-1.5 text-xs font-bold capitalize text-blue-700">
                                <i class="fa-solid fa-shield-halved mr-2"></i>
                                Petugas
                            </span>
                        </div>

                    </div>
                </div>


                {{-- PERINGATAN KONDISI BARANG --}}
                <div class="rounded-[22px] border border-red-100 bg-white p-5 shadow-sm">

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-red-500">
                                Pemantauan Aset
                            </p>
                            <h3 class="mt-1 font-extrabold text-[#172b4d]">
                                Perhatian Inventaris
                            </h3>
                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-500">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between rounded-xl bg-red-50/70 p-4">
                        <div>
                            <p class="text-xs font-semibold text-slate-600">
                                Barang Rusak
                            </p>
                            <p class="mt-2 text-3xl font-extrabold text-red-600">
                                {{ number_format($barangRusak ?? 0) }}
                            </p>
                        </div>

                        <div class="text-right">
                            <i class="fa-solid fa-box-open text-2xl text-red-300"></i>
                            <p class="mt-2 text-[10px] font-bold text-red-500">
                                PERLU DIPERIKSA
                            </p>
                        </div>
                    </div>

                    <p class="mt-4 text-xs leading-relaxed text-slate-400">
                        Perhatikan kondisi barang dan lakukan pelaporan apabila terdapat inventaris yang mengalami kerusakan.
                    </p>

                </div>

            </div>

        </div>


        {{-- BAGIAN BAWAH --}}
        <div class="mt-7 flex flex-col justify-between gap-2 border-t border-slate-200 py-5 text-center text-xs text-slate-400 sm:flex-row sm:text-left">
            <p class="font-semibold text-slate-500">
                SISTEM MANAJEMEN INVENTARIS SMAKNIS
            </p>

            <p>
                &copy; {{ date('Y') }} Hak Cipta Dilindungi.
            </p>
        </div>

    </div>

@endsection