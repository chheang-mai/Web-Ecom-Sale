<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'qty',
        'regular_price',
        'sales_price',
        'thumbnail',
        'category_id',
        'color',
        'size',
        'description',
        'views'
    ];

    /**
     * Get the category that owns the product
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the order items for the product
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the reviews for the product
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    /**
     * Check if product is on sale
     */
    public function isOnSale(): bool
    {
        return $this->sales_price > 0 && $this->sales_price < $this->regular_price;
    }

    /**
     * Calculate discount percentage
     */
    public function discountPercentage(): float
    {
        if (!$this->isOnSale()) {
            return 0;
        }

        return round((($this->regular_price - $this->sales_price) / $this->regular_price) * 100, 2);
    }

    /**
     * Get available colors as array
     */
    public function getColorsAttribute(): array
    {
        return $this->color ? array_map('trim', explode(',', $this->color)) : [];
    }

    /**
     * Get available sizes as array
     */
    public function getSizesAttribute(): array
    {
        return $this->size ? array_map('trim', explode(',', $this->size)) : [];
    }

    /**
     * Get the current price (sale or regular)
     */
    public function getCurrentPriceAttribute(): float
    {
        return $this->isOnSale() ? $this->sales_price : $this->regular_price;
    }

    /**
     * Scope for products on sale
     */
    public function scopeOnSale($query)
    {
        return $query->where('sales_price', '>', 0)
                    ->whereColumn('sales_price', '<', 'regular_price');
    }

    /**
     * Scope for available products
     */
    public function scopeAvailable($query)
    {
        return $query->where('qty', '>', 0);
    }
}