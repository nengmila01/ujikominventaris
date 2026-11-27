<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
     protected $table = 'barang_keluars';

    protected $fillable = [
        'no_transaksi',
        'barang_id',
        'tanggal_keluar',
        'jumlah',
        'jenis_keluar',
        'penerima',
        'penanggung_jawab_id',
        'keterangan',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function penanggungJawab()
    {
        return $this->belongsTo(PenanggungJawab::class);
    }
}
