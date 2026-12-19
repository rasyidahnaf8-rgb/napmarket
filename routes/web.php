<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('api/products', [ProductController::class, 'apiData'])->name('products.api');
Route::resource('products', ProductController::class);
