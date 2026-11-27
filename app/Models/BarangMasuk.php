<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuks';

    protected $fillable = [
        'no_transaksi',
        'barang_id',
        'tanggal_masuk',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'supplier_id',
        'no_nota',
        'kondisi_id',
        'masa_akhir_garansi',
        'penanggung_jawab_id',
        'keterangan',
    ];

    // Relasi ke Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    // Relasi ke Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Relasi ke Kondisi Barang
    public function kondisi()
    {
        return $this->belongsTo(KondisiBarang::class);
    }

    // Relasi ke Penanggung Jawab
    public function penanggungJawab()
    {
        return $this->belongsTo(PenanggungJawab::class);
    }
}