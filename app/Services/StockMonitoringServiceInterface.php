<?php

namespace App\Services;

use App\Events\StockUpdateEvent;
use Illuminate\Support\Collection;

interface StockMonitoringServiceInterface
{
    /**
     * Calculate current stock status summary.
     */
    public function calculateStockStatus(): StockStatusSummary;

    /**
     * Get products filtered by stock status.
     */
    public function getProductsByStatus(string $status): Collection;

    /**
     * Update stock threshold for a product.
     */
    public function updateStockThreshold(int $productId, int $threshold): bool;

    /**
     * Broadcast stock update event.
     */
    public function broadcastStockUpdate(StockUpdateEvent $event): void;
}