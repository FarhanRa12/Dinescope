<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    /**
     * Menampilkan seluruh kategori.
     * Dapat diakses oleh pengunjung.
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = Category::query()
            ->withCount('menus')
            ->orderBy('nama_kategori')
            ->paginate(10);

        return CategoryResource::collection($categories);
    }

    /**
     * Menyimpan kategori baru.
     * Hanya dapat dilakukan oleh Admin.
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = Category::create(
            $request->validated()
        );

        $category->loadCount('menus');

        return (new CategoryResource($category))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail kategori.
     * Dapat diakses oleh pengunjung.
     */
    public function show(Category $category): CategoryResource
    {
        $category->loadCount('menus');

        return new CategoryResource($category);
    }

    /**
     * Memperbarui kategori.
     * Hanya dapat dilakukan oleh Admin.
     */
    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ): CategoryResource {
        $category->update($request->validated());

        $category->refresh()->loadCount('menus');

        return new CategoryResource($category);
    }

    /**
     * Menghapus kategori.
     * Hanya dapat dilakukan oleh Admin.
     */
    public function destroy(Category $category): JsonResponse
    {
        Gate::authorize('delete', $category);

        $deleted = DB::transaction(function () use ($category) {
            $lockedCategory = Category::query()
                ->whereKey($category->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            // Cegah penghapusan kategori yang masih memiliki menu.
            if ($lockedCategory->menus()->exists()) {
                return false;
            }

            $lockedCategory->delete();

            return true;
        });

        if (! $deleted) {
            return response()->json([
                'message' => 'Kategori tidak dapat dihapus karena masih memiliki menu.',
            ], 409);
        }

        return response()->json([
            'message' => 'Kategori berhasil dihapus.',
        ], 200);
    }
}