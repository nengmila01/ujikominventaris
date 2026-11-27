<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barangs';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'no_seri_produk',
        'kategori_id',
        'lokasi_id',
        'unit_id',
        'stok',
        'stok_minimum',
        'tanggal_pengadaan',
        'harga_perolehan',
        'sumber_dana',
        'kondisi_id',
        'umur_ekonomis',
        'penanggung_jawab_id',
        'keterangan',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function unit()
    {
        return $this->belongsTo(units::class, 'unit_id');
    }

    public function kondisi()
    {
        return $this->belongsTo(KondisiBarang::class, 'kondisi_id');
    }

    public function penanggungJawab()
    {
        return $this->belongsTo(PenanggungJawab::class, 'penanggung_jawab_id');
    }
}
