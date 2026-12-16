<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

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

    // Memperbarui nama, username, email, dan foto profil
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $oldAvatar = $user->avatar;
        $newAvatar = $oldAvatar;

        // Menyimpan foto profil baru
        if ($request->hasFile('avatar')) {
            $newAvatar = $request->file('avatar')
                ->store('avatars', 'public');
        }

        // Memperbarui data pengguna
        $user->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'avatar' => $newAvatar,
        ]);

        // Menghapus foto profil lama jika ada foto baru
        if ($request->hasFile('avatar') && $oldAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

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
