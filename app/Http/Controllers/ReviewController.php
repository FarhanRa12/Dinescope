<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Menu $menu)
    {
        // Admin hanya memantau, tidak boleh memberi ulasan
        if (($request->user()->role ?? 'user') === 'admin') {
            return back()->with('error', 'Admin tidak dapat memberi ulasan.');
        }

        $data = $request->validate([
            'rating_rasa'      => 'required|integer|between:1,5',
            'rating_penyajian' => 'required|integer|between:1,5',
            'komentar'         => 'nullable|string|max:1000',
        ], [
            'rating_rasa.required'      => 'Pilih bintang untuk rasa dan kualitas menu.',
            'rating_penyajian.required' => 'Pilih bintang untuk penyajian menu.',
        ]);

        if ($menu->reviews()->where('user_id', $request->user()->id)->exists()) {
            return back()->with('error', 'Kamu sudah memberi ulasan untuk menu ini.');
        }

        $menu->reviews()->create($data + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Ulasan berhasil dikirim!');
    }

    public function index(Request $request)
    {
        $reviews = Review::with('user')
            ->when($request->filled('q'), fn ($q) =>
                $q->where('komentar', 'like', '%' . $request->q . '%'))
            ->when($request->filled('rating'), fn ($q) =>
                $q->whereRaw('ROUND((rating_rasa + rating_penyajian) / 2) = ?', [(int) $request->rating]))
            ->latest()
            ->get();

        return view('reviews.index', compact('reviews'));
    }
}