<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ManualSalesService
{
    protected StockService $stockService;
    protected AuditLogService $auditLogService;

    public function __construct(StockService $stockService, AuditLogService $auditLogService)
    {
        $this->stockService = $stockService;
        $this->auditLogService = $auditLogService;
    }

    /**
     * Create a manual sales entry.
     */
    public function createManualSale(array $data): Order
    {
        // Validate data and get validated data with defaults
        $data = $this->validateManualSaleData($data);
        
        // Check if we should skip stock deduction
        $skipStockDeduction = isset($data['skip_stock_deduction']) && $data['skip_stock_deduction'];

        return DB::transaction(function () use ($data, $skipStockDeduction) {
            // Determine sale date based on period type
            $saleDate = $this->determineSaleDate($data);
            
            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_address' => $data['customer_address'],
                'total_amount' => $data['total_amount'],
                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_status'],
                'order_status' => 'completed',
                'is_manual_entry' => true,
                'manual_entry_notes' => $data['manual_entry_notes'] ?? null,
                'period_type' => $data['period_type'] ?? 'daily',
                'created_by' => Auth::id(),
                'paid_at' => $data['payment_status'] === 'paid' ? $saleDate : null,
            ]);

            // Clear dashboard statistics cache immediately for real-time updates
            \Illuminate\Support\Facades\Cache::forget('dashboard_stats');
            \Illuminate\Support\Facades\Cache::forget('dashboard_stats_realtime');
            
            // Set created_at separately (not in fillable)
            $order->created_at = $saleDate;
            // Set updated_at to current time in Asia/Jakarta timezone
            $order->updated_at = \Carbon\Carbon::now('Asia/Jakarta');
            $order->save();
            
            // Log the creation with timestamp
            Log::info('Manual sale created', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $order->updated_at->format('Y-m-d H:i:s'),
                'created_by' => Auth::id(),
            ]);

            // Create order items and adjust stock
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_code' => $product->code,
                    'quantity' => $item['quantity'],
                    'package_size' => $item['package_size'] ?? '20kg',
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['quantity'] * $item['unit_price'],
                ]);

                // Deduct stock only if not skipped (for recap/aggregate data)
                if (!$skipStockDeduction) {
                    $this->adjustStockForManualSale($product->id, $item['quantity']);
                }
            }

            // Create audit log (if audit service is available)
            if ($this->auditLogService && method_exists($this->auditLogService, 'logOrderCreated')) {
                $this->auditLogService->logOrderCreated($order);
            }

            return $order->load('orderItems');
        });
    }

    /**
     * Update an existing sales entry (manual or online).
     */
    public function updateManualSale(int $orderId, array $data): Order
    {
        // Find order regardless of is_manual_entry status
        $order = Order::findOrFail($orderId);
        
        // Skip stock validation for updates by setting a flag
        // Stock will be validated after old stock is restored
        $data['_skip_stock_validation'] = true;
        
        // Validate data and get validated data with defaults
        $data = $this->validateManualSaleData($data);

        return DB::transaction(function () use ($order, $data) {
            // Store old values for audit
            $oldValues = $order->toArray();

            // Restore stock from old items FIRST
            foreach ($order->orderItems as $item) {
                $this->restoreStockForManualSale($item->product_id, $item->quantity);
            }

            // NOW validate stock availability with the restored stock
            foreach ($data['items'] as $item) {
                $availableStock = $this->stockService->getAvailableStock($item['product_id']);
                if ($availableStock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => ["Stok tidak mencukupi untuk produk ID {$item['product_id']}. Tersedia: {$availableStock}, Diminta: {$item['quantity']}"]
                    ]);
                }
            }

            // Delete old items
            $order->orderItems()->delete();

            // Determine sale date based on period type (if period data is provided)
            $saleDate = $this->determineSaleDate($data);

            // Update order
            $order->update([
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_address' => $data['customer_address'],
                'total_amount' => $data['total_amount'],
                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_status'],
                'manual_entry_notes' => $data['manual_entry_notes'] ?? null,
                'period_type' => $data['period_type'] ?? $order->period_type ?? 'daily',
                'paid_at' => $data['payment_status'] === 'paid' ? ($order->paid_at ?? $saleDate) : null,
            ]);
            
            // Update created_at separately (not in fillable, so use direct assignment)
            $order->created_at = $saleDate;
            // Set updated_at to current time in Asia/Jakarta timezone
            $order->updated_at = \Carbon\Carbon::now('Asia/Jakarta');
            $order->save();
            
            // Log the update with timestamp
            Log::info('Manual sale updated', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'updated_at' => $order->updated_at->format('Y-m-d H:i:s'),
                'updated_by' => Auth::id(),
            ]);

            // Create new order items and adjust stock
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_code' => $product->code,
                    'quantity' => $item['quantity'],
                    'package_size' => $item['package_size'] ?? '20kg',
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['quantity'] * $item['unit_price'],
                ]);

                // Deduct stock using FIFO/FEFO
                $this->adjustStockForManualSale($product->id, $item['quantity']);
            }

            // Create audit log
            $this->auditLogService->logOrderUpdated($order, $oldValues);

            return $order->load('orderItems');
        });
    }

    /**
     * Delete a sales entry (manual or online) and restore stock.
     * This will delete the order from both Data Penjualan and Transaksi.
     */
    public function deleteManualSale(int $orderId): bool
    {
        // Find order regardless of is_manual_entry status
        $order = Order::findOrFail($orderId);

        return DB::transaction(function () use ($order) {
            // Restore stock for all items
            foreach ($order->orderItems as $item) {
                $this->restoreStockForManualSale($item->product_id, $item->quantity);
            }

            // Create audit log before deletion
            $this->auditLogService->logOrderDeleted($order);

            // Delete order items
            $order->orderItems()->delete();

            // Delete order (this will remove it from both Data Penjualan and Transaksi)
            return $order->delete();
        });
    }

    /**
     * Determine sale date based on period type.
     * All dates are parsed and returned in Asia/Jakarta timezone.
     */
    protected function determineSaleDate(array $data): \Carbon\Carbon
    {
        $periodType = $data['period_type'] ?? 'daily';
        $timezone = 'Asia/Jakarta';
        $saleDate = null;
        
        switch ($periodType) {
            case 'daily':
                if (isset($data['sale_date']) && !empty($data['sale_date'])) {
                    // Parse the date and set time to current time (not 00:00:00)
                    $now = \Carbon\Carbon::now($timezone);
                    $saleDate = \Carbon\Carbon::parse($data['sale_date'], $timezone)
                        ->setTime($now->hour, $now->minute, $now->second);
                } else {
                    $saleDate = \Carbon\Carbon::now($timezone);
                }
                break;
                
            case 'weekly':
                if (isset($data['sale_week']) && !empty($data['sale_week'])) {
                    // Format: 2025-W01 (year-week)
                    $parts = explode('-W', $data['sale_week']);
                    $year = $parts[0];
                    $week = $parts[1];
                    $now = \Carbon\Carbon::now($timezone);
                    $saleDate = \Carbon\Carbon::now($timezone)
                        ->setISODate($year, $week, 1) // Monday of that week
                        ->setTime($now->hour, $now->minute, $now->second); // Set current time
                } else {
                    $saleDate = \Carbon\Carbon::now($timezone)->startOfWeek();
                }
                break;
                
            case 'monthly':
                if (isset($data['sale_month']) && !empty($data['sale_month'])) {
                    // Format: 2025-04 (year-month) + day
                    $day = $data['monthly_day'] ?? 1;
                    $now = \Carbon\Carbon::now($timezone);
                    $saleDate = \Carbon\Carbon::parse($data['sale_month'] . '-' . str_pad($day, 2, '0', STR_PAD_LEFT), $timezone)
                        ->setTime($now->hour, $now->minute, $now->second); // Set current time
                    Log::info('Monthly date parsed', [
                        'sale_month' => $data['sale_month'],
                        'monthly_day' => $day,
                        'parsed_date' => $saleDate->toDateTimeString(),
                        'timezone' => $saleDate->timezone->getName()
                    ]);
                } else {
                    $saleDate = \Carbon\Carbon::now($timezone)->startOfMonth();
                    Log::warning('sale_month empty, using current month');
                }
                break;
                
            case 'yearly':
                if (isset($data['yearly_date']) && !empty($data['yearly_date'])) {
                    // Parse the date and set time to current time (not 00:00:00)
                    $now = \Carbon\Carbon::now($timezone);
                    $saleDate = \Carbon\Carbon::parse($data['yearly_date'], $timezone)
                        ->setTime($now->hour, $now->minute, $now->second);
                } else {
                    $saleDate = \Carbon\Carbon::now($timezone)->startOfYear();
                }
                break;
                
            default:
                $saleDate = \Carbon\Carbon::now($timezone);
        }
        
        Log::info('Determined sale date', [
            'period_type' => $periodType,
            'sale_date' => $saleDate->toDateTimeString(),
            'timezone' => $saleDate->timezone->getName()
        ]);
        
        return $saleDate;
    }

    /**
     * Validate manual sale data and return validated data with defaults.
     */
    public function validateManualSaleData(array $data): array
    {
        $periodType = $data['period_type'] ?? 'daily';
        
        // Customer info is required only for daily period
        $customerNameRule = $periodType === 'daily' ? 'required|string|max:255' : 'nullable|string|max:255';
        $customerPhoneRule = $periodType === 'daily' ? 'required|string|max:20' : 'nullable|string|max:20';
        $customerAddressRule = $periodType === 'daily' ? 'required|string' : 'nullable|string';
        
        // Base validation rules (always apply)
        $baseRules = [
            'period_type' => 'required|in:daily,weekly,monthly,yearly',
            'customer_name' => $customerNameRule,
            'customer_phone' => $customerPhoneRule,
            'customer_email' => 'nullable|email|max:255',
            'customer_address' => $customerAddressRule,
            'payment_method' => 'required|in:cash,transfer,qris',
            'payment_status' => 'required|in:pending,paid',
            'total_amount' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ];
        
        // Period-specific validation rules (only validate fields that are relevant)
        $periodRules = [];
        switch ($periodType) {
            case 'daily':
                // Only validate sale_date if it's present or period_type is daily
                if (isset($data['sale_date']) || $periodType === 'daily') {
                    $periodRules['sale_date'] = 'required|date';
                }
                break;
            case 'weekly':
                // Only validate sale_week if it's present or period_type is weekly
                if (isset($data['sale_week']) || $periodType === 'weekly') {
                    $periodRules['sale_week'] = 'required|string';
                }
                break;
            case 'monthly':
                // Only validate monthly fields if they're present or period_type is monthly
                if (isset($data['sale_month']) || $periodType === 'monthly') {
                    $periodRules['sale_month'] = 'required|string';
                }
                if (isset($data['monthly_day']) || $periodType === 'monthly') {
                    // Convert to integer if it's a string
                    if (isset($data['monthly_day']) && is_string($data['monthly_day'])) {
                        $data['monthly_day'] = (int) $data['monthly_day'];
                    }
                    $periodRules['monthly_day'] = 'required|integer|min:1|max:31';
                }
                break;
            case 'yearly':
                // Only validate yearly_date if it's present or period_type is yearly
                if (isset($data['yearly_date']) || $periodType === 'yearly') {
                    $periodRules['yearly_date'] = 'required|date';
                }
                break;
        }
        
        // Merge base rules with period-specific rules
        $allRules = array_merge($baseRules, $periodRules);
        
        // Create validator
        $validator = Validator::make($data, $allRules);

        // Customize error messages for better user experience
        $validator->setCustomMessages([
            'sale_date.required' => 'Tanggal penjualan harus diisi untuk periode harian.',
            'sale_week.required' => 'Minggu penjualan harus diisi untuk periode mingguan.',
            'sale_month.required' => 'Bulan penjualan harus diisi untuk periode bulanan.',
            'monthly_day.required' => 'Tanggal dalam bulan harus diisi untuk periode bulanan.',
            'yearly_date.required' => 'Tanggal lengkap harus diisi untuk periode tahunan.',
            'items.required' => 'Minimal satu produk harus ditambahkan.',
            'items.*.product_id.required' => 'Produk harus dipilih.',
            'items.*.quantity.required' => 'Jumlah produk harus diisi.',
            'items.*.quantity.min' => 'Jumlah produk minimal 1.',
        ]);

        if ($validator->fails()) {
            // Log validation failure for debugging
            Log::warning('Manual sale validation failed', [
                'period_type' => $periodType,
                'errors' => $validator->errors()->toArray(),
                'data_keys' => array_keys($data),
            ]);
            
            throw new ValidationException($validator);
        }
        
        // Set default values for customer fields if not provided (for non-daily periods)
        if ($periodType !== 'daily') {
            if (empty($data['customer_name'])) {
                $data['customer_name'] = 'Penjualan Manual';
            }
            if (empty($data['customer_phone'])) {
                $data['customer_phone'] = '-';
            }
            if (empty($data['customer_address'])) {
                $data['customer_address'] = '-';
            }
        }
        // customer_email can remain null if not provided

        // Additional validation: check stock availability only if not skipping stock deduction
        $skipStockDeduction = isset($data['skip_stock_deduction']) && $data['skip_stock_deduction'];
        $skipStockValidation = isset($data['_skip_stock_validation']) && $data['_skip_stock_validation'];
        
        if (!$skipStockDeduction && !$skipStockValidation) {
            foreach ($data['items'] as $item) {
                $availableStock = $this->stockService->getAvailableStock($item['product_id']);
                if ($availableStock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => ["Stok tidak mencukupi untuk produk ID {$item['product_id']}. Tersedia: {$availableStock}, Diminta: {$item['quantity']}"]
                    ]);
                }
            }
        }
        
        return $data;
    }

    /**
     * Adjust stock for manual sale (deduct using FIFO/FEFO).
     */
    protected function adjustStockForManualSale(int $productId, int $quantity): void
    {
        $this->stockService->deductStock($productId, $quantity, 'fefo');
    }

    /**
     * Restore stock when deleting/updating manual sale.
     */
    protected function restoreStockForManualSale(int $productId, int $quantity): void
    {
        // Add stock back (we'll add it to the most recent batch)
        $product = Product::findOrFail($productId);
        
        // Get the most recent stock batch for this product
        $latestBatch = $product->stockBatches()
            ->orderBy('entry_date', 'desc')
            ->first();

        if ($latestBatch) {
            $latestBatch->increment('quantity', $quantity);
        } else {
            // If no batches exist, create a new one
            $product->stockBatches()->create([
                'quantity' => $quantity,
                'entry_date' => now(),
                'package_size' => '20kg', // Default package size
            ]);
        }
    }

    /**
     * Get available stock for a product.
     */
    public function getAvailableStock(int $productId): int
    {
        return $this->stockService->getAvailableStock($productId);
    }

    /**
     * Calculate total amount from items.
     */
    public function calculateTotalAmount(array $items): float
    {
        $total = 0;
        foreach ($items as $item) {
            $total += $item['quantity'] * $item['unit_price'];
        }
        return $total;
    }

    /**
     * Get manual sales entries with filters.
     * Now includes both manual entries and online orders (customer transactions).
     */
    public function getManualSales(array $filters = [])
    {
        // Include both manual entries and online orders
        $query = Order::with(['orderItems.product', 'creator'])
            ->orderBy('created_at', 'desc');

        // Apply filters
        if (!empty($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        if (!empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (!empty($filters['period_type'])) {
            $query->where('period_type', $filters['period_type']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('order_number', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('customer_name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('customer_phone', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->paginate($filters['per_page'] ?? 15)->withQueryString();
    }
}
