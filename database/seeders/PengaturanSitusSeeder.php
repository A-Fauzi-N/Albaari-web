<?php

namespace Database\Seeders;

use App\Models\PengaturanSitus;
use Illuminate\Database\Seeder;

class PengaturanSitusSeeder extends Seeder
{
    public function run(): void
    {
        PengaturanSitus::updateOrCreate(
            ['id' => 1],
            [
                'nama_organisasi' => 'Albaari Foundation',
                'deskripsi'       => 'Lembaga sosial yang bergerak di bidang kemanusiaan, pendidikan, dan pemberdayaan masyarakat untuk menciptakan perubahan nyata.',
                'visi'            => 'Menjadi lembaga sosial terpercaya yang berkontribusi nyata bagi kesejahteraan masyarakat.',
                'misi'            => "1. Mengelola dan menyalurkan donasi secara transparan.\n2. Menjalankan program sosial yang berdampak nyata.\n3. Memberdayakan masyarakat melalui pendidikan dan kesehatan.",
                'email'           => 'info@albaarifoundation.org',
                'telepon'         => '+62 812 3456 7890',
                'alamat'          => 'Jl. Contoh No. 1, Jakarta, Indonesia',
                'stat_penerima'   => '100+',
                'stat_program'    => '20+',
                'stat_relawan'    => '50+',
                'stat_kegiatan'   => '10+',
            ]
        );
    }
}
