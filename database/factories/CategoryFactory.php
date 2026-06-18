<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_kategori' => fake()->unique()->randomElement(['Running', 'Sneakers', 'Basket', 'Casual', 'Futsal', 'Outdoor']),
            'deskripsi' => fake()->sentence(12),
        ];
    }
}
