<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_sales_and_stock_reports(): void
    {
        $user = User::create([
            'name' => 'Kasir',
            'email' => 'kasir@report.test',
            'password' => 'password123',
        ]);
        $category = Category::create(['name' => 'Elektronik']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Keyboard Test',
            'price' => 250000,
            'stock' => 5,
            'description' => 'Desc',
            'image' => 'default.png',
        ]);

        $trx = Transaction::create([
            'invoice_number' => 'TRX-20261219-0001',
            'user_id' => $user->id,
            'transaction_date' => now(),
            'total_amount' => 500000,
            'paid_amount' => 500000,
            'change_amount' => 0,
        ]);

        TransactionItem::create([
            'transaction_id' => $trx->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 250000,
            'subtotal' => 500000,
        ]);

        $this->get(route('reports.sales'))
            ->assertStatus(200)
            ->assertSee('Laporan Penjualan')
            ->assertSee('Keyboard Test');

        $this->getJson(route('reports.sales.api'))
            ->assertStatus(200)
            ->assertJsonFragment(['invoice_number' => 'TRX-20261219-0001']);

        $this->get(route('reports.stock'))
            ->assertStatus(200)
            ->assertSee('Laporan Stok Produk');

        $this->getJson(route('reports.stock.api'))
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'Keyboard Test', 'stock' => 5]);
    }
}
