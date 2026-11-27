<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanInventaris extends Model
{
    
    protected $table = 'laporan_inventaris';

    protected $fillable = [
        'kode_laporan',
        'user_id',
        'jenis_laporan',
        'tanggal_awal',
        'tanggal_akhir',
        'format_file',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_awal' => 'date',
        'tanggal_akhir' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
