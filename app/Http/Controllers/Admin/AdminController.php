<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
        $search = $request->query('q');
        $menus = collect();
        $totalMenu = 0;
        $tersedia = 0;
        $tidakTersedia = 0;

        if (Schema::hasTable('menus')) {
            $totalMenu = DB::table('menus')->count();

            if (Schema::hasColumn('menus', 'is_available')) {
                $tersedia = DB::table('menus')->where('is_available', true)->count();
                $tidakTersedia = DB::table('menus')->where('is_available', false)->count();
            } else {
                $tersedia = $totalMenu;
            }

            $query = DB::table('menus');
            if ($search) {
                $query->where('name', 'like', "%{$search}%");
            }
            $menus = $query->orderByDesc('id')->get();
        }

        return view('admin.menu', compact('menus', 'totalMenu', 'tersedia', 'tidakTersedia', 'search'));
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_available' => 'required|boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('menus', 'category_id')) {
            $categoryId = $request->input('category_id')
                ?? (Schema::hasTable('categories') ? DB::table('categories')->value('id') : null);
            if ($categoryId) {
                $data['category_id'] = $categoryId;
            }
        }
        if (Schema::hasColumn('menus', 'is_available')) {
            $data['is_available'] = $request->is_available;
        }
        if (Schema::hasColumn('menus', 'image') && $imagePath) {
            $data['image'] = $imagePath;
        }

        DB::table('menus')->insert($data);

        return back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function updateMenu(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_available' => 'required|boolean',
        ]);

        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('menus', 'is_available')) {
            $data['is_available'] = $request->is_available;
        }

        DB::table('menus')->where('id', $id)->update($data);

        return back()->with('success', 'Data menu berhasil diperbarui!');
    }

    public function destroyMenu($id)
    {
        DB::table('menus')->where('id', $id)->delete();
        return back()->with('success', 'Menu berhasil dihapus!');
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