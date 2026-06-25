<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer|min:0',
            'status'      => 'required|in:active,inactive,draft',
            'image'       => 'nullable|image|mimes:jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'name.unique'   => 'Nama produk sudah digunakan.',
            'price.required'=> 'Harga produk wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'image.image'   => 'File harus berupa gambar.',
            'image.max'     => 'Ukuran gambar maksimal 2MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => str($this->name)->slug()]);
    }
}
