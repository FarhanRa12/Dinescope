<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Http\Resources\MenuResource;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Menampilkan daftar menu dengan pagination dan filter opsional.
     * Dapat diakses oleh pengunjung.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $menus = Menu::query()
            ->with('category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->string('q')->toString();

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->when($request->has('is_available') && $request->input('is_available') !== '', function ($query) use ($request) {
                $isAvailable = filter_var($request->input('is_available'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

                if ($isAvailable !== null) {
                    $query->where('is_available', $isAvailable);
                }
            })
            ->latest()
            ->paginate(10);

        return MenuResource::collection($menus);
    }

    /**
     * Menyimpan menu baru.
     * Hanya dapat dilakukan oleh Admin.
     */
    public function store(StoreMenuRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu = Menu::create($data);

        $menu->load('category')
            ->loadCount('reviews')
            ->loadAvg('reviews', 'rating');

        return (new MenuResource($menu))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail menu.
     * Dapat diakses oleh pengunjung.
     */
    public function show(Menu $menu): MenuResource
    {
        $menu->load('category')
            ->loadCount('reviews')
            ->loadAvg('reviews', 'rating');

        return new MenuResource($menu);
    }

    /**
     * Memperbarui menu.
     * Hanya dapat dilakukan oleh Admin.
     */
    public function update(UpdateMenuRequest $request, Menu $menu): MenuResource
    {
        $data = $request->validated();
        $oldImage = $menu->image;
        $shouldDeleteOldImage = false;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
            $shouldDeleteOldImage = true;
        } elseif (array_key_exists('image', $data) && $data['image'] === null) {
            $shouldDeleteOldImage = true;
        }

        $menu->update($data);

        if ($shouldDeleteOldImage) {
            $this->deletePublicImage($oldImage);
        }

        $menu->refresh()
            ->load('category')
            ->loadCount('reviews')
            ->loadAvg('reviews', 'rating');

        return new MenuResource($menu);
    }

    /**
     * Menghapus menu.
     * Hanya dapat dilakukan oleh Admin.
     */
    public function destroy(Menu $menu): JsonResponse
    {
        Gate::authorize('delete', $menu);

        $imagePath = $menu->image;
        $menu->delete();

        $this->deletePublicImage($imagePath);

        return response()->json([
            'message' => 'Menu berhasil dihapus.',
        ], 200);
    }

    /**
     * Menghapus file gambar menu pada folder menus/ di disk public jika tersedia.
     */
    private function deletePublicImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'menus/') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
