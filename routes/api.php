<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


Route::get('/products', [\App\Http\Controllers\ProductController::class, 'index']);
Route::get('/products/{product}', [\App\Http\Controllers\ProductController::class, 'show']);

Route::get('/products/public', [ProductController::class, 'publicApi']);
Route::get('/suppliers/public', [\App\Http\Controllers\SupplierController::class, 'publicApi']);
Route::get('/inventories/public', [\App\Http\Controllers\InventoryController::class, 'publicApi']);

