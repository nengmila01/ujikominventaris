@extends('layouts.app')

@section('content')

    <div class="min-h-screen bg-[#f4f7fc] p-4 sm:p-6 lg:p-8">

        {{-- HEADER --}}
        <div class="mb-7 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div class="flex items-center gap-4">
                <div
                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#243b64] text-white shadow-lg shadow-blue-900/15">
                    <i class="fa-solid fa-percent text-xl"></i>
                </div>

                <div>
                    <p class="mb-1 text-xs font-bold uppercase tracking-[2px] text-blue-600">
                        Pengaturan Sistem
                    </p>

                    <h1 class="text-2xl font-bold tracking-tight text-[#243b64]">
                        Kelola Tarif Denda
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Atur persentase denda berdasarkan kategori dan kondisi barang.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.tarif-dendas.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#243b64] px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-900/15 transition duration-200 hover:bg-[#304c7d] hover:shadow-xl">

                <i class="fa-solid fa-plus text-xs"></i>
                Tambah Tarif Denda
            </a>

        </div>


        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div
                class="mb-5 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                <i class="fa-solid fa-circle-check text-lg"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                <div class="mb-2 flex items-center gap-2 font-semibold">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    Terjadi kesalahan
                </div>

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif


        {{-- RINGKASAN --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Tarif Denda
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-[#243b64]">
                            {{ $tarifDendas->count() }}
                        </h2>

                        <p class="mt-1 text-xs text-slate-400">
                            Data tarif yang terdaftar
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <i class="fa-solid fa-list-check text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Sistem Perhitungan
                        </p>

                        <h2 class="mt-2 text-xl font-bold text-[#243b64]">
                            Otomatis
                        </h2>

                        <p class="mt-1 text-xs text-slate-400">
                            Berdasarkan kategori dan kondisi barang
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <i class="fa-solid fa-calculator text-xl"></i>
                    </div>
                </div>
            </div>

        </div>


        {{-- TABEL TARIF DENDA --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- JUDUL TABEL --}}
            <div
                class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center">

                <div>
                    <h2 class="font-bold text-[#243b64]">
                        Daftar Tarif Denda
                    </h2>

                    <p class="mt-1 text-xs text-slate-400">
                        Informasi persentase denda setiap kondisi barang.
                    </p>
                </div>

                <span
                    class="inline-flex w-fit items-center gap-2 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                    <i class="fa-solid fa-database"></i>
                    {{ $tarifDendas->count() }} Data
                </span>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-[#243b64] text-white">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">No</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Kategori Barang</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Kondisi Barang</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Persentase Denda</th>
                            <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse($tarifDendas as $tarif)
                            <tr class="transition duration-150 hover:bg-blue-50/50">

                                {{-- NOMOR --}}
                                <td class="px-5 py-5 text-slate-500">
                                    {{ $loop->iteration }}
                                </td>


                                {{-- KATEGORI --}}
                                <td class="px-5 py-5">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                            <i class="fa-solid fa-box text-sm"></i>
                                        </div>

                                        <span class="font-semibold text-slate-700">
                                            {{ $tarif->kategori->nama ?? '-' }}
                                        </span>
                                    </div>
                                </td>


                                {{-- KONDISI --}}
                                <td class="px-5 py-5">
                                    <span class="text-slate-600">
                                        {{ $tarif->kondisi->nama_kondisi ?? '-' }}
                                    </span>
                                </td>


                                {{-- PERSENTASE --}}
                                <td class="px-5 py-5">
                                    <span
                                        class="inline-flex items-center rounded-lg border border-blue-100 bg-blue-50 px-3 py-1.5 font-bold text-[#243b64]">
                                        {{ number_format($tarif->persentase_denda, 2, ',', '.') }}%
                                    </span>
                                </td>


                                {{-- AKSI --}}
                                <td class="px-5 py-5">
                                    <div class="flex items-center justify-center gap-2">

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.tarif-dendas.edit', $tarif->id) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-100">

                                            <i class="fa-solid fa-pen-to-square"></i>
                                            Edit
                                        </a>


                                        {{-- HAPUS --}}
                                        <form id="form-hapus-{{ $tarif->id }}"
                                            action="{{ route('admin.tarif-dendas.destroy', $tarif->id) }}" method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                onclick="bukaModalHapus('form-hapus-{{ $tarif->id }}')"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">

                                                <i class="fa-solid fa-trash-can"></i>
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-5 py-16 text-center">

                                    <div
                                        class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <i class="fa-solid fa-folder-open text-2xl"></i>
                                    </div>

                                    <p class="font-semibold text-slate-600">
                                        Belum Ada Data Tarif Denda
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Silakan tambahkan tarif denda terlebih dahulu.
                                    </p>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- MODAL KONFIRMASI HAPUS --}}
    <div id="modalHapus" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 p-4">

        <div class="w-full max-w-md rounded-2xl bg-white px-7 py-6 text-center shadow-2xl">

            {{-- IKON PERINGATAN --}}
            <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-red-100">
                <i class="fa-solid fa-exclamation text-2xl text-red-600"></i>
            </div>

            {{-- JUDUL --}}
            <h3 class="text-xl font-bold text-slate-800">
                Hapus Tarif Denda?
            </h3>

            {{-- PESAN --}}
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Apakah kamu yakin ingin menghapus data tarif denda ini?
                Data yang dihapus tidak dapat dikembalikan.
            </p>

            {{-- TOMBOL --}}
            <div class="mt-6 flex justify-center gap-3">

                <button type="button" onclick="tutupModalHapus()"
                    class="rounded-lg border border-slate-300 bg-white px-6 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                    Batal
                </button>

                <button type="button" onclick="konfirmasiHapus()"
                    class="rounded-lg bg-red-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                    Ya, Hapus
                </button>

            </div>

        </div>

    </div>


    {{-- JAVASCRIPT MODAL --}}
    <script>
        let formHapusAktif = null;

        function bukaModalHapus(formId) {
            formHapusAktif = document.getElementById(formId);

            const modal = document.getElementById('modalHapus');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalHapus() {
            const modal = document.getElementById('modalHapus');

            modal.classList.add('hidden');
            modal.classList.remove('flex');

            formHapusAktif = null;
        }

        function konfirmasiHapus() {
            if (formHapusAktif) {
                formHapusAktif.submit();
            }
        }

        // Tutup modal jika area luar diklik
        document.getElementById('modalHapus').addEventListener('click', function(e) {
            if (e.target === this) {
                tutupModalHapus();
            }
        });
    </script>

@endsection
