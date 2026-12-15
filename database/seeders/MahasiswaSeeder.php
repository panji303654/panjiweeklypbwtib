<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nama' => 'Budi Santoso',
            'nim' => '2024001',
            'prodi' => 'Teknik Informatika',
            'email' => 'budi@example.com',
            'no_hp' => '081234567890',
        ]);

        Mahasiswa::create([
            'nama' => 'Siti Aminah',
            'nim' => '2024002',
            'prodi' => 'Teknik Informatika',
            'email' => 'siti@example.com',
            'no_hp' => '081234567891',
        ]);
    }
}