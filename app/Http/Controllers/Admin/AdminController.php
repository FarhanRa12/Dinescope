<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalMenu = Schema::hasTable('menus') ? DB::table('menus')->count() : 0;
        $totalPengguna = User::where('role', '!=', 'admin')->count();
        $totalUlasan = Schema::hasTable('reviews') ? DB::table('reviews')->count() : 0;

        $avgRating = 0;
        if (Schema::hasTable('reviews') && $totalUlasan > 0) {
            $ratingCol = Schema::hasColumn('reviews', 'rating') ? 'rating' : 'taste_rating';
            $avgRating = round(DB::table('reviews')->avg($ratingCol), 1);
        }

        $chartLabels = ['Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $chartData = array_fill(0, 8, 0);

        if (Schema::hasTable('reviews')) {
            $monthly = DB::table('reviews')
                ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
                ->whereYear('created_at', date('Y'))
                ->whereBetween(DB::raw('MONTH(created_at)'), [5, 12])
                ->groupBy('bulan')
                ->pluck('total', 'bulan');

            foreach ($monthly as $bulan => $total) {
                $chartData[$bulan - 5] = $total;
            }
        }

        return view('admin.dashboard', compact(
            'totalMenu',
            'totalPengguna',
            'totalUlasan',
            'avgRating',
            'chartLabels',
            'chartData'
        ));
    }

    public function menus(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $menus = Menu::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->get();

        $categories = Category::orderBy('nama_kategori')->get();

        $totalMenu = Menu::count();
        $tersedia = Menu::where('is_available', true)->count();
        $tidakTersedia = Menu::where('is_available', false)->count();

        return view('admin.menu', compact(
            'menus',
            'categories',
            'totalMenu',
            'tersedia',
            'tidakTersedia',
            'search'
        ));
    }

    public function storeMenu(Request $request)
    {
        $validated = $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'name'         => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'description'  => 'nullable|string',
            'is_available' => 'required|boolean',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        Menu::create([
            'category_id'  => $validated['category_id'],
            'name'         => $validated['name'],
            'price'        => $validated['price'],
            'description'  => $validated['description'] ?? null,
            'is_available' => $request->boolean('is_available'),
            'image'        => $imagePath,
        ]);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    public function updateMenu(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'name'         => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'description'  => 'nullable|string',
            'is_available' => 'required|boolean',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'category_id'  => $validated['category_id'],
            'name'         => $validated['name'],
            'price'        => $validated['price'],
            'description'  => $validated['description'] ?? null,
            'is_available' => $request->boolean('is_available'),
        ];

        if ($request->hasFile('image')) {
            if ($menu->image && !str_starts_with($menu->image, 'http') && Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Data menu berhasil diperbarui!');
    }

    public function destroyMenu($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->image && !str_starts_with($menu->image, 'http') && Storage::disk('public')->exists($menu->image)) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil dihapus!');
    }

    public function users(Request $request)
    {
        $search = $request->query('q');
        $users = User::where('role', '!=', 'admin')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->get();

        return view('admin.pengguna', compact('users', 'search'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::where('role', '!=', 'admin')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroyUser($id)
    {
        $user = User::where('role', '!=', 'admin')->findOrFail($id);
        $user->delete();
        return back()->with('success', 'Akun pengguna berhasil dihapus!');
    }

    public function reviews()
    {
        $reviews = collect();
        if (Schema::hasTable('reviews')) {
            $reviews = DB::table('reviews')
                ->leftJoin('users', 'reviews.user_id', '=', 'users.id')
                ->leftJoin('menus', 'reviews.menu_id', '=', 'menus.id')
                ->select('reviews.*', 'users.name as user_name', 'menus.name as menu_name')
                ->orderByDesc('reviews.created_at')
                ->get();
        }

        return view('admin.ulasan', compact('reviews'));
    }
}