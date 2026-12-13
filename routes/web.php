<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;

// Halaman utama
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('profile.index');
    }

    return view('auth.login');
});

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

// User Profile
Route::middleware('auth')->group(function () {

    // Menampilkan profil
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    // Memperbarui nama dan email
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Memperbarui password
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('is_admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Data Menu (CRUD)
        Route::get('/menu', [AdminController::class, 'menus'])->name('menu.index');
        Route::post('/menu', [AdminController::class, 'storeMenu'])->name('menu.store');
        Route::put('/menu/{id}', [AdminController::class, 'updateMenu'])->name('menu.update');
        Route::delete('/menu/{id}', [AdminController::class, 'destroyMenu'])->name('menu.destroy');

        // Data Pengguna (CRUD)
        Route::get('/pengguna', [AdminController::class, 'users'])->name('users.index');
        Route::put('/pengguna/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/pengguna/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        // Pantau Ulasan (Read-Only)
        Route::get('/ulasan', [AdminController::class, 'reviews'])->name('reviews.index');
    });
});