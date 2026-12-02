<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nama' => 'Joni', 'nim' => '13242520067', 'prodi' => 'Teknologi Informasi',
            'email' => 'joni.yes@example.com', 'no_hp' => '81234567890', 'foto' => 'joni.jpg',
        ]);
        Mahasiswa::create([
            'nama' => 'Burhan', 'nim' => '1234567890', 'prodi' => 'Teknik Informatika',
            'email' => 'burhan@example.com', 'no_hp' => '81234567891', 'foto' => 'images/burhan.jpg',
        ]);
        Mahasiswa::create([
            'nama' => 'Isan', 'nim' => '1234555899', 'prodi' => 'Teknik Informatika',
            'email' => 'isan@example.com', 'no_hp' => '81234567892', 'foto' => 'images/isan.jpg',
        ]);
    }
}