<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'batch_number',
        'received_at',
        'expiration_date',
        'quantity_initial',
        'quantity_remaining',
        'purchase_cost',
        'supplier',
        'is_legacy',
    ];

    protected $casts = [
        'received_at' => 'date',
        'expiration_date' => 'date',
        'purchase_cost' => 'decimal:2',
        'is_legacy' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function orderItemBatches(): HasMany
    {
        return $this->hasMany(OrderItemBatch::class);
    }

    public function scopeNotExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expiration_date')
              ->orWhereDate('expiration_date', '>=', now()->toDateString());
        });
    }

    public function scopeAvailable($query)
    {
        return $query->where('quantity_remaining', '>', 0);
    }

    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiration_date')
            ->whereDate('expiration_date', '<', now()->toDateString());
    }

    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->whereNotNull('expiration_date')
            ->whereDate('expiration_date', '>=', now()->toDateString())
            ->whereDate('expiration_date', '<=', now()->addDays($days)->toDateString());
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiration_date !== null
            && $this->expiration_date->lt(now()->startOfDay());
    }

    public function getDaysUntilExpirationAttribute(): ?int
    {
        if ($this->expiration_date === null) {
            return null;
        }

        return (int) now()->startOfDay()->diffInDays($this->expiration_date->startOfDay(), false);
    }

    public function getExpirationLevelAttribute(): string
    {
        if ($this->expiration_date === null) {
            return 'none';
        }

        $days = $this->days_until_expiration;

        if ($days < 0) {
            return 'expired';
        }
        if ($days <= 7) {
            return 'critical';
        }
        if ($days <= 30) {
            return 'warning';
        }

        return 'ok';
    }
}
