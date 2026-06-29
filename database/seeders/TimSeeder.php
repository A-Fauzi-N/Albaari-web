<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tim;

class TimSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama'      => 'Ustadz Abdul Karim',
                'jabatan'   => 'Ketua Yayasan',
                'foto'      => null,
                'urutan'    => 1,
                'is_active' => true,
                'facebook'  => null,
                'instagram' => null,
                'linkedin'  => null,
                'twitter'   => null,
            ],
            [
                'nama'      => 'Ibu Nurul Hidayah',
                'jabatan'   => 'Sekretaris',
                'foto'      => null,
                'urutan'    => 2,
                'is_active' => true,
                'facebook'  => null,
                'instagram' => null,
                'linkedin'  => null,
                'twitter'   => null,
            ],
            [
                'nama'      => 'Bapak Rizky Firmansyah',
                'jabatan'   => 'Bendahara',
                'foto'      => null,
                'urutan'    => 3,
                'is_active' => true,
                'facebook'  => null,
                'instagram' => null,
                'linkedin'  => null,
                'twitter'   => null,
            ],
            [
                'nama'      => 'Sdr. Dimas Prasetyo',
                'jabatan'   => 'Koordinator Program',
                'foto'      => null,
                'urutan'    => 4,
                'is_active' => true,
                'facebook'  => null,
                'instagram' => null,
                'linkedin'  => null,
                'twitter'   => null,
            ],
        ];

        foreach ($data as $item) {
            Tim::create($item);
        }
    }
}
