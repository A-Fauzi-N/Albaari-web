<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimoni;

class TestimoniSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama'      => 'Siti Rahayu',
                'jabatan'   => 'Donatur Tetap',
                'foto'      => null,
                'isi'       => 'Albaari Foundation sangat transparan dalam pengelolaan donasi. Saya merasa yakin setiap rupiah yang saya donasikan benar-benar tersalurkan dengan tepat.',
                'rating'    => 5,
                'is_active' => true,
            ],
            [
                'nama'      => 'Bapak Hendra Kurniawan',
                'jabatan'   => 'Penerima Manfaat',
                'foto'      => null,
                'isi'       => 'Program beasiswa yang diberikan sangat membantu anak saya untuk bisa terus bersekolah. Terima kasih Albaari Foundation.',
                'rating'    => 5,
                'is_active' => true,
            ],
            [
                'nama'      => 'Dra. Fatimah Azzahra',
                'jabatan'   => 'Relawan',
                'foto'      => null,
                'isi'       => 'Bergabung menjadi relawan di sini adalah pengalaman yang luar biasa. Manajemen yang baik dan program yang nyata berdampak bagi masyarakat.',
                'rating'    => 4,
                'is_active' => true,
            ],
            [
                'nama'      => 'Ahmad Fauzi',
                'jabatan'   => 'Donatur',
                'foto'      => null,
                'isi'       => 'Laporan keuangan yang rutin dikirimkan membuat saya semakin percaya untuk terus berdonasi. Semoga makin berkembang.',
                'rating'    => 5,
                'is_active' => true,
            ],
        ];

        foreach ($data as $item) {
            Testimoni::create($item);
        }
    }
}
