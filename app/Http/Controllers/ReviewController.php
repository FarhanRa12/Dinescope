<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Halaman Rating & Review (Semua Ulasan + Form Ulasan + Filter)
    public function index(Request $request)
    {
        $menus = Menu::orderBy('name')->get();

        $reviews = Review::with(['user', 'menu'])
            ->when($request->q_ulasan, fn($q, $s) => $q->where('comment', 'like', "%{$s}%")
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$s}%")))
            ->when($request->bintang, fn($q, $b) => $q->where('rating', $b))
            ->latest()
            ->get();

        $avgRating = round(Review::avg('rating') ?? 0, 1);
        $totalReviews = Review::count();

        return view('reviews.index', compact('reviews', 'menus', 'avgRating', 'totalReviews'));
    }

    // Simpan Ulasan & Rating Bintang 1-5
    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_id'             => 'required|exists:menus,id',
            'rating'              => 'required|integer|min:1|max:5',
            'taste_rating'        => 'nullable|integer|min:1|max:5',
            'presentation_rating' => 'nullable|integer|min:1|max:5',
            'comment'             => 'required|string|max:500',
        ]);

        $data['user_id']             = Auth::id() ?? User::first()?->id ?? User::factory()->create()->id;
        $data['taste_rating']        = $data['taste_rating'] ?? $data['rating'];
        $data['presentation_rating'] = $data['presentation_rating'] ?? $data['rating'];

        Review::create($data);

        return back()->with('success', 'Ulasan dan rating Anda berhasil dikirim.');
    }

    // Halaman Riwayat Review Pengguna ("Ulasan saya")
    public function myReviews()
    {
        $userId = Auth::id() ?? User::first()?->id;

        $reviews = Review::with('menu')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $avgUserRating = round($reviews->avg('rating') ?? 0, 1);

        return view('reviews.my-reviews', compact('reviews', 'avgUserRating'));
    }
}