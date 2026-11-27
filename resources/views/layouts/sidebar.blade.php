@php
    $masterDataActive = request()->routeIs(
        'admin.barangs.*',
        'admin.kategori.*',
        'admin.lokasi.*',
        'admin.suppliers.*',
        'admin.units.*',
        'admin.penanggung_jawab.*',
        'admin.kondisi_barang.*',
        'admin.tarif-dendas.*',
    );
@endphp

<aside class="fixed inset-y-0 left-0 z-40 flex h-screen w-64 flex-col overflow-hidden bg-[#102B59] text-white shadow-xl">

    {{-- DEKORASI --}}
    <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-blue-400/10 blur-3xl"></div>

    {{-- HEADER --}}
    <div class="relative border-b border-white/10 px-5 py-6">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">

            <div
                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-400 to-blue-600 shadow-lg shadow-blue-500/30">
                <i class="fa-solid fa-boxes-stacked text-xl text-white"></i>
            </div>

            <div>
                <h1 class="text-sm font-extrabold tracking-wide">
                    SMAKNIS <span class="text-blue-400">Inventaris</span>
                </h1>

                <p class="mt-1 text-[9px] font-medium uppercase tracking-[1.5px] text-blue-200/60">
                    Asset Management System
                </p>
            </div>

        </a>
    </div>

    {{-- NAVIGATION --}}
    <nav class="relative flex-1 space-y-6 overflow-y-auto px-3 py-6">

        {{-- MENU UTAMA --}}
        <div>
            <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[1.8px] text-blue-300/60">
                Menu Utama
            </p>

            <a href="{{ route('admin.dashboard') }}"
                class="group relative flex items-center gap-3 rounded-xl px-3 py-3 text-xs transition-all duration-200
                {{ request()->routeIs('admin.dashboard')
                    ? 'bg-blue-500 text-white font-bold shadow-lg shadow-blue-950/20'
                    : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">

                <span
                    class="flex h-9 w-9 items-center justify-center rounded-lg
                    {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : 'bg-white/5 group-hover:bg-white/10' }}">
                    <i class="fa-solid fa-house text-sm"></i>
                </span>

                <span class="flex-1">Dashboard</span>

                @if (request()->routeIs('admin.dashboard'))
                    <i class="fa-solid fa-circle text-[6px] text-white"></i>
                @endif
            </a>
        </div>

        {{-- MASTER DATA --}}
        <div x-data="{ open: @js($masterDataActive) }">

            <button type="button" @click="open = !open"
                class="mb-3 flex w-full items-center justify-between rounded-lg px-3 py-2 text-[10px] font-extrabold uppercase tracking-[1.6px]
                {{ $masterDataActive ? 'text-blue-300' : 'text-blue-300/60 hover:text-white' }}">

                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-database"></i>
                    Master Data
                </span>

                <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200"
                    :class="open ? 'rotate-180' : ''"></i>
            </button>

            <div x-show="open" x-collapse class="space-y-1">

                @php
                    $masterMenus = [
                        [
                            'Kelola Kondisi Barang',
                            'fa-shield-halved',
                            route('admin.kondisi_barang.index'),
                            'admin.kondisi_barang.*',
                        ],

                        [
                            'Kelola Tarif Denda',
                            'fa-money-bill-wave',
                            route('admin.tarif-dendas.index'),
                            'admin.tarif-dendas.*',
                        ],

                        ['Kelola Lokasi Ruang', 'fa-location-dot', route('admin.lokasi.index'), 'admin.lokasi.*'],

                        [
                            'Penanggung Jawab Ruangan',
                            'fa-user-tie',
                            route('admin.penanggung_jawab.index'),
                            'admin.penanggung_jawab.*',
                        ],

                        ['Kelola Kategori', 'fa-layer-group', route('admin.kategori.index'), 'admin.kategori.*'],

                        ['Kelola Supplier', 'fa-truck-field', route('admin.suppliers.index'), 'admin.suppliers.*'],

                        ['Kelola Unit', 'fa-grip', route('admin.units.index'), 'admin.units.*'],
                    ];
                @endphp

                @foreach ($masterMenus as $menu)
                    <a href="{{ $menu[2] }}"
                        class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs transition-all duration-200
                        {{ request()->routeIs($menu[3])
                            ? 'bg-blue-500/20 font-bold text-blue-300'
                            : 'text-blue-100/70 hover:translate-x-1 hover:bg-white/10 hover:text-white' }}">

                        <i
                            class="fa-solid {{ $menu[1] }} w-5 text-center text-[11px]
                            {{ request()->routeIs($menu[3]) ? 'text-blue-300' : 'text-blue-300/50 group-hover:text-blue-300' }}"></i>

                        <span>{{ $menu[0] }}</span>
                    </a>
                @endforeach

            </div>
        </div>

        {{-- TRANSAKSI --}}
        <div>
            <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[1.6px] text-blue-300/60">
                Transaksi
            </p>

            @php
                $transactions = [
                    ['Kelola Data Barang', 'fa-boxes-stacked', route('admin.barangs.index'), 'admin.barangs.*'],

                    [
                        'Barang Masuk',
                        'fa-arrow-right-to-bracket',
                        route('admin.barang_masuks.index'),
                        'admin.barang_masuks.*',
                    ],

                    [
                        'Barang Keluar',
                        'fa-arrow-right-from-bracket',
                        route('admin.barang_keluars.index'),
                        'admin.barang_keluars.*',
                    ],

                    ['Peminjaman', 'fa-hand-holding-hand', route('admin.peminjamans.index'), 'admin.peminjamans.*'],

                    ['Pengembalian', 'fa-rotate-left', route('admin.pengembalians.index'), 'admin.pengembalians.*'],

                    [
                        'Pemeliharaan',
                        'fa-screwdriver-wrench',
                        route('admin.pemeliharaans.index'),
                        'admin.pemeliharaans.*',
                    ],
                ];
            @endphp

            <div class="space-y-1">
                @foreach ($transactions as $item)
                    <a href="{{ $item[2] }}"
                        class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs transition-all duration-200
                        {{ request()->routeIs($item[3])
                            ? 'bg-blue-500/20 font-bold text-blue-300'
                            : 'text-blue-100/70 hover:translate-x-1 hover:bg-white/10 hover:text-white' }}">

                        <span
                            class="flex h-8 w-8 items-center justify-center rounded-lg
                            {{ request()->routeIs($item[3]) ? 'bg-blue-500/20' : 'bg-white/5 group-hover:bg-blue-500/20' }}">

                            <i
                                class="fa-solid {{ $item[1] }} text-xs text-blue-300/70 group-hover:text-blue-300"></i>
                        </span>

                        <span>{{ $item[0] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- LAPORAN & AKUN --}}
        <div>
            <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[1.6px] text-blue-300/60">
                Laporan & Akun
            </p>

            <div class="space-y-1">

                <a href="{{ route('admin.laporan_inventaris.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs transition-all
                    {{ request()->routeIs('admin.laporan_inventaris.*')
                        ? 'bg-blue-500/20 font-bold text-blue-300'
                        : 'text-blue-100/70 hover:translate-x-1 hover:bg-white/10 hover:text-white' }}">

                    <span
                        class="flex h-8 w-8 items-center justify-center rounded-lg
                        {{ request()->routeIs('admin.laporan_inventaris.*') ? 'bg-blue-500/20' : 'bg-white/5 group-hover:bg-blue-500/20' }}">

                        <i class="fa-solid fa-chart-column text-xs text-blue-300"></i>
                    </span>

                    Laporan Inventaris
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs transition-all
                    {{ request()->routeIs('admin.users.*')
                        ? 'bg-blue-500/20 font-bold text-blue-300'
                        : 'text-blue-100/70 hover:translate-x-1 hover:bg-white/10 hover:text-white' }}">

                    <span
                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/5 group-hover:bg-blue-500/20">
                        <i class="fa-solid fa-users text-xs text-blue-300"></i>
                    </span>

                    Kelola Pengguna
                </a>

            </div>
        </div>

    </nav>

    {{-- FOOTER --}}
    <div class="relative border-t border-white/10 bg-[#0B2147] p-4">

        <a href="{{ asset('docs/panduan-inventaris.docx') }}" target="_blank"
            class="group flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 p-3 transition-all hover:border-blue-400/40 hover:bg-blue-500/10">

            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-500/20 text-blue-300">
                <i class="fa-regular fa-file-word"></i>
            </span>

            <span class="flex-1">
                <span class="block text-xs font-bold text-white">
                    Panduan Penggunaan
                </span>

                <span class="mt-1 block text-[10px] text-blue-200/50">
                    Buka dokumentasi
                </span>
            </span>

            <i
                class="fa-solid fa-arrow-up-right-from-square text-[10px] text-blue-300/50 group-hover:text-blue-300"></i>
        </a>

        <p class="mt-4 text-center text-[9px] font-medium tracking-wide text-blue-200/40">
            &copy; {{ date('Y') }} Inventaris SMAKNIS
        </p>

    </div>

</aside>
