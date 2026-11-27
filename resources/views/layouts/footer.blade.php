<footer class="fixed bottom-0 left-64 right-0 z-20 flex flex-col items-center justify-between gap-3 border-t border-blue-100 bg-white px-6 py-3.5 shadow-[0_-4px_15px_rgba(37,99,235,0.05)] sm:flex-row">

    <!-- Brand & Copyright -->
    <div class="flex items-center gap-3">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-700 to-blue-500 text-white shadow-md shadow-blue-200">
            <i class="fa-solid fa-boxes-packing text-sm"></i>
        </div>

        <div class="flex flex-col">
            <span class="text-sm font-bold tracking-wide text-blue-950">
                Inventaris SMAKNIS
            </span>
            <span class="text-[11px] text-slate-400">
                Sistem Informasi Inventaris Sekolah
            </span>
        </div>

        <span class="mx-2 hidden h-7 w-px bg-blue-100 sm:block"></span>

        <span class="text-xs text-slate-500">
            &copy; {{ date('Y') }} Hak Cipta Dilindungi.
        </span>
    </div>

    <!-- Version -->
    <div class="flex items-center gap-2">
        <span class="h-2 w-2 rounded-full bg-blue-500"></span>
        <span class="rounded-lg border border-blue-100 bg-blue-50 px-3 py-1 font-mono text-[11px] font-semibold text-blue-700">
            VERSION 1.0.0
        </span>
    </div>

</footer>
