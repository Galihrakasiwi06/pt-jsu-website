<?php

namespace App\Listeners;

use App\Events\StockUpdateEvent;
use App\Services\StockMonitoringService;
use App\Services\NotificationService;
use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class StockUpdateListener implements ShouldQueue
{
    use InteractsWithQueue;

    protected $stockMonitoringService;
    protected $notificationService;

    /**
     * Create the event listener.
     */
    public function __construct(StockMonitoringService $stockMonitoringService, NotificationService $notificationService)
    {
        $this->stockMonitoringService = $stockMonitoringService;
        $this->notificationService = $notificationService;
    }

    /**
     * Handle the event.
     */
    public function handle(StockUpdateEvent $event): void
    {
        try {
            // Force recalculation of stock statistics when stock changes
            $this->stockMonitoringService->forceRecalculation();
            
            // Clear all related caches
            \Illuminate\Support\Facades\Cache::forget('low_stock_count');
            \Illuminate\Support\Facades\Cache::forget('dashboard_stats');
            \Illuminate\Support\Facades\Cache::forget('dashboard_low_stock');
            \Illuminate\Support\Facades\Cache::forget('dashboard_automatic_pending_reports');
            
            // Check if we need to create notifications for this stock change
            $this->handleStockChangeNotifications($event);
            
            Log::info('Stock monitoring cache updated after stock change', [
                'product_id' => $event->productId,
                'old_stock' => $event->oldStock,
                'new_stock' => $event->newStock,
                'updated_by' => $event->updatedBy,
                'reason' => $event->reason,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update stock monitoring cache', [
                'product_id' => $event->productId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle notifications when stock changes.
     */
    private function handleStockChangeNotifications(StockUpdateEvent $event): void
    {
        $product = Product::find($event->productId);
        if (!$product) return;

        $oldStatus = $this->getStockStatus($event->oldStock, $product->stock_threshold_value);
        $newStatus = $this->getStockStatus($event->newStock, $product->stock_threshold_value);

        Log::info('Stock status change detected', [
            'product_id' => $event->productId,
            'product_name' => $product->name,
            'old_stock' => $event->oldStock,
            'new_stock' => $event->newStock,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);

        // If status changed to habis or kritis, notify staff
        if ($newStatus !== $oldStatus && in_array($newStatus, ['habis', 'kritis'])) {
            $this->notificationService->createStockAlertForStaff($product, $newStatus);
            
            Log::info('Stock alert notifications created for status change', [
                'product_id' => $event->productId,
                'new_status' => $newStatus,
            ]);
        }

        // If status changed from habis/kritis to ready, remove all stock-related notifications
        if ($oldStatus !== $newStatus && $newStatus === 'ready' && in_array($oldStatus, ['habis', 'kritis'])) {
            $this->notificationService->checkAndRemoveNotificationsBasedOnStock($product);
            
            Log::info('Stock notifications removed for status improvement', [
                'product_id' => $event->productId,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]);
        }
        
        // Also check and remove notifications even if status didn't change but stock increased significantly
        elseif ($event->newStock > $event->oldStock) {
            $this->notificationService->checkAndRemoveNotificationsBasedOnStock($product);
            
            Log::info('Stock notifications checked for removal due to stock increase', [
                'product_id' => $event->productId,
                'stock_increase' => $event->newStock - $event->oldStock,
            ]);
        }
    }

    /**
     * Get stock status based on stock level and threshold.
     */
    private function getStockStatus($stock, $threshold): string
    {
        if ($stock <= 0) return 'habis';
        if ($stock <= $threshold) return 'kritis';
        return 'ready';
    }
}