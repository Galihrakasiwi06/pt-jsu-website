<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'entry_date',
        'expiry_date',
        'package_size',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'expiry_date' => 'date',
        'quantity' => 'integer',
    ];
    
    /**
     * Validation rules for stock batch.
     */
    public static function validationRules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0',
            'entry_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:entry_date',
            'package_size' => 'required|in:7kg,20kg,40kg,50kg',
        ];
    }

    /**
     * Get the product that owns the stock batch.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Check if the batch is expired.
     */
    public function isExpired(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isPast();
    }

    /**
     * Check if the batch is expiring soon (within days).
     */
    public function isExpiringSoon(int $days = 30): bool
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->diffInDays(now()) <= $days && !$this->isExpired();
    }
}
