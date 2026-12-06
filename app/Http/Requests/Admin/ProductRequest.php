<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        $rules = [
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['required', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:180'],
            'sku' => ['required', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($productId)],
            'short_description' => ['nullable', 'string', 'max:300'],
            'description' => ['required', 'string'],
            'base_price' => ['required', 'numeric', 'min:1000'],
            'discount_price' => ['nullable', 'numeric', 'min:0', 'lt:base_price'],
            'discount_start' => ['nullable', 'date'],
            'discount_end' => ['nullable', 'date', 'after_or_equal:discount_start'],
            'weight_grams' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        // Saat tambah produk baru, wajib minimal 1 varian (Warna & Kapasitas RAM/ROM)
        if ($this->isMethod('POST')) {
            $rules['variants'] = ['required', 'array', 'min:1'];
            $rules['variants.*.sku_variant'] = ['required', 'string', 'max:80', 'distinct', 'unique:product_variants,sku_variant'];
            $rules['variants.*.color_name'] = ['required', 'string', 'max:60'];
            $rules['variants.*.color_hex'] = ['nullable', 'string', 'max:20'];
            $rules['variants.*.size_or_capacity'] = ['required', 'string', 'max:60'];
            $rules['variants.*.price_adjustment'] = ['nullable', 'numeric'];
            $rules['variants.*.stock'] = ['required', 'integer', 'min:0'];
            $rules['variants.*.min_stock_alert'] = ['nullable', 'integer', 'min:0'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'discount_price.lt' => 'Harga diskon harus lebih rendah daripada harga normal.',
            'variants.required' => 'Minimal harus ada 1 varian (Warna & Kapasitas RAM/ROM).',
            'variants.*.sku_variant.unique' => 'Kode SKU varian sudah digunakan oleh produk lain.',
        ];
    }
}