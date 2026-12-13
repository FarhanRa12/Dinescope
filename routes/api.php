<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ReviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint informasi pengguna yang sedang login.
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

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

// Endpoint autentikasi publik.
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Endpoint autentikasi yang membutuhkan token.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});