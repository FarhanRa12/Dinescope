<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\RestaurantInfo;
use App\Models\Review;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $menus = Menu::with('category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->q;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('rating'), function ($query) use ($request) {
                $min = (int) $request->rating;
                $max = $min + 1;
                $avgSubquery = 'COALESCE((SELECT AVG(rating) FROM reviews WHERE reviews.menu_id = menus.id), 0)';

                $query->whereRaw("{$avgSubquery} >= ? AND {$avgSubquery} < ?", [$min, $max]);
            })
            ->orderBy('category_id', 'asc')
            ->latest()
            ->get();

        $reviews = Review::with(['user', 'menu'])
            ->when($request->filled('q_ulasan'), function ($query) use ($request) {
                $search = $request->q_ulasan;
                $query->where(function ($q) use ($search) {
                    $q->where('comment', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('bintang'), fn ($q) => $q->where('rating', $request->bintang))
            ->latest()
            ->get();

        $restaurantInfo = RestaurantInfo::first();

        return view('menus.index', compact('menus', 'categories', 'reviews', 'restaurantInfo'));
    }

    public function show(Menu $menu)
    {
        $menu->load(['category', 'reviews.user'])->loadCount('reviews')->loadAvg('reviews', 'rating');

        $menus = Menu::orderBy('name')->get();

        $relatedMenus = Menu::with('category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->take(4)
            ->get();

        return view('menus.show', compact('menu', 'menus', 'relatedMenus'));
    }
}