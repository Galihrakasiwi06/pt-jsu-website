<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\StockReport;
use App\Models\Product;
use App\Services\NotificationService;
use App\Http\Controllers\Staff\StaffDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class StockReportController extends Controller
{
    protected $notificationService;
    protected $dashboardController;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
        $this->dashboardController = new StaffDashboardController($notificationService, app(\App\Services\StockMonitoringService::class));
    }
    /**
     * Display a listing of stock reports.
     */
    public function index()
    {
        $reports = StockReport::with(['product', 'reporter', 'acknowledger'])
            ->where('reported_by', Auth::id())
            ->latest()
            ->paginate(10);

        return view('staff.stock-reports.index', compact('reports'));
    }

    /**
     * Show the form for creating a new stock report.
     */
    public function create(Request $request)
    {
        $product = null;
        if ($request->filled('product_id')) {
            $product = Product::findOrFail($request->product_id);
        }

        return view('staff.stock-reports.create', compact('product'));
    }

    /**
     * Store a newly created stock report.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'report_type' => 'required|in:out_of_stock,low_stock,expired_stock',
            'message' => 'nullable|string|max:500',
            'requested_quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $currentStock = $product->stockBatches->sum('quantity');

        $report = StockReport::create([
            'product_id' => $request->product_id,
            'reported_by' => Auth::id(),
            'report_type' => $request->report_type,
            'message' => $request->message,
            'current_stock' => $currentStock,
            'requested_quantity' => $request->requested_quantity,
        ]);

        // Clear dashboard cache immediately for real-time updates
        Cache::forget('dashboard_staff_pending_reports');
        
        // Clear staff dashboard cache for immediate updates
        $this->dashboardController->clearDashboardCache(Auth::id());

        // Send notification to admin
        $this->notificationService->createStaffReportNotificationForAdmin(
            Auth::user(),
            $product,
            $request->report_type
        );

        return redirect()->route('staff.stock-reports.index')
            ->with('success', 'Laporan stok berhasil dikirim ke admin.');
    }

    /**
     * Quick report from product page.
     */
    public function quickReport(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'report_type' => 'required|in:out_of_stock,low_stock,expired_stock',
        ]);

        $product = Product::findOrFail($request->product_id);
        $currentStock = $product->stockBatches->sum('quantity');

        // Check if there's already a pending report for this product
        $existingReport = StockReport::where('product_id', $request->product_id)
            ->where('reported_by', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($existingReport) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melaporkan produk ini sebelumnya. Menunggu respon admin.'
            ]);
        }

        $message = match($request->report_type) {
            'out_of_stock' => 'Stok produk ini sudah habis dan perlu segera diisi ulang.',
            'low_stock' => 'Stok produk ini sudah menipis dan perlu diperhatikan.',
            'expired_stock' => 'Ada stok produk yang sudah kadaluarsa dan perlu ditangani.',
            default => 'Laporan stok produk.'
        };

        $report = StockReport::create([
            'product_id' => $request->product_id,
            'reported_by' => Auth::id(),
            'report_type' => $request->report_type,
            'message' => $message,
            'current_stock' => $currentStock,
        ]);

        // Clear dashboard cache immediately for real-time updates
        Cache::forget('dashboard_staff_pending_reports');
        
        // Clear staff dashboard cache for immediate updates
        $this->dashboardController->clearDashboardCache(Auth::id());

        // Send notification to admin
        $this->notificationService->createStaffReportNotificationForAdmin(
            Auth::user(),
            $product,
            $request->report_type
        );

        return response()->json([
            'success' => true,
            'message' => 'Laporan stok berhasil dikirim ke admin.'
        ]);
    }
}