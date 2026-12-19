<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman utama mengarah ke Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Modul Master Data: Categories
Route::get('api/categories', [CategoryController::class, 'apiData'])->name('categories.api');
Route::resource('categories', CategoryController::class);

// Modul Master Data: Products
Route::get('api/products', [ProductController::class, 'apiData'])->name('products.api');
Route::resource('products', ProductController::class);

// Modul Master Data: Members
Route::get('api/members', [MemberController::class, 'apiData'])->name('members.api');
Route::resource('members', MemberController::class);

// Modul Master Data: Users
Route::get('api/users', [UserController::class, 'apiData'])->name('users.api');
Route::resource('users', UserController::class);

// Modul Transaksi Penjualan (tanpa edit/update)
Route::get('api/transactions', [TransactionController::class, 'apiData'])->name('transactions.api');
Route::resource('transactions', TransactionController::class)->except(['edit', 'update']);

// Modul Laporan
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('sales', [ReportController::class, 'sales'])->name('sales');
    Route::get('sales/api', [ReportController::class, 'salesApi'])->name('sales.api');
    Route::get('stock', [ReportController::class, 'stock'])->name('stock');
    Route::get('stock/api', [ReportController::class, 'stockApi'])->name('stock.api');
});
