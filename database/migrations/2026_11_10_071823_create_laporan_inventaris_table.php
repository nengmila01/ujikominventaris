<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_inventaris', function (Blueprint $table) {
            $table->id();

            $table->string('kode_laporan')->unique();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('jenis_laporan');
            $table->date('tanggal_awal');
            $table->date('tanggal_akhir');
            $table->string('format_file');
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_inventaris');
    }
};
