<?php

namespace App\Http\Requests;

use App\Models\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    
    public function rules(): array
    {
        return [
            'product_type_id' => 'exists:product_types,id',
            'name' => 'string|required|max:255',
            'price' => 'numeric|required|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages() {
        return [
            'product_type_id.required' => 'Jenis produk harus dipilih.',
            'product_type_id.exists'   => 'Jenis produk tidak valid.',
            'name.required'           => 'Nama produk wajib diisi.',
            'price.required'          => 'Harga produk wajib diisi.',
            'stock.required'          => 'Stok produk wajib diisi.',
            'image.image'             => 'File harus berupa gambar.',
            'image.mimes'             => 'Gambar hanya boleh JPG, JPEG, atau PNG.',
            'image.max'               => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
