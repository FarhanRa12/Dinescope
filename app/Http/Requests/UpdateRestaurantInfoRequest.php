<?php

namespace App\Http\Requests;

use App\Models\RestaurantInfo;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRestaurantInfoRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh memperbarui informasi restoran.
     */
    public function authorize(): bool
    {
        $restaurantInfo = RestaurantInfo::first() ?? new RestaurantInfo;

        return $this->user()?->can('update', $restaurantInfo) ?? false;
    }

    /**
     * Aturan validasi data informasi restoran.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'weekend_hours' => ['nullable', 'string', 'max:255'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
            'interior_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'exterior_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Pesan kesalahan validasi.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama restoran wajib diisi.',
            'name.max' => 'Nama restoran maksimal 255 karakter.',
            'address.required' => 'Alamat restoran wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'facilities.array' => 'Daftar fasilitas harus berupa array.',
            'facilities.*.string' => 'Setiap fasilitas harus berupa teks.',
            'is_active.boolean' => 'Status aktif harus berupa nilai boolean.',
            'interior_image.image' => 'Foto interior harus berupa gambar.',
            'interior_image.mimes' => 'Format foto interior harus JPG, JPEG, PNG, atau WEBP.',
            'interior_image.max' => 'Ukuran foto interior maksimal 2 MB.',
            'exterior_image.image' => 'Foto eksterior harus berupa gambar.',
            'exterior_image.mimes' => 'Format foto eksterior harus JPG, JPEG, PNG, atau WEBP.',
            'exterior_image.max' => 'Ukuran foto eksterior maksimal 2 MB.',
        ];
    }
}
