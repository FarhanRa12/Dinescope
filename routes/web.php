<?php
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/katalog-menu', [MenuController::class, 'index'])->name('menus.index');
Route::get('/menus/{menu}', [MenuController::class, 'show'])->name('menus.show');

// Fitur Rating & Review
Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
Route::get('/ulasan-saya', [ReviewController::class, 'myReviews'])->name('reviews.my');