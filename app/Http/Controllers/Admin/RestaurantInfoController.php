<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateRestaurantInfoRequest;
use App\Models\RestaurantInfo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RestaurantInfoController extends Controller
{
    /**
     * Menampilkan form edit informasi restoran utama.
     */
    public function edit(): View
    {
        $restaurantInfo = RestaurantInfo::first() ?? new RestaurantInfo;

        Gate::authorize('update', $restaurantInfo);

        return view('admin.restaurant-info.edit', compact('restaurantInfo'));
    }

    /**
     * Memperbarui informasi restoran utama.
     */
    public function update(UpdateRestaurantInfoRequest $request): RedirectResponse
    {
        $restaurantInfo = RestaurantInfo::first() ?? new RestaurantInfo;
        $data = $request->validated();

        $oldInterior = $restaurantInfo->interior_image;
        $oldExterior = $restaurantInfo->exterior_image;
        $deleteOldInterior = false;
        $deleteOldExterior = false;

        if ($request->hasFile('interior_image')) {
            $data['interior_image'] = $request->file('interior_image')->store('restaurant', 'public');
            $deleteOldInterior = true;
        }

        if ($request->hasFile('exterior_image')) {
            $data['exterior_image'] = $request->file('exterior_image')->store('restaurant', 'public');
            $deleteOldExterior = true;
        }

        $restaurantInfo->fill($data);
        $restaurantInfo->save();

        if ($deleteOldInterior) {
            $this->deletePublicImage($oldInterior);
        }

        if ($deleteOldExterior) {
            $this->deletePublicImage($oldExterior);
        }

        return redirect()
            ->route('admin.restaurant-info.edit')
            ->with('success', 'Informasi restoran berhasil diperbarui.');
    }

    /**
     * Menghapus file gambar restoran pada folder restaurant/ di disk public.
     */
    private function deletePublicImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'restaurant/') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
