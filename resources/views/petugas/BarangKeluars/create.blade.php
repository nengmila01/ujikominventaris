@extends('layouts.app2')

@section('content')
    <div class="p-6">

        {{-- HEADER --}}
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">
                Tambah Barang Keluar
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Tambahkan transaksi barang keluar ke dalam sistem inventaris.
            </p>
        </div>

        {{-- FORM --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

            <div class="bg-blue-600 px-6 py-4">
                <h3 class="text-white font-semibold">
                    <i class="fa fa-box mr-2"></i>
                    Formulir Barang Keluar
                </h3>
            </div>

            <form action="{{ route('petugas.barang_keluars.store') }}" method="POST" class="p-6">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- NOMOR TRANSAKSI --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Nomor Transaksi
                        </label>
                        <input type="text" name="no_transaksi" value="{{ old('no_transaksi') }}"
                            placeholder="Contoh: BK-001"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required>
                        @error('no_transaksi')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- BARANG --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Nama Barang
                        </label>
                        <select name="barang_id"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TANGGAL --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Tanggal Keluar
                        </label>
                        <input type="date" name="tanggal_keluar" value="{{ old('tanggal_keluar') }}"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required>
                        @error('tanggal_keluar')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- JUMLAH --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Jumlah Keluar
                        </label>
                        <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="1"
                            placeholder="Masukkan jumlah"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required>
                        @error('jumlah')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- JENIS KELUAR --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Jenis Keluar
                        </label>
                        <select name="jenis_keluar"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required>
                            <option value="">-- Pilih Jenis Keluar --</option>
                            @foreach (['Peminjaman', 'Hibah', 'Penghapusan', 'Rusak', 'Lainnya'] as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis_keluar') == $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_keluar')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PENERIMA --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Penerima
                        </label>
                        <input type="text" name="penerima" value="{{ old('penerima') }}"
                            placeholder="Masukkan nama penerima"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >
                        @error('penerima')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PENANGGUNG JAWAB --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Penanggung Jawab
                        </label>
                        <select name="penanggung_jawab_id"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required>
                            <option value="">-- Pilih Penanggung Jawab --</option>
                            @foreach ($penanggungJawabs as $pj)
                                <option value="{{ $pj->id }}"
                                    {{ old('penanggung_jawab_id') == $pj->id ? 'selected' : '' }}>
                                    {{ $pj->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                        @error('penanggung_jawab_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- KETERANGAN --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Keterangan
                        </label>
                        <textarea name="keterangan" rows="4" placeholder="Masukkan keterangan tambahan (opsional)"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-wrap gap-3 mt-7 pt-5 border-t border-slate-200">

                    <button type="submit"
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold shadow-sm transition">
                        <i class="fa fa-save mr-2"></i>
                        Simpan Data
                    </button>

                    <a href="{{ route('petugas.barang_keluars.index') }}"
                        class="px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-semibold transition">
                        <i class="fa fa-arrow-left mr-2"></i>
                        Kembali
                    </a>

                </div>

            </form>
        </div>
    </div>
@endsection
