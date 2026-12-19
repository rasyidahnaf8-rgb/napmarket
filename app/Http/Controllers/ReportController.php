<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman Laporan Penjualan dengan filter tanggal dan Produk Terlaris.
     */
    public function sales(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate   = $request->input('end_date', now()->format('Y-m-d'));

        // Ambil ringkasan transaksi pada rentang tanggal yang dipilih
        $baseQuery = Transaction::whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        $totalTransaksi = (clone $baseQuery)->count();
        $totalOmzet     = (clone $baseQuery)->sum('total_amount');

        $totalItemTerjual = DB::table('transaction_items')
            ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->whereDate('transactions.transaction_date', '>=', $startDate)
            ->whereDate('transactions.transaction_date', '<=', $endDate)
            ->sum('transaction_items.quantity');

        // Produk terlaris pada rentang tanggal yang dipilih
        $topProducts = DB::table('transaction_items')
            ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->join('products', 'products.id', '=', 'transaction_items.product_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->whereDate('transactions.transaction_date', '>=', $startDate)
            ->whereDate('transactions.transaction_date', '<=', $endDate)
            ->select(
                'products.id',
                'products.name',
                'categories.name as category_name',
                DB::raw('SUM(transaction_items.quantity) as total_qty'),
                DB::raw('SUM(transaction_items.subtotal) as total_sales')
            )
            ->groupBy('products.id', 'products.name', 'categories.name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        return view('reports.sales', compact(
            'startDate',
            'endDate',
            'totalTransaksi',
            'totalOmzet',
            'totalItemTerjual',
            'topProducts'
        ));
    }

    /**
     * Endpoint JSON daftar transaksi terfilter untuk Tabulator di Laporan Penjualan.
     */
    public function salesApi(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate   = $request->input('end_date', now()->format('Y-m-d'));

        $transactions = Transaction::with(['member:id,member_code,name', 'user:id,name'])
            ->withCount('items')
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate)
            ->orderByDesc('transaction_date')
            ->get();

        return response()->json($transactions);
    }

    /**
     * Menampilkan halaman Laporan Stok Produk.
     */
    public function stock()
    {
        $totalProduk = Product::count();
        $totalStokMenipis = Product::where('stock', '<=', 10)->count();

        return view('reports.stock', compact('totalProduk', 'totalStokMenipis'));
    }

    /**
     * Endpoint JSON daftar stok produk untuk Tabulator.
     */
    public function stockApi()
    {
        $products = Product::with('category:id,name')
            ->orderBy('stock', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($products);
    }
}
