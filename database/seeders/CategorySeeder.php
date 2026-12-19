<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Mengisi 10 kategori produk awal tanpa duplikasi.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Laptop', 'description' => 'Laptop kerja, kuliah, dan gaming'],
            ['name' => 'Aksesoris', 'description' => 'Mouse, keyboard, tas, dan perlengkapan pendukung'],
            ['name' => 'Elektronik', 'description' => 'Perangkat elektronik harian dan kantor'],
            ['name' => 'Alat Tulis', 'description' => 'Perlengkapan alat tulis kantor dan sekolah'],
            ['name' => 'Monitor', 'description' => 'Layar monitor komputer dan gaming'],
            ['name' => 'Audio', 'description' => 'Headset, speaker, dan mikrofon'],
            ['name' => 'Penyimpanan', 'description' => 'SSD, hardisk eksternal, dan flashdisk'],
            ['name' => 'Jaringan', 'description' => 'Router, switch, dan kabel LAN'],
            ['name' => 'Komponen PC', 'description' => 'RAM, VGA, processor, dan motherboard'],
            ['name' => 'Printer', 'description' => 'Printer, scanner, dan tinta'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
