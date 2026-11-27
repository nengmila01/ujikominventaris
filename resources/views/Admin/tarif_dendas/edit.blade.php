@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#f4f7fc] p-4 sm:p-6 lg:p-8">

    {{-- HEADER --}}
    <div class="mb-7">

        <a href="{{ route('admin.tarif-dendas.index') }}"
           class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-[#243b64] transition hover:text-blue-600">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Daftar Tarif
        </a>

        <div class="flex items-center gap-4">

            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#243b64] text-white shadow-lg shadow-blue-900/15">
                <i class="fa-solid fa-pen-to-square text-xl"></i>
            </div>

            <div>
                <p class="mb-1 text-xs font-bold uppercase tracking-[2px] text-blue-600">
                    Pengaturan Sistem
                </p>

                <h1 class="text-2xl font-bold tracking-tight text-[#243b64]">
                    Edit Tarif Denda
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Perbarui persentase denda berdasarkan kategori dan kondisi barang.
                </p>
            </div>

        </div>
    </div>


    {{-- FORM --}}
    <div class="mx-auto max-w-3xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- JUDUL FORM --}}
        <div class="flex items-center justify-between border-b border-[#304c7d] bg-[#243b64] px-6 py-5 text-white">

            <div>
                <h2 class="text-lg font-bold">
                    Formulir Edit Tarif Denda
                </h2>

                <p class="mt-1 text-xs text-blue-100">
                    Perbarui informasi tarif denda barang.
                </p>
            </div>

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10">
                <i class="fa-solid fa-clipboard-list text-xl"></i>
            </div>

        </div>


        <div class="p-5 sm:p-7">

            {{-- ERROR --}}
            @if($errors->any())

                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                    <div class="mb-2 flex items-center gap-2 font-semibold">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        Periksa kembali data berikut:
                    </div>

                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach

                </div>

            @endif


            <form action="{{ route('admin.tarif-dendas.update', $tarifDenda->id) }}"
                  method="POST">

                @csrf
                @method('PUT')


                {{-- KATEGORI --}}
                <div class="mb-6">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Kategori Barang
                    </label>

                    <div class="relative">

                        <select name="kategori_id"
                                required
                                class="w-full appearance-none rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm text-slate-700 outline-none transition focus:border-[#243b64] focus:ring-2 focus:ring-blue-100">

                            <option value="">Pilih kategori barang</option>

                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ old('kategori_id', $tarifDenda->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach

                        </select>

                        <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>

                    </div>

                    <p class="mt-2 text-xs text-slate-400">
                        Pilih kategori barang yang akan diperbarui tarif dendanya.
                    </p>

                    @error('kategori_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                </div>


                {{-- KONDISI --}}
                <div class="mb-6">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Kondisi Barang
                    </label>

                    <div class="relative">

                        <select name="kondisi_id"
                                required
                                class="w-full appearance-none rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm text-slate-700 outline-none transition focus:border-[#243b64] focus:ring-2 focus:ring-blue-100">

                            <option value="">Pilih kondisi barang</option>

                            @foreach($kondisis as $kondisi)
                                <option value="{{ $kondisi->id }}"
                                    {{ old('kondisi_id', $tarifDenda->kondisi_id) == $kondisi->id ? 'selected' : '' }}>
                                    {{ $kondisi->nama_kondisi }}
                                </option>
                            @endforeach

                        </select>

                        <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>

                    </div>

                    <p class="mt-2 text-xs text-slate-400">
                        Tentukan kondisi barang saat dikembalikan.
                    </p>

                    @error('kondisi_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                </div>


                {{-- PERSENTASE DENDA --}}
                <div class="mb-7">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Persentase Denda (%)
                    </label>

                    <div class="relative">

                        <input type="number"
                               name="persentase_denda"
                               value="{{ old('persentase_denda', $tarifDenda->persentase_denda) }}"
                               min="0"
                               max="100"
                               step="0.01"
                               placeholder="Contoh: 15"
                               required
                               class="w-full rounded-xl border border-slate-300 px-4 py-3.5 pr-12 text-sm text-slate-700 outline-none transition focus:border-[#243b64] focus:ring-2 focus:ring-blue-100">

                        <span class="absolute right-4 top-1/2 -translate-y-1/2 font-semibold text-slate-400">
                            %
                        </span>

                    </div>

                    <p class="mt-2 text-xs text-slate-400">
                        Masukkan persentase antara 0 sampai 100.
                    </p>

                    @error('persentase_denda')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                </div>


                {{-- INFORMASI --}}
                <div class="mb-7 flex gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4">

                    <i class="fa-solid fa-circle-info mt-0.5 text-[#243b64]"></i>

                    <div>
                        <p class="text-sm font-semibold text-[#243b64]">
                            Informasi Perhitungan
                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-slate-600">
                            Persentase denda digunakan sistem untuk menghitung biaya kerusakan berdasarkan harga perolehan dan jumlah barang yang dipinjam.
                        </p>
                    </div>

                </div>


                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                    <a href="{{ route('admin.tarif-dendas.index') }}"
                       class="rounded-xl border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-[#243b64] px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-900/15 transition hover:bg-[#304c7d]">
                        <i class="fa-solid fa-floppy-disk mr-2"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
