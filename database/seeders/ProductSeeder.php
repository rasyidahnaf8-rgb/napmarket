<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Data produk manual sesuai tutorial halaman 19
        DB::table('products')->insert([
            [
                'image' => 'laptop-asus-rog.jpg',
                'name' => 'Laptop ASUS ROG',
                'description' => 'Laptop gaming performa tinggi',
                'price' => 15000000,
                'stock' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'mouse-logitech-wireless.jpg',
                'name' => 'Mouse Logitech Wireless',
                'description' => 'Mouse ergonomis tanpa kabel',
                'price' => 350000,
                'stock' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Data dummy faker sesuai tutorial halaman 21-22
        Product::factory()->count(48)->create();
    }
}
