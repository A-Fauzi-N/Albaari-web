<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DonasiMasuk;
use App\Models\JenisDonasi;

class DonasiMasukSeeder extends Seeder
{
    public function run(): void
    {
        $uang   = JenisDonasi::where('nama_jenis', 'Uang')->first();
        $barang = JenisDonasi::where('nama_jenis', 'Barang')->first();

        DonasiMasuk::create([
            'nama_donatur'    => 'Santika',
            'jenis_donasi_id' => $uang->id,
            'nominal'         => 100000,
            'status'          => 'pending',
        ]);

        DonasiMasuk::create([
            'nama_donatur'    => 'Budi',
            'jenis_donasi_id' => $barang->id,
            'nama_barang'     => 'Beras',
            'jumlah'          => 5,
            'status'          => 'valid',
        ]);
    }
}