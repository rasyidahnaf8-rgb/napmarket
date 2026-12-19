<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    /**
     * Menampilkan halaman daftar transaksi.
     */
    public function index()
    {
        return view('transactions.index');
    }

    /**
     * Mengembalikan data transaksi beserta member dan kasir dalam format JSON untuk Tabulator.
     */
    public function apiData()
    {
        $transactions = Transaction::with(['member:id,member_code,name', 'user:id,name'])
            ->withCount('items')
            ->latest('transaction_date')
            ->latest('id')
            ->get();

        return response()->json($transactions);
    }

    /**
     * Menampilkan halaman form tambah transaksi (keranjang kasir).
     */
    public function create()
    {
        $members  = Member::orderBy('name')->get();
        $users    = User::orderBy('name')->get();
        $products = Product::with('category')->where('stock', '>', 0)->orderBy('name')->get();

        return view('transactions.create', compact('members', 'users', 'products'));
    }

    /**
     * Menyimpan transaksi baru dalam DB::transaction.
     * Harga, subtotal, total, dan kembalian dihitung ULANG di server.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'          => 'nullable|exists:members,id',
            'user_id'            => 'required|exists:users,id',
            'paid_amount'        => 'required|integer|min:0',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ], [
            'user_id.required'            => 'Kasir wajib dipilih.',
            'user_id.exists'              => 'Kasir tidak ditemukan.',
            'member_id.exists'            => 'Member tidak ditemukan.',
            'paid_amount.required'        => 'Jumlah bayar wajib diisi.',
            'paid_amount.integer'         => 'Jumlah bayar harus berupa angka bulat.',
            'items.required'              => 'Keranjang transaksi tidak boleh kosong.',
            'items.min'                   => 'Minimal tambahkan 1 produk ke transaksi.',
            'items.*.product_id.required' => 'Produk wajib dipilih.',
            'items.*.quantity.min'        => 'Jumlah beli minimal 1.',
        ]);

        // Gabungkan item dengan product_id sama agar perhitungan stok akurat
        $groupedItems = [];
        foreach ($validated['items'] as $item) {
            $pid = (int) $item['product_id'];
            $qty = (int) $item['quantity'];
            $groupedItems[$pid] = ($groupedItems[$pid] ?? 0) + $qty;
        }

        try {
            $transaction = DB::transaction(function () use ($validated, $groupedItems) {
                $totalAmount = 0;
                $preparedItems = [];

                foreach ($groupedItems as $productId => $qty) {
                    // Kunci baris produk selama transaksi untuk mencegah bentrok stok
                    $product = Product::lockForUpdate()->findOrFail($productId);

                    if ($qty > $product->stock) {
                        throw ValidationException::withMessages([
                            'items' => "Stok produk \"{$product->name}\" tidak mencukupi (tersedia: {$product->stock}, diminta: {$qty}).",
                        ]);
                    }

                    $price = (int) $product->price;
                    $subtotal = $price * $qty;
                    $totalAmount += $subtotal;

                    $preparedItems[] = [
                        'product'  => $product,
                        'quantity' => $qty,
                        'price'    => $price,
                        'subtotal' => $subtotal,
                    ];
                }

                $paidAmount = (int) $validated['paid_amount'];
                if ($paidAmount < $totalAmount) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Jumlah bayar kurang dari total belanja (Rp ' . number_format($totalAmount, 0, ',', '.') . ').',
                    ]);
                }

                $changeAmount = $paidAmount - $totalAmount;
                $now = now();

                $transaction = Transaction::create([
                    'invoice_number'   => Transaction::generateInvoiceNumber($now),
                    'member_id'        => $validated['member_id'] ?? null,
                    'user_id'          => $validated['user_id'],
                    'transaction_date' => $now,
                    'total_amount'     => $totalAmount,
                    'paid_amount'      => $paidAmount,
                    'change_amount'    => $changeAmount,
                ]);

                foreach ($preparedItems as $row) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id'     => $row['product']->id,
                        'quantity'       => $row['quantity'],
                        'price'          => $row['price'],
                        'subtotal'       => $row['subtotal'],
                    ]);

                    // Kurangi stok produk
                    $row['product']->decrement('stock', $row['quantity']);
                }

                return $transaction;
            });
        } catch (ValidationException $e) {
            throw $e;
        }

        return redirect()
            ->route('transactions.show', $transaction->id)
            ->with('success', "Transaksi {$transaction->invoice_number} berhasil disimpan!");
    }

    /**
     * Menampilkan halaman detail / struk transaksi.
     */
    public function show(string $id)
    {
        $transaction = Transaction::with(['member', 'user', 'items.product'])->findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Menghapus transaksi dan mengembalikan stok produk dalam DB::transaction.
     */
    public function destroy(string $id)
    {
        $transaction = Transaction::with('items')->findOrFail($id);

        DB::transaction(function () use ($transaction) {
            // Kembalikan stok masing-masing produk terlebih dahulu
            foreach ($transaction->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            // Hapus transaksi (item ikut terhapus karena cascadeOnDelete)
            $transaction->delete();
        });

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dihapus dan stok produk telah dikembalikan!',
            ]);
        }

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus dan stok produk telah dikembalikan!');
    }
}
