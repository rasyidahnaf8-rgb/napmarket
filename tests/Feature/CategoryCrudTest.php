<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_categories_index(): void
    {
        $this->get('/categories')
            ->assertStatus(200)
            ->assertSee('Kategori');
    }

    public function test_can_fetch_api_categories_with_products_count(): void
    {
        Category::create(['name' => 'Laptop', 'description' => 'Perangkat laptop']);

        $this->getJson(route('categories.api'))
            ->assertStatus(200)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'description', 'products_count']
            ]);
    }

    public function test_can_create_category(): void
    {
        $this->post(route('categories.store'), [
            'name' => 'Audio',
            'description' => 'Headset dan speaker',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Audio']);
    }

    public function test_store_validation_fails_for_duplicate_or_empty_name(): void
    {
        Category::create(['name' => 'Laptop']);

        $this->post(route('categories.store'), ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->post(route('categories.store'), ['name' => 'Laptop'])
            ->assertSessionHasErrors('name');
    }

    public function test_can_view_edit_and_update_category(): void
    {
        $category = Category::create(['name' => 'Lama', 'description' => 'Desc lama']);

        $this->get(route('categories.edit', $category->id))
            ->assertStatus(200)
            ->assertSee('Lama');

        $this->put(route('categories.update', $category->id), [
            'name' => 'Baru',
            'description' => 'Desc baru',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Baru',
        ]);
    }

    public function test_can_delete_unused_category(): void
    {
        $category = Category::create(['name' => 'Kosong']);

        $this->deleteJson(route('categories.destroy', $category->id))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_cannot_delete_category_used_by_products(): void
    {
        $category = Category::create(['name' => 'Dipakai']);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk A',
            'price' => 10000,
            'stock' => 5,
            'description' => 'Desc',
            'image' => 'default.png',
        ]);

        $this->deleteJson(route('categories.destroy', $category->id))
            ->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Kategori masih dipakai 1 produk',
            ]);

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
