<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\ReviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint Publik
Route::get('/reviews', [ReviewController::class, 'apiIndex']);
Route::get('/menus/{menu}/rating', [ReviewController::class, 'apiMenuStats']);

// Endpoint Terproteksi Sanctum (Khusus Pengguna Login)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/reviews', [ReviewController::class, 'apiStore']);
    Route::get('/user/reviews', [ReviewController::class, 'apiMyReviews']);
});

// Endpoint publik: melihat daftar dan detail kategori.
Route::apiResource('categories', CategoryController::class)
    ->only(['index', 'show']);

// Endpoint khusus pengguna yang sudah terautentikasi.
// Hak akses Admin diperiksa melalui Policy dan Form Request.
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('categories', CategoryController::class)
        ->except(['index', 'show']);
});

Route::name('api.')->group(function () {
    // Endpoint publik: melihat daftar dan detail menu.
    Route::apiResource('menus', MenuController::class)
        ->only(['index', 'show']);

    // Endpoint khusus pengguna yang sudah terautentikasi untuk mengelola menu.
    // Hak akses Admin diperiksa melalui Policy dan Form Request.
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('menus', MenuController::class)
            ->except(['index', 'show']);
    });
});

// Endpoint autentikasi publik.
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Endpoint autentikasi yang membutuhkan token.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});
