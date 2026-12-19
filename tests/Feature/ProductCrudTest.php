<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_products_index(): void
    {
        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee('Products');
    }

    public function test_can_fetch_api_products(): void
    {
        Product::create([
            'name' => 'Sample Product',
            'price' => 50000,
            'stock' => 10,
            'description' => 'Sample Description',
            'image' => 'default.png',
        ]);

        $response = $this->getJson(route('products.api'));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => ['id', 'name', 'price', 'stock', 'description', 'image']
        ]);
    }

    public function test_can_store_product_via_form(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => 'Keyboard Mechanical',
            'price' => 750000,
            'stock' => 15,
            'description' => 'Keyboard mechanical RGB',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Keyboard Mechanical',
            'price' => 750000,
            'stock' => 15,
        ]);
    }

    public function test_can_store_product_with_image(): void
    {
        $file = UploadedFile::fake()->image('test-product.jpg');

        $response = $this->post(route('products.store'), [
            'name' => 'Monitor Gaming 24 Inch',
            'price' => 2000000,
            'stock' => 8,
            'description' => 'Monitor 144Hz IPS',
            'image' => $file,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Monitor Gaming 24 Inch',
            'price' => 2000000,
        ]);
    }

    public function test_can_view_edit_page(): void
    {
        $product = Product::create([
            'name' => 'Mouse Gaming',
            'price' => 300000,
            'stock' => 20,
            'description' => 'Mouse RGB',
            'image' => 'default.png',
        ]);

        $response = $this->get(route('products.edit', $product->id));
        $response->assertStatus(200);
        $response->assertSee('Edit Product');
        $response->assertSee($product->name);
    }

    public function test_can_update_product(): void
    {
        $product = Product::create([
            'name' => 'Old Product Name',
            'price' => 100000,
            'stock' => 10,
            'description' => 'Old description',
            'image' => 'default.png',
        ]);

        $response = $this->put(route('products.update', $product->id), [
            'name' => 'Updated Product Name',
            'price' => 999999,
            'stock' => 50,
            'description' => 'Updated description content',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product Name',
            'price' => 999999,
            'stock' => 50,
        ]);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::create([
            'name' => 'Product to be deleted',
            'price' => 100000,
            'stock' => 5,
            'description' => 'Temp',
            'image' => 'default.png',
        ]);

        $response = $this->deleteJson(route('products.destroy', $product->id));
        $response->assertStatus(200);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
