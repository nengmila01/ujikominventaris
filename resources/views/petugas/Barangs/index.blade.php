@extends('layouts.app2')

@section('title', 'Data Barang')

@section('content')
    <div class="min-h-screen bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                    <i class="fa-solid fa-house"></i>
                    <span>Master Data</span>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                    <span class="font-medium text-blue-600">Data Barang</span>
                </div>

                <h2 class="text-2xl font-bold text-slate-800">
                    Data Barang
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Kelola dan pantau seluruh barang inventaris sekolah.
                </p>
            </div>

            <a href="{{ route('petugas.barangs.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                <i class="fa-solid fa-plus"></i>
                Tambah Barang
            </a>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div
                class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                <i class="fa-solid fa-circle-check text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- KARTU RINGKASAN --}}
        <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Jenis Barang</p>
                        <h3 class="mt-2 text-3xl font-bold text-slate-800">
                            {{ $barangs->total() }}
                        </h3>
                        <p class="mt-1 text-xs text-slate-400">Seluruh barang terdaftar</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-boxes-stacked text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Data Ditampilkan</p>
                        <h3 class="mt-2 text-3xl font-bold text-slate-800">
                            {{ $barangs->count() }}
                        </h3>
                        <p class="mt-1 text-xs text-slate-400">Pada halaman ini</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <i class="fa-solid fa-list text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:col-span-2 lg:col-span-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Stok</p>
                        <h3 class="mt-2 text-3xl font-bold text-slate-800">
                            {{ $barangs->sum('stok') }}
                        </h3>
                        <p class="mt-1 text-xs text-slate-400">Stok pada halaman ini</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-cubes text-xl"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- TABEL BARANG --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-col gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="font-bold text-slate-800">
                        <i class="fa-solid fa-table-list mr-2 text-blue-600"></i>
                        Daftar Barang Inventaris
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Daftar barang yang tersimpan dalam sistem inventaris.
                    </p>
                </div>

                <span class="w-fit rounded-lg bg-slate-100 px-3 py-2 text-xs font-medium text-slate-600">
                    <i class="fa-solid fa-database mr-1"></i>
                    Data Inventaris
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Kode Barang</th>
                            <th class="px-6 py-4">Nama Barang</th>
                            <th class="px-6 py-4 text-center">Stok</th>
                            <th class="px-6 py-4">Harga Perolehan</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($barangs as $barang)
                            <tr class="transition hover:bg-slate-50">

                                <td class="whitespace-nowrap px-6 py-4 text-slate-500">
                                    {{ $loop->iteration + ($barangs->currentPage() - 1) * $barangs->perPage() }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-md bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                        {{ $barang->kode_barang }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                                            <i class="fa-solid fa-box"></i>
                                        </div>
                                        <span class="font-semibold text-slate-800">
                                            {{ $barang->nama_barang }}
                                        </span>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    @if ($barang->stok <= 0)
                                        <span class="rounded-md bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                            Habis ({{ $barang->stok }})
                                        </span>
                                    @elseif ($barang->stok <= ($barang->stok_minimum ?? 0))
                                        <span
                                            class="rounded-md bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                            {{ $barang->stok }} (Menipis)
                                        </span>
                                    @else
                                        <span
                                            class="rounded-md bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                            {{ $barang->stok }} (Tersedia)
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-700">
                                    Rp {{ number_format($barang->harga_perolehan, 0, ',', '.') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">

                                    <div class="flex justify-center gap-2">

                                        {{-- TOMBOL DETAIL --}}
                                        <a href="{{ route('petugas.barangs.show', $barang->id) }}" title="Detail"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 transition hover:bg-blue-100">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        {{-- TOMBOL EDIT --}}
                                        <a href="{{ route('petugas.barangs.edit', $barang->id) }}" title="Edit"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600 transition hover:bg-amber-100">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        {{-- TOMBOL HAPUS --}}
                                        <button type="button" title="Hapus"
                                            onclick="openDeleteModal('{{ route('petugas.barangs.destroy', $barang->id) }}')"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600 transition hover:bg-red-100">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div
                                        class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <i class="fa-solid fa-box-open text-2xl"></i>
                                    </div>
                                    <p class="font-semibold text-slate-700">
                                        Belum Ada Data Barang
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Silakan tambahkan data barang terlebih dahulu.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($barangs->hasPages())
                <div class="border-t border-slate-100 p-5">
                    {{ $barangs->links() }}
                </div>
            @endif

        </div>
    </div>

    {{-- MODAL HAPUS --}}
    <div id="deleteModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 px-4 backdrop-blur-sm">

        <div class="w-full max-w-md rounded-2xl bg-white p-7 shadow-2xl">

            <div class="mb-5 flex justify-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-red-50 text-red-600">
                    <i class="fa-solid fa-trash-can text-2xl"></i>
                </div>
            </div>

            <h3 class="text-center text-xl font-bold text-slate-800">
                Hapus Data Barang?
            </h3>

            <p class="mt-2 text-center text-sm leading-relaxed text-slate-500">
                Apakah kamu yakin ingin menghapus data barang ini?
                Data yang sudah dihapus tidak dapat dikembalikan.
            </p>

            <div class="mt-7 flex justify-center gap-3">
                <button type="button" onclick="closeDeleteModal()"
                    class="rounded-xl border border-slate-300 px-5 py-2.5 font-medium text-slate-600 transition hover:bg-slate-100">
                    Batal
                </button>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="rounded-xl bg-red-600 px-5 py-2.5 font-semibold text-white transition hover:bg-red-700">
                        <i class="fa-solid fa-trash mr-1"></i>
                        Ya, Hapus
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script>
        function openDeleteModal(url) {
            const modal = document.getElementById('deleteModal');
            document.getElementById('deleteForm').action = url;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
