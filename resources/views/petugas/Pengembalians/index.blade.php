@extends('layouts.app2')

@section('content')

<div class="min-h-screen bg-slate-50 p-6">

    {{-- HEADER --}}
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <span>Transaksi</span>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="font-medium text-blue-600">Pengembalian</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Data Pengembalian
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Kelola dan pantau transaksi pengembalian barang inventaris.
            </p>
        </div>

        <a href="{{ route('petugas.pengembalians.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
            <i class="fa-solid fa-plus"></i>
            Tambah Pengembalian
        </a>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

        {{-- TOTAL PENGEMBALIAN --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Pengembalian</p>
                    <h2 class="mt-2 text-2xl font-bold text-slate-800">
                        {{ $pengembalians->count() }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">Transaksi tercatat</p>
                </div>

                <div class="rounded-xl bg-blue-50 p-3 text-blue-600">
                    <i class="fa-solid fa-rotate-left text-xl"></i>
                </div>
            </div>
        </div>

        {{-- BARANG DIKEMBALIKAN --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Barang Dikembalikan</p>
                    <h2 class="mt-2 text-2xl font-bold text-slate-800">
                        {{ $pengembalians->sum(fn($item) => $item->peminjaman->jumlah ?? 0) }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">Total unit barang</p>
                </div>

                <div class="rounded-xl bg-indigo-50 p-3 text-indigo-600">
                    <i class="fa-solid fa-box-open text-xl"></i>
                </div>
            </div>
        </div>

        {{-- TOTAL DENDA --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Denda</p>
                    <h2 class="mt-2 text-2xl font-bold text-red-600">
                        Rp{{ number_format($pengembalians->sum('total_denda'), 0, ',', '.') }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">Akumulasi seluruh denda</p>
                </div>

                <div class="rounded-xl bg-red-50 p-3 text-red-600">
                    <i class="fa-solid fa-money-bill-wave text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL PENGEMBALIAN --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- HEADER TABEL --}}
        <div class="flex flex-col justify-between gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-bold text-slate-800">Daftar Pengembalian</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi lengkap transaksi pengembalian barang.
                </p>
            </div>

            <span class="text-sm text-slate-500">
                {{ $pengembalians->count() }} data ditampilkan
            </span>
        </div>

        {{-- ISI TABEL --}}
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">

                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-3 py-4 font-semibold">No</th>
                        <th class="px-3 py-4 font-semibold">No Transaksi</th>
                        <th class="px-3 py-4 font-semibold">Nama Barang</th>
                        <th class="px-3 py-4 font-semibold">Peminjam</th>
                        <th class="px-3 py-4 font-semibold">Tanggal Kembali</th>
                        <th class="px-3 py-4 font-semibold">Kondisi</th>
                        <th class="px-3 py-4 font-semibold">Denda Terlambat</th>
                        <th class="px-3 py-4 font-semibold">Denda Kerusakan</th>
                        <th class="px-3 py-4 font-semibold">Total Denda</th>
                        <th class="px-3 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($pengembalians as $item)

                        <tr class="transition hover:bg-blue-50/40">

                            {{-- NOMOR --}}
                            <td class="px-3 py-4 text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            {{-- NO TRANSAKSI --}}
                            <td class="px-3 py-4 font-semibold text-blue-600">
                                {{ $item->peminjaman->no_transaksi ?? '-' }}
                            </td>

                            {{-- NAMA BARANG --}}
                            <td class="px-3 py-4">
                                <div class="font-medium text-slate-700">
                                    {{ $item->peminjaman->barang->nama_barang ?? '-' }}
                                </div>
                                <div class="mt-1 text-xs text-slate-400">
                                    Jumlah: {{ $item->peminjaman->jumlah ?? 0 }} unit
                                </div>
                            </td>

                            {{-- PEMINJAM --}}
                            <td class="px-3 py-4 text-slate-700">
                                {{ $item->peminjaman->peminjam ?? '-' }}
                            </td>

                            {{-- TANGGAL KEMBALI --}}
                            <td class="whitespace-nowrap px-3 py-4 text-slate-600">
                                <i class="fa-regular fa-calendar mr-1 text-blue-500"></i>
                                {{ $item->tanggal_kembali ? $item->tanggal_kembali->format('d-m-Y') : '-' }}
                            </td>

                            {{-- KONDISI --}}
                            <td class="px-3 py-4">
                                @php
                                    $namaKondisi = $item->kondisi->nama_kondisi ?? '-';
                                    $kondisiLower = strtolower(trim($namaKondisi));
                                @endphp

                                <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold
                                    {{ $kondisiLower == 'baik'
                                        ? 'bg-green-50 text-green-700'
                                        : ($kondisiLower == 'rusak berat' || $kondisiLower == 'tidak layak dipakai'
                                            ? 'bg-red-50 text-red-700'
                                            : ($kondisiLower == 'rusak ringan'
                                                ? 'bg-amber-50 text-amber-700'
                                                : 'bg-slate-100 text-slate-600')) }}">
                                    {{ $namaKondisi }}
                                </span>
                            </td>

                            {{-- DENDA KETERLAMBATAN --}}
                            <td class="whitespace-nowrap px-3 py-4 text-slate-600">
                                Rp{{ number_format($item->denda_keterlambatan ?? 0, 0, ',', '.') }}
                            </td>

                            {{-- DENDA KERUSAKAN --}}
                            <td class="whitespace-nowrap px-3 py-4 text-slate-600">
                                Rp{{ number_format($item->denda_kerusakan ?? 0, 0, ',', '.') }}
                            </td>

                            {{-- TOTAL DENDA --}}
                            <td class="whitespace-nowrap px-3 py-4">
                                <span class="inline-flex rounded-lg bg-red-50 px-3 py-2 font-bold text-red-600">
                                    Rp{{ number_format($item->total_denda ?? 0, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="px-3 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- EDIT --}}
                                    <a href="{{ route('petugas.pengembalians.edit', $item->id) }}"
                                       class="rounded-lg bg-yellow-50 px-3 py-2 text-yellow-600 transition hover:bg-yellow-100"
                                       title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    {{-- HAPUS --}}
                                    <button type="button"
                                        onclick="openDeleteModal('{{ route('petugas.pengembalians.destroy', $item->id) }}')"
                                        class="rounded-lg bg-red-50 px-3 py-2 text-red-600 transition hover:bg-red-100"
                                        title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="px-3 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fa-solid fa-box-open mb-3 text-4xl text-slate-300"></i>

                                    <p class="font-semibold text-slate-600">
                                        Belum Ada Data Pengembalian
                                    </p>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Data pengembalian yang ditambahkan akan muncul di sini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- FOOTER TABEL --}}
        <div class="border-t border-slate-100 bg-white px-5 py-4">
            <p class="text-xs text-slate-400">
                Inventaris SMAKNIS &copy; {{ date('Y') }}
            </p>
        </div>

    </div>

</div>


{{-- MODAL KONFIRMASI HAPUS --}}
<div id="deleteModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">

    <div id="deleteModalContent"
         class="w-full max-w-md scale-90 rounded-2xl bg-white p-8 text-center opacity-0 shadow-2xl transition-all duration-300">

        {{-- ICON HAPUS --}}
        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-red-50">
            <i class="fa-solid fa-trash-can text-2xl text-red-600"></i>
        </div>

        {{-- JUDUL --}}
        <h2 class="mb-2 text-xl font-bold text-slate-800">
            Hapus Pengembalian?
        </h2>

        {{-- DESKRIPSI --}}
        <p class="mb-7 text-sm leading-6 text-slate-500">
            Apakah kamu yakin ingin menghapus data pengembalian ini?
            Data yang sudah dihapus tidak dapat dikembalikan.
        </p>

        {{-- TOMBOL --}}
        <div class="flex items-center justify-center gap-3">

            {{-- BATAL --}}
            <button type="button"
                onclick="closeDeleteModal()"
                class="rounded-xl border border-slate-300 px-6 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                Batal
            </button>

            {{-- YA, HAPUS --}}
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">
                    <i class="fa-solid fa-trash-can"></i>
                    Ya, Hapus
                </button>
            </form>

        </div>
    </div>
</div>


{{-- JAVASCRIPT MODAL --}}
<script>
    function openDeleteModal(url) {
        document.getElementById('deleteForm').action = url;

        const modal = document.getElementById('deleteModal');
        const content = document.getElementById('deleteModalContent');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        requestAnimationFrame(() => {
            content.classList.remove('scale-90', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        });
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        const content = document.getElementById('deleteModalContent');

        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-90', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    document.getElementById('deleteModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeDeleteModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const modal = document.getElementById('deleteModal');

            if (!modal.classList.contains('hidden')) {
                closeDeleteModal();
            }
        }
    });
</script>

@endsection
