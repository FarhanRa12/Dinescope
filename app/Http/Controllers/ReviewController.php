<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // =========================================================================
    // WEB BLADE ROUTES
    // =========================================================================

    // Halaman Rating & Review (Semua Ulasan + Form Ulasan + Filter)
    public function index(Request $request)
    {
        $menus = Menu::orderBy('name')->get();

        $reviews = Review::with(['user', 'menu'])
            ->when($request->q_ulasan, function ($query, $s) {
                $query->where(function ($q) use ($s) {
                    $q->where('comment', 'like', "%{$s}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%"));
                });
            })
            ->when($request->bintang, fn ($q, $b) => $q->where('rating', $b))
            ->latest()
            ->get();

        $avgRating = round(Review::avg('rating') ?? 0, 1);
        $totalReviews = Review::count();

        return view('reviews.index', compact('reviews', 'menus', 'avgRating', 'totalReviews'));
    }

    // Simpan Ulasan & Rating Bintang 1-5 (Form Web)
    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_id'             => 'required|exists:menus,id',
            'rating'              => 'nullable|integer|min:1|max:5',
            'taste_rating'        => 'required_without:rating|nullable|integer|min:1|max:5',
            'presentation_rating' => 'required_without:rating|nullable|integer|min:1|max:5',
            'comment'             => 'required|string|max:500',
        ]);

        // Cegah ulasan ganda pada menu yang sama oleh akun yang sama
        $alreadyReviewed = Review::where('user_id', Auth::id())
            ->where('menu_id', $data['menu_id'])
            ->exists();

        if ($alreadyReviewed) {
            return back()->withErrors([
                'menu_id' => 'Kamu sudah pernah memberikan ulasan untuk menu ini.',
            ]);
        }

        $taste = $data['taste_rating'] ?? $data['rating'];
        $presentation = $data['presentation_rating'] ?? $data['rating'];
        $overallRating = $data['rating'] ?? (int) round(($taste + $presentation) / 2);

        Review::create([
            'user_id'             => Auth::id(),
            'menu_id'             => $data['menu_id'],
            'rating'              => $overallRating,
            'taste_rating'        => $taste,
            'presentation_rating' => $presentation,
            'comment'             => trim($data['comment']),
        ]);

        return back()->with('success', 'Ulasan dan rating Anda berhasil dikirim.');
    }

    // Halaman Riwayat Review Pengguna ("Ulasan saya")
    public function myReviews()
    {
        $reviews = Review::with('menu')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $avgUserRating = round($reviews->avg('rating') ?? 0, 1);
        $totalUserReviews = $reviews->count();

        return view('reviews.my-reviews', compact('reviews', 'avgUserRating', 'totalUserReviews'));
    }

    // =========================================================================
    // REST API ENDPOINTS (JSON)
    // =========================================================================

    // GET /api/reviews
    public function apiIndex(Request $request): JsonResponse
    {
        $reviews = Review::with(['user:id,name,avatar', 'menu:id,name,image'])
            ->when($request->menu_id, fn ($q, $menuId) => $q->where('menu_id', $menuId))
            ->when($request->bintang, fn ($q, $b) => $q->where('rating', $b))
            ->when($request->q_ulasan, function ($query, $s) {
                $query->where(function ($q) use ($s) {
                    $q->where('comment', 'like', "%{$s}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%"));
                });
            })
            ->latest()
            ->get()
            ->map(fn (Review $review) => [
                'id'                  => $review->id,
                'user_name'           => $review->user->name,
                'user_avatar'         => $review->user->avatar,
                'menu_id'             => $review->menu->id,
                'menu_name'           => $review->menu->name,
                'rating'              => $review->rating,
                'taste_rating'        => $review->taste_rating,
                'presentation_rating' => $review->presentation_rating,
                'comment'             => $review->comment,
                'time'                => $review->created_at->format('H:i'),
                'relative_time'       => $review->created_at->diffForHumans(),
            ]);

        return response()->json([
            'status' => 'success',
            'summary' => [
                'average_rating' => round((float) (Review::avg('rating') ?? 0), 1),
                'total_reviews'  => Review::count(),
            ],
            'data' => $reviews,
        ]);
    }

    // POST /api/reviews
    public function apiStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'menu_id'             => 'required|exists:menus,id',
            'rating'              => 'nullable|integer|min:1|max:5',
            'taste_rating'        => 'required_without:rating|nullable|integer|min:1|max:5',
            'presentation_rating' => 'required_without:rating|nullable|integer|min:1|max:5',
            'comment'             => 'required|string|max:500',
        ]);

        // Cegah ulasan ganda pada menu yang sama oleh akun yang sama
        $alreadyReviewed = Review::where('user_id', $request->user()->id)
            ->where('menu_id', $data['menu_id'])
            ->exists();

        if ($alreadyReviewed) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kamu sudah pernah memberikan ulasan untuk menu ini.',
            ], 422);
        }

        $taste = $data['taste_rating'] ?? $data['rating'];
        $presentation = $data['presentation_rating'] ?? $data['rating'];
        $overallRating = $data['rating'] ?? (int) round(($taste + $presentation) / 2);

        $review = Review::create([
            'user_id'             => $request->user()->id,
            'menu_id'             => $data['menu_id'],
            'rating'              => $overallRating,
            'taste_rating'        => $taste,
            'presentation_rating' => $presentation,
            'comment'             => trim($data['comment']),
        ]);

        // Hitung ulang rata-rata rating menu & restoran setelah ulasan tersimpan
        $menuStats = Review::where('menu_id', $data['menu_id'])
            ->selectRaw('COUNT(*) as total_reviews, COALESCE(AVG(rating), 0) as avg_rating')
            ->first();

        return response()->json([
            'status'  => 'success',
            'message' => 'Ulasan dan rating berhasil disimpan.',
            'data'    => [
                'review' => $review->load(['user:id,name', 'menu:id,name']),
                'menu_rating' => [
                    'menu_id'        => (int) $data['menu_id'],
                    'average_rating' => round((float) $menuStats->avg_rating, 1),
                    'total_reviews'  => (int) $menuStats->total_reviews,
                ],
                'restaurant_average_rating' => round((float) (Review::avg('rating') ?? 0), 1),
            ],
        ], 201);
    }

    // GET /api/user/reviews
    public function apiMyReviews(Request $request): JsonResponse
    {
        $reviews = Review::with('menu:id,name,image')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'contributions_count' => $reviews->count(),
                'average_rating'      => round((float) ($reviews->avg('rating') ?? 0), 1),
                'reviews'             => $reviews->map(fn (Review $review) => [
                    'id'                  => $review->id,
                    'menu_id'             => $review->menu->id,
                    'menu_name'           => $review->menu->name,
                    'menu_image'          => $review->menu->image,
                    'rating'              => $review->rating,
                    'taste_rating'        => $review->taste_rating,
                    'presentation_rating' => $review->presentation_rating,
                    'comment'             => $review->comment,
                    'time'                => $review->created_at->format('H:i'),
                    'relative_time'       => $review->created_at->diffForHumans(),
                ]),
            ],
        ]);
    }

    // GET /api/menus/{menu}/rating
    public function apiMenuStats(Menu $menu): JsonResponse
    {
        $menu->loadCount('reviews')->loadAvg('reviews', 'rating');

        return response()->json([
            'status' => 'success',
            'data'   => [
                'menu_id'        => $menu->id,
                'menu_name'      => $menu->name,
                'average_rating' => $menu->average_rating,
                'total_reviews'  => $menu->reviews_count,
            ],
        ]);
    }
}
