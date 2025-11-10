<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\Admin\SellerController;
use App\Http\Controllers\Api\SellerAuthController;
use App\Http\Controllers\Api\Seller\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Admin Auth
Route::post('/admin/login', [AdminAuthController::class, 'login']);

// Admin protected routes
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::post('/sellers', [SellerController::class, 'store']); // create seller
    Route::get('/sellers', [SellerController::class, 'index']);  // list sellers, pagination
});

// Seller Auth
Route::post('/seller/login', [SellerAuthController::class, 'login']);

// Seller protected routes
Route::middleware(['auth:sanctum', 'role:seller'])->prefix('seller')->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});
