<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat akun guru
        \App\Models\User::create([
            'name' => 'Pak Ade',
            'email' => 'guru@sekolah.com',
            'password' => bcrypt('admin123'),
            'role' => 'guru',
        ]);

        \App\Models\User::create([
            'name' => 'Dwi Antari',
            'email' => 'guru2@sekolah.com',
            'password' => bcrypt('admin123'),
            'role' => 'guru',
        ]);

        // Buat akun siswa
        \App\Models\User::create([
            'name' => 'Refadiva',
            'email' => 'refadiva@siswa.com',
            'password' => bcrypt('password123'),
            'role' => 'siswa',
            'kelas' => 'X-A',
            'nis' => '2024001',
        ]);

        \App\Models\User::create([
            'name' => 'Parwati',
            'email' => 'parwati@siswa.com',
            'password' => bcrypt('password123'),
            'role' => 'siswa',
            'kelas' => 'XI-B',
            'nis' => '2024002',
        ]);

        \App\Models\User::create([
            'name' => 'Galuh',
            'email' => 'galuh@siswa.com',
            'password' => bcrypt('password123'),
            'role' => 'siswa',
            'kelas' => 'XII-C',
            'nis' => '2024003',
        ]);
    }
}
