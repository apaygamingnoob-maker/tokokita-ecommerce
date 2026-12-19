
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\AuthApiController;

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Toko Kita berhasil dijalankan.',
        'application' => 'Toko Kita',
        'version' => '1.0.0',
    ]);
});

// API Kategori
Route::get('/categories', [CategoryApiController::class, 'index']);
Route::get('/categories/{slug}', [CategoryApiController::class, 'show']);

// API Produk
Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{slug}', [ProductApiController::class, 'show']);

// API Authentication
Route::post('/login', [AuthApiController::class, 'login']);

// API yang membutuhkan token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthApiController::class, 'user']);
    Route::post('/logout', [AuthApiController::class, 'logout']);
});