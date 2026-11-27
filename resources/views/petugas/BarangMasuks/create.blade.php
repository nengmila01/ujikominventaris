@extends('layouts.app2')

@section('content')
<div class="container-fluid px-4 py-4">

    <div class="mb-4">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Barang Masuk</h2>
        <p class="text-gray-500 mt-1">Isi formulir transaksi barang masuk.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border p-6">

        <form action="{{ route('petugas.barangmasuks.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block font-medium mb-2">No Transaksi</label>
                    <input type="text" name="no_transaksi"
                        value="{{ old('no_transaksi') }}"
                        placeholder="Contoh: BM-001"
                        class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        required>
                    @error('no_transaksi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium mb-2">Barang</label>
                    <select name="barang_id" class="w-full border-gray-300 rounded-lg" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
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
                        value="{{ old('tanggal_masuk') }}"
                        class="w-full border-gray-300 rounded-lg" required>
                    @error('tanggal_masuk')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium mb-2">Jumlah</label>
                    <input type="number" name="jumlah" min="1"
                        value="{{ old('jumlah') }}"
                        class="w-full border-gray-300 rounded-lg" required>
                    @error('jumlah')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium mb-2">Harga Satuan</label>
                    <input type="number" name="harga_satuan" min="0" step="0.01"
                        value="{{ old('harga_satuan') }}"
                        class="w-full border-gray-300 rounded-lg" required>
                    @error('harga_satuan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium mb-2">Supplier</label>
                    <select name="supplier_id" class="w-full border-gray-300 rounded-lg" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium mb-2">No Nota</label>
                    <input type="text" name="no_nota"
                        value="{{ old('no_nota') }}"
                        class="w-full border-gray-300 rounded-lg">
                </div>

                <div>
                    <label class="block font-medium mb-2">Kondisi Barang</label>
                    <select name="kondisi_id" class="w-full border-gray-300 rounded-lg" required>
                        <option value="">-- Pilih Kondisi --</option>
                        @foreach($kondisis as $kondisi)
                            <option value="{{ $kondisi->id }}" {{ old('kondisi_id') == $kondisi->id ? 'selected' : '' }}>
                                {{ $kondisi->nama_kondisi }}
                            </option>
                        @endforeach
                    </select>
                    @error('kondisi_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium mb-2">Masa Akhir Garansi</label>
                    <input type="date" name="masa_akhir_garansi"
                        value="{{ old('masa_akhir_garansi') }}"
                        class="w-full border-gray-300 rounded-lg">
                </div>

                <div>
                    <label class="block font-medium mb-2">Penanggung Jawab</label>
                    <select name="penanggung_jawab_id" class="w-full border-gray-300 rounded-lg" required>
                        <option value="">-- Pilih Penanggung Jawab --</option>
                        @foreach($penanggungJawabs as $pj)
                            <option value="{{ $pj->id }}" {{ old('penanggung_jawab_id') == $pj->id ? 'selected' : '' }}>
                                {{ $pj->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                    @error('penanggung_jawab_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block font-medium mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                        class="w-full border-gray-300 rounded-lg">{{ old('keterangan') }}</textarea>
                </div>

            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('petugas.barangmasuks.index') }}"
                    class="px-5 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                    Batal
                </a>

                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Simpan Barang Masuk
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
