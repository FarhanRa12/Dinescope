<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Menampilkan halaman profil beserta riwayat ulasan pengguna
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $reviews = Review::with('menu')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('profile.index', [
            'user' => $user,
            'reviews' => $reviews,
            'contributionsCount' => $reviews->count(),
            'avgUserRating' => round((float) ($reviews->avg('rating') ?? 0), 1),
        ]);
    }

    // Memperbarui nama dan email
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // Memperbarui password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }
}
