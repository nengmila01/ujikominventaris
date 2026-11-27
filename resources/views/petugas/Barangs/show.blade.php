@extends('layouts.app2')

@section('content')
<div class="min-h-screen bg-slate-50 p-6">

    {{-- HEADER --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Detail Barang
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Informasi lengkap data inventaris barang.
            </p>
        </div>

        <a href="{{ route('petugas.barangs.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-100">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- KARTU DETAIL --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- HEADER KARTU --}}
        <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-600 p-6 text-white">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <p class="text-sm text-blue-100">Kode Barang</p>
                    <h2 class="mt-1 text-2xl font-bold">
                        {{ $barang->kode_barang }}
                    </h2>
                    <p class="mt-2 text-blue-100">
                        {{ $barang->nama_barang }}
                    </p>
                </div>

                <div class="rounded-xl bg-white/20 px-4 py-3 text-center">
                    <i class="fas fa-box text-3xl"></i>
                    <p class="mt-2 text-xs font-semibold">DATA INVENTARIS</p>
                </div>

            </div>
        </div>

        <div class="p-6">

            {{-- INFORMASI UTAMA --}}
            <h3 class="mb-4 flex items-center gap-2 font-bold text-slate-800">
                <i class="fas fa-info-circle text-blue-600"></i>
                Informasi Barang
            </h3>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                @php
                    $dataBarang = [
                        'Nama Barang' => $barang->nama_barang,
                        'Nomor Seri Produk' => $barang->no_seri_produk ?: '-',
                        'Kategori' => $barang->kategori?->nama ?? '-',
                        'Lokasi' => $barang->lokasi?->ruangan ?? '-',
                        'Unit' => $barang->unit?->nama_unit ?? '-',
                        'Kondisi' => $barang->kondisi?->nama_kondisi ?? '-',
                        'Stok' => $barang->stok,
                        'Stok Minimum' => $barang->stok_minimum,
                    ];
                @endphp

                @foreach($dataBarang as $label => $value)
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-slate-400">
                            {{ $label }}
                        </p>
                        <p class="font-semibold text-slate-700">
                            {{ $value }}
                        </p>
                    </div>
                @endforeach

            </div>

            {{-- INFORMASI PENGADAAN --}}
            <div class="mb-4 mt-8">
                <h3 class="flex items-center gap-2 font-bold text-slate-800">
                    <i class="fas fa-file-invoice-dollar text-blue-600"></i>
                    Informasi Pengadaan
                </h3>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <p class="mb-1 text-xs font-medium uppercase text-slate-400">
                        Tanggal Pengadaan
                    </p>
                    <p class="font-semibold text-slate-700">
                        {{ $barang->tanggal_pengadaan
                            ? \Carbon\Carbon::parse($barang->tanggal_pengadaan)->format('d-m-Y')
                            : '-' }}
                    </p>
                </div>

                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <p class="mb-1 text-xs font-medium uppercase text-slate-400">
                        Harga Perolehan
                    </p>
                    <p class="font-semibold text-slate-700">
                        Rp {{ number_format($barang->harga_perolehan, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <p class="mb-1 text-xs font-medium uppercase text-slate-400">
                        Sumber Dana
                    </p>
                    <p class="font-semibold text-slate-700">
                        {{ $barang->sumber_dana ?: '-' }}
                    </p>
                </div>

                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <p class="mb-1 text-xs font-medium uppercase text-slate-400">
                        Umur Ekonomis
                    </p>
                    <p class="font-semibold text-slate-700">
                        {{ $barang->umur_ekonomis ?? '-' }}
                        {{ $barang->umur_ekonomis ? 'Tahun' : '' }}
                    </p>
                </div>

            </div>

            {{-- PENANGGUNG JAWAB --}}
            <div class="mb-4 mt-8">
                <h3 class="flex items-center gap-2 font-bold text-slate-800">
                    <i class="fas fa-user-tie text-blue-600"></i>
                    Penanggung Jawab
                </h3>
            </div>

            <div class="rounded-xl border border-slate-100 bg-slate-50 p-5">
                <p class="text-xs font-medium uppercase text-slate-400">
                    Nama Penanggung Jawab
                </p>
                <p class="mt-2 font-semibold text-slate-700">
                    {{ $barang->penanggungJawab?->nama_lengkap ?? '-' }}
                </p>
            </div>

            {{-- KETERANGAN --}}
            <div class="mb-4 mt-8">
                <h3 class="flex items-center gap-2 font-bold text-slate-800">
                    <i class="fas fa-align-left text-blue-600"></i>
                    Keterangan
                </h3>
            </div>

            <div class="rounded-xl border border-slate-100 bg-slate-50 p-5">
                <p class="text-sm leading-relaxed text-slate-600">
                    {{ $barang->keterangan ?: 'Tidak ada keterangan.' }}
                </p>
            </div>

            {{-- TOMBOL EDIT --}}
            <div class="mt-8 flex justify-end border-t border-slate-100 pt-6">
                <a href="{{ route('petugas.barangs.edit', $barang->id) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-blue-700">
                    <i class="fas fa-edit"></i>
                    Edit Barang
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
