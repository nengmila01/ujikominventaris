@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
    <div class="container-fluid px-4 py-4">

        <div class="mb-4">
            <h2 class="text-2xl font-bold text-blue-900">Tambah Supplier</h2>
            <p class="text-gray-500 mt-1">Masukkan data supplier baru.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <form action="{{ route('admin.suppliers.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Kode Supplier
                        </label>

                        <input type="text" name="kode_supplier" value="{{ old('kode_supplier', $kodeSupplier) }}" readonly
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-slate-100 text-slate-600 cursor-not-allowed">

                        @error('kode_supplier')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Nama Supplier *</label>
                        <input type="text" name="nama_supplier" value="{{ old('nama_supplier') }}"
                            placeholder="Masukkan nama supplier"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        @error('nama_supplier')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Contact Person</label>
                        <input type="text" name="contact_person" value="{{ old('contact_person') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">No. Telepon</label>
                        <input type="text" name="no_telepon" value="{{ old('no_telepon') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">NPWP</label>
                        <input type="text" name="npwp" value="{{ old('npwp') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Status Pajak *</label>
                        <select name="status_pajak" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            <option value="Non-PKP" {{ old('status_pajak', 'Non-PKP') == 'Non-PKP' ? 'selected' : '' }}>
                                Non-PKP</option>
                            <option value="PKP" {{ old('status_pajak') == 'PKP' ? 'selected' : '' }}>PKP</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Status *</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2">Alamat</label>
                        <textarea name="alamat" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ old('alamat') }}</textarea>
                    </div>

                </div>

                <div class="flex gap-3 mt-6">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                        Simpan
                    </button>

                    <a href="{{ route('admin.suppliers.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-lg">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
@endsection
