<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VariantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $variantId = $this->route('variant')?->id;

        return [
            'sku_variant' => ['required', 'string', 'max:80', Rule::unique('product_variants', 'sku_variant')->ignore($variantId)],
            'color_name' => ['required', 'string', 'max:60'],
            'color_hex' => ['nullable', 'string', 'max:20'],
            'size_or_capacity' => ['required', 'string', 'max:60'],
            'price_adjustment' => ['nullable', 'numeric'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'min_stock_alert' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}