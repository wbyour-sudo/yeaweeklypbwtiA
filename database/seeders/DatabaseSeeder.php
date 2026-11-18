<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Berita::create([
            'judul' => 'Timnas Juara',
            'slug' => 'timnas-juara',
            'penulis' => 'Yanuar Eka',
            'konten' => 'Timnas Indonesia berhasil menjadi juara di ajang Piala AFF setelah mengalahkan Thailand dengan skor 4-2 di Stadion Nasional Singapura. Kemenangan ini menjadi kebanggaan bagi seluruh rakyat Indonesia.',
        ]);

        Berita::create([
            'judul' => 'Piala Dunia 2022',
            'slug' => 'piala-dunia-2022',
            'penulis' => 'Whybeco',
            'konten' => 'Piala Dunia 2022 diselenggarakan di Qatar pada bulan November 2022. Ini adalah turnamen sepak bola internasional bergengsi yang diikuti oleh berbagai negara.',
        ]);
    }
}