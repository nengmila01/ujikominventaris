@extends('layouts.app2')

@section('content')
    <div class="min-h-screen bg-slate-50 p-6">

        {{-- HEADER --}}
        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                    <span>Transaksi</span>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                    <span class="font-medium text-blue-600">Peminjaman</span>
                </div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Data Peminjaman
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola transaksi peminjaman barang inventaris sekolah.
                </p>
            </div>

            <a href="{{ route('petugas.peminjamans.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                <i class="fa-solid fa-plus"></i>
                Tambah Peminjaman
            </a>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div
                class="mb-5 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                <i class="fa-solid fa-circle-check text-lg"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- RINGKASAN --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Peminjaman</p>
                        <h2 class="mt-2 text-2xl font-bold text-slate-800">
                            {{ $peminjamans->count() }}
                        </h2>
                        <p class="mt-1 text-xs text-slate-400">Data yang ditampilkan</p>
                    </div>
                    <div class="rounded-xl bg-blue-50 p-3 text-blue-600">
                        <i class="fa-solid fa-clipboard-list text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Sedang Dipinjam</p>
                        <h2 class="mt-2 text-2xl font-bold text-yellow-600">
                            {{ $peminjamans->where('status', 'Dipinjam')->count() }}
                        </h2>
                        <p class="mt-1 text-xs text-slate-400">Belum dikembalikan</p>
                    </div>
                    <div class="rounded-xl bg-yellow-50 p-3 text-yellow-600">
                        <i class="fa-solid fa-clock text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Sudah Dikembalikan</p>
                        <h2 class="mt-2 text-2xl font-bold text-green-600">
                            {{ $peminjamans->where('status', 'Dikembalikan')->count() }}
                        </h2>
                        <p class="mt-1 text-xs text-slate-400">Transaksi selesai</p>
                    </div>
                    <div class="rounded-xl bg-green-50 p-3 text-green-600">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- TABEL --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-bold text-slate-800">Daftar Peminjaman</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Informasi lengkap transaksi peminjaman barang.
                    </p>
                </div>

                <span class="text-sm text-slate-500">
                    {{ $peminjamans->count() }} data ditampilkan
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">

                    <thead class="bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No</th>
                            <th class="px-5 py-4 font-semibold">No Transaksi</th>
                            <th class="px-5 py-4 font-semibold">Nama Barang</th>
                            <th class="px-5 py-4 font-semibold">Tanggal Pinjam</th>
                            <th class="px-5 py-4 font-semibold">Rencana Kembali</th>
                            <th class="px-5 py-4 font-semibold">Peminjam</th>
                            <th class="px-5 py-4 font-semibold">Jumlah</th>
                            <th class="px-5 py-4 font-semibold">Lokasi Pinjam</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($peminjamans as $item)
                            <tr class="transition hover:bg-slate-50">

                                <td class="px-5 py-4 text-slate-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-blue-600">
                                    {{ $item->no_transaksi }}
                                </td>

                                <td class="px-5 py-4 font-medium text-slate-700">
                                    {{ $item->barang->nama_barang ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $item->tanggal_pinjam ? $item->tanggal_pinjam->format('d-m-Y') : '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $item->tanggal_rencana_kembali ? $item->tanggal_rencana_kembali->format('d-m-Y') : '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-700">
                                    {{ $item->peminjam }}
                                </td>

                                <td class="px-5 py-4 text-slate-700">
                                    {{ $item->jumlah }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $item->lokasi_pinjam }}
                                </td>

                                <td class="px-5 py-4">
                                    @if ($item->status == 'Dipinjam')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-yellow-50 px-3 py-1.5 text-xs font-semibold text-yellow-700">
                                            <i class="fa-solid fa-clock"></i>
                                            Dipinjam
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                            <i class="fa-solid fa-check-circle"></i>
                                            Dikembalikan
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('petugas.peminjamans.edit', $item->id) }}"
                                            class="rounded-lg bg-yellow-50 px-3 py-2 text-yellow-600 transition hover:bg-yellow-100"
                                            title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <button type="button"
                                            onclick="openDeleteModal('{{ route('petugas.peminjamans.destroy', $item->id) }}')"
                                            class="rounded-lg bg-red-50 px-3 py-2 text-red-600 transition hover:bg-red-100"
                                            title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-5 py-14 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fa-solid fa-box-open mb-3 text-4xl text-slate-300"></i>
                                        <p class="font-semibold text-slate-600">
                                            Belum ada data peminjaman
                                        </p>
                                        <p class="mt-1 text-sm text-slate-400">
                                            Silakan tambahkan transaksi peminjaman baru.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- MODAL HAPUS --}}
    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">

        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">

            <div class="mb-4 flex items-center gap-3">
                <div class="rounded-full bg-red-50 p-3 text-red-600">
                    <i class="fa-solid fa-trash text-xl"></i>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Hapus Peminjaman?
                    </h3>
                    <p class="text-sm text-slate-500">
                        Konfirmasi penghapusan data.
                    </p>
                </div>
            </div>

            <p class="mb-6 text-sm text-slate-600">
                Apakah kamu yakin ingin menghapus data peminjaman ini?
                Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeDeleteModal()"
                    class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                    Batal
                </button>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                        Ya, Hapus
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script>
        function openDeleteModal(url) {
            document.getElementById('deleteForm').action = url;

            const modal = document.getElementById('deleteModal');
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
