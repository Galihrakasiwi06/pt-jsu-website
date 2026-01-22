<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ManualSalesService;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ManualSalesController extends Controller
{
    protected ManualSalesService $manualSalesService;

    public function __construct(ManualSalesService $manualSalesService)
    {
        $this->manualSalesService = $manualSalesService;
    }

    /**
     * Display a listing of manual sales entries.
     */
    public function index(Request $request)
    {
        $filters = [
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'payment_status' => $request->input('payment_status'),
            'period_type' => $request->input('period_type'),
            'search' => $request->input('search'),
            'per_page' => 15,
        ];

        $manualSales = $this->manualSalesService->getManualSales($filters);

        return view('admin.manual-sales.index', compact('manualSales', 'filters'));
    }

    /**
     * Show the form for creating a new manual sales entry.
     */
    public function create()
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Prepare default dates in Asia/Jakarta timezone
        $now = \Carbon\Carbon::now('Asia/Jakarta');
        $defaultDates = [
            'current_date' => $now->format('Y-m-d'),
            'current_week' => $now->format('Y') . '-W' . $now->format('W'),
            'current_month' => $now->format('Y-m'),
            'current_day' => $now->format('d'),
        ];

        return view('admin.manual-sales.create', compact('products', 'defaultDates'));
    }

    /**
     * Store a newly created manual sales entry.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->all();
            
            // Debug: Log received data
            Log::info('Manual Sale Store - Received Data:', [
                'period_type' => $data['period_type'] ?? 'not set',
                'sale_date' => $data['sale_date'] ?? 'not set',
                'sale_week' => $data['sale_week'] ?? 'not set',
                'sale_month' => $data['sale_month'] ?? 'not set',
                'sale_year' => $data['sale_year'] ?? 'not set',
            ]);
            
            // Map notes to manual_entry_notes
            if (isset($data['notes'])) {
                $data['manual_entry_notes'] = $data['notes'];
            }
            
            // Calculate total amount if not provided
            if (empty($data['total_amount']) && !empty($data['items'])) {
                $data['total_amount'] = $this->manualSalesService->calculateTotalAmount($data['items']);
            }

            $order = $this->manualSalesService->createManualSale($data);

            return redirect()
                ->route('admin.manual-sales.index')
                ->with('success', 'Manual sales entry created successfully. Order #' . $order->order_number);

        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to create manual sales entry: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified sales entry (manual or online).
     */
    public function show(int $id)
    {
        // Find order regardless of is_manual_entry status
        $order = \App\Models\Order::with(['orderItems.product', 'creator', 'auditLogs.user'])
            ->findOrFail($id);

        return view('admin.manual-sales.show', compact('order'));
    }

    /**
     * Show the form for editing the specified manual sales entry.
     * Only manual entries can be edited here.
     */
    public function edit(int $id)
    {
        // Find order and check if it's a manual entry
        $order = \App\Models\Order::with('orderItems.product')
            ->findOrFail($id);

        // Redirect to transactions if it's an online order
        if (!$order->is_manual_entry) {
            return redirect()
                ->route('admin.transactions.show', $id)
                ->with('info', 'Online orders can only be edited from the Transactions page.');
        }

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Use current date/time in Asia/Jakarta timezone for edit form
        // This ensures the date automatically updates to current when editing
        $now = \Carbon\Carbon::now('Asia/Jakarta');
        $orderDates = [
            'sale_date' => $now->format('Y-m-d'),
            'sale_week' => $now->format('Y') . '-W' . $now->format('W'),
            'sale_month' => $now->format('Y-m'),
            'monthly_day' => $now->format('d'),
            'yearly_date' => $now->format('Y-m-d'),
        ];

        return view('admin.manual-sales.edit', compact('order', 'products', 'orderDates'));
    }

    /**
     * Update the specified manual sales entry.
     */
    public function update(Request $request, int $id)
    {
        try {
            $data = $request->all();
            
            // Debug: Log received data
            Log::info('Manual Sale Update - Received Data:', [
                'order_id' => $id,
                'period_type' => $data['period_type'] ?? 'not set',
                'sale_date' => $data['sale_date'] ?? 'not set',
                'sale_week' => $data['sale_week'] ?? 'not set',
                'sale_month' => $data['sale_month'] ?? 'not set',
                'sale_year' => $data['sale_year'] ?? 'not set',
            ]);
            
            // Calculate total amount if not provided
            if (empty($data['total_amount']) && !empty($data['items'])) {
                $data['total_amount'] = $this->manualSalesService->calculateTotalAmount($data['items']);
            }

            $order = $this->manualSalesService->updateManualSale($id, $data);

            return redirect()
                ->route('admin.manual-sales.index')
                ->with('success', 'Manual sales entry updated successfully. Order #' . $order->order_number);

        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to update manual sales entry: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified manual sales entry.
     */
    public function destroy(int $id)
    {
        try {
            $this->manualSalesService->deleteManualSale($id);

            return redirect()
                ->route('admin.manual-sales.index')
                ->with('success', 'Manual sales entry deleted successfully and stock restored.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to delete manual sales entry: ' . $e->getMessage());
        }
    }

    /**
     * Get available stock for a product (AJAX endpoint).
     */
    public function getAvailableStock(Request $request)
    {
        $productId = $request->input('product_id');
        
        if (!$productId) {
            return response()->json(['error' => 'Product ID is required'], 400);
        }

        $availableStock = $this->manualSalesService->getAvailableStock($productId);
        $product = Product::find($productId);

        return response()->json([
            'success' => true,
            'product_id' => $productId,
            'product_name' => $product->name ?? '',
            'available_stock' => $availableStock,
            'unit_price' => $product->price ?? 0,
        ]);
    }
}
