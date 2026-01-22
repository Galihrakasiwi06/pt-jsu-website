<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'reported_by',
        'report_type',
        'message',
        'current_stock',
        'requested_quantity',
        'status',
        'acknowledged_by',
        'acknowledged_at',
        'admin_notes',
    ];

    protected $casts = [
        'acknowledged_at' => 'datetime',
    ];

    /**
     * Get the product that was reported.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user who reported the stock issue.
     */
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    /**
     * Get the admin who acknowledged the report.
     */
    public function acknowledger()
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    /**
     * Scope for pending reports.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for acknowledged reports.
     */
    public function scopeAcknowledged($query)
    {
        return $query->where('status', 'acknowledged');
    }

    /**
     * Scope for resolved reports.
     */
    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    /**
     * Get report type label.
     */
    public function getReportTypeLabelAttribute()
    {
        return match($this->report_type) {
            'out_of_stock' => 'Stok Habis',
            'low_stock' => 'Stok Menipis',
            'expired_stock' => 'Stok Kadaluarsa',
            default => 'Unknown'
        };
    }

    /**
     * Get status label.
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Menunggu',
            'acknowledged' => 'Diketahui Admin',
            'resolved' => 'Selesai',
            default => 'Unknown'
        };
    }

    /**
     * Get status color for UI.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'yellow',
            'acknowledged' => 'blue',
            'resolved' => 'green',
            default => 'gray'
        };
    }
}