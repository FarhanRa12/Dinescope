<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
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
            ->when($request->q, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->category, fn ($q, $catId) => $q->where('category_id', $catId))
            ->when($request->rating, function ($query, $minRating) {
                $query->where(function ($sub) {
                    $sub->selectRaw('AVG(rating)')
                        ->from('reviews')
                        ->whereColumn('reviews.menu_id', 'menus.id');
                }, '>=', $minRating);
            })
            ->latest()
            ->get();

        $reviews = Review::with(['user', 'menu'])
            ->when($request->q_ulasan, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('comment', 'like', "%{$search}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->bintang, fn ($q, $star) => $q->where('rating', $star))
            ->latest()
            ->get();

        return view('menus.index', compact('menus', 'categories', 'reviews'));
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
