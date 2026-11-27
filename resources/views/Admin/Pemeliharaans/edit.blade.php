@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 p-6 space-y-6">

    {{-- HEADER --}}
    <div>
        <p class="text-sm text-slate-500">
            Transaksi / Pemeliharaan / Edit
        </p>
        <h1 class="mt-1 text-2xl font-bold text-slate-800">
            Edit Pemeliharaan
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Perbarui informasi perawatan atau perbaikan barang.
        </p>
    </div>

    <div class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="font-semibold text-slate-800">Form Edit Pemeliharaan</h2>
            <p class="mt-1 text-xs text-slate-500">
                Ubah data yang diperlukan, lalu simpan perubahan.
            </p>
        </div>

        <form action="{{ route('admin.pemeliharaans.update', $pemeliharaan->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5 p-6">

            @csrf
            @method('PUT')

            {{-- BARANG --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Barang <span class="text-red-500">*</span>
                </label>

                <select name="barang_id"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                        required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barangs as $barang)
                        <option value="{{ $barang->id }}"
                            {{ old('barang_id', $pemeliharaan->barang_id) == $barang->id ? 'selected' : '' }}>
                            {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                        </option>
                    @endforeach
                </select>

                @error('barang_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- KONDISI PEMELIHARAAN --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Kondisi Pemeliharaan <span class="text-red-500">*</span>
                </label>

                <select name="kondisi_pemeliharaan"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                        required>
                    <option value="">-- Pilih Kondisi Pemeliharaan --</option>

                    @foreach(['Perbaikan', 'Perawatan', 'Pemeriksaan'] as $item)
                        <option value="{{ $item }}"
                            {{ old('kondisi_pemeliharaan', $pemeliharaan->kondisi_pemeliharaan) == $item ? 'selected' : '' }}>
                            {{ $item }}
                        </option>
                    @endforeach
                </select>

                @error('kondisi_pemeliharaan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- TEKNISI DAN TANGGAL --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Nama Teknisi <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="nama_teknisi"
                           value="{{ old('nama_teknisi', $pemeliharaan->nama_teknisi) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                           required>

                    @error('nama_teknisi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           name="tanggal"
                           value="{{ old('tanggal', $pemeliharaan->tanggal?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                           required>

                    @error('tanggal')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- BIAYA --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Biaya Pemeliharaan <span class="text-red-500">*</span>
                </label>

                <div class="flex">
                    <span class="rounded-l-xl border border-r-0 border-slate-300 bg-slate-100 px-4 py-3 text-sm text-slate-600">
                        Rp
                    </span>

                    <input type="number"
                           name="biaya"
                           value="{{ old('biaya', $pemeliharaan->biaya) }}"
                           min="0"
                           step="0.01"
                           class="w-full rounded-r-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                           required>
                </div>

                @error('biaya')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- BUKTI PEMBAYARAN --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Bukti Pembayaran
                </label>

                @if($pemeliharaan->bukti_pembayaran)
                    <div class="mb-3 rounded-xl bg-slate-50 p-4 text-sm">
                        <p class="mb-2 text-slate-500">File saat ini:</p>
                        <a href="{{ asset('storage/' . $pemeliharaan->bukti_pembayaran) }}"
                           target="_blank"
                           class="font-medium text-blue-600 hover:underline">
                            <i class="fa-solid fa-file-arrow-up mr-1"></i>
                            Lihat Bukti Pembayaran
                        </a>
                    </div>
                @endif

                <input type="file"
                       name="bukti_pembayaran"
                       accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm">

                <p class="mt-1 text-xs text-slate-500">
                    Kosongkan jika tidak ingin mengganti file. Format JPG, JPEG, PNG, atau PDF maksimal 2 MB.
                </p>

                @error('bukti_pembayaran')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- KONDISI SESUDAH --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Kondisi Sesudah Pemeliharaan
                </label>

                <select name="kondisi_sesudah_id"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">

                    <option value="">-- Pilih Kondisi --</option>

                    @foreach($kondisis as $kondisi)
                        <option value="{{ $kondisi->id }}"
                            {{ old('kondisi_sesudah_id', $pemeliharaan->kondisi_sesudah_id) == $kondisi->id ? 'selected' : '' }}>
                            {{ $kondisi->nama_kondisi }}
                        </option>
                    @endforeach

                </select>

                @error('kondisi_sesudah_id')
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
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                          placeholder="Masukkan keterangan tambahan...">{{ old('keterangan', $pemeliharaan->keterangan) }}</textarea>

                @error('keterangan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.pemeliharaans.index') }}"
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
