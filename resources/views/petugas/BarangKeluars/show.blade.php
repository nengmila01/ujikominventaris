@extends('layouts.app2')

@section('content')
<div class="min-h-screen bg-slate-50 p-6">

    {{-- HEADER --}}
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Detail Barang Keluar
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Informasi lengkap transaksi barang keluar.
            </p>
        </div>

        <a href="{{ route('petugas.barang_keluars.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-100">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- CARD DETAIL --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- CARD HEADER --}}
        <div class="bg-gradient-to-r from-blue-700 to-indigo-600 px-6 py-5 text-white">
            <div class="flex items-center gap-3">
                <div class="rounded-xl bg-white/20 p-3">
                    <i class="fa-solid fa-arrow-right-from-bracket text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold">Informasi Transaksi</h2>
                    <p class="text-sm text-blue-100">
                        Nomor transaksi: {{ $barangKeluar->no_transaksi }}
                    </p>
                </div>
            </div>
        </div>

        {{-- DETAIL --}}
        <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

            <div>
                <p class="text-sm text-slate-500">Nomor Transaksi</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $barangKeluar->no_transaksi }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Tanggal Keluar</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ \Carbon\Carbon::parse($barangKeluar->tanggal_keluar)->format('d-m-Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Nama Barang</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $barangKeluar->barang->nama_barang ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Jumlah Keluar</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $barangKeluar->jumlah }} Unit
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Jenis Keluar</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $barangKeluar->jenis_keluar }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Penerima</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $barangKeluar->penerima }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Penanggung Jawab</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $barangKeluar->penanggungJawab->nama_lengkap ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Keterangan</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $barangKeluar->keterangan ?: '-' }}
                </p>
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">
            <p class="text-xs text-slate-500">
                Data transaksi barang keluar Inventaris SMAKNIS.
            </p>
        </div>

    </div>
</div>
@endsection
