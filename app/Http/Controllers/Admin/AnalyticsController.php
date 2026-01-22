<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use App\Services\StockService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    protected $analyticsService;
    protected $stockService;

    public function __construct(AnalyticsService $analyticsService, StockService $stockService)
    {
        $this->analyticsService = $analyticsService;
        $this->stockService = $stockService;
    }

    /**
     * Display sales analytics.
     */
    public function sales(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $dailySales = $this->analyticsService->getDailySales($startDate, $endDate);
        $monthlySales = $this->analyticsService->getMonthlySales();
        $bestSellingProducts = $this->analyticsService->getBestSellingProducts(10);
        $totalRevenue = $this->analyticsService->getTotalRevenue($startDate, $endDate);

        return view('admin.analytics.sales', compact(
            'dailySales',
            'monthlySales',
            'bestSellingProducts',
            'totalRevenue',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Display stock analytics.
     */
    public function stock()
    {
        $lowStockProducts = $this->stockService->checkLowStock(10);
        $stockTrends = $this->analyticsService->getStockTrends();
        $expiringProducts = $this->analyticsService->getExpiringProducts(30);

        return view('admin.analytics.stock', compact(
            'lowStockProducts',
            'stockTrends',
            'expiringProducts'
        ));
    }

    /**
     * Display FIFO/FEFO analytics.
     */
    public function fifoFefo()
    {
        $products = \App\Models\Product::with(['stockBatches' => function ($query) {
            $query->where('quantity', '>', 0)->orderBy('entry_date', 'asc');
        }])->get();

        $expiringProducts = $this->analyticsService->getExpiringProducts(30);

        return view('admin.analytics.fifo-fefo', compact('products', 'expiringProducts'));
    }
}
