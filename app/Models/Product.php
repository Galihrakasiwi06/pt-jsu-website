<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;
    
    // Category constants
    const CATEGORY_SILASE = 'silase';
    const CATEGORY_KONSENTRAT = 'konsentrat';
    const CATEGORY_FERMENTASI = 'fermentasi';
    const CATEGORY_SUPLEMEN = 'suplemen';
    const CATEGORY_PROBIOTIK = 'probiotik';
    const CATEGORY_MOLASES = 'molases';
    
    protected $fillable = [
        'code',
        'name',
        'feed_type',
        'crude_protein',
        'target_livestock',
        'form',
        'price',
        'description',
        'image',
        'category',
        'is_active',
        'stock_threshold',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];
    
    /**
     * Validation rules for product.
     */
    public static function validationRules(): array
    {
        return [
            'code' => 'required|string|max:50|unique:products,code',
            'name' => 'required|string|max:255',
            'feed_type' => 'nullable|string|max:100',
            'crude_protein' => 'nullable|string|max:50',
            'target_livestock' => 'nullable|string|max:255',
            'form' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'category' => 'required|in:silase,konsentrat,fermentasi,suplemen,probiotik,molases',
            'is_active' => 'boolean',
        ];
    }
    
    /**
     * Validation rules for updating product.
     */
    public static function updateValidationRules($id): array
    {
        return [
            'code' => 'required|string|max:50|unique:products,code,' . $id,
            'name' => 'required|string|max:255',
            'feed_type' => 'nullable|string|max:100',
            'crude_protein' => 'nullable|string|max:50',
            'target_livestock' => 'nullable|string|max:255',
            'form' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'category' => 'required|in:silase,konsentrat,fermentasi,suplemen,probiotik,molases',
            'is_active' => 'boolean',
        ];
    }
    
    /**
     * Get available categories.
     */
    public static function getCategories(): array
    {
        return [
            self::CATEGORY_SILASE => 'Silase',
            self::CATEGORY_KONSENTRAT => 'Konsentrat',
            self::CATEGORY_FERMENTASI => 'Pakan Fermentasi',
            self::CATEGORY_SUPLEMEN => 'Suplemen',
            self::CATEGORY_PROBIOTIK => 'Probiotik',
            self::CATEGORY_MOLASES => 'Molases',
        ];
    }

    /**
     * Get the stock batches for the product.
     */
    public function stockBatches(): HasMany
    {
        return $this->hasMany(StockBatch::class);
    }

    /**
     * Get the order items for the product.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the photos for the product.
     */
    public function photos(): HasMany
    {
        return $this->hasMany(ProductPhoto::class)->orderBy('sort_order');
    }

    /**
     * Get the primary photo for the product.
     */
    public function primaryPhoto(): HasOne
    {
        return $this->hasOne(ProductPhoto::class)->where('is_primary', true);
    }

    /**
     * Get the stock reports for the product.
     */
    public function stockReports(): HasMany
    {
        return $this->hasMany(StockReport::class);
    }

    /**
     * Get the primary photo URL.
     */
    public function getPrimaryPhotoUrlAttribute(): ?string
    {
        return $this->primaryPhoto?->medium_url;
    }

    /**
     * Get total available stock quantity.
     */
    public function getTotalStockAttribute(): int
    {
        return $this->stockBatches()->sum('quantity');
    }

    /**
     * Scope a query to only include active products.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get stock status based on current stock and threshold.
     */
    public function getStockStatusAttribute(): string
    {
        $currentStock = $this->total_stock;
        
        if ($currentStock <= 0) {
            return 'habis';
        }
        
        if ($currentStock <= $this->stock_threshold_value) {
            return 'kritis';
        }
        
        return 'ready';
    }

    /**
     * Get the stock threshold value (custom or default).
     */
    public function getStockThresholdValueAttribute(): int
    {
        return $this->stock_threshold ?? config('stock.default_threshold', 10);
    }

    /**
     * Scope to filter products by stock status.
     */
    public function scopeByStockStatus($query, string $status)
    {
        switch ($status) {
            case 'habis':
                return $query->whereHas('stockBatches', function($q) {
                    $q->havingRaw('SUM(quantity) <= 0');
                }, '=', 0)->orWhereDoesntHave('stockBatches');
                
            case 'kritis':
                return $query->whereHas('stockBatches', function($q) {
                    $q->havingRaw('SUM(quantity) > 0 AND SUM(quantity) <= COALESCE(products.stock_threshold, 10)');
                });
                
            case 'ready':
                return $query->whereHas('stockBatches', function($q) {
                    $q->havingRaw('SUM(quantity) > COALESCE(products.stock_threshold, 10)');
                });
                
            default:
                return $query;
        }
    }
}
