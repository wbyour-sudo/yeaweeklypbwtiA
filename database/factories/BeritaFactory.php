<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BeritaFactory extends Factory
{
    public function definition(): array
    {
        $judul = fake()->sentence(4);

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul),
            'penulis' => fake()->name(),
            'konten' => fake()->paragraph(5),
        ];
    }
}