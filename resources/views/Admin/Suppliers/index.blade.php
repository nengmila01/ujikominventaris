@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')
<div class="min-h-screen bg-slate-50 px-4 py-7 sm:px-6 lg:px-8">

    {{-- HEADER --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                <i class="fa-solid fa-layer-group"></i>
                <span>Master Data</span>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="font-medium text-blue-600">Supplier</span>
            </div>

            <h2 class="text-2xl font-bold tracking-tight text-slate-800">
                Data Supplier
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Kelola informasi pemasok barang inventaris SMAKNIS.
            </p>
        </div>

        <a href="{{ route('admin.suppliers.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">
            <i class="fa-solid fa-plus"></i>
            Tambah Supplier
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
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Supplier</p>
                    <h3 class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $suppliers->total() }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Seluruh supplier terdaftar</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <i class="fa-solid fa-truck text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Supplier Aktif</p>
                    <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                        {{ $suppliers->getCollection()->where('status', 'Aktif')->count() }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Pada halaman ini</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Supplier Tidak Aktif</p>
                    <h3 class="mt-2 text-3xl font-bold text-red-600">
                        {{ $suppliers->getCollection()->where('status', '!=', 'Aktif')->count() }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Pada halaman ini</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <i class="fa-solid fa-circle-xmark text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL SUPPLIER --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-bold text-slate-800">Daftar Supplier</h3>
                <p class="mt-1 text-sm text-slate-400">
                    Informasi pemasok barang inventaris sekolah.
                </p>
            </div>

            <span class="w-fit rounded-lg bg-slate-100 px-3 py-2 text-xs font-medium text-slate-600">
                <i class="fa-solid fa-database mr-1"></i>
                {{ $suppliers->total() }} Data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4">No</th>
                        <th class="whitespace-nowrap px-5 py-4">Kode Supplier</th>
                        <th class="whitespace-nowrap px-5 py-4">Nama Supplier</th>
                        <th class="whitespace-nowrap px-5 py-4">Contact Person</th>
                        <th class="whitespace-nowrap px-5 py-4">No. Telepon</th>
                        <th class="whitespace-nowrap px-5 py-4">Email</th>
                        <th class="whitespace-nowrap px-5 py-4">Status Pajak</th>
                        <th class="whitespace-nowrap px-5 py-4">Status</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($suppliers as $supplier)
                        <tr class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-5 py-4 text-slate-400">
                                {{ $loop->iteration + ($suppliers->currentPage() - 1) * $suppliers->perPage() }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-md bg-blue-50 px-2.5 py-1 font-semibold text-blue-700">
                                    {{ $supplier->kode_supplier }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                        <i class="fa-solid fa-building"></i>
                                    </div>

                                    <span class="font-semibold text-slate-700">
                                        {{ $supplier->nama_supplier }}
                                    </span>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $supplier->contact_person ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $supplier->no_telepon ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $supplier->email ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                                    {{ $supplier->status_pajak }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($supplier->status == 'Aktif')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        {{ $supplier->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.suppliers.edit', $supplier->id) }}"
                                        title="Edit supplier"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-amber-200 bg-amber-50 text-amber-600 transition hover:bg-amber-100">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <button type="button"
                                        title="Hapus supplier"
                                        onclick="openDeleteModal('{{ route('admin.suppliers.destroy', $supplier->id) }}')"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-red-600 transition hover:bg-red-100">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-16 text-center">
                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-truck-field text-xl"></i>
                                </div>

                                <p class="font-semibold text-slate-700">
                                    Belum Ada Data Supplier
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Silakan tambahkan data supplier terlebih dahulu.
                                </p>

                                <a href="{{ route('admin.suppliers.create') }}"
                                    class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700">
                                    <i class="fa-solid fa-plus"></i>
                                    Tambah Supplier
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($suppliers->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $suppliers->links() }}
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
            Hapus Data Supplier?
        </h3>

        <p class="mt-2 text-center text-sm leading-relaxed text-slate-500">
            Apakah kamu yakin ingin menghapus supplier ini?
            Data yang sudah dihapus tidak dapat dikembalikan.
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
