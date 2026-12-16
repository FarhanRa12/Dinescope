<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh memperbarui menu.
     */
    public function authorize(): bool
    {
        return $this->user()?->can(
            'update',
            $this->route('menu')
        ) ?? false;
    }

    /**
     * Aturan validasi data menu.
     */
    public function rules(): array
    {
        if ($this->isMethod('PUT')) {
            return [
                'category_id' => ['required', 'integer', 'exists:categories,id'],
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'price' => ['required', 'integer', 'min:0'],
                'is_available' => ['sometimes', 'boolean'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ];
        }

        return [
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'required', 'integer', 'min:0'],
            'is_available' => ['sometimes', 'boolean'],
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Pesan kesalahan validasi.
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.integer' => 'Kategori harus berupa angka yang valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.string' => 'Nama menu harus berupa teks.',
            'name.max' => 'Nama menu maksimal 255 karakter.',
            'description.string' => 'Deskripsi menu harus berupa teks.',
            'price.required' => 'Harga menu wajib diisi.',
            'price.integer' => 'Harga menu harus berupa angka bulat.',
            'price.min' => 'Harga menu tidak boleh negatif.',
            'is_available.boolean' => 'Status ketersediaan harus berupa nilai boolean.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    /**
     * Nama atribut untuk pesan validasi.
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'kategori',
            'name' => 'nama menu',
            'description' => 'deskripsi',
            'price' => 'harga',
            'is_available' => 'status ketersediaan',
            'image' => 'gambar',
        ];
    }
}
