<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanSitus extends Model
{
    protected $table = 'pengaturan_situs';

    protected $fillable = [
        'nama_organisasi',
        'deskripsi',
        'visi',
        'misi',
        'logo',
        'favicon',
        'email',
        'telepon',
        'alamat',
        'facebook',
        'instagram',
        'youtube',
        'twitter',
        'discord_webhook',   // ← BARU: untuk notifikasi Discord otomatis
        'stat_penerima',
        'stat_program',
        'stat_relawan',
        'stat_kegiatan',
    ];

    /**
     * Ambil pengaturan situs (singleton — selalu baris pertama).
     * Gunakan di view: PengaturanSitus::getSetting()->nama_organisasi
     */
    public static function getSetting(): self
    {
        return static::query()->orderBy('id')->first()
            ?? static::create([
                'nama_organisasi' => 'Albaari Foundation',
                'stat_penerima'   => '100+',
                'stat_program'    => '20+',
                'stat_relawan'    => '50+',
                'stat_kegiatan'   => '10+',
            ]);
    }
}
