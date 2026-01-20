<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public catalog endpoints (no auth required)
Route::get('/banners', [BannerController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    // Product admin routes - CRUD
    Route::get('/admin/products', [ProductController::class, 'list']);
    Route::post('/admin/products', [ProductController::class, 'store']);
    Route::put('/admin/products/{product}', [ProductController::class, 'update']);
    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy']);

    // Banner admin routes - CRUD
    Route::get('/admin/banners', [BannerController::class, 'list']);
    Route::get('/admin/banners/{banner}', [BannerController::class, 'show']);
    Route::post('/admin/banners', [BannerController::class, 'store']);
    Route::put('/admin/banners/{banner}', [BannerController::class, 'update']);
    Route::delete('/admin/banners/{banner}', [BannerController::class, 'destroy']);

    Route::get('/cart', [CartController::class, 'show']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy']);

    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);

    Route::post('/logout', [AuthController::class, 'logout']);
});
