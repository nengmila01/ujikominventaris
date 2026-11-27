@extends('layouts.app2')

@section('content')
<div class="min-h-screen bg-slate-50 p-6 space-y-6">

    {{-- HEADER --}}
    <div>
        <p class="text-sm font-semibold text-blue-600">PETUGAS / LAPORAN</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-800">Buat Laporan Inventaris</h1>
        <p class="mt-1 text-sm text-slate-500">
            Isi informasi laporan inventaris yang ingin dibuat.
        </p>
    </div>

    {{-- FORM --}}
    <div class="max-w-4xl rounded-2xl border border-slate-200 bg-white shadow-sm">
        <form action="{{ route('petugas.laporan_inventaris.store') }}" method="POST">
            @csrf

            <div class="space-y-6 p-6">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Jenis Laporan
                    </label>
                    <select name="jenis_laporan"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                            required>
                        <option value="">-- Pilih Jenis Laporan --</option>
                        <option value="Data Barang" {{ old('jenis_laporan') == 'Data Barang' ? 'selected' : '' }}>Data Barang</option>
                        <option value="Barang Masuk" {{ old('jenis_laporan') == 'Barang Masuk' ? 'selected' : '' }}>Barang Masuk</option>
                        <option value="Barang Keluar" {{ old('jenis_laporan') == 'Barang Keluar' ? 'selected' : '' }}>Barang Keluar</option>
                        <option value="Peminjaman" {{ old('jenis_laporan') == 'Peminjaman' ? 'selected' : '' }}>Peminjaman</option>
                        <option value="Pengembalian" {{ old('jenis_laporan') == 'Pengembalian' ? 'selected' : '' }}>Pengembalian</option>
                        <option value="Pemeliharaan" {{ old('jenis_laporan') == 'Pemeliharaan' ? 'selected' : '' }}>Pemeliharaan</option>
                    </select>
                    @error('jenis_laporan')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Tanggal Awal
                        </label>
                        <input type="date"
                               name="tanggal_awal"
                               value="{{ old('tanggal_awal') }}"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                               required>
                        @error('tanggal_awal')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Tanggal Akhir
                        </label>
                        <input type="date"
                               name="tanggal_akhir"
                               value="{{ old('tanggal_akhir') }}"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                               required>
                        @error('tanggal_akhir')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Format File
                    </label>
                    <select name="format_file"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                            required>
                        <option value="">-- Pilih Format --</option>
                        <option value="PDF" {{ old('format_file') == 'PDF' ? 'selected' : '' }}>PDF</option>
                        <option value="Excel" {{ old('format_file') == 'Excel' ? 'selected' : '' }}>Excel</option>
                    </select>
                    @error('format_file')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Keterangan
                    </label>
                    <textarea name="keterangan"
                              rows="4"
                              placeholder="Masukkan keterangan laporan..."
                              class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">
                <a href="{{ route('petugas.laporan_inventaris.index') }}"
                   class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-100">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Laporan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
