@extends('layouts.app')

@section('content')
    <div x-data="{
        showDeleteModal: false,
        deleteUrl: ''
    }" @keydown.escape.window="showDeleteModal = false"
        class="min-h-screen bg-slate-50 p-6 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-sm text-blue-600 font-semibold">ADMIN / LAPORAN</p>
                <h1 class="text-2xl font-bold text-slate-800 mt-1">
                    Laporan Inventaris
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola dan lihat riwayat laporan inventaris sekolah.
                </p>
            </div>

            <a href="{{ route('admin.laporan_inventaris.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                <i class="fas fa-plus"></i>
                Buat Laporan
            </a>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div
                class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                <i class="fas fa-check-circle text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Laporan</p>
                        <h2 class="mt-2 text-3xl font-bold text-slate-800">
                            {{ $laporans->total() }}
                        </h2>
                    </div>
                    <div class="rounded-xl bg-blue-50 p-4 text-blue-600">
                        <i class="fas fa-file-alt text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Laporan pada halaman ini</p>
                        <h2 class="mt-2 text-3xl font-bold text-slate-800">
                            {{ $laporans->count() }}
                        </h2>
                    </div>
                    <div class="rounded-xl bg-indigo-50 p-4 text-indigo-600">
                        <i class="fas fa-folder-open text-2xl"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- TABEL --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="font-bold text-slate-800">Riwayat Laporan</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar laporan inventaris yang telah dibuat.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-100 text-xs uppercase text-slate-600">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Kode Laporan</th>
                            <th class="px-6 py-4">Jenis Laporan</th>
                            <th class="px-6 py-4">Periode</th>
                            <th class="px-6 py-4">Format</th>
                            <th class="px-6 py-4">Dibuat Oleh</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($laporans as $laporan)
                            <tr class="hover:bg-blue-50/40">

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $laporans->firstItem() + $loop->index }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-blue-700">
                                    {{ $laporan->kode_laporan }}
                                </td>

                                <td class="px-6 py-4 text-slate-700">
                                    {{ $laporan->jenis_laporan }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $laporan->tanggal_awal->format('d/m/Y') }}
                                    -
                                    {{ $laporan->tanggal_akhir->format('d/m/Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-lg bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                        {{ $laporan->format_file }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $laporan->user->nama_lengkap ?? ($laporan->user->name ?? '-') }}
                                </td>

                                {{-- AKSI --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.laporan_inventaris.edit', $laporan->id) }}"
                                            class="rounded-lg bg-amber-50 p-2 text-amber-600 hover:bg-amber-100"
                                            title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>

                                        {{-- HAPUS --}}
                                        <button type="button"
                                            @click="deleteUrl = '{{ route('admin.laporan_inventaris.destroy', $laporan->id) }}'; showDeleteModal = true"
                                            class="rounded-lg bg-red-50 p-2 text-red-600 hover:bg-red-100" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <i class="fas fa-file-circle-xmark text-4xl text-slate-300"></i>

                                    <p class="mt-3 font-semibold text-slate-600">
                                        Belum ada laporan inventaris
                                    </p>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Klik tombol Buat Laporan untuk menambahkan laporan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $laporans->links() }}
            </div>

        </div>


        {{-- MODAL KONFIRMASI HAPUS --}}
        <div x-show="showDeleteModal" x-cloak
            class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
            style="display: none;">

            <div @click.away="showDeleteModal = false" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
                class="w-full max-w-md rounded-2xl bg-white p-8 text-center shadow-2xl">

                {{-- ICON --}}
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-red-50">
                    <i class="fas fa-trash-alt text-2xl text-red-600"></i>
                </div>

                {{-- JUDUL --}}
                <h2 class="mb-2 text-xl font-bold text-slate-800">
                    Hapus Laporan Inventaris?
                </h2>

                {{-- DESKRIPSI --}}
                <p class="mb-7 text-sm leading-6 text-slate-500">
                    Apakah kamu yakin ingin menghapus laporan inventaris ini?
                    Data yang sudah dihapus tidak dapat dikembalikan.
                </p>

                {{-- TOMBOL --}}
                <div class="flex items-center justify-center gap-3">

                    {{-- BATAL --}}
                    <button type="button" @click="showDeleteModal = false"
                        class="rounded-xl border border-slate-300 px-6 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                        Batal
                    </button>

                    {{-- YA, HAPUS --}}
                    <form :action="deleteUrl" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">
                            <i class="fas fa-trash-alt"></i>
                            Ya, Hapus
                        </button>
                    </form>

                </div>

            </div>
        </div>

    </div>
@endsection
