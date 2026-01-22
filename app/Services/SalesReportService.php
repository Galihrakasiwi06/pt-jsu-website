<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SalesReportService
{
    /**
     * Get yearly sales data with year-over-year comparison.
     */
    public function getYearlySalesData(int $startYear, int $endYear): array
    {
        $years = [];
        
        for ($year = $startYear; $year <= $endYear; $year++) {
            $yearData = Order::paid()
                ->whereYear('created_at', $year)
                ->selectRaw('
                    COUNT(*) as total_orders,
                    SUM(total_amount) as total_sales,
                    AVG(total_amount) as average_order_value
                ')
                ->first();
            
            $years[] = [
                'year' => $year,
                'total_orders' => $yearData->total_orders ?? 0,
                'total_sales' => $yearData->total_sales ?? 0,
                'average_order_value' => $yearData->average_order_value ?? 0,
            ];
        }
        
        // Calculate growth rates
        for ($i = 1; $i < count($years); $i++) {
            $current = $years[$i]['total_sales'];
            $previous = $years[$i - 1]['total_sales'];
            $years[$i]['growth_rate'] = $this->calculateGrowthRate($current, $previous);
        }
        
        return $years;
    }

    /**
     * Get monthly sales data for a specific year.
     */
    public function getMonthlySalesData(int $year): array
    {
        $months = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $monthData = Order::paid()
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->selectRaw('
                    COUNT(*) as total_orders,
                    SUM(total_amount) as total_sales,
                    AVG(total_amount) as average_order_value
                ')
                ->first();
            
            $months[] = [
                'month' => $month,
                'month_name' => Carbon::create($year, $month, 1)->format('F'),
                'year' => $year,
                'total_orders' => $monthData->total_orders ?? 0,
                'total_sales' => $monthData->total_sales ?? 0,
                'average_order_value' => $monthData->average_order_value ?? 0,
            ];
        }
        
        return $months;
    }

    /**
     * Get weekly sales data for a specific month.
     */
    public function getWeeklySalesData(int $year, int $month): array
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();
        
        $weeks = [];
        $weekNumber = 1;
        $currentDate = $startDate->copy();
        
        while ($currentDate <= $endDate) {
            $weekStart = $currentDate->copy()->startOfWeek();
            $weekEnd = $currentDate->copy()->endOfWeek();
            
            // Ensure we don't go beyond the month
            if ($weekStart < $startDate) {
                $weekStart = $startDate->copy();
            }
            if ($weekEnd > $endDate) {
                $weekEnd = $endDate->copy();
            }
            
            $weekData = Order::paid()
                ->whereBetween('created_at', [$weekStart, $weekEnd])
                ->selectRaw('
                    COUNT(*) as total_orders,
                    SUM(total_amount) as total_sales
                ')
                ->first();
            
            $weeks[] = [
                'week' => $weekNumber,
                'month' => $month,
                'year' => $year,
                'start_date' => $weekStart->format('Y-m-d'),
                'end_date' => $weekEnd->format('Y-m-d'),
                'total_orders' => $weekData->total_orders ?? 0,
                'total_sales' => $weekData->total_sales ?? 0,
            ];
            
            $currentDate->addWeek();
            $weekNumber++;
        }
        
        return $weeks;
    }

    /**
     * Get daily sales data for a specific month.
     */
    public function getDailySalesDataForMonth(int $year, int $month): array
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();
        
        return $this->getDailySalesData(
            $startDate->format('Y-m-d'),
            $endDate->format('Y-m-d')
        );
    }

    /**
     * Get daily sales data for a date range.
     */
    public function getDailySalesData(string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        $dailyData = Order::paid()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('
                DATE(created_at) as date,
                COUNT(*) as total_orders,
                SUM(total_amount) as total_sales,
                AVG(total_amount) as average_order_value
            ')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        // Fill in missing dates with zero values
        $days = [];
        $currentDate = $start->copy();
        
        while ($currentDate <= $end) {
            $dateStr = $currentDate->format('Y-m-d');
            $dayData = $dailyData->firstWhere('date', $dateStr);
            
            $days[] = [
                'date' => $dateStr,
                'day_name' => $currentDate->format('l'),
                'total_orders' => $dayData->total_orders ?? 0,
                'total_sales' => $dayData->total_sales ?? 0,
                'average_order_value' => $dayData->average_order_value ?? 0,
            ];
            
            $currentDate->addDay();
        }
        
        return $days;
    }

    /**
     * Calculate growth rate percentage.
     */
    public function calculateGrowthRate(float $current, float $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        
        return round((($current - $previous) / $previous) * 100, 2);
    }

    /**
     * Format data for Chart.js visualization.
     */
    public function formatChartData(array $data, string $period): array
    {
        $labels = [];
        $salesData = [];
        $ordersData = [];
        
        switch ($period) {
            case 'year':
                foreach ($data as $item) {
                    $labels[] = $item['year'];
                    $salesData[] = $item['total_sales'];
                    $ordersData[] = $item['total_orders'];
                }
                break;
                
            case 'month':
                foreach ($data as $item) {
                    $labels[] = $item['month_name'];
                    $salesData[] = $item['total_sales'];
                    $ordersData[] = $item['total_orders'];
                }
                break;
                
            case 'week':
                foreach ($data as $item) {
                    $labels[] = "Week {$item['week']}";
                    $salesData[] = $item['total_sales'];
                    $ordersData[] = $item['total_orders'];
                }
                break;
                
            case 'day':
                foreach ($data as $item) {
                    $labels[] = Carbon::parse($item['date'])->format('M d');
                    $salesData[] = $item['total_sales'];
                    $ordersData[] = $item['total_orders'];
                }
                break;
        }
        
        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Total Sales (Rp)',
                    'data' => $salesData,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 2,
                ],
                [
                    'label' => 'Total Orders',
                    'data' => $ordersData,
                    'backgroundColor' => 'rgba(255, 99, 132, 0.2)',
                    'borderColor' => 'rgba(255, 99, 132, 1)',
                    'borderWidth' => 2,
                ],
            ],
        ];
    }

    /**
     * Get summary statistics for a period.
     */
    public function getSummaryStats(string $startDate, string $endDate): array
    {
        $stats = Order::paid()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('
                COUNT(*) as total_orders,
                SUM(total_amount) as total_sales,
                AVG(total_amount) as average_order_value,
                MAX(total_amount) as highest_order,
                MIN(total_amount) as lowest_order
            ')
            ->first();
        
        // Get manual vs online breakdown
        $manualSales = Order::paid()
            ->manualEntries()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');
        
        $onlineSales = Order::paid()
            ->onlineOrders()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');
        
        // Calculate growth rate compared to previous period
        $growthRate = $this->calculatePeriodGrowthRate($startDate, $endDate);
        
        return [
            'total_orders' => $stats->total_orders ?? 0,
            'total_sales' => $stats->total_sales ?? 0,
            'average_order_value' => $stats->average_order_value ?? 0,
            'highest_order' => $stats->highest_order ?? 0,
            'lowest_order' => $stats->lowest_order ?? 0,
            'manual_sales' => $manualSales,
            'online_sales' => $onlineSales,
            'manual_percentage' => $stats->total_sales > 0 
                ? round(($manualSales / $stats->total_sales) * 100, 2) 
                : 0,
            'growth_rate' => $growthRate,
        ];
    }

    /**
     * Calculate growth rate compared to previous period.
     */
    public function calculatePeriodGrowthRate(string $startDate, string $endDate): ?float
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $periodLength = $start->diffInDays($end) + 1;
        
        // Calculate previous period dates
        $prevEnd = $start->copy()->subDay();
        $prevStart = $prevEnd->copy()->subDays($periodLength - 1);
        
        // Get current period sales
        $currentSales = Order::paid()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');
        
        // Get previous period sales
        $previousSales = Order::paid()
            ->whereBetween('created_at', [$prevStart->format('Y-m-d'), $prevEnd->format('Y-m-d')])
            ->sum('total_amount');
        
        return $this->calculateGrowthRate($currentSales, $previousSales);
    }

    /**
     * Get top selling products for a period.
     */
    public function getTopProducts(string $startDate, string $endDate, int $limit = 10): array
    {
        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'products.name',
                'products.code',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.code')
            ->orderBy('total_quantity', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * Get total revenue for all time.
     * Updated to match Manual Sales data exactly.
     */
    public function getTotalRevenue(): array
    {
        // Use the same query as Manual Sales to ensure consistency - only count paid orders
        $stats = Order::where('payment_status', 'paid')->selectRaw('
                COUNT(*) as total_orders,
                SUM(total_amount) as total_revenue,
                AVG(total_amount) as average_order_value,
                MIN(created_at) as first_sale_date,
                MAX(created_at) as last_sale_date
            ')
            ->first();
        
        // Get manual vs online breakdown (only from paid orders)
        $manualRevenue = Order::where('payment_status', 'paid')->where('is_manual_entry', true)->sum('total_amount');
        $onlineRevenue = Order::where('payment_status', 'paid')->where('is_manual_entry', false)->sum('total_amount');
        
        // Get current month revenue for comparison (only paid orders)
        $currentMonthRevenue = Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');
        
        // Get previous month revenue for growth calculation (only paid orders)
        $previousMonth = now()->subMonth();
        $previousMonthRevenue = Order::where('payment_status', 'paid')
            ->whereMonth('created_at', $previousMonth->month)
            ->whereYear('created_at', $previousMonth->year)
            ->sum('total_amount');
        
        $monthlyGrowthRate = $this->calculateGrowthRate($currentMonthRevenue, $previousMonthRevenue);
        
        return [
            'total_revenue' => $stats->total_revenue ?? 0,
            'total_orders' => $stats->total_orders ?? 0,
            'average_order_value' => $stats->average_order_value ?? 0,
            'first_sale_date' => $stats->first_sale_date,
            'last_sale_date' => $stats->last_sale_date,
            'manual_revenue' => $manualRevenue,
            'online_revenue' => $onlineRevenue,
            'manual_percentage' => $stats->total_revenue > 0 
                ? round(($manualRevenue / $stats->total_revenue) * 100, 2) 
                : 0,
            'current_month_revenue' => $currentMonthRevenue,
            'previous_month_revenue' => $previousMonthRevenue,
            'monthly_growth_rate' => $monthlyGrowthRate,
        ];
    }
}
