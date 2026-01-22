<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Create stock alert notification for staff when stock is low/empty.
     */
    public function createStockAlertForStaff(Product $product, string $status): void
    {
        $staffUsers = User::where('role', 'staff')->get();
        
        $title = match($status) {
            'habis' => '🚨 Stok Habis!',
            'kritis' => '⚠️ Stok Menipis!',
            default => '📦 Perubahan Stok'
        };
        
        $message = match($status) {
            'habis' => "Produk {$product->name} telah habis. Segera laporkan ke admin untuk restok.",
            'kritis' => "Produk {$product->name} stok menipis ({$product->total_stock}kg). Pertimbangkan untuk melaporkan ke admin.",
            default => "Status stok produk {$product->name} telah berubah."
        };

        foreach ($staffUsers as $staff) {
            // Check if similar notification already exists (avoid spam)
            $existingNotification = Notification::where('user_id', $staff->id)
                ->where('type', 'stock_alert')
                ->whereJsonContains('data->product_id', $product->id)
                ->where('is_read', false)
                ->first();

            if (!$existingNotification) {
                Notification::create([
                    'type' => 'stock_alert',
                    'title' => $title,
                    'message' => $message,
                    'data' => [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'status' => $status,
                        'current_stock' => $product->total_stock,
                        'threshold' => $product->stock_threshold_value,
                    ],
                    'user_id' => $staff->id,
                ]);
            }
        }

        Log::info('Stock alert notifications created for staff', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'status' => $status,
            'staff_count' => $staffUsers->count(),
        ]);
    }

    /**
     * Create notification for admin when staff reports stock issue.
     */
    public function createStaffReportNotificationForAdmin(User $staff, Product $product, string $reportType): void
    {
        $adminUsers = User::whereIn('role', ['admin', 'super_admin'])->get();
        
        $title = match($reportType) {
            'out_of_stock' => '📋 Laporan: Stok Habis',
            'low_stock' => '📋 Laporan: Stok Menipis',
            default => '📋 Laporan Stok Baru'
        };
        
        $message = "Staff {$staff->name} melaporkan bahwa produk {$product->name} " . 
                  ($reportType === 'out_of_stock' ? 'telah habis' : 'stok menipis') . 
                  ". Segera tinjau dan lakukan restok.";

        foreach ($adminUsers as $admin) {
            Notification::create([
                'type' => 'staff_report',
                'title' => $title,
                'message' => $message,
                'data' => [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'staff_id' => $staff->id,
                    'staff_name' => $staff->name,
                    'report_type' => $reportType,
                    'current_stock' => $product->total_stock,
                ],
                'user_id' => $admin->id,
            ]);
        }

        Log::info('Staff report notification created for admins', [
            'staff_id' => $staff->id,
            'staff_name' => $staff->name,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'report_type' => $reportType,
            'admin_count' => $adminUsers->count(),
        ]);
    }

    /**
     * Get unread notifications for a user.
     */
    public function getUnreadNotifications(User $user): Collection
    {
        // Clean up outdated notifications first to ensure accurate results
        $this->cleanupOutdatedStockNotifications($user);
        
        $notifications = Notification::where('user_id', $user->id)
            ->unread()
            ->latest()
            ->take(10)
            ->get();

        return $notifications;
    }

    /**
     * Get unread notification count for a user.
     */
    public function getUnreadCount(User $user): int
    {
        // Clean up outdated notifications first to ensure accurate count
        $this->cleanupOutdatedStockNotifications($user);
        
        return Notification::where('user_id', $user->id)
            ->unread()
            ->count();
    }

    /**
     * Clean up outdated stock notifications for products that are now ready.
     */
    public function cleanupOutdatedStockNotifications(User $user): void
    {
        $stockNotifications = Notification::where('user_id', $user->id)
            ->whereIn('type', ['stock_alert', 'staff_report'])
            ->unread()
            ->get();

        foreach ($stockNotifications as $notification) {
            $productId = $notification->data['product_id'] ?? null;
            if ($productId) {
                $product = Product::with('stockBatches')->find($productId);
                if ($product) {
                    $currentStock = $product->total_stock;
                    $threshold = $product->stock_threshold_value;
                    
                    // If stock is now ready, delete the notification
                    if ($currentStock > $threshold) {
                        $notification->delete();
                        
                        Log::info('Outdated stock notification cleaned up', [
                            'notification_id' => $notification->id,
                            'product_id' => $productId,
                            'product_name' => $product->name,
                            'current_stock' => $currentStock,
                            'threshold' => $threshold,
                            'user_id' => $user->id,
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(int $notificationId, User $user): bool
    {
        try {
            $notification = Notification::where('id', $notificationId)
                ->where('user_id', $user->id)
                ->first();

            if ($notification) {
                $notification->markAsRead();
                
                Log::info('Notification marked as read', [
                    'notification_id' => $notificationId,
                    'user_id' => $user->id,
                    'notification_type' => $notification->type,
                ]);
                
                return true;
            }

            Log::warning('Notification not found or not owned by user', [
                'notification_id' => $notificationId,
                'user_id' => $user->id,
            ]);

            return false;
            
        } catch (\Exception $e) {
            Log::error('Error marking notification as read', [
                'notification_id' => $notificationId,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            
            return false;
        }
    }

    /**
     * Mark all notifications as read for a user.
     */
    public function markAllAsRead(User $user): int
    {
        try {
            $count = Notification::where('user_id', $user->id)
                ->unread()
                ->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);
                
            Log::info('All notifications marked as read', [
                'user_id' => $user->id,
                'marked_count' => $count,
            ]);
            
            return $count;
            
        } catch (\Exception $e) {
            Log::error('Error marking all notifications as read', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            
            throw $e;
        }
    }

    /**
     * Clean up old read notifications (older than 30 days).
     */
    public function cleanupOldNotifications(): int
    {
        return Notification::where('is_read', true)
            ->where('read_at', '<', now()->subDays(30))
            ->delete();
    }

    /**
     * Remove stock alert notifications when stock is restored.
     */
    public function removeStockAlertNotifications(Product $product): void
    {
        // Remove unread stock alert notifications for this product
        $deletedCount = Notification::where('type', 'stock_alert')
            ->whereJsonContains('data->product_id', $product->id)
            ->where('is_read', false)
            ->delete();

        Log::info('Stock alert notifications removed for restored product', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'notifications_removed' => $deletedCount,
        ]);
    }

    /**
     * Remove staff report notifications when stock is restored to ready status.
     */
    public function removeStaffReportNotifications(Product $product): void
    {
        // Remove unread staff report notifications for this product
        $deletedCount = Notification::where('type', 'staff_report')
            ->whereJsonContains('data->product_id', $product->id)
            ->where('is_read', false)
            ->delete();

        Log::info('Staff report notifications removed for restored product', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'notifications_removed' => $deletedCount,
        ]);
    }

    /**
     * Remove all stock-related notifications for a product when stock is restored.
     */
    public function removeAllStockNotifications(Product $product): void
    {
        // Remove both stock alert and staff report notifications
        $this->removeStockAlertNotifications($product);
        $this->removeStaffReportNotifications($product);
    }

    /**
     * Check and remove notifications based on current stock status.
     */
    public function checkAndRemoveNotificationsBasedOnStock(Product $product): void
    {
        $currentStock = $product->total_stock;
        $threshold = $product->stock_threshold_value;
        
        // If stock is now ready (above threshold), remove all stock-related notifications
        if ($currentStock > $threshold) {
            $this->removeAllStockNotifications($product);
            
            Log::info('Stock notifications automatically removed due to stock restoration', [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'current_stock' => $currentStock,
                'threshold' => $threshold,
                'stock_status' => 'ready',
            ]);
        }
    }

    /**
     * Manually cleanup outdated notifications - only call this when stock is actually updated
     */
    public function manualCleanupOutdatedNotifications(User $user): void
    {
        $this->cleanupOutdatedStockNotifications($user);
    }

    /**
     * Sync notification status - cleanup outdated notifications and return current count.
     */
    public function syncNotificationStatus(User $user): array
    {
        try {
            // Only cleanup when explicitly syncing, not on every dashboard load
            $this->cleanupOutdatedStockNotifications($user);
            
            // Get current counts
            $unreadCount = $this->getUnreadCount($user);
            $notifications = $this->getUnreadNotifications($user);
            
            Log::info('Notification status synced', [
                'user_id' => $user->id,
                'unread_count' => $unreadCount,
                'notifications_count' => $notifications->count(),
            ]);
            
            return [
                'unread_count' => $unreadCount,
                'notifications' => $notifications,
                'synced_at' => now()->toISOString(),
            ];
            
        } catch (\Exception $e) {
            Log::error('Error syncing notification status', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            
            throw $e;
        }
    }
}