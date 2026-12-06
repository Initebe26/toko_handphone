<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'sku_variant',
        'color_name',
        'color_hex',
        'size_or_capacity',
        'price_adjustment',
        'stock',
        'min_stock_alert',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_adjustment' => 'decimal:2',
            'stock' => 'integer',
            'min_stock_alert' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function stockMutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }

    public function getFinalPriceAttribute(): float
    {
        $base = $this->product ? $this->product->effective_price : 0;
        return max(0, (float) $base + (float) $this->price_adjustment);
    }

    public function getFullVariantNameAttribute(): string
    {
        return "{$this->color_name} - {$this->size_or_capacity}";
    }

    public function isLowStock(): bool
    {
        return $this->stock > 0 && $this->stock <= $this->min_stock_alert;
    }
}