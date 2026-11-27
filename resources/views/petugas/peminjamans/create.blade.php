@extends('layouts.app2')

@section('content')
<div class="p-6">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Tambah Peminjaman</h1>
        <p class="text-sm text-slate-500 mt-1">
            Tambahkan data peminjaman barang inventaris.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <form action="{{ route('petugas.peminjamans.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium mb-2">No Transaksi</label>
                    <input type="text" name="no_transaksi"
                        value="{{ old('no_transaksi') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5"
                        placeholder="Contoh: PJM-001">
                    @error('no_transaksi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Nama Barang</label>
                    <select name="barang_id"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}"
                                {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('barang_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam"
                        value="{{ old('tanggal_pinjam') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                    @error('tanggal_pinjam')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Tanggal Rencana Kembali</label>
                    <input type="date" name="tanggal_rencana_kembali"
                        value="{{ old('tanggal_rencana_kembali') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                    @error('tanggal_rencana_kembali')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Nama Peminjam</label>
                    <input type="text" name="peminjam"
                        value="{{ old('peminjam') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5"
                        placeholder="Masukkan nama peminjam">
                    @error('peminjam')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Jumlah</label>
                    <input type="number" name="jumlah" min="1"
                        value="{{ old('jumlah') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5"
                        placeholder="Masukkan jumlah barang">
                    @error('jumlah')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Lokasi Pinjam</label>
                    <input type="text" name="lokasi_pinjam"
                        value="{{ old('lokasi_pinjam') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5"
                        placeholder="Contoh: Ruang Multimedia">
                    @error('lokasi_pinjam')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="4"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5"
                        placeholder="Masukkan keterangan (opsional)">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg">
                    Simpan
                </button>

                <a href="{{ route('petugas.peminjamans.index') }}"
                    class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-5 py-2.5 rounded-lg">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
