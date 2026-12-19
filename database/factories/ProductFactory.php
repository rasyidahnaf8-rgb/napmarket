<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Nilai default data dummy produk.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Ambil category_id acak dari kategori yang sudah ada, atau buat baru bila kosong
        $categoryId = Category::inRandomOrder()->value('id') ?? Category::factory()->create()->id;

        return [
            'category_id' => $categoryId,
            'image' => 'prod-' . $this->faker->numberBetween(1, 5) . '.jpg',
            'name' => ucfirst($this->faker->word()),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->numberBetween(1000, 100000),
            'stock' => $this->faker->numberBetween(0, 100),
        ];
    }
}
