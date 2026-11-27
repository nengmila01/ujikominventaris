<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::create('tarif_dendas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_id')
                ->constrained('kategori')
                ->restrictOnDelete();

            $table->foreignId('kondisi_id')
                ->constrained('kondisi_barang')
                ->restrictOnDelete();

            $table->decimal('persentase_denda', 5, 2);

            $table->timestamps();

            $table->unique(
                ['kategori_id', 'kondisi_id'],
                'tarif_denda_kategori_kondisi_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif_dendas');
    }
};