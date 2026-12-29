<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    // Endpoint Publik
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::apiResource('categories', CategoryController::class)
        ->only(['index', 'show']);

    Route::apiResource('menus', MenuController::class)
        ->only(['index', 'show']);

    Route::get('/menus/{menu}/rating', [ReviewController::class, 'apiMenuStats'])->name('menus.rating');
    Route::get('/reviews', [ReviewController::class, 'apiIndex'])->name('reviews.index');

    // Endpoint Terproteksi Sanctum (Wajib Token)
    // Hak akses Admin untuk categories & menus diperiksa melalui Policy dan Form Request.
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', [AuthController::class, 'me'])->name('user.me');
        Route::match(['put', 'patch'], '/user', [AuthController::class, 'updateProfile'])->name('user.update');
        Route::put('/user/password', [AuthController::class, 'updatePassword'])->name('user.password');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/user/reviews', [ReviewController::class, 'apiMyReviews'])->name('user.reviews');
        Route::post('/reviews', [ReviewController::class, 'apiStore'])->name('reviews.store');

        Route::apiResource('categories', CategoryController::class)
            ->except(['index', 'show']);

        Route::apiResource('menus', MenuController::class)
            ->except(['index', 'show']);
    });
});