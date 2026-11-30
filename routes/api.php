<?php

use App\Http\Controllers\Api\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint informasi pengguna yang sedang login.
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Endpoint publik: melihat daftar dan detail kategori.
Route::apiResource('categories', CategoryController::class)
    ->only(['index', 'show']);

// Endpoint khusus pengguna yang sudah terautentikasi.
// Hak akses Admin diperiksa melalui Policy dan Form Request.
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('categories', CategoryController::class)
        ->except(['index', 'show']);
});
