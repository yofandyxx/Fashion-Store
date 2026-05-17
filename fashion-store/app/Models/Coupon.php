<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'value',
        'min_spend',
        'max_discount',
        'start_date',
        'end_date',
        'usage_limit',
        'used_count',
        'applicable_categories',
        'applicable_products',
        'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_spend' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'applicable_categories' => 'array',
        'applicable_products' => 'array',
        'is_active' => 'boolean',
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function isValidForSubtotal(float $subtotal): bool
    {
        if (! $this->is_active || now()->toDateString() < $this->start_date->toDateString() || now()->toDateString() > $this->end_date->toDateString()) {
            return false;
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return $this->min_spend === null || $subtotal >= (float) $this->min_spend;
    }

    public function discountFor(float $subtotal): float
    {
        $discount = $this->type === 'fixed'
            ? (float) $this->value
            : $subtotal * ((float) $this->value / 100);

        if ($this->max_discount !== null) {
            $discount = min($discount, (float) $this->max_discount);
        }

        return min($discount, $subtotal);
    }
}
