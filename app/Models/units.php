<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class units extends Model
{
    use HasFactory;

    protected $table = 'units';
    
    protected $fillable = [
        'nama_unit',
        'keterangan',
    ];
}
