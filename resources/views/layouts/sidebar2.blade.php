<aside
    class="fixed inset-y-0 left-0 z-40 flex h-screen w-64 flex-col
           overflow-hidden border-r border-[#263B5B] bg-[#101F3C]
           shadow-[8px_0_30px_rgba(15,23,42,0.15)]">

    {{-- DEKORASI --}}
    <div class="pointer-events-none absolute -right-16 -top-16 h-40 w-40 rounded-full bg-blue-500/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-16 -left-16 h-40 w-40 rounded-full bg-indigo-500/10 blur-3xl"></div>

    {{-- HEADER --}}
    <div class="relative shrink-0 border-b border-[#263B5B] px-5 py-5">
        <a href="{{ route('petugas.dashboard') }}" class="group flex items-center gap-3">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl
                        bg-gradient-to-br from-blue-500 to-blue-700
                        shadow-lg shadow-blue-900/40 transition duration-300
                        group-hover:scale-105 group-hover:-rotate-3">
                <i class="fa-solid fa-boxes-stacked text-lg text-white"></i>
            </div>

            <div class="min-w-0">
                <h1 class="truncate text-sm font-extrabold tracking-tight text-white">
                    Inventaris <span class="text-blue-400">SMAKNIS</span>
                </h1>
                <p class="mt-1 text-[9px] font-semibold uppercase tracking-[1.5px] text-slate-400">
                    School Asset Management
                </p>
            </div>

        </a>
    </div>

    {{-- MENU SCROLL --}}
    <nav class="relative flex-1 space-y-6 overflow-y-auto overscroll-contain px-3 py-5">

        {{-- DASHBOARD --}}
        <div>
            <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[1.8px] text-slate-400">
                Menu Utama
            </p>

            <a href="{{ route('petugas.dashboard') }}"
                class="group relative flex items-center gap-3 rounded-xl px-3 py-3 text-xs transition-all duration-200
                {{ request()->routeIs('petugas.dashboard')
                    ? 'bg-gradient-to-r from-blue-600 to-blue-500 font-bold text-white shadow-lg shadow-blue-950/30'
                    : 'font-medium text-slate-300 hover:bg-[#1E3A5F] hover:text-white' }}">

                @if (request()->routeIs('petugas.group.dashboard'))
                    <span class="absolute inset-y-2 left-0 w-1 rounded-r-full bg-white"></span>
                @endif

                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg
                    {{ request()->routeIs('petugas.group.dashboard')
                        ? 'bg-white/20 text-white'
                        : 'bg-[#1E3454] text-blue-300 group-hover:bg-blue-600 group-hover:text-white' }}">
                    <i class="fa-solid fa-house text-xs"></i>
                </span>

                <span class="flex-1">Dashboard</span>

                @if (request()->routeIs('petugas.group.dashboard'))
                    <i class="fa-solid fa-circle text-[6px] text-white"></i>
                @endif
            </a>
        </div>

        {{-- TRANSAKSI --}}
        <div>
            <p class="mb-2 px-3 text-[10px] font-extrabold uppercase tracking-[1.6px] text-blue-300/70">
                Transaksi
            </p>

            <div class="space-y-1">

                {{-- DATA BARANG --}}
                <a href="{{ route('petugas.barangs.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-medium text-slate-300 transition-all duration-200 hover:translate-x-0.5 hover:bg-[#1E3A5F] hover:text-white">

                    <i class="fa-solid fa-boxes-stacked w-4 text-center text-[11px] text-blue-300 group-hover:text-white"></i>
                    <span>Kelola Data Barang</span>
                </a>

                {{-- BARANG MASUK --}}
                <a href="{{ route('petugas.barangmasuks.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-medium text-slate-300 transition-all hover:translate-x-0.5 hover:bg-[#1E3A5F] hover:text-white">

                    <i class="fa-solid fa-arrow-right-to-bracket w-4 text-center text-[11px] text-blue-300 group-hover:text-white"></i>
                    <span>Barang Masuk</span>
                </a>

                {{-- BARANG KELUAR --}}
                <a href="{{ route('petugas.barang_keluars.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-medium text-slate-300 transition-all hover:translate-x-0.5 hover:bg-[#1E3A5F] hover:text-white">

                    <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center text-[11px] text-blue-300 group-hover:text-white"></i>
                    <span>Barang Keluar</span>
                </a>

                {{-- PEMINJAMAN --}}
                <a href="{{ route('petugas.peminjamans.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-medium text-slate-300 transition-all hover:translate-x-0.5 hover:bg-[#1E3A5F] hover:text-white">

                    <i class="fa-solid fa-hand-holding-hand w-4 text-center text-[11px] text-blue-300 group-hover:text-white"></i>
                    <span>Peminjaman</span>
                </a>

                {{-- PENGEMBALIAN --}}
                <a href="{{ route('petugas.pengembalians.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-medium text-slate-300 transition-all hover:translate-x-0.5 hover:bg-[#1E3A5F] hover:text-white">

                    <i class="fa-solid fa-rotate-left w-4 text-center text-[11px] text-blue-300 group-hover:text-white"></i>
                    <span>Pengembalian</span>
                </a>

                {{-- PEMELIHARAAN --}}
                <a href="{{ route('petugas.pemeliharaans.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-medium text-slate-300 transition-all hover:translate-x-0.5 hover:bg-[#1E3A5F] hover:text-white">

                    <i class="fa-solid fa-screwdriver-wrench w-4 text-center text-[11px] text-blue-300 group-hover:text-white"></i>
                    <span>Pemeliharaan</span>
                </a>

            </div>
        </div>

        {{-- LAPORAN & AKUN --}}
        <div>
            <p class="mb-2 px-3 text-[10px] font-extrabold uppercase tracking-[1.6px] text-blue-300/70">
                Laporan & Akun
            </p>

            <div class="space-y-1">

                {{-- LAPORAN INVENTARIS --}}
                <a href="{{ route('petugas.laporan_inventaris.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-medium text-slate-300 transition-all hover:translate-x-0.5 hover:bg-[#1E3A5F] hover:text-white">

                    <i class="fa-solid fa-chart-column w-4 text-center text-[11px] text-blue-300 group-hover:text-white"></i>
                    <span>Laporan Inventaris</span>
                </a>

            </div>
        </div>

    </nav>

    {{-- FOOTER / PANDUAN --}}
    <div class="relative shrink-0 border-t border-[#263B5B] bg-[#101F3C] p-3">

        <a href="{{ asset('docs/panduan-inventaris.docx') }}" target="_blank"
            class="group flex items-center gap-3 rounded-xl border border-blue-400/20 bg-gradient-to-r from-[#1B3457] to-[#203F68] px-3 py-3 transition-all duration-200 hover:border-blue-400/50 hover:shadow-md hover:shadow-blue-950/30">

            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-500/20 text-blue-300 shadow-sm transition-transform group-hover:scale-105">
                <i class="fa-regular fa-file-word text-sm"></i>
            </span>

            <span class="min-w-0 flex-1">
                <span class="block text-xs font-bold text-white">Panduan Penggunaan</span>
                <span class="mt-0.5 block text-[10px] text-slate-400">Buka dokumentasi</span>
            </span>

            <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-400 transition-colors group-hover:text-blue-300"></i>
        </a>

        <p class="mt-3 text-center text-[9px] font-medium tracking-wide text-slate-500">
            © {{ date('Y') }} Inventaris SMAKNIS
        </p>

    </div>

</aside>
