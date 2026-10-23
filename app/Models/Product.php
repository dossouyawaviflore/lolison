<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'brand',
        'short_description',
        'description',
        'price',
        'sale_price',
        'sale_starts_at',
        'sale_ends_at',
        'manage_stock',
        'stock',
        'min_stock',
        'reserved_stock',
        'has_expiration',
        'stock_managed_by_batches',
        'weight',
        'views',
        'featured',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'sale_starts_at' => 'datetime',
        'sale_ends_at' => 'datetime',
        'featured' => 'boolean',
        'status' => 'boolean',
        'manage_stock' => 'boolean',
        'has_expiration' => 'boolean',
        'stock_managed_by_batches' => 'boolean',
    ];

    protected $appends = [
        'current_price',
        'is_on_sale',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
{
    return $this->hasOne(ProductImage::class)
        ->where('is_primary', true);
}

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(ProductBatch::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function getCurrentPriceAttribute()
    {
        if (
            $this->sale_price &&
            $this->sale_starts_at &&
            $this->sale_ends_at &&
            now()->between($this->sale_starts_at, $this->sale_ends_at)
        ) {
            return $this->sale_price;
        }

        return $this->price;
    }

    public function getIsOnSaleAttribute(): bool
    {
        return
            $this->sale_price &&
            $this->sale_starts_at &&
            $this->sale_ends_at &&
            now()->between($this->sale_starts_at, $this->sale_ends_at);
    }

    public function getPrimaryImageAttribute()
{
    return $this->images()
        ->where('is_primary', true)
        ->first();
}

public function scopeActive($query)
{
    return $query->where('status', true);
}

public function scopeFeatured($query)
{
    return $query->where('featured', true);
}

public function getAvailableStockAttribute(): int
{
    if ($this->stock_managed_by_batches) {
        return (int) $this->batches()->available()->notExpired()->sum('quantity_remaining');
    }

    $stock = (int) $this->stock;
    $reserved = (int) $this->reserved_stock;

    if ($reserved > $stock) {
        $reserved = $stock;
    }

    return max(0, $stock - $reserved);
}

public function getIsLowStockAttribute(): bool
{
    if (! $this->manage_stock) {
        return false;
    }

    return $this->available_stock <= (int) $this->min_stock;
}

public function getIsOutOfStockAttribute(): bool
{
    if (! $this->manage_stock) {
        return false;
    }

    return $this->available_stock <= 0;
}

    public function getHasExpiredBatchesAttribute(): bool
    {
        return $this->batches()->expired()->available()->exists();
    }
}

