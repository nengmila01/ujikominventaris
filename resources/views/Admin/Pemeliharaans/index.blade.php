@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-slate-50 p-6 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">
                    Master Data <span class="mx-2">/</span> Pemeliharaan
                </p>
                <h1 class="text-2xl font-bold text-slate-800 mt-1">
                    Data Pemeliharaan
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola riwayat perawatan dan perbaikan barang inventaris.
                </p>
            </div>

            <a href="{{ route('admin.pemeliharaans.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                <i class="fa-solid fa-plus"></i>
                Tambah Pemeliharaan
            </a>
        </div>

        {{-- ALERT --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm text-green-700">
                <i class="fa-solid fa-circle-check mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Pemeliharaan</p>
                        <h2 class="mt-2 text-2xl font-bold text-slate-800">
                            {{ $pemeliharaans->total() }}
                        </h2>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-screwdriver-wrench text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Biaya pada Halaman Ini</p>
                        <h2 class="mt-2 text-2xl font-bold text-slate-800">
                            Rp {{ number_format($pemeliharaans->sum('biaya'), 0, ',', '.') }}
                        </h2>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <i class="fa-solid fa-wallet text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h3 class="font-semibold text-slate-800">Daftar Pemeliharaan</h3>
                <p class="mt-1 text-xs text-slate-500">Riwayat perawatan barang inventaris.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-xs uppercase text-slate-600">
                        <tr>
                            <th class="px-5 py-4">No</th>
                            <th class="px-5 py-4">Barang</th>
                            <th class="px-5 py-4">Kondisi Pemeliharaan</th>
                            <th class="px-5 py-4">Teknisi</th>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4">Biaya</th>
                            <th class="px-5 py-4">Kondisi Sesudah</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse($pemeliharaans as $index => $pemeliharaan)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 text-slate-500">
                                    {{ $pemeliharaans->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $pemeliharaan->barang->nama_barang ?? '-' }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ $pemeliharaan->barang->kode_barang ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $pemeliharaan->kondisi_pemeliharaan }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $pemeliharaan->nama_teknisi }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $pemeliharaan->tanggal?->format('d-m-Y') }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-slate-700">
                                    Rp {{ number_format($pemeliharaan->biaya, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-lg bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                        {{ $pemeliharaan->kondisiSesudah->nama_kondisi ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.pemeliharaans.edit', $pemeliharaan->id) }}"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100"
                                            title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <button type="button"
                                            onclick="openDeleteModal('{{ route('admin.pemeliharaans.destroy', $pemeliharaan->id) }}')"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100"
                                            title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-12 text-center">
                                    <i class="fa-solid fa-screwdriver-wrench text-4xl text-slate-300"></i>
                                    <p class="mt-3 font-medium text-slate-600">
                                        Belum ada data pemeliharaan
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        Silakan tambahkan data pemeliharaan terlebih dahulu.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pemeliharaans->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $pemeliharaans->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL HAPUS --}}
    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">

        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50 text-red-600">
                <i class="fa-solid fa-trash text-xl"></i>
            </div>

            <h3 class="mt-4 text-center text-lg font-bold text-slate-800">
                Hapus Data Pemeliharaan?
            </h3>

            <p class="mt-2 text-center text-sm text-slate-500">
                Apakah kamu yakin ingin menghapus data ini? Data yang dihapus tidak dapat dikembalikan.
            </p>

            <form id="deleteForm" method="POST" class="mt-6 flex gap-3">
                @csrf
                @method('DELETE')

                <button type="button" onclick="closeDeleteModal()"
                    class="flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>

                <button type="submit"
                    class="flex-1 rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700">
                    Ya, Hapus
                </button>
            </form>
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
