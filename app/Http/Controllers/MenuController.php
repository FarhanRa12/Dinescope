<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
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
            ->when($request->category, fn($q, $catId) => $q->where('category_id', $catId))
            ->when($request->rating, fn($q, $minRating) => $q->having('reviews_avg_rating', '>=', $minRating))
            ->latest()
            ->get();

        return view('menus.index', compact('menus', 'categories'));
    }

    public function show(Menu $menu)
    {
        $menu->load(['category', 'reviews'])->loadCount('reviews')->loadAvg('reviews', 'rating');

        $relatedMenus = Menu::with('category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->take(4)
            ->get();

        return view('menus.show', compact('menu', 'relatedMenus'));
    }
}