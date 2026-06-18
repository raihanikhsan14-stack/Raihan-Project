<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'nama_sepatu' => fake()->randomElement(['Air Runner', 'Street Flex', 'Court Classic', 'Urban Walk', 'Trail Max']).' '.fake()->numberBetween(100, 999),
            'merk' => fake()->randomElement(['Nike', 'Adidas', 'New Balance', 'Puma', 'Converse', 'Vans']),
            'ukuran' => fake()->randomElement(['39', '40', '41', '42', '43']),
            'warna' => fake()->randomElement(['Hitam', 'Putih', 'Biru', 'Abu-abu', 'Merah']),
            'harga' => fake()->numberBetween(350000, 1800000),
            'stok' => fake()->numberBetween(5, 40),
            'deskripsi' => fake()->paragraph(3),
            'gambar' => fake()->randomElement([
                'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1515955656352-a1fa3ffcd111?auto=format&fit=crop&w=900&q=80',
            ]),
        ];
    }
}
