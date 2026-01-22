<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesReportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SalesReportController extends Controller
{
    protected SalesReportService $reportService;

    public function __construct(SalesReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display the sales reporting dashboard.
     */
    public function index()
    {
        try {
            $currentYear = now()->year;
            $years = range($currentYear - 5, $currentYear);
            
            // Get total revenue statistics for the dashboard
            $totalRevenueStats = $this->reportService->getTotalRevenue();
            
            return view('admin.reports.index', compact('years', 'currentYear', 'totalRevenueStats'));
            
        } catch (\Exception $e) {
            Log::error('Sales report dashboard failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            
            // Return view with empty data if service fails
            $currentYear = now()->year;
            $years = range($currentYear - 5, $currentYear);
            $totalRevenueStats = [
                'total_revenue' => 0,
                'total_orders' => 0,
                'average_order_value' => 0
            ];
            
            return view('admin.reports.index', compact('years', 'currentYear', 'totalRevenueStats'))
                ->with('error', 'Terjadi kesalahan saat memuat data laporan. Silakan coba lagi.');
        }
    }

    /**
     * Get yearly sales data (API endpoint).
     */
    public function getYearlySales(Request $request): JsonResponse
    {
        $request->validate([
            'start_year' => 'required|integer|min:2020|max:' . (now()->year + 1),
            'end_year' => 'required|integer|min:2020|max:' . (now()->year + 1),
        ]);

        $startYear = $request->input('start_year');
        $endYear = $request->input('end_year');

        $data = $this->reportService->getYearlySalesData($startYear, $endYear);
        $chartData = $this->reportService->formatChartData($data, 'year');

        return response()->json([
            'success' => true,
            'data' => $data,
            'chart' => $chartData,
        ]);
    }

    /**
     * Get monthly sales data (API endpoint).
     */
    public function getMonthlySales(Request $request): JsonResponse
    {
        $request->validate([
            'year' => 'required|integer|min:2020|max:' . (now()->year + 1),
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $year = $request->input('year');
        $month = $request->input('month');

        // If month is provided, return daily data for that specific month
        if ($month) {
            $data = $this->reportService->getDailySalesDataForMonth($year, $month);
            $chartData = $this->reportService->formatChartData($data, 'day');

            // Get summary stats for the specific month
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($year, $month, 1)->endOfMonth();
            $summary = $this->reportService->getSummaryStats(
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d')
            );

            return response()->json([
                'success' => true,
                'data' => $data,
                'chart' => $chartData,
                'summary' => $summary,
            ]);
        }

        // Otherwise, return monthly data for the entire year
        $data = $this->reportService->getMonthlySalesData($year);
        $chartData = $this->reportService->formatChartData($data, 'month');

        // Get summary stats for the year
        $startDate = Carbon::create($year, 1, 1)->startOfYear();
        $endDate = Carbon::create($year, 12, 31)->endOfYear();
        $summary = $this->reportService->getSummaryStats(
            $startDate->format('Y-m-d'),
            $endDate->format('Y-m-d')
        );

        return response()->json([
            'success' => true,
            'data' => $data,
            'chart' => $chartData,
            'summary' => $summary,
        ]);
    }

    /**
     * Get weekly sales data (API endpoint).
     */
    public function getWeeklySales(Request $request): JsonResponse
    {
        $request->validate([
            'year' => 'required|integer|min:2020|max:' . (now()->year + 1),
            'month' => 'required|integer|min:1|max:12',
        ]);

        $year = $request->input('year');
        $month = $request->input('month');

        $data = $this->reportService->getWeeklySalesData($year, $month);
        $chartData = $this->reportService->formatChartData($data, 'week');

        // Get summary stats for the month
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();
        $summary = $this->reportService->getSummaryStats(
            $startDate->format('Y-m-d'),
            $endDate->format('Y-m-d')
        );

        return response()->json([
            'success' => true,
            'data' => $data,
            'chart' => $chartData,
            'summary' => $summary,
        ]);
    }

    /**
     * Get daily sales data (API endpoint).
     */
    public function getDailySales(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Limit to 90 days max
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        if ($start->diffInDays($end) > 90) {
            return response()->json([
                'success' => false,
                'message' => 'Date range cannot exceed 90 days',
            ], 400);
        }

        $data = $this->reportService->getDailySalesData($startDate, $endDate);
        $chartData = $this->reportService->formatChartData($data, 'day');
        $summary = $this->reportService->getSummaryStats($startDate, $endDate);
        $topProducts = $this->reportService->getTopProducts($startDate, $endDate, 10);

        return response()->json([
            'success' => true,
            'data' => $data,
            'chart' => $chartData,
            'summary' => $summary,
            'top_products' => $topProducts,
        ]);
    }

    /**
     * Get total revenue statistics (API endpoint).
     */
    public function getTotalRevenue(): JsonResponse
    {
        $stats = $this->reportService->getTotalRevenue();
        
        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Export sales report (placeholder for future implementation).
     */
    public function exportReport(Request $request)
    {
        // TODO: Implement PDF/Excel export
        return response()->json([
            'success' => false,
            'message' => 'Export feature coming soon',
        ]);
    }
}
