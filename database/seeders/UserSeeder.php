<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Utama
        User::create([
            'name' => 'Admin Albaari',
            'email' => 'admin@albaari.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Admin Tambahan
        User::create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 🔥 DONATUR
        User::create([
            'name' => 'Donatur 1',
            'email' => 'user@mail.com',
            'password' => Hash::make('password'),
            'role' => 'donatur',
        ]);
    }
}
