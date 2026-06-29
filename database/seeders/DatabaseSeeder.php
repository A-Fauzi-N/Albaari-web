<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,           // 1. Users (admin & donatur)
            PengaturanSitusSeeder::class, // 2. Pengaturan situs
            JenisDonasiSeeder::class,    // 3. Jenis donasi (referensi)
            KegiatanSeeder::class,       // 4. Kegiatan (referensi)
            DonasiMasukSeeder::class,    // 5. Donasi masuk (butuh jenis_donasi)
            DonasiKeluarSeeder::class,   // 6. Donasi keluar (butuh kegiatan & donasi_masuk)
            TestimoniSeeder::class,      // 7. Testimoni
            TimSeeder::class,            // 8. Tim / pengurus
        ]);
    }
}
