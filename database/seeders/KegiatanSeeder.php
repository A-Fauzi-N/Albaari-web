<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kegiatan;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $kegiatan = [
            [
                'nama_kegiatan' => 'Pembagian Sembako Ramadan',
                'deskripsi'     => 'Penyaluran paket sembako kepada warga kurang mampu menjelang Hari Raya Idul Fitri.',
                'tanggal'       => '2025-03-20',
                'gambar'        => null,
            ],
            [
                'nama_kegiatan' => 'Sunatan Massal',
                'deskripsi'     => 'Kegiatan sunatan massal gratis untuk anak-anak dari keluarga tidak mampu di wilayah binaan.',
                'tanggal'       => '2025-06-15',
                'gambar'        => null,
            ],
            [
                'nama_kegiatan' => 'Beasiswa Pendidikan Anak Yatim',
                'deskripsi'     => 'Program pemberian beasiswa bulanan bagi anak yatim usia sekolah dasar hingga menengah.',
                'tanggal'       => '2025-08-01',
                'gambar'        => null,
            ],
            [
                'nama_kegiatan' => 'Renovasi Mushola Al-Baari',
                'deskripsi'     => 'Kegiatan renovasi dan perbaikan fasilitas mushola untuk meningkatkan kenyamanan jamaah.',
                'tanggal'       => '2025-10-10',
                'gambar'        => null,
            ],
        ];

        foreach ($kegiatan as $item) {
            Kegiatan::create($item);
        }
    }
}
