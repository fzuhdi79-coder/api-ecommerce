<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Route test
Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working!',
        'status' => 'success'
    ]);
});

// Route untuk products
Route::prefix('v1')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});

// Route welcome
Route::get('/', function () {
    return response()->json([
        'message' => 'Selamat datang di API E-Commerce',
        'endpoints' => [
            'GET /api/v1/products' => 'Lihat semua produk',
            'GET /api/v1/products/{id}' => 'Lihat detail produk',
            'POST /api/v1/products' => 'Tambah produk',
            'PUT /api/v1/products/{id}' => 'Update produk',
            'DELETE /api/v1/products/{id}' => 'Hapus produk'
        ]
    ]);
});