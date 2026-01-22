<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProductPhoto extends Model
{
    protected $fillable = [
        'product_id',
        'filename',
        'original_path',
        'medium_path',
        'thumbnail_path',
        'is_primary',
        'sort_order',
        'file_size',
        'mime_type'
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
        'file_size' => 'integer'
    ];

    /**
     * Get the product that owns the photo.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the URL for the original photo.
     */
    public function getOriginalUrlAttribute(): string
    {
        // Check if file exists before generating URL
        if (!Storage::disk('public')->exists($this->original_path)) {
            return url('file-storage/products/placeholder.svg');
        }
        
        return url('file-storage/' . $this->original_path);
    }

    /**
     * Get the URL for the medium photo.
     */
    public function getMediumUrlAttribute(): string
    {
        // Check if file exists before generating URL
        if (!Storage::disk('public')->exists($this->medium_path)) {
            return url('file-storage/products/placeholder.svg');
        }
        
        return url('file-storage/' . $this->medium_path);
    }

    /**
     * Get the URL for the thumbnail photo.
     */
    public function getThumbnailUrlAttribute(): string
    {
        // Check if file exists before generating URL
        if (!Storage::disk('public')->exists($this->thumbnail_path)) {
            return url('file-storage/products/placeholder.svg');
        }
        
        return url('file-storage/' . $this->thumbnail_path);
    }

    /**
     * Scope a query to only include primary photos.
     */
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    /**
     * Scope a query to order photos by sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
