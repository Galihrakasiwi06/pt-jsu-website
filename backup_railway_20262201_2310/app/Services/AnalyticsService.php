<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockBatch;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Get daily sales data for a date range.
     */
    public function getDailySales(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ?? now()->subDays(30);
        $endDate = $endDate ?? now();

        $sales = Order::paid()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return $sales->toArray();
    }

    /**
     * Get monthly sales data for a year.
     */
    public function getMonthlySales(?int $year = null): array
    {
        $year = $year ?? now()->year;

        $sales = Order::paid()
            ->whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, SUM(total_amount) as total, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        return $sales->toArray();
    }

    /**
     * Get best-selling products ranked by quantity sold.
     */
    public function getBestSellingProducts(int $limit = 10): array
    {
        $products = OrderItem::select('product_id', 'product_name', 'product_code')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->selectRaw('SUM(subtotal) as total_revenue')
            ->selectRaw('COUNT(DISTINCT order_id) as order_count')
            ->groupBy('product_id', 'product_name', 'product_code')
            ->orderBy('total_quantity', 'desc')
            ->limit($limit)
            ->get();

        return $products->toArray();
    }

    /**
     * Calculate total revenue for a date range.
     */
    public function getTotalRevenue(?Carbon $startDate = null, ?Carbon $endDate = null): float
    {
        $startDate = $startDate ?? now()->startOfMonth();
        $endDate = $endDate ?? now();

        $total = Order::paid()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        return (float) $total;
    }

    /**
     * Get stock trends over time.
     */
    public function getStockTrends(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ?? now()->subDays(30);
        $endDate = $endDate ?? now();

        // Get stock additions over time
        $additions = StockBatch::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(quantity) as added')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Get stock deductions (from orders)
        $deductions = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->selectRaw('DATE(orders.created_at) as date, SUM(order_items.quantity) as deducted')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Combine data
        $trends = [];
        $dates = [];

        foreach ($additions as $addition) {
            $dates[$addition->date] = [
                'date' => $addition->date,
                'added' => $addition->added,
                'deducted' => 0,
            ];
        }

        foreach ($deductions as $deduction) {
            if (isset($dates[$deduction->date])) {
                $dates[$deduction->date]['deducted'] = $deduction->deducted;
            } else {
                $dates[$deduction->date] = [
                    'date' => $deduction->date,
                    'added' => 0,
                    'deducted' => $deduction->deducted,
                ];
            }
        }

        ksort($dates);
        return array_values($dates);
    }

    /**
     * Get products expiring within specified days.
     */
    public function getExpiringProducts(int $days = 30): array
    {
        $expiryThreshold = now()->addDays($days);

        $batches = StockBatch::with('product')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', $expiryThreshold)
            ->where('expiry_date', '>=', now())
            ->where('quantity', '>', 0)
            ->orderBy('expiry_date', 'asc')
            ->get();

        $result = [];
        foreach ($batches as $batch) {
            $daysUntilExpiry = now()->diffInDays($batch->expiry_date);
            $urgency = 'normal';

            if ($daysUntilExpiry <= 7) {
                $urgency = 'critical';
            } elseif ($daysUntilExpiry <= 14) {
                $urgency = 'warning';
            }

            $result[] = [
                'batch' => $batch,
                'product' => $batch->product,
                'days_until_expiry' => $daysUntilExpiry,
                'urgency' => $urgency,
            ];
        }

        return $result;
    }

    /**
     * Get sales velocity (average daily sales) for a product.
     */
    public function getSalesVelocity(int $productId, int $days = 30): float
    {
        $startDate = now()->subDays($days);

        $totalSold = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('order_items.product_id', $productId)
            ->where('orders.payment_status', 'paid')
            ->where('orders.created_at', '>=', $startDate)
            ->sum('order_items.quantity');

        return $totalSold / $days;
    }

    /**
     * Get restock recommendation for a product.
     */
    public function getRestockRecommendation(int $productId, int $leadTimeDays = 7): array
    {
        $product = Product::with('stockBatches')->findOrFail($productId);
        $currentStock = $product->stockBatches->sum('quantity');
        $velocity = $this->getSalesVelocity($productId);

        $recommendedStock = ceil($velocity * $leadTimeDays * 2); // 2x lead time for safety
        $restockAmount = max(0, $recommendedStock - $currentStock);

        return [
            'product' => $product,
            'current_stock' => $currentStock,
            'daily_velocity' => round($velocity, 2),
            'recommended_stock' => $recommendedStock,
            'restock_amount' => $restockAmount,
            'days_until_stockout' => $velocity > 0 ? ceil($currentStock / $velocity) : null,
        ];
    }

    /**
     * Get dashboard summary statistics (optimized).
     */
    public function getDashboardStats(): array
    {
        // Use raw queries for better performance
        $totalProducts = DB::table('products')->where('is_active', true)->count();
        $totalOrders = DB::table('orders')->count();
        $totalRevenue = DB::table('orders')->where('payment_status', 'paid')->sum('total_amount');
        
        // Optimized low stock count using single query
        $lowStockCount = DB::table('products as p')
            ->leftJoin(DB::raw('(SELECT product_id, SUM(quantity) as total_stock FROM stock_batches GROUP BY product_id) as sb'), 'p.id', '=', 'sb.product_id')
            ->where('p.is_active', true)
            ->where(function($query) {
                $query->whereNull('sb.total_stock')
                      ->orWhere('sb.total_stock', '<', 100);
            })
            ->count();

        return [
            'total_products' => $totalProducts,
            'total_orders' => $totalOrders,
            'total_revenue' => (float) $totalRevenue,
            'low_stock_count' => $lowStockCount,
        ];
    }
}
