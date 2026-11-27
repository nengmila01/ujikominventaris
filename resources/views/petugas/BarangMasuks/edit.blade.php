@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">

    <div class="mb-4">
        <h2 class="text-2xl font-bold text-gray-800">Edit Barang Masuk</h2>
        <p class="text-gray-500 mt-1">Perbarui data transaksi barang masuk.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border p-6">

        <form action="{{ route('petugas.barangmasuks.update', $barangMasuk->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block font-medium mb-2">No Transaksi</label>
                    <input type="text" name="no_transaksi"
                        value="{{ old('no_transaksi', $barangMasuk->no_transaksi) }}"
                        class="w-full border-gray-300 rounded-lg" required>
                    @error('no_transaksi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium mb-2">Barang</label>
                    <select name="barang_id" class="w-full border-gray-300 rounded-lg" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}"
                                {{ old('barang_id', $barangMasuk->barang_id) == $barang->id ? 'selected' : '' }}>
                                {{ $barang->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                    @error('barang_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium mb-2">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk"
                        value="{{ old('tanggal_masuk', $barangMasuk->tanggal_masuk) }}"
                        class="w-full border-gray-300 rounded-lg" required>
                </div>

                <div>
                    <label class="block font-medium mb-2">Jumlah</label>
                    <input type="number" name="jumlah" min="1"
                        value="{{ old('jumlah', $barangMasuk->jumlah) }}"
                        class="w-full border-gray-300 rounded-lg" required>
                </div>

                <div>
                    <label class="block font-medium mb-2">Harga Satuan</label>
                    <input type="number" name="harga_satuan" min="0" step="0.01"
                        value="{{ old('harga_satuan', $barangMasuk->harga_satuan) }}"
                        class="w-full border-gray-300 rounded-lg" required>
                </div>

                <div>
                    <label class="block font-medium mb-2">Supplier</label>
                    <select name="supplier_id" class="w-full border-gray-300 rounded-lg" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                {{ old('supplier_id', $barangMasuk->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-2">No Nota</label>
                    <input type="text" name="no_nota"
                        value="{{ old('no_nota', $barangMasuk->no_nota) }}"
                        class="w-full border-gray-300 rounded-lg">
                </div>

                <div>
                    <label class="block font-medium mb-2">Kondisi Barang</label>
                    <select name="kondisi_id" class="w-full border-gray-300 rounded-lg" required>
                        <option value="">-- Pilih Kondisi --</option>
                        @foreach($kondisis as $kondisi)
                            <option value="{{ $kondisi->id }}"
                                {{ old('kondisi_id', $barangMasuk->kondisi_id) == $kondisi->id ? 'selected' : '' }}>
                                {{ $kondisi->nama_kondisi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-2">Masa Akhir Garansi</label>
                    <input type="date" name="masa_akhir_garansi"
                        value="{{ old('masa_akhir_garansi', $barangMasuk->masa_akhir_garansi) }}"
                        class="w-full border-gray-300 rounded-lg">
                </div>

                <div>
                    <label class="block font-medium mb-2">Penanggung Jawab</label>
                    <select name="penanggung_jawab_id" class="w-full border-gray-300 rounded-lg" required>
                        <option value="">-- Pilih Penanggung Jawab --</option>
                        @foreach($penanggungJawabs as $pj)
                            <option value="{{ $pj->id }}"
                                {{ old('penanggung_jawab_id', $barangMasuk->penanggung_jawab_id) == $pj->id ? 'selected' : '' }}>
                                {{ $pj->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-medium mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                        class="w-full border-gray-300 rounded-lg">{{ old('keterangan', $barangMasuk->keterangan) }}</textarea>
                </div>

            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('petugas.barangmasuks.index') }}"
                    class="px-5 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                    Batal
                </a>

                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
