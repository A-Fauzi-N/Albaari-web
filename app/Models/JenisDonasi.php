<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisDonasi extends Model
{
    use SoftDeletes;

    protected $table = 'jenis_donasi';

    protected $fillable = ['nama_jenis', 'deskripsi'];

    public function donasiMasuks()
    {
        return $this->hasMany(\App\Models\DonasiMasuk::class, 'jenis_donasi_id');
    }
}
