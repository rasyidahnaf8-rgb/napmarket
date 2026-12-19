<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createCategory(string $name = 'Elektronik'): Category
    {
        return Category::create([
            'name' => $name,
            'description' => 'Kategori uji coba',
        ]);
    }

    public function test_can_view_products_index(): void
    {
        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee('Produk');
    }

    public function test_can_fetch_api_products_with_category(): void
    {
        $category = $this->createCategory();
        Product::create([
            'category_id' => $category->id,
            'name' => 'Sample Product',
            'price' => 50000,
            'stock' => 10,
            'description' => 'Sample Description',
            'image' => 'default.png',
        ]);

        $response = $this->getJson(route('products.api'));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => ['id', 'category_id', 'name', 'price', 'stock', 'description', 'image', 'image_url', 'category']
        ]);
    }

    public function test_store_validation_fails_without_category_and_name(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => '',
            'price' => -10,
        ]);

        $response->assertSessionHasErrors(['category_id', 'name', 'stock', 'description']);
    }

    public function test_can_store_product_via_form(): void
    {
        $category = $this->createCategory('Aksesoris');

        $response = $this->post(route('products.store'), [
            'category_id' => $category->id,
            'name' => 'Keyboard Mechanical',
            'price' => 750000,
            'stock' => 15,
            'description' => 'Keyboard mechanical RGB',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'category_id' => $category->id,
            'name' => 'Keyboard Mechanical',
            'price' => 750000,
            'stock' => 15,
        ]);
    }

    public function test_can_store_product_with_image(): void
    {
        $category = $this->createCategory('Monitor');
        $file = UploadedFile::fake()->image('test-product.jpg');

        $response = $this->post(route('products.store'), [
            'category_id' => $category->id,
            'name' => 'Monitor Gaming 24 Inch',
            'price' => 2000000,
            'stock' => 8,
            'description' => 'Monitor 144Hz IPS',
            'image' => $file,
        ]);

        $response->assertRedirect(route('products.index'));
        $product = Product::where('name', 'Monitor Gaming 24 Inch')->first();
        $this->assertNotNull($product);

        // Bersihkan file gambar hasil test agar folder uploads tetap rapi
        if ($product->image && $product->image !== 'default.png') {
            File::delete(public_path('uploads/products/' . $product->image));
        }
    }

    public function test_can_view_edit_page(): void
    {
        $category = $this->createCategory();
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Mouse Gaming',
            'price' => 300000,
            'stock' => 20,
            'description' => 'Mouse RGB',
            'image' => 'default.png',
        ]);

        $response = $this->get(route('products.edit', $product->id));
        $response->assertStatus(200);
        $response->assertSee('Edit Produk');
        $response->assertSee($product->name);
    }

    public function test_can_update_product(): void
    {
        $category1 = $this->createCategory('Kategori 1');
        $category2 = $this->createCategory('Kategori 2');
        $product = Product::create([
            'category_id' => $category1->id,
            'name' => 'Old Product Name',
            'price' => 100000,
            'stock' => 10,
            'description' => 'Old description',
            'image' => 'default.png',
        ]);

        $response = $this->put(route('products.update', $product->id), [
            'category_id' => $category2->id,
            'name' => 'Updated Product Name',
            'price' => 999999,
            'stock' => 50,
            'description' => 'Updated description content',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $category2->id,
            'name' => 'Updated Product Name',
            'price' => 999999,
            'stock' => 50,
        ]);
    }

    public function test_can_update_product_with_image(): void
    {
        $category = $this->createCategory('Upload Test');
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Placeholder',
            'price' => 150000,
            'stock' => 12,
            'description' => 'Awalnya placeholder',
            'image' => 'default.png',
        ]);

        $file = UploadedFile::fake()->image('updated-product.jpg');

        $response = $this->put(route('products.update', $product->id), [
            'category_id' => $category->id,
            'name' => 'Produk Placeholder',
            'price' => 150000,
            'stock' => 12,
            'description' => 'Sudah diunggah gambar baru',
            'image' => $file,
        ]);

        $response->assertRedirect(route('products.index'));
        $product->refresh();
        $this->assertNotEquals('default.png', $product->image);
        $this->assertFileExists(public_path('uploads/products/' . $product->image));

        // Pastikan halaman edit menampilkan gambar baru
        $this->get(route('products.edit', $product->id))
            ->assertStatus(200)
            ->assertSee($product->image);

        // Bersihkan file gambar hasil test agar folder uploads tetap bersih
        File::delete(public_path('uploads/products/' . $product->image));
    }

    public function test_can_delete_product(): void
    {
        $category = $this->createCategory();
        $product = Product::create([
            'category_id' => $category->id,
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
