<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
      Berita::create([
    'judul' => 'Jurnalis Inggris Siarkan Sejumlah Klub Tertarik dengan Mitchell Baker, Striker Timnas Indonesia Bisa ke Eropa saat Bursa Transfer',
    'slug' => 'jurnalis-inggris-siarkan-klub-tertarik-mitchell-baker',
    'penulis' => 'Yanuar Eka',
    'konten' => <<<'TEKS'
BOLASPORT.COM - Striker timnas Indonesia, Mitchell Baker, dikabarkan mendapat ketertarikan dari klub-klub Inggris dan Eropa.

Dilansir dari cuitan jurnalis Inggris, Pete O'Rourke, Mitchell Baker kabarnya mendapat ketertarikan dari sejumlah klub di kawasan Britania Raya serta Eropa.

Di sisi lain, striker timnas Indonesia itu bakal merampungkan studinya pada Desember 2026 ini di Georgetown University.

Sehingga, Mitchell Baker bisa pindah ke Eropa saat bursa transfer paruh musim dibuka pada Januari 2027.

Pete O'Rourke adalah jurnalis dari media Inggris, Football Insider.

"Sejumlah klub di seluruh Inggris dan Eropa tengah mengincar bintang tim nasional Indonesia, Mitchell Baker," tulis Pete.

Sementara itu, bak gayung bersambut, Mitchell Baker memang punya impian mencari klub baru pada Januari 2027.
TEKS,
]);

        Berita::create([
            'judul' => 'Judul Berita Kedua Kamu',
            'slug' => 'judul-berita-kedua-kamu',
            'penulis' => 'Yanuar Eka',
            'konten' => 'Tulis isi berita kedua kamu di sini.',
        ]);

        $this->call(MahasiswaSeeder::class);
    }
}