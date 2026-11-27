@extends('layouts.app2')

@section('title', 'Data Barang Masuk')

@section('content')
<div class="min-h-screen bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">

    {{-- HEADER --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <i class="fa-solid fa-house"></i>
                <span>Transaksi</span>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="font-medium text-blue-600">Barang Masuk</span>
            </div>

            <h2 class="text-2xl font-bold text-slate-800">
                Data Barang Masuk
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Kelola dan pantau seluruh transaksi barang masuk inventaris.
            </p>
        </div>

        <a href="{{ route('petugas.barangmasuks.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
            <i class="fa-solid fa-plus"></i>
            Tambah Barang Masuk
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            <i class="fa-solid fa-circle-check text-lg"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Transaksi</p>
                    <h3 class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $barangMasuks->count() }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Pada halaman ini</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <i class="fa-solid fa-clipboard-list text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Barang Masuk</p>
                    <h3 class="mt-2 text-3xl font-bold text-green-600">
                        {{ $barangMasuks->sum('jumlah') }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Jumlah pada halaman ini</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <i class="fa-solid fa-boxes-stacked text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Nilai Barang</p>
                    <h3 class="mt-2 text-xl font-bold text-blue-600">
                        Rp {{ number_format($barangMasuks->sum('total_harga'), 0, ',', '.') }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Nilai pada halaman ini</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <i class="fa-solid fa-money-bill-wave text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-bold text-slate-800">
                    <i class="fa-solid fa-table-list mr-2 text-blue-600"></i>
                    Daftar Transaksi Barang Masuk
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi barang yang telah diterima.
                </p>
            </div>

            <span class="w-fit rounded-lg bg-slate-100 px-3 py-2 text-xs font-medium text-slate-600">
                <i class="fa-solid fa-database mr-1"></i>
                Data Transaksi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">No Transaksi</th>
                        <th class="px-5 py-4">Nama Barang</th>
                        <th class="px-5 py-4">Tanggal Masuk</th>
                        <th class="px-5 py-4 text-center">Jumlah</th>
                        <th class="px-5 py-4">Harga Satuan</th>
                        <th class="px-5 py-4">Total Harga</th>
                        <th class="px-5 py-4">Supplier</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-700">

                    @forelse($barangMasuks as $barangMasuk)
                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-md bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                    {{ $barangMasuk->no_transaksi }}
                                </span>
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                                        <i class="fa-solid fa-box"></i>
                                    </div>
                                    {{ $barangMasuk->barang->nama_barang ?? '-' }}
                                </div>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($barangMasuk->tanggal_masuk)->format('d-m-Y') }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="rounded-md bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                    {{ $barangMasuk->jumlah }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                Rp {{ number_format($barangMasuk->harga_satuan, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-700">
                                Rp {{ number_format($barangMasuk->total_harga, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $barangMasuk->supplier->nama_supplier ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('petugas.barangmasuks.edit', $barangMasuk->id) }}"
                                        title="Edit"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600 transition hover:bg-amber-100">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <button type="button"
                                        title="Hapus"
                                        onclick="openDeleteModal('{{ route('petugas.barangmasuks.destroy', $barangMasuk->id) }}')"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600 transition hover:bg-red-100">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-16 text-center">
                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-box-open text-2xl"></i>
                                </div>

                                <p class="font-semibold text-slate-700">
                                    Belum Ada Data Barang Masuk
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Silakan tambahkan transaksi barang masuk terlebih dahulu.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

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
            Hapus Transaksi?
        </h3>

        <p class="mt-2 text-center text-sm leading-relaxed text-slate-500">
            Apakah kamu yakin ingin menghapus transaksi barang masuk ini?
            Data yang sudah dihapus tidak dapat dikembalikan.
        </p>

        <div class="mt-7 flex justify-center gap-3">

            <button type="button"
                onclick="closeDeleteModal()"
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

    document.getElementById('deleteModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeDeleteModal();
        }
    });
</script>
@endsection
