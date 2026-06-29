<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DonasiKeluar;

class DonasiKeluarSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kegiatan_id' => 1,
                'nama_barang' => 'Paket Sembako',
                'jumlah'      => 50000,
                'keterangan'  => 'Pembelian beras dan kebutuhan pokok',
            ],
            [
                'kegiatan_id' => 1,
                'nama_barang' => 'Transportasi',
                'jumlah'      => 75000,
                'keterangan'  => 'Biaya distribusi ke wilayah binaan',
            ],
            [
                'kegiatan_id' => 2,
                'nama_barang' => 'Perlengkapan Medis',
                'jumlah'      => 150000,
                'keterangan'  => 'Pembelian alat dan obat-obatan',
            ],
            [
                'kegiatan_id' => 3,
                'nama_barang' => 'Dana Beasiswa',
                'jumlah'      => 200000,
                'keterangan'  => 'Beasiswa bulanan 10 anak yatim',
            ],
            [
                'kegiatan_id' => 4,
                'nama_barang' => 'Material Bangunan',
                'jumlah'      => 500000,
                'keterangan'  => 'Cat, semen, dan keramik mushola',
            ],
        ];

        foreach ($data as $item) {
            DonasiKeluar::create($item);
        }
    }
}
