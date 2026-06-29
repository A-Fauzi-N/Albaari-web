<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DonasiMasuk extends Model
{
    use SoftDeletes;

    protected $table = 'donasi_masuk';

    protected $fillable = [
        'user_id',
        'nama_donatur',
        'email',
        'no_hp',
        'jenis_donasi_id',
        'kegiatan_id',
        'nominal',
        'nama_barang',
        'jumlah',
        'bukti_transfer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jenisDonasi()
    {
        return $this->belongsTo(JenisDonasi::class);
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function donasiKeluar()
    {
        return $this->hasMany(DonasiKeluar::class);
    }
}
