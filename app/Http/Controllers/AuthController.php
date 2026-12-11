<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

class AuthController extends Controller
{
    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil!');
    }

    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login dan mengarahkan ke Beranda / Dashboard
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin' && Route::has('admin.dashboard')) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('menus.index'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman lupa password
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Membuat OTP
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak ditemukan.',
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        session([
            'password_reset_email' => $user->email,
            'password_reset_otp' => Hash::make($otp),
            'password_reset_expires' => now()->addMinutes(5)->timestamp,
            'password_reset_demo_otp' => $otp,
            'password_reset_verified' => false,
        ]);

        return redirect()->route('password.verify')
            ->with('success', 'Kode OTP berhasil dibuat.');
    }

    // Menampilkan halaman verifikasi OTP
    public function showVerifyOtp()
    {
        if (!session()->has('password_reset_otp')) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-otp');
    }

    // Memverifikasi OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $otp = session('password_reset_otp');
        $expires = session('password_reset_expires');

        if (!$otp || !$expires || now()->timestamp > $expires) {
            $this->clearPasswordResetSession();

            return redirect()->route('password.request')
                ->withErrors(['email' => 'Kode OTP sudah kedaluwarsa. Silakan ulangi.']);
        }

        if (!Hash::check($request->otp, $otp)) {
            return back()->withErrors([
                'otp' => 'Kode OTP salah.',
            ]);
        }

        session([
            'password_reset_verified' => true,
        ]);

        session()->forget([
            'password_reset_otp',
            'password_reset_demo_otp',
            'password_reset_expires',
        ]);

        return redirect()->route('password.reset');
    }

    // Menampilkan halaman password baru
    public function showResetPassword()
    {
        if (!session('password_reset_verified')) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password');
    }

    // Menyimpan password baru
    public function resetPassword(Request $request)
    {
        if (!session('password_reset_verified')) {
            return redirect()->route('password.request');
        }

        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where(
            'email',
            session('password_reset_email')
        )->first();

        if (!$user) {
            $this->clearPasswordResetSession();

            return redirect()->route('password.request')
                ->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $this->clearPasswordResetSession();

        return redirect()->route('login')
            ->with('success', 'Password berhasil diperbarui. Silakan login.');
    }

    // Membersihkan data OTP
    private function clearPasswordResetSession()
    {
        session()->forget([
            'password_reset_email',
            'password_reset_otp',
            'password_reset_expires',
            'password_reset_demo_otp',
            'password_reset_verified',
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
