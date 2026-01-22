<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class WebSocketService
{
    /**
     * Broadcast notification update to user
     */
    public function broadcastNotificationUpdate(User $user, array $data): void
    {
        try {
            // Store notification update in cache for polling
            $cacheKey = "notification_update_{$user->id}";
            $updateData = [
                'type' => 'notification_update',
                'data' => $data,
                'timestamp' => now()->toISOString(),
                'user_id' => $user->id,
            ];
            
            // Store for 30 seconds (enough time for polling to pick it up)
            Cache::put($cacheKey, $updateData, 30);
            
            Log::info('Notification update broadcasted', [
                'user_id' => $user->id,
                'data' => $data,
                'cache_key' => $cacheKey,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error broadcasting notification update', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
        }
    }
    
    /**
     * Get pending notification updates for user
     */
    public function getPendingUpdates(User $user): ?array
    {
        try {
            $cacheKey = "notification_update_{$user->id}";
            $updateData = Cache::get($cacheKey);
            
            if ($updateData) {
                // Clear the update after retrieving it
                Cache::forget($cacheKey);
                
                Log::info('Notification update retrieved', [
                    'user_id' => $user->id,
                    'update_data' => $updateData,
                ]);
                
                return $updateData;
            }
            
            return null;
            
        } catch (\Exception $e) {
            Log::error('Error getting pending updates', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            
            return null;
        }
    }
    
    /**
     * Broadcast stock status change to all relevant users
     */
    public function broadcastStockStatusChange(array $productData, string $status): void
    {
        try {
            // Get all staff and admin users
            $staffUsers = User::where('role', 'staff')->get();
            $adminUsers = User::whereIn('role', ['admin', 'super_admin'])->get();
            $allUsers = $staffUsers->merge($adminUsers);
            
            $broadcastData = [
                'type' => 'stock_status_change',
                'product' => $productData,
                'status' => $status,
                'timestamp' => now()->toISOString(),
                'force_refresh' => true, // Force dashboard refresh
            ];
            
            foreach ($allUsers as $user) {
                $this->broadcastNotificationUpdate($user, $broadcastData);
            }
            
            Log::info('Stock status change broadcasted to all users', [
                'product_id' => $productData['id'] ?? null,
                'status' => $status,
                'user_count' => $allUsers->count(),
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error broadcasting stock status change', [
                'product_data' => $productData,
                'status' => $status,
                'error' => $e->getMessage(),
            ]);
        }
    }
    
    /**
     * Broadcast order status change to relevant users
     */
    public function broadcastOrderStatusChange(array $orderData, string $status): void
    {
        try {
            // Get all staff and admin users for order updates
            $users = User::whereIn('role', ['staff', 'admin', 'super_admin'])->get();
            
            $broadcastData = [
                'type' => 'order_status_change',
                'order' => $orderData,
                'status' => $status,
                'timestamp' => now()->toISOString(),
            ];
            
            foreach ($users as $user) {
                $this->broadcastNotificationUpdate($user, $broadcastData);
            }
            
            Log::info('Order status change broadcasted', [
                'order_id' => $orderData['id'] ?? null,
                'status' => $status,
                'user_count' => $users->count(),
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error broadcasting order status change', [
                'order_data' => $orderData,
                'status' => $status,
                'error' => $e->getMessage(),
            ]);
        }
    }
}