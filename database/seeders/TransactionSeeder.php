<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    /**
     * Membuat 12 transaksi contoh yang valid dengan pengurangan stok yang konsisten.
     */
    public function run(): void
    {
        // Hindari duplikasi jika seeder dijalankan ulang
        if (Transaction::count() >= 12) {
            return;
        }

        $users = User::all();
        $members = Member::all();

        if ($users->isEmpty() || Product::where('stock', '>=', 2)->count() === 0) {
            return;
        }

        $target = 12 - Transaction::count();

        for ($i = 0; $i < $target; $i++) {
            DB::transaction(function () use ($users, $members, $i) {
                $user = $users->random();
                // Sebagian transaksi dibuat untuk pelanggan umum (member_id null)
                $memberId = ($i % 3 === 0 || $members->isEmpty()) ? null : $members->random()->id;

                $availableProducts = Product::where('stock', '>=', 2)->inRandomOrder()->take(rand(1, 3))->get();
                if ($availableProducts->isEmpty()) {
                    return;
                }

                $trxDate = now()->subDays(rand(0, 20))->subHours(rand(0, 10));
                $totalAmount = 0;
                $prepared = [];

                foreach ($availableProducts as $product) {
                    $maxQty = min(3, $product->stock);
                    if ($maxQty < 1) {
                        continue;
                    }
                    $qty = rand(1, $maxQty);
                    $price = (int) $product->price;
                    $subtotal = $price * $qty;
                    $totalAmount += $subtotal;

                    $prepared[] = [
                        'product'  => $product,
                        'quantity' => $qty,
                        'price'    => $price,
                        'subtotal' => $subtotal,
                    ];
                }

                if (empty($prepared)) {
                    return;
                }

                $extra = rand(0, 3) * 10000;
                $paidAmount = $totalAmount + $extra;
                $changeAmount = $paidAmount - $totalAmount;

                $transaction = Transaction::create([
                    'invoice_number'   => Transaction::generateInvoiceNumber($trxDate),
                    'member_id'        => $memberId,
                    'user_id'          => $user->id,
                    'transaction_date' => $trxDate,
                    'total_amount'     => $totalAmount,
                    'paid_amount'      => $paidAmount,
                    'change_amount'    => $changeAmount,
                ]);

                foreach ($prepared as $row) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id'     => $row['product']->id,
                        'quantity'       => $row['quantity'],
                        'price'          => $row['price'],
                        'subtotal'       => $row['subtotal'],
                    ]);

                    // Pastikan stok produk tetap konsisten
                    $row['product']->decrement('stock', $row['quantity']);
                }
            });
        }
    }
}
