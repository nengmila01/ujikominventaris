<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KondisiBarang extends Model
{
     protected $table = 'kondisi_barang';

    protected $fillable = [
        'nama_kondisi',
        'keterangan',
    ];  
}
