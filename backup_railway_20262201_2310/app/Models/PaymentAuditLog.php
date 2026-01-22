<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentAuditLog extends Model
{
    protected $fillable = [
        'order_id',
        'old_payment_status',
        'new_payment_status',
        'old_order_status',
        'new_order_status',
        'webhook_signature',
        'processed_at',
        'processing_duration_ms',
        'webhook_data',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'webhook_data' => 'array',
    ];

    /**
     * Get the order that this audit log belongs to.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
