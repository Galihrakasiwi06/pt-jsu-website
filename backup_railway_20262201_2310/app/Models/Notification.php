<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'message',
        'data',
        'user_id',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Get the user that owns the notification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Scope for unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope for specific notification type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Get formatted time ago.
     */
    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Check if notification is read.
     */
    public function isRead(): bool
    {
        return $this->is_read;
    }

    /**
     * Mark all notifications as read for a specific user.
     */
    public static function markAllAsReadForUser(int $userId): int
    {
        return static::where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Get unread notification count for a specific user.
     */
    public static function getUnreadCountForUser(int $userId): int
    {
        return static::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get unread notifications for a specific user with limit.
     */
    public static function getUnreadForUser(int $userId, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('user_id', $userId)
            ->where('is_read', false)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Mark notification as read and return success status.
     */
    public function markAsReadSafely(): bool
    {
        try {
            $this->markAsRead();
            return true;
        } catch (\Exception $e) {
            \Log::error('Error marking notification as read', [
                'notification_id' => $this->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Get notification type label for display.
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'stock_alert' => 'Peringatan Stok',
            'staff_report' => 'Laporan Staff',
            'system_alert' => 'Peringatan Sistem',
            default => 'Notifikasi'
        };
    }

    /**
     * Get notification priority based on type and data.
     */
    public function getPriorityAttribute(): string
    {
        if ($this->type === 'stock_alert') {
            $status = $this->data['status'] ?? 'normal';
            return match($status) {
                'habis' => 'high',
                'kritis' => 'medium',
                'menipis' => 'low',
                default => 'normal'
            };
        }

        if ($this->type === 'staff_report') {
            $reportType = $this->data['report_type'] ?? 'normal';
            return match($reportType) {
                'out_of_stock' => 'high',
                'low_stock' => 'medium',
                default => 'normal'
            };
        }

        return 'normal';
    }

    /**
     * Scope for high priority notifications.
     */
    public function scopeHighPriority($query)
    {
        return $query->where(function($q) {
            $q->where('type', 'stock_alert')
              ->whereJsonContains('data->status', 'habis')
              ->orWhere(function($subQ) {
                  $subQ->where('type', 'staff_report')
                       ->whereJsonContains('data->report_type', 'out_of_stock');
              });
        });
    }

    /**
     * Clean up old read notifications.
     */
    public static function cleanupOldNotifications(int $daysOld = 30): int
    {
        return static::where('is_read', true)
            ->where('read_at', '<', now()->subDays($daysOld))
            ->delete();
    }
}