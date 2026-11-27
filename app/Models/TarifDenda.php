<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class TarifDenda extends Model
{
   protected $table = 'tarif_dendas';

    protected $fillable = [
        'kategori_id',
        'kondisi_id',
        'persentase_denda',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function kondisi(): BelongsTo
    {
        return $this->belongsTo(KondisiBarang::class, 'kondisi_id');
    }
}
