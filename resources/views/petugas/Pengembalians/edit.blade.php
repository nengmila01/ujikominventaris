@extends('layouts.app2')

@section('content')
    <div class="min-h-screen bg-slate-50 p-4 sm:p-6">

        {{-- HEADER --}}
        <div class="mb-6">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#243b64] text-white shadow-lg shadow-slate-300">
                    <i class="fa-solid fa-pen-to-square text-xl"></i>
                </div>

                <div>
                    <h1 class="text-2xl font-bold text-slate-800">
                        Edit Pengembalian
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Perbarui data dan informasi pengembalian barang.
                    </p>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-5xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- JUDUL FORM --}}
            <div class="flex items-center justify-between border-b border-[#243b64] bg-[#243b64] px-6 py-5 text-white">

                <div>
                    <h2 class="text-lg font-bold tracking-wide">
                        Formulir Edit Pengembalian
                    </h2>

                    <p class="mt-1 text-sm text-blue-100">
                        Perubahan data transaksi pengembalian
                    </p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10">
                    <i class="fa-solid fa-clipboard-check text-xl text-blue-100"></i>
                </div>

            </div>
            <form action="{{ route('petugas.pengembalians.update', $pengembalian->id) }}" method="POST"
                class="space-y-6 p-5 sm:p-7">

                @csrf
                @method('PUT')

                {{-- INFORMASI PEMINJAMAN --}}
                <div>
                    <div class="mb-4 flex items-center gap-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                            <i class="fa-solid fa-box"></i>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Informasi Peminjaman
                            </h3>
                            <p class="text-xs text-slate-500">
                                Informasi transaksi yang dikembalikan
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:grid-cols-2">

                        <div>
                            <p class="text-xs font-medium text-slate-500">Nomor Transaksi</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $pengembalian->peminjaman->no_transaksi }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">Nama Barang</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $pengembalian->peminjaman->barang->nama_barang ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">Nama Peminjam</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $pengembalian->peminjaman->peminjam }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">Jumlah Barang</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $pengembalian->peminjaman->jumlah }} Unit
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">Kategori Barang</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $pengembalian->peminjaman->barang->kategori->nama ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">Rencana Tanggal Kembali</p>
                            <p class="mt-1 font-semibold text-blue-700">
                                {{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_rencana_kembali)->format('d-m-Y') }}
                            </p>
                        </div>

                    </div>
                </div>

                <div class="border-t border-slate-100"></div>

                {{-- DATA PENGEMBALIAN --}}
                <div>
                    <div class="mb-4 flex items-center gap-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Data Pengembalian
                            </h3>
                            <p class="text-xs text-slate-500">
                                Sesuaikan tanggal dan kondisi barang
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        {{-- TANGGAL --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Tanggal Kembali
                            </label>

                            <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                                value="{{ old('tanggal_kembali', $pengembalian->tanggal_kembali->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                required>

                            @error('tanggal_kembali')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- KONDISI --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Kondisi Barang
                            </label>

                            <select name="kondisi_id" id="kondisi_id"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                required>

                                <option value="">Pilih kondisi barang</option>

                                @foreach ($kondisis as $kondisi)
                                    <option value="{{ $kondisi->id }}"
                                        data-nama="{{ strtolower(trim($kondisi->nama_kondisi)) }}"
                                        {{ old('kondisi_id', $pengembalian->kondisi_id) == $kondisi->id ? 'selected' : '' }}>
                                        {{ $kondisi->nama_kondisi }}
                                    </option>
                                @endforeach

                            </select>

                            @error('kondisi_id')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- RINCIAN DENDA --}}
                <div class="overflow-hidden rounded-2xl border border-blue-100">

                    <div class="flex items-center gap-3 bg-blue-50 px-5 py-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Rincian Denda Otomatis
                            </h3>
                            <p class="text-xs text-slate-500">
                                Perhitungan berdasarkan tanggal dan kondisi barang
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4 p-5">

                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Hari Keterlambatan</span>
                            <span id="hari_terlambat" class="font-bold text-slate-800">0 hari</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Denda Keterlambatan</span>
                            <span id="denda_keterlambatan" class="font-semibold text-red-600">Rp0</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Denda Kerusakan</span>
                            <span id="denda_kerusakan" class="font-semibold text-red-600">Rp0</span>
                        </div>

                        <div id="pesan_tarif" class="hidden rounded-lg bg-amber-50 p-3 text-xs text-amber-700">
                            Tarif denda untuk kondisi ini belum diatur.
                        </div>

                        <div class="border-t border-slate-200 pt-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="font-bold text-slate-800">Total Denda</p>
                                    <p class="text-xs text-slate-500">Jumlah seluruh denda</p>
                                </div>

                                <span id="total_denda" class="text-2xl font-bold text-blue-700">
                                    Rp0
                                </span>
                            </div>
                        </div>

                        <p class="text-xs text-slate-400">
                            *Denda keterlambatan Rp20.000 per hari. Denda kerusakan mengikuti tarif berdasarkan kategori
                            barang.
                        </p>

                    </div>
                </div>

                {{-- KETERANGAN --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Keterangan
                        <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>

                    <textarea name="keterangan" rows="3"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        placeholder="Tambahkan keterangan jika diperlukan">{{ old('keterangan', $pengembalian->keterangan) }}</textarea>

                    @error('keterangan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                    <a href="{{ route('petugas.pengembalians.index') }}"
                        class="rounded-xl border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-100 transition hover:bg-blue-700">
                        <i class="fa-solid fa-floppy-disk mr-2"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </div>
    </div>

    {{-- JAVASCRIPT PERHITUNGAN DENDA --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tanggalRencana = @json(\Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_rencana_kembali)->format('Y-m-d'));

            const kategoriId = @json($pengembalian->peminjaman->barang->kategori_id);
            const hargaBarang = Number(@json($pengembalian->peminjaman->barang->harga_perolehan ?? 0));
            const jumlahBarang = Number(@json($pengembalian->peminjaman->jumlah));

            const tarifDenda = @json(
                $tarifs->mapWithKeys(function ($tarif) {
                    return [
                        $tarif->kategori_id . '-' . $tarif->kondisi_id => (float) $tarif->persentase_denda,
                    ];
                }));

            const tanggalKembali = document.getElementById('tanggal_kembali');
            const kondisiSelect = document.getElementById('kondisi_id');

            const hariElement = document.getElementById('hari_terlambat');
            const telatElement = document.getElementById('denda_keterlambatan');
            const rusakElement = document.getElementById('denda_kerusakan');
            const totalElement = document.getElementById('total_denda');
            const pesanTarif = document.getElementById('pesan_tarif');

            function rupiah(angka) {
                return 'Rp' + new Intl.NumberFormat('id-ID').format(angka);
            }

            function hitungDenda() {

                if (!tanggalKembali.value) return;

                const rencana = new Date(tanggalRencana + 'T00:00:00Z');
                const aktual = new Date(tanggalKembali.value + 'T00:00:00Z');

                const selisih = Math.floor(
                    (aktual.getTime() - rencana.getTime()) / 86400000
                );

                const hariTerlambat = Math.max(0, selisih);
                const dendaTelat = hariTerlambat * 20000;

                const option = kondisiSelect.options[kondisiSelect.selectedIndex];
                const namaKondisi = option ? option.dataset.nama : '';

                let dendaRusak = 0;
                let tarifTidakAda = false;

                if (namaKondisi && namaKondisi !== 'baik') {

                    const tarifKey = kategoriId + '-' + kondisiSelect.value;
                    const persentase = tarifDenda[tarifKey];

                    if (persentase === undefined) {
                        tarifTidakAda = true;
                    } else {
                        dendaRusak = hargaBarang * (persentase / 100) * jumlahBarang;
                    }
                }

                hariElement.textContent = hariTerlambat + ' hari';
                telatElement.textContent = rupiah(dendaTelat);
                rusakElement.textContent = tarifTidakAda ? 'Tarif belum tersedia' : rupiah(dendaRusak);

                totalElement.textContent = rupiah(dendaTelat + dendaRusak);

                pesanTarif.classList.toggle('hidden', !tarifTidakAda);
            }

            tanggalKembali.addEventListener('change', hitungDenda);
            kondisiSelect.addEventListener('change', hitungDenda);

            hitungDenda();

        });
    </script>
@endsection
