<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Halaman utama (Beranda)
Route::get('/', [MenuController::class, 'index'])->name('home');

// Register
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Forgot Password - OTP
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendOtp'])
    ->name('password.email');

// Verifikasi OTP
Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])
    ->name('password.verify');

Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])
    ->name('password.verify.process');

// Reset Password
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Katalog Menu & Daftar Ulasan Publik
Route::get('/katalog-menu', [MenuController::class, 'index'])->name('menus.index');
Route::get('/menus/{menu}', [MenuController::class, 'show'])->name('menus.show');
Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index');
Route::view('/about', 'about')->name('about');

// Route Khusus Pengguna yang Sudah Login
Route::middleware('auth')->group(function () {
    // User Profile
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    // Fitur Rating & Review
    Route::post('/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/ulasan-saya', [ReviewController::class, 'myReviews'])->name('reviews.my');
});
