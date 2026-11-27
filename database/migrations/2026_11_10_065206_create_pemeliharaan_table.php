<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeliharaans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('barang_id')
                ->constrained('barangs')
                ->restrictOnDelete();

            $table->string('kondisi_pemeliharaan');
            $table->string('nama_teknisi');
            $table->date('tanggal');
            $table->decimal('biaya', 15, 2)->default(0);
            $table->string('bukti_pembayaran')->nullable();

            $table->foreignId('kondisi_sesudah_id')
                ->nullable()
                ->constrained('kondisi_barang')
                ->nullOnDelete();

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeliharaans');
    }
};
