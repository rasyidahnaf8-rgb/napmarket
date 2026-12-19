<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private function seedBasicData(): array
    {
        $user = User::create([
            'name' => 'Kasir Utama',
            'email' => 'kasir@test.com',
            'password' => 'password123',
        ]);
        $member = Member::create([
            'member_code' => 'MBR-0001',
            'name' => 'Pelanggan A',
        ]);
        $category = Category::create(['name' => 'Laptop']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Laptop Test',
            'price' => 5000000,
            'stock' => 10,
            'description' => 'Laptop uji coba',
            'image' => 'default.png',
        ]);

        return compact('user', 'member', 'category', 'product');
    }

    public function test_can_view_transactions_index_and_create(): void
    {
        $this->seedBasicData();

        $this->get('/transactions')->assertStatus(200)->assertSee('Transaksi');
        $this->get('/transactions/create')->assertStatus(200)->assertSee('Keranjang Belanja');
        $this->getJson(route('transactions.api'))->assertStatus(200);
    }

    public function test_store_recalculates_total_on_server_and_decrements_stock(): void
    {
        $data = $this->seedBasicData();

        $response = $this->post(route('transactions.store'), [
            'user_id' => $data['user']->id,
            'member_id' => $data['member']->id,
            'paid_amount' => 11000000,
            'total_amount' => 1, // sengaja dipalsukan; server harus hitung ulang 10.000.000
            'items' => [
                ['product_id' => $data['product']->id, 'quantity' => 2],
            ],
        ]);

        $trx = Transaction::first();
        $this->assertNotNull($trx);
        $response->assertRedirect(route('transactions.show', $trx->id));

        $this->assertEquals(10000000, $trx->total_amount);
        $this->assertEquals(1000000, $trx->change_amount);
        $this->assertEquals(8, $data['product']->fresh()->stock);

        $this->get(route('transactions.show', $trx->id))
            ->assertStatus(200)
            ->assertSee($trx->invoice_number);
    }

    public function test_store_fails_and_rolls_back_when_stock_insufficient(): void
    {
        $data = $this->seedBasicData();

        $this->post(route('transactions.store'), [
            'user_id' => $data['user']->id,
            'paid_amount' => 999999999,
            'items' => [
                ['product_id' => $data['product']->id, 'quantity' => 50],
            ],
        ])->assertSessionHasErrors('items');

        $this->assertEquals(0, Transaction::count());
        $this->assertEquals(10, $data['product']->fresh()->stock);
    }

    public function test_delete_transaction_restores_product_stock(): void
    {
        $data = $this->seedBasicData();

        $this->post(route('transactions.store'), [
            'user_id' => $data['user']->id,
            'paid_amount' => 15000000,
            'items' => [
                ['product_id' => $data['product']->id, 'quantity' => 3],
            ],
        ]);

        $trx = Transaction::first();
        $this->assertEquals(7, $data['product']->fresh()->stock);

        $this->deleteJson(route('transactions.destroy', $trx->id))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('transactions', ['id' => $trx->id]);
        $this->assertEquals(10, $data['product']->fresh()->stock);
    }

    public function test_cannot_delete_product_member_or_user_used_in_transaction(): void
    {
        $data = $this->seedBasicData();

        $this->post(route('transactions.store'), [
            'user_id' => $data['user']->id,
            'member_id' => $data['member']->id,
            'paid_amount' => 5000000,
            'items' => [
                ['product_id' => $data['product']->id, 'quantity' => 1],
            ],
        ]);

        // Tambah user kedua agar gagal hapus user bukan karena "hanya 1 user"
        User::create(['name' => 'Kasir 2', 'email' => 'k2@test.com', 'password' => 'password123']);

        $this->deleteJson(route('products.destroy', $data['product']->id))->assertStatus(422);
        $this->deleteJson(route('members.destroy', $data['member']->id))->assertStatus(422);
        $this->deleteJson(route('users.destroy', $data['user']->id))->assertStatus(422);
    }
}
