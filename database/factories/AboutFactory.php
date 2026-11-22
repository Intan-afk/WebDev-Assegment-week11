<?php

namespace Database\Factories;

use App\Models\About;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<About>
 */
class AboutFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'name'        => 'Adhara',
        'role'        => 'Mahasiswa',
        'description' => 'Saya sedang belajar membuat website dengan Laravel dan Tailwind CSS.',
        'image'       => 'foto.png',
    ];
}
}
