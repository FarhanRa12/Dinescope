<?php

use App\Http\Controllers\ReviewController;

Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index');

Route::middleware('auth')->group(function () {
    Route::post('/menu/{menu}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});