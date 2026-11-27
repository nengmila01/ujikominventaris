@extends('layouts.app2')

@section('title', 'Tambah Barang')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Barang</h2>
            <p class="text-gray-500">Tambahkan data inventaris barang baru.</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('petugas.barangs.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block mb-2 font-medium">Kategori</label>
                        <select name="kategori_id" class="w-full border rounded-lg p-2" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Lokasi</label>
                        <select name="lokasi_id" class="w-full border rounded-lg p-2" required>
                            <option value="">Pilih Lokasi</option>
                            @foreach ($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}" {{ old('lokasi_id') == $lokasi->id ? 'selected' : '' }}>
                                    {{ $lokasi->ruangan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Unit</label>
                        <select name="unit_id" class="w-full border rounded-lg p-2" required>
                            <option value="">Pilih Unit</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Kondisi Barang</label>
                        <select name="kondisi_id" class="w-full border rounded-lg p-2" required>
                            <option value="">Pilih Kondisi</option>
                            @foreach ($kondisis as $kondisi)
                                <option value="{{ $kondisi->id }}"
                                    {{ old('kondisi_id') == $kondisi->id ? 'selected' : '' }}>
                                    {{ $kondisi->nama_kondisi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Penanggung Jawab</label>
                        <select name="penanggung_jawab_id" class="w-full border rounded-lg p-2" required>
                            <option value="">Pilih Penanggung Jawab</option>
                            @foreach ($penanggungJawabs as $pj)
                                <option value="{{ $pj->id }}"
                                    {{ old('penanggung_jawab_id') == $pj->id ? 'selected' : '' }}>
                                    {{ $pj->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div>
                        <label class="block mb-2 font-medium">Kode Barang</label>
                        <input type="text" name="kode_barang" value="{{ old('kode_barang') }}"
                            class="w-full border rounded-lg p-2" required>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Nama Barang</label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
                            class="w-full border rounded-lg p-2" required>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Nomor Seri Produk</label>
                        <input type="text" name="no_seri_produk" value="{{ old('no_seri_produk') }}"
                            class="w-full border rounded-lg p-2">
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Stok</label>
                        <input type="number" name="stok" min="0" value="{{ old('stok', 0) }}"
                            class="w-full border rounded-lg p-2" required>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Stok Minimum</label>
                        <input type="number" name="stok_minimum" min="0" value="{{ old('stok_minimum', 0) }}"
                            class="w-full border rounded-lg p-2" required>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Tanggal Pengadaan</label>
                        <input type="date" name="tanggal_pengadaan" value="{{ old('tanggal_pengadaan') }}"
                            class="w-full border rounded-lg p-2">
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Harga Perolehan</label>
                        <input type="number" name="harga_perolehan" min="0" value="{{ old('harga_perolehan', 0) }}"
                            class="w-full border rounded-lg p-2" required>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Sumber Dana</label>
                        <input type="text" name="sumber_dana" value="{{ old('sumber_dana') }}"
                            class="w-full border rounded-lg p-2">
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Umur Ekonomis (Tahun)</label>
                        <input type="number" name="umur_ekonomis" min="0" value="{{ old('umur_ekonomis') }}"
                            class="w-full border rounded-lg p-2">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block mb-2 font-medium">Keterangan</label>
                        <textarea name="keterangan" rows="3" class="w-full border rounded-lg p-2">{{ old('keterangan') }}</textarea>
                    </div>

                </div>

                <div class="flex gap-2 mt-6">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                        Simpan
                    </button>

                    <a href="{{ route('petugas.barangs.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-lg">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
