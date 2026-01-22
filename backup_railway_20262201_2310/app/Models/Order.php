<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    // Payment status constants
    const PAYMENT_PENDING = 'pending';
    const PAYMENT_PAID = 'paid';
    const PAYMENT_FAILED = 'failed';
    
    // Order status constants
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';
    
    // Payment method constants
    const PAYMENT_QRIS = 'qris';
    const PAYMENT_CASH = 'cash';
    const PAYMENT_TRANSFER = 'transfer';
    const PAYMENT_OTHER = 'other';
    
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_phone',
        'customer_address',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'qris_merchant_name',
        'qris_nmid',
        'snap_token',
        'is_manual_entry',
        'period_type',
        'manual_entry_notes',
        'created_by',
        'paid_at',
        'payment_expired_at',
        'webhook_processed_at',
        'payment_confirmed_at',
        'last_webhook_signature',
        'version',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'is_manual_entry' => 'boolean',
        'paid_at' => 'datetime',
        'payment_expired_at' => 'datetime',
        'webhook_processed_at' => 'datetime',
        'payment_confirmed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * Validation rules for order.
     */
    public static function validationRules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:qris,cash,transfer,other',
            'payment_status' => 'in:pending,paid,failed',
            'order_status' => 'in:pending,processing,completed,cancelled',
        ];
    }
    
    /**
     * Get available payment methods.
     */
    public static function getPaymentMethods(): array
    {
        return [
            self::PAYMENT_QRIS => 'QRIS',
            self::PAYMENT_CASH => 'Cash',
            self::PAYMENT_TRANSFER => 'Transfer',
            self::PAYMENT_OTHER => 'Other',
        ];
    }
    
    /**
     * Get available payment statuses.
     */
    public static function getPaymentStatuses(): array
    {
        return [
            self::PAYMENT_PENDING => 'Pending',
            self::PAYMENT_PAID => 'Paid',
            self::PAYMENT_FAILED => 'Failed',
        ];
    }
    
    /**
     * Get available order statuses.
     */
    public static function getOrderStatuses(): array
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }

    /**
     * Get the order items for the order.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the audit logs for the order.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(SalesAuditLog::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get the user who created this order (for manual entries).
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Generate a unique order number.
     */
    public static function generateOrderNumber(): string
    {
        $prefix = 'JSU';
        $date = now()->format('Ymd');
        $random = strtoupper(substr(md5(uniqid()), 0, 6));
        return "{$prefix}-{$date}-{$random}";
    }

    /**
     * Mark order as paid.
     */
    public function markAsPaid(): void
    {
        $this->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);
    }

    /**
     * Scope a query to only include paid orders.
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    /**
     * Scope a query to filter by order status.
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('order_status', $status);
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include manual entries.
     */
    public function scopeManualEntries($query)
    {
        return $query->where('is_manual_entry', true);
    }

    /**
     * Scope a query to only include online orders.
     */
    public function scopeOnlineOrders($query)
    {
        return $query->where('is_manual_entry', false);
    }

    /**
     * Check if this is a manual entry.
     */
    public function isManualEntry(): bool
    {
        return $this->is_manual_entry === true;
    }

    /**
     * Check if payment is pending.
     */
    public function isPending(): bool
    {
        return $this->payment_status === self::PAYMENT_PENDING;
    }

    /**
     * Check if payment is completed.
     */
    public function isPaid(): bool
    {
        return $this->payment_status === self::PAYMENT_PAID;
    }

    /**
     * Mark webhook as processed.
     */
    public function markAsWebhookProcessed(string $signature): void
    {
        $this->update([
            'webhook_processed_at' => now(),
            'last_webhook_signature' => $signature,
        ]);
    }

    /**
     * Check if webhook with this signature was already processed.
     */
    public function isWebhookAlreadyProcessed(string $signature): bool
    {
        return $this->last_webhook_signature === $signature;
    }

    /**
     * Update with optimistic locking to prevent concurrent modifications
     */
    public function updateWithOptimisticLocking(array $attributes): bool
    {
        $currentVersion = $this->version;
        $attributes['version'] = $currentVersion + 1;
        
        $updated = $this->where('id', $this->id)
                       ->where('version', $currentVersion)
                       ->update($attributes);
        
        if ($updated) {
            // Refresh the model with new data
            $this->refresh();
            return true;
        }
        
        return false; // Version conflict - another process updated the record
    }

    /**
     * Check if order has version conflicts (for concurrent update detection)
     */
    public function hasVersionConflict(int $expectedVersion): bool
    {
        return $this->version !== $expectedVersion;
    }

    /**
     * Get current version for optimistic locking
     */
    public function getCurrentVersion(): int
    {
        return $this->version ?? 1;
    }
}
