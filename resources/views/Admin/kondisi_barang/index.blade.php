@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 px-4 py-7 sm:px-6 lg:px-8">

    {{-- HEADER --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                <i class="fa-solid fa-layer-group"></i>
                <span>Master Data</span>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="font-medium text-blue-600">Kondisi Barang</span>
            </div>

            <h2 class="text-2xl font-bold tracking-tight text-slate-800">
                Kondisi Barang
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Kelola daftar kondisi barang inventaris sekolah.
            </p>
        </div>

        <a href="{{ route('admin.kondisi_barang.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">
            <i class="fa-solid fa-plus"></i>
            Tambah Kondisi
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Kondisi Barang
                    </p>
                    <h3 class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $kondisiBarang->total() }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">
                        Seluruh data terdaftar
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <i class="fa-solid fa-clipboard-check text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Data Halaman Ini
                    </p>
                    <h3 class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $kondisiBarang->count() }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">
                        Data yang sedang ditampilkan
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <i class="fa-solid fa-list-ul text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR KONDISI --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-bold text-slate-800">
                    Daftar Kondisi Barang
                </h3>
                <p class="mt-1 text-sm text-slate-400">
                    Informasi kondisi barang yang tersimpan.
                </p>
            </div>

            <span class="w-fit rounded-lg bg-slate-100 px-3 py-2 text-xs font-medium text-slate-600">
                <i class="fa-solid fa-database mr-1"></i>
                {{ $kondisiBarang->total() }} Data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama Kondisi</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($kondisiBarang as $kondisi)
                        <tr class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-6 py-4 text-slate-400">
                                {{ $loop->iteration + ($kondisiBarang->currentPage() - 1) * $kondisiBarang->perPage() }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                        <i class="fa-solid fa-box"></i>
                                    </div>

                                    <span class="font-semibold text-slate-700">
                                        {{ $kondisi->nama_kondisi }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $kondisi->keterangan ?? 'Tidak ada keterangan' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('admin.kondisi_barang.edit', $kondisi->id) }}"
                                        title="Edit data"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-amber-200 bg-amber-50 text-amber-600 transition hover:bg-amber-100">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <button type="button"
                                        title="Hapus data"
                                        onclick="openDeleteModal('{{ route('admin.kondisi_barang.destroy', $kondisi->id) }}')"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-red-600 transition hover:bg-red-100">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-box-open text-xl"></i>
                                </div>

                                <p class="font-semibold text-slate-700">
                                    Belum Ada Data
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Silakan tambahkan data kondisi barang.
                                </p>

                                <a href="{{ route('admin.kondisi_barang.create') }}"
                                    class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700">
                                    <i class="fa-solid fa-plus"></i>
                                    Tambah Kondisi
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($kondisiBarang->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $kondisiBarang->links() }}
            </div>
        @endif

    </div>
</div>

{{-- MODAL HAPUS --}}
<div id="deleteModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 px-4 backdrop-blur-sm">

    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">

        <div class="mb-4 flex justify-center">
            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-red-50 text-red-500">
                <i class="fa-solid fa-trash-can text-xl"></i>
            </div>
        </div>

        <h3 class="text-center text-lg font-bold text-slate-800">
            Hapus Kondisi Barang?
        </h3>

        <p class="mt-2 text-center text-sm leading-relaxed text-slate-500">
            Apakah kamu yakin ingin menghapus data ini?
            Tindakan ini tidak dapat dibatalkan.
        </p>

        <div class="mt-6 flex justify-center gap-3">

            <button type="button"
                onclick="closeDeleteModal()"
                class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Batal
            </button>

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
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
