<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $fillable = [
        'courier_name',
        'service_name',
        'cost_per_kg',
        'estimated_days',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'cost_per_kg' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function calculateCost(int $totalWeightGrams): float
    {
        $kg = calculate_shipping_weight_kg($totalWeightGrams);
        return (float) $this->cost_per_kg * $kg;
    }

    public function getFullServiceNameAttribute(): string
    {
        return "{$this->courier_name} - {$this->service_name} ({$this->estimated_days})";
    }
}