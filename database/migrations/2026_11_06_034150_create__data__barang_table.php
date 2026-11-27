<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();

            // Data barang
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->string('no_seri_produk')->nullable();

            // Relasi master data
            $table->foreignId('kategori_id')
                ->constrained('kategori')
                ->restrictOnDelete();

            $table->foreignId('lokasi_id')
                ->constrained('lokasi')
                ->restrictOnDelete();

            $table->foreignId('unit_id')
                ->constrained('units')
                ->restrictOnDelete();

            // Stok barang
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('stok_minimum')->default(0);

            // Informasi pengadaan
            $table->date('tanggal_pengadaan')->nullable();
            $table->decimal('harga_perolehan', 15, 2)->default(0);
            $table->string('sumber_dana')->nullable();

            // Kondisi dan penanggung jawab
            $table->foreignId('kondisi_id')
                ->constrained('kondisi_barang')
                ->restrictOnDelete();

            $table->unsignedInteger('umur_ekonomis')->nullable();

            $table->foreignId('penanggung_jawab_id')
                ->constrained('penanggung_jawab')
                ->restrictOnDelete();

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};