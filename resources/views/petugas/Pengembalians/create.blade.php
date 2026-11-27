@extends('layouts.app2')

@section('content')
    <div class="min-h-screen bg-slate-50 p-4 sm:p-6">

        {{-- HEADER --}}
        <div class="mx-auto mb-6 max-w-5xl">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                    <i class="fa-solid fa-rotate-left text-lg"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-800">
                        Tambah Pengembalian
                    </h1>
                    <p class="text-sm text-slate-500">
                        Lengkapi informasi pengembalian barang.
                    </p>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-5xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- JUDUL FORM --}}
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="font-semibold text-slate-800">
                    Formulir Pengembalian
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Masukkan data sesuai kondisi barang saat dikembalikan.
                </p>
            </div>

            <form action="{{ route('petugas.pengembalians.store') }}" method="POST" class="space-y-6 p-5 sm:p-6">
                @csrf

                {{-- DATA PEMINJAMAN --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Pilih Data Peminjaman
                    </label>

                    <select name="peminjaman_id" id="peminjaman_id"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        required>

                        <option value="">Pilih transaksi peminjaman</option>

                        @foreach ($peminjamans as $item)
                            <option value="{{ $item->id }}"
                                data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('Y-m-d') }}"
                                data-kategori="{{ $item->barang->kategori_id ?? '' }}"
                                data-harga="{{ $item->barang->harga_perolehan ?? 0 }}" data-jumlah="{{ $item->jumlah }}"
                                {{ old('peminjaman_id') == $item->id ? 'selected' : '' }}>

                                {{ $item->no_transaksi }} -
                                {{ $item->barang->nama_barang ?? '-' }}
                                ({{ $item->peminjam }}, {{ $item->jumlah }} barang)
                            </option>
                        @endforeach
                    </select>

                    @error('peminjaman_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                    @if ($peminjamans->isEmpty())
                        <p class="mt-2 text-xs text-amber-600">
                            Belum ada peminjaman aktif yang bisa dikembalikan.
                        </p>
                    @endif
                </div>

                {{-- INFORMASI TANGGAL --}}
                <div class="rounded-xl bg-blue-50 p-4">
                    <div class="mb-2 flex items-center gap-2 text-sm font-semibold text-blue-700">
                        <i class="fa-regular fa-calendar"></i>
                        Informasi Pengembalian
                    </div>

                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                        <span class="text-sm text-slate-600">
                            Tanggal Rencana Kembali
                        </span>

                        <span id="tanggal_rencana" class="text-sm font-semibold text-slate-800">
                            Belum dipilih
                        </span>
                    </div>
                </div>

                {{-- TANGGAL DAN KONDISI --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Tanggal Kembali
                        </label>

                        <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                            value="{{ old('tanggal_kembali', date('Y-m-d')) }}"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required>

                        @error('tanggal_kembali')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Kondisi Barang
                        </label>

                        <select name="kondisi_id" id="kondisi_id"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required>

                            <option value="">Pilih kondisi barang</option>

                            @foreach ($kondisis as $kondisi)
                                <option value="{{ $kondisi->id }}"
                                    data-nama="{{ strtolower(trim($kondisi->nama_kondisi)) }}"
                                    {{ old('kondisi_id') == $kondisi->id ? 'selected' : '' }}>
                                    {{ $kondisi->nama_kondisi }}
                                </option>
                            @endforeach
                        </select>

                        @error('kondisi_id')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- RINCIAN DENDA --}}
                <div class="overflow-hidden rounded-xl border border-slate-200">

                    <div class="flex items-center gap-2 border-b border-slate-200 bg-slate-50 px-5 py-4">
                        <i class="fa-solid fa-receipt text-blue-600"></i>
                        <h3 class="font-semibold text-slate-800">
                            Rincian Denda Otomatis
                        </h3>
                    </div>

                    <div class="space-y-4 p-5">

                        <div class="flex justify-between gap-3 text-sm">
                            <span class="text-slate-500">Hari Keterlambatan</span>
                            <span id="hari_terlambat" class="font-semibold text-slate-800">
                                0 hari
                            </span>
                        </div>

                        <div class="flex justify-between gap-3 text-sm">
                            <span class="text-slate-500">Denda Keterlambatan</span>
                            <span id="denda_keterlambatan" class="font-semibold text-slate-800">
                                Rp0
                            </span>
                        </div>

                        <div class="flex justify-between gap-3 text-sm">
                            <span class="text-slate-500">Denda Kerusakan</span>
                            <span id="denda_kerusakan" class="font-semibold text-slate-800">
                                Rp0
                            </span>
                        </div>

                        <p id="status_tarif" class="text-xs text-slate-500">
                            Pilih peminjaman dan kondisi barang untuk melihat denda.
                        </p>

                        <div class="flex items-center justify-between gap-3 border-t border-slate-200 pt-4">
                            <span class="font-bold text-slate-800">
                                Total Denda
                            </span>
                            <span id="total_denda" class="text-xl font-bold text-blue-700">
                                Rp0
                            </span>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-5 py-3">
                        <p class="text-xs text-slate-500">
                            Denda keterlambatan Rp20.000 per hari.
                            Denda kerusakan dihitung berdasarkan harga barang,
                            jumlah, kategori, dan tarif kondisi barang.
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
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        placeholder="Tambahkan keterangan jika diperlukan">{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 pt-5 sm:flex-row">

                    <a href="{{ route('petugas.pengembalians.index') }}"
                        class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                        <i class="fa-solid fa-floppy-disk mr-1"></i>
                        Simpan Pengembalian
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- JAVASCRIPT PERHITUNGAN DENDA --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const peminjamanSelect = document.getElementById('peminjaman_id');
            const tanggalKembali = document.getElementById('tanggal_kembali');
            const kondisiSelect = document.getElementById('kondisi_id');

            const tanggalRencanaElement = document.getElementById('tanggal_rencana');
            const hariElement = document.getElementById('hari_terlambat');
            const keterlambatanElement = document.getElementById('denda_keterlambatan');
            const kerusakanElement = document.getElementById('denda_kerusakan');
            const totalElement = document.getElementById('total_denda');
            const statusTarif = document.getElementById('status_tarif');

            // Tarif dari database berdasarkan kategori dan kondisi
            const tarifDenda = @json(
                $tarifs->mapWithKeys(function ($tarif) {
                    return [
                        $tarif->kategori_id . '-' . $tarif->kondisi_id => (float) $tarif->persentase_denda,
                    ];
                }));

            function rupiah(angka) {
                return 'Rp' + new Intl.NumberFormat('id-ID').format(angka);
            }

            function hitungDenda() {

                const optionPeminjaman =
                    peminjamanSelect.options[peminjamanSelect.selectedIndex];

                const tanggalRencana = optionPeminjaman?.dataset.tanggal || '';
                const kategoriId = optionPeminjaman?.dataset.kategori || '';
                const harga = Number(optionPeminjaman?.dataset.harga || 0);
                const jumlah = Number(optionPeminjaman?.dataset.jumlah || 0);

                if (tanggalRencana) {
                    const [tahun, bulan, hari] = tanggalRencana.split('-');
                    tanggalRencanaElement.textContent = `${hari}-${bulan}-${tahun}`;
                } else {
                    tanggalRencanaElement.textContent = 'Belum dipilih';
                }

                // Menghitung keterlambatan
                let hariTerlambat = 0;

                if (tanggalRencana && tanggalKembali.value) {
                    const rencana = new Date(tanggalRencana + 'T00:00:00');
                    const aktual = new Date(tanggalKembali.value + 'T00:00:00');

                    const selisih = Math.floor(
                        (aktual.getTime() - rencana.getTime()) / 86400000
                    );

                    hariTerlambat = Math.max(0, selisih);
                }

                const dendaTelat = hariTerlambat * 20000;

                // Menghitung denda kerusakan
                const optionKondisi =
                    kondisiSelect.options[kondisiSelect.selectedIndex];

                const namaKondisi = optionKondisi?.dataset.nama || '';
                const kondisiId = kondisiSelect.value;

                let dendaRusak = 0;

                if (namaKondisi === 'baik') {
                    statusTarif.textContent = 'Kondisi baik tidak dikenakan denda kerusakan.';
                } else if (kategoriId && kondisiId && namaKondisi) {

                    const kunciTarif = kategoriId + '-' + kondisiId;

                    if (Object.prototype.hasOwnProperty.call(tarifDenda, kunciTarif)) {
                        const persentase = Number(tarifDenda[kunciTarif]);

                        dendaRusak = Math.round(
                            harga * (persentase / 100) * jumlah
                        );

                        statusTarif.textContent =
                            'Tarif kerusakan: ' + persentase + '% dari harga perolehan barang.';
                    } else {
                        statusTarif.textContent =
                            'Tarif untuk kategori dan kondisi ini belum diatur.';
                    }

                } else {
                    statusTarif.textContent =
                        'Pilih peminjaman dan kondisi barang untuk melihat denda.';
                }

                const total = dendaTelat + dendaRusak;

                hariElement.textContent = hariTerlambat + ' hari';
                keterlambatanElement.textContent = rupiah(dendaTelat);
                kerusakanElement.textContent = rupiah(dendaRusak);
                totalElement.textContent = rupiah(total);
            }

            peminjamanSelect.addEventListener('change', hitungDenda);
            tanggalKembali.addEventListener('change', hitungDenda);
            kondisiSelect.addEventListener('change', hitungDenda);

            hitungDenda();
        });
    </script>
@endsection
