<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Barang;
use App\Models\KondisiBarang;

class Pemeliharaan extends Model
{
    protected $table = 'pemeliharaans';

    protected $fillable = [
        'barang_id',
        'kondisi_pemeliharaan',
        'nama_teknisi',
        'tanggal',
        'biaya',
        'bukti_pembayaran',
        'kondisi_sesudah_id',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'biaya' => 'decimal:2',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function kondisiSesudah(): BelongsTo
    {
        return $this->belongsTo(KondisiBarang::class, 'kondisi_sesudah_id');
    }
}
