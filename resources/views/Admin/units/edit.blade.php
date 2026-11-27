@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Edit Unit</h2>
        <p class="text-sm text-slate-500 mt-1">
            Ubah informasi unit yang sudah tersimpan.
        </p>
    </div>

    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-slate-200">
        <form action="{{ route('admin.units.update', $unit->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 space-y-5">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Nama Unit
                    </label>

                    <input type="text"
                           name="nama_unit"
                           value="{{ old('nama_unit', $unit->nama_unit) }}"
                           class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('nama_unit')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Keterangan
                    </label>

                    <textarea name="keterangan"
                              rows="4"
                              class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">{{ old('keterangan', $unit->keterangan) }}</textarea>

                    @error('keterangan')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.units.index') }}"
                   class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100">
                    Kembali
                </a>

                <button type="submit"
                        class="px-4 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Update Unit
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
