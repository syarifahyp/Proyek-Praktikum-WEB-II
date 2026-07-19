<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::resource('users', UserController::class);

// Route untuk Products
Route::resource('products', ProductController::class);
Route::get('products-data', [ProductController::class, 'getProductsData'])->name('products.data');