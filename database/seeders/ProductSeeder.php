<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Mengisi tabel products tanpa duplikasi data manual.
     */
    public function run(): void
    {
        $laptopId = Category::where('name', 'Laptop')->value('id');
        $aksesorisId = Category::where('name', 'Aksesoris')->value('id');

        // Data produk manual (firstOrCreate agar tidak duplikat bila di-seed ulang)
        $manualProducts = [
            [
                'category_id' => $laptopId,
                'name' => 'Laptop ASUS ROG',
                'image' => 'default.png',
                'description' => 'Laptop gaming performa tinggi',
                'price' => 15000000,
                'stock' => 10,
            ],
            [
                'category_id' => $aksesorisId,
                'name' => 'Mouse Logitech Wireless',
                'image' => 'default.png',
                'description' => 'Mouse ergonomis tanpa kabel',
                'price' => 350000,
                'stock' => 25,
            ],
        ];

        foreach ($manualProducts as $item) {
            Product::firstOrCreate(
                ['name' => $item['name']],
                $item
            );
        }

        // Tambahkan 48 produk dummy jika jumlah produk masih kurang dari 50
        $remaining = max(0, 50 - Product::count());
        if ($remaining > 0) {
            Product::factory()->count($remaining)->create();
        }
    }
}
