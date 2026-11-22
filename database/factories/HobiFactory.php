<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class HobiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama'      => fake()->words(2, true),
            'gambar'    => fake()->randomElement(['drama-china.jpg', 'piano.jpg', 'images.jpg']),
            'deskripsi' => fake()->sentence(10),
        ];
    }
}