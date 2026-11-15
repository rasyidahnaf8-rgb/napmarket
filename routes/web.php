<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index'])->name('home');

Route::get('api/products', [ProductController::class, 'apiData'])->name('products.api');
Route::resource('products', ProductController::class);
