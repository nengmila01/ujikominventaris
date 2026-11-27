@extends('layouts.app2')

@section('content')
<div class="min-h-screen bg-slate-50 p-6 space-y-6">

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

        <a href="{{ route('petugas.laporan_inventaris.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
            <i class="fas fa-plus"></i>
            Buat Laporan
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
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
                                {{ $laporan->user->nama_lengkap ?? $laporan->user->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('petugas.laporan_inventaris.edit', $laporan->id) }}"
                                       class="rounded-lg bg-amber-50 p-2 text-amber-600 hover:bg-amber-100"
                                       title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('petugas.laporan_inventaris.destroy', $laporan->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg bg-red-50 p-2 text-red-600 hover:bg-red-100"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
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

        <div class="border-t border-slate-200 px-6 py-4">
            {{ $laporans->links() }}
        </div>
    </div>
</div>
@endsection
