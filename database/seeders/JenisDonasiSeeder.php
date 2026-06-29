<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // WAJIB INI

class JenisDonasiSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('jenis_donasi')->insert([
            ['nama_jenis' => 'Uang',    'created_at' => $now, 'updated_at' => $now],
            ['nama_jenis' => 'Barang',  'created_at' => $now, 'updated_at' => $now],
            ['nama_jenis' => 'Pakaian', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
