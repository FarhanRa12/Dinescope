<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh memperbarui kategori.
     */
    public function authorize(): bool
    {
        return $this->user()?->can(
            'update',
            $this->route('category')
        ) ?? false;
    }

    /**
     * Aturan validasi data kategori.
     */
    public function rules(): array
    {
        if ($this->isMethod('PUT')) {
            return [
                'nama_kategori' => [
                    'required',
                    'string',
                    'max:255',
                ],
            ];
        }

        return [
            'nama_kategori' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],
        ];
    }

    /**
     * Pesan kesalahan validasi.
     */
    public function messages(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.string' => 'Nama kategori harus berupa teks.',
            'nama_kategori.max' => 'Nama kategori maksimal 255 karakter.',
        ];
    }

    /**
     * Nama atribut untuk pesan validasi.
     */
    public function attributes(): array
    {
        return [
            'nama_kategori' => 'nama kategori',
        ];
    }
}