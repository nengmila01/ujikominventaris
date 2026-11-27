<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalians';

    protected $fillable = [
        'peminjaman_id',
        'tanggal_kembali',
        'kondisi_id',
        'keterangan',
        'denda_keterlambatan',
        'denda_kerusakan',
        'total_denda',
    ];

    protected $casts = [
        'tanggal_kembali' => 'date',
        'denda_keterlambatan' => 'integer',
        'denda_kerusakan' => 'integer',
        'total_denda' => 'integer',
    ];

    // Relasi ke tabel peminjaman
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    // Relasi ke tabel kondisi barang
    public function kondisi()
    {
        return $this->belongsTo(KondisiBarang::class, 'kondisi_id');
    }
}
