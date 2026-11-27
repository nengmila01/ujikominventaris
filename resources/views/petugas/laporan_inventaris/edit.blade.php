@extends('layouts.app2')

@section('content')

    {{-- Tentukan prefix rute secara dinamis (admin atau petugas) --}}
    @php
        $routePrefix = request()->routeIs('petugas.*') ? 'petugas' : 'admin';
    @endphp

    <div class="min-h-screen bg-slate-50 p-6 space-y-6">

        {{-- HEADER --}}
        <div>
            <p class="text-sm text-slate-500">
                Laporan Inventaris <span class="mx-2">/</span> Edit
            </p>
            <h1 class="mt-1 text-2xl font-bold text-slate-800">
                Edit Laporan Inventaris
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui informasi parameter laporan inventaris.
            </p>
        </div>

        <div class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="font-semibold text-slate-800">Form Edit Laporan</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Pastikan data yang diubah sudah benar.
                </p>
            </div>

            <form action="{{ route($routePrefix . '.laporan_inventaris.update', $laporan->id) }}"
                  method="POST"
                  class="p-6 space-y-5">

                @csrf
                @method('PUT')

                {{-- KODE LAPORAN (READONLY) --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Kode Laporan
                    </label>
                    <input type="text"
                           value="{{ $laporan->kode_laporan }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-500 cursor-not-allowed"
                           disabled>
                </div>

                {{-- JENIS LAPORAN (DIUBAH MENJADI SELECT DROPDOWN) --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Jenis Laporan <span class="text-red-500">*</span>
                    </label>
                    <select name="jenis_laporan"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                            required>
                        <option value="">-- Pilih Jenis Laporan --</option>
                        <option value="Laporan Barang Masuk" {{ old('jenis_laporan', $laporan->jenis_laporan) == 'Laporan Barang Masuk' ? 'selected' : '' }}>Laporan Barang Masuk</option>
                        <option value="Laporan Barang Keluar" {{ old('jenis_laporan', $laporan->jenis_laporan) == 'Laporan Barang Keluar' ? 'selected' : '' }}>Laporan Barang Keluar</option>
                        <option value="Laporan Peminjaman" {{ old('jenis_laporan', $laporan->jenis_laporan) == 'Laporan Peminjaman' ? 'selected' : '' }}>Laporan Peminjaman</option>
                        <option value="Laporan Pemeliharaan" {{ old('jenis_laporan', $laporan->jenis_laporan) == 'Laporan Pemeliharaan' ? 'selected' : '' }}>Laporan Pemeliharaan</option>
                        <option value="Laporan Stok Inventaris" {{ old('jenis_laporan', $laporan->jenis_laporan) == 'Laporan Stok Inventaris' ? 'selected' : '' }}>Laporan Stok Inventaris</option>
                    </select>
                    @error('jenis_laporan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TANGGAL AWAL DAN AKHIR --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Tanggal Awal <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               name="tanggal_awal"
                               value="{{ old('tanggal_awal', $laporan->tanggal_awal) }}"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                               required>
                        @error('tanggal_awal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Tanggal Akhir <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               name="tanggal_akhir"
                               value="{{ old('tanggal_akhir', $laporan->tanggal_akhir) }}"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                               required>
                        @error('tanggal_akhir')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- FORMAT FILE --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Format File <span class="text-red-500">*</span>
                    </label>
                    <select name="format_file"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                            required>
                        <option value="">-- Pilih Format File --</option>
                        <option value="PDF" {{ old('format_file', $laporan->format_file) == 'PDF' ? 'selected' : '' }}>PDF</option>
                        <option value="Excel" {{ old('format_file', $laporan->format_file) == 'Excel' ? 'selected' : '' }}>Excel</option>
                    </select>
                    @error('format_file')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KETERANGAN --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Keterangan
                    </label>
                    <textarea name="keterangan"
                              rows="4"
                              placeholder="Masukkan keterangan tambahan jika ada..."
                              class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('keterangan', $laporan->keterangan) }}</textarea>
                    @error('keterangan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route($routePrefix . '.laporan_inventaris.index') }}"
                       class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                        <i class="fa-solid fa-floppy-disk mr-2"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection