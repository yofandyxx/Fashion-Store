<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'short_description',
        'price', 'sale_price', 'stock', 'sku', 'image', 'gallery',
        'sizes', 'colors', 'tags', 'is_featured', 'is_active', 'views'
    ];

    protected $casts = [
        'gallery' => 'array',
        'sizes' => 'array',
        'colors' => 'array',
        'tags' => 'array',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (blank($product->slug)) {
                $product->slug = Str::slug($product->name);
            }

            if (blank($product->sku)) {
                $product->sku = 'PRD-' . strtoupper(Str::random(8));
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function flashSales()
    {
        return $this->belongsToMany(FlashSale::class, 'flash_sale_products')
            ->withPivot(['sale_price', 'quantity_limit', 'sold_count'])
            ->withTimestamps();
    }

    public function getFinalPriceAttribute()
    {
        return $this->sale_price && $this->sale_price < $this->price
            ? $this->sale_price
            : $this->price;
    }

    public function getIsOnSaleAttribute()
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    public function getDiscountPercentageAttribute()
    {
        if ($this->is_on_sale && (float) $this->price > 0) {
            return round((($this->price - $this->sale_price) / $this->price) * 100);
        }

        return 0;
    }

    public function getStockStatusAttribute()
    {
        if ($this->stock > 10) {
            return 'In Stock';
        }

        if ($this->stock > 0) {
            return 'Low Stock';
        }

        return 'Out of Stock';
    }
}
