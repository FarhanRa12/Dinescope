<?php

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
