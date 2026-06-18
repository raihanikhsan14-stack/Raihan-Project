<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Raihan',
            'email' => 'admin@raihansneakers.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $customer = User::factory()->create([
            'name' => 'Pelanggan Demo',
            'email' => 'customer@raihansneakers.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 12, Jakarta',
        ]);

        $categories = collect([
            ['nama_kategori' => 'Running', 'deskripsi' => 'Sepatu lari ringan untuk latihan harian.'],
            ['nama_kategori' => 'Sneakers', 'deskripsi' => 'Sneakers modern untuk gaya kasual.'],
            ['nama_kategori' => 'Basket', 'deskripsi' => 'Sepatu basket dengan support yang kuat.'],
            ['nama_kategori' => 'Casual', 'deskripsi' => 'Sepatu nyaman untuk aktivitas harian.'],
            ['nama_kategori' => 'Futsal', 'deskripsi' => 'Sepatu futsal responsif untuk indoor court.'],
        ])->map(fn (array $category) => Category::create($category));

        $images = [
            'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1515955656352-a1fa3ffcd111?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=900&q=80',
        ];

        foreach ($categories as $index => $category) {
            Product::factory(4)->create([
                'category_id' => $category->id,
                'gambar' => $images[$index % count($images)],
            ]);
        }

        $product = Product::first();
        $order = Order::create([
            'user_id' => $customer->id,
            'kode_order' => 'ORD-DEMO-001',
            'total_harga' => $product->harga * 2,
            'status' => 'Selesai',
            'alamat_pengiriman' => "Pelanggan Demo\n081234567890\nJl. Merdeka No. 12, Jakarta",
            'metode_pembayaran' => 'Transfer Bank',
        ]);

        $order->details()->create([
            'product_id' => $product->id,
            'qty' => 2,
            'harga' => $product->harga,
            'subtotal' => $product->harga * 2,
        ]);
    }
}
