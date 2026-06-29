<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DonasiKeluar extends Model
{
    use SoftDeletes;

    protected $table = 'donasi_keluar';

    protected $fillable = [
        'donasi_masuk_id',
        'kegiatan_id',
        'jumlah',
        'nama_barang',
        'keterangan',
    ];

    public function donasiMasuk()
    {
        return $this->belongsTo(DonasiMasuk::class);
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}