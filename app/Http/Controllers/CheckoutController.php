<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use App\Services\MidtransService;
use App\Services\StockService;
use App\Services\PaymentAuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    protected $cartService;
    protected $midtransService;
    protected $stockService;
    protected $auditService;

    public function __construct(CartService $cartService, MidtransService $midtransService, StockService $stockService, PaymentAuditService $auditService)
    {
        $this->cartService = $cartService;
        $this->midtransService = $midtransService;
        $this->stockService = $stockService;
        $this->auditService = $auditService;
    }

    /**
     * Display the checkout page.
     */
    public function index()
    {
        // Check if cart is empty
        if ($this->cartService->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong!');
        }

        $cartItems = $this->cartService->getCartItems();
        
        // Check stock availability for all items
        foreach ($cartItems as $item) {
            $availableStock = $this->stockService->getAvailableStock($item['product_id']);
            if ($availableStock < $item['quantity']) {
                return redirect()->route('cart.index')->with('error', "Stok tidak mencukupi untuk produk {$item['name']}. Stok tersedia: {$availableStock}");
            }
        }
        
        $cartTotal = $this->cartService->calculateTotal();
        $paymentMethods = Order::getPaymentMethods();

        return view('checkout.index', compact('cartItems', 'cartTotal', 'paymentMethods'));
    }

    /**
     * Process the checkout and create order.
     */
    public function process(Request $request)
    {
        // Validate checkout form
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'payment_method' => 'required|in:qris,cash,transfer,other',
        ]);

        // Check if cart is empty
        if ($this->cartService->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        try {
            DB::beginTransaction();

            // Get cart items and total
            $cartItems = $this->cartService->getCartItems();
            $cartTotal = $this->cartService->calculateTotal();

            // Check stock availability for all items
            foreach ($cartItems as $item) {
                $availableStock = $this->stockService->getAvailableStock($item['product_id']);
                if ($availableStock < $item['quantity']) {
                    throw new \Exception("Stok tidak mencukupi untuk produk {$item['name']}. Stok tersedia: {$availableStock}");
                }
            }

            // Prepare order data
            $orderData = [
                'order_number' => Order::generateOrderNumber(),
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'total_amount' => $cartTotal,
                'payment_method' => $request->payment_method,
                'payment_status' => Order::PAYMENT_PENDING, // Always start as pending
                'order_status' => Order::STATUS_PENDING, // Always start as pending
                'is_manual_entry' => false,
                'payment_expired_at' => now()->addHours(24), // 24 hour expiration
            ];

            // Set QRIS merchant information if payment method is QRIS
            if ($request->payment_method === 'qris') {
                $orderData['qris_merchant_name'] = config('app.company_name', 'PT Jaya Satwa Unggul');
                $orderData['qris_nmid'] = 'ID1234567890123'; // Default NMID
            }

            // Create order
            $order = Order::create($orderData);

            // Log order creation for audit trail
            $this->auditService->logOrderCreation($order, [
                'cart_items_count' => count($cartItems),
                'request_source' => $request->ajax() ? 'ajax' : 'web'
            ]);

            // Clear dashboard statistics cache immediately for real-time updates
            \Illuminate\Support\Facades\Cache::forget('dashboard_stats');
            \Illuminate\Support\Facades\Cache::forget('dashboard_stats_realtime');
            \Illuminate\Support\Facades\Cache::forget('dashboard_recent_orders');

            // Create order items
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'product_code' => $item['code'],
                    'package_size' => $item['package_size'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            // Handle payment processing - optimized for speed
            if ($request->payment_method === 'cash') {
                // Cash payment - mark as pending, will be confirmed manually
                $order->payment_status = Order::PAYMENT_PENDING;
                $order->order_status = Order::STATUS_PENDING;
                $order->save();
            } else {
                // All non-cash payments use Midtrans - generate snap token
                try {
                    $transactionParams = $this->midtransService->buildTransactionParams($order);
                    $snapToken = $this->midtransService->createTransaction($transactionParams);
                    
                    $order->snap_token = $snapToken;
                    $order->save();
                } catch (\Exception $e) {
                    Log::error('Midtrans Error: ' . $e->getMessage(), [
                        'order_id' => $order->id,
                        'payment_method' => $request->payment_method
                    ]);
                    // Continue without snap token - can be processed manually
                }
            }

            // Reserve stock for the order (don't deduct yet) - optimized
            try {
                foreach ($cartItems as $item) {
                    $this->stockService->reserveStock($item['product_id'], $item['quantity']);
                }
                Log::info('Stock reserved for order', ['order_id' => $order->id]);
            } catch (\Exception $e) {
                Log::warning('Stock reservation warning: ' . $e->getMessage());
                // Continue checkout even if stock reservation has issues
            }

            DB::commit();

            // Clear cart after successful order creation
            $this->cartService->clearCart();

            // Check if this is an AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pesanan berhasil dibuat!',
                    'order_id' => $order->id,
                    'snap_token' => $order->snap_token,
                    'payment_url' => route('checkout.payment', $order->id),
                    'confirmation_url' => route('checkout.confirmation', $order->id)
                ]);
            }

            // For regular form submissions, always redirect to payment page first
            if ($order->payment_method === 'cash') {
                // Cash payment goes directly to confirmation
                return redirect()->route('checkout.confirmation', $order->id)
                    ->with('success', 'Pesanan berhasil dibuat!');
            } else {
                // Other payment methods go to payment gateway first
                $this->auditService->logPaymentGatewayRedirect($order, [
                    'payment_method' => $order->payment_method,
                    'has_snap_token' => !empty($order->snap_token)
                ]);
                
                return redirect()->route('checkout.payment', $order->id)
                    ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout Error: ' . $e->getMessage());
            
            // Check if this is an AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage()
                ], 422);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Display payment gateway page.
     */
    public function payment(Order $order)
    {
        // Validate order access and status
        if ($order->payment_status === Order::PAYMENT_PAID) {
            return redirect()->route('checkout.confirmation', $order->id)
                ->with('info', 'Pembayaran sudah berhasil dilakukan.');
        }
        
        if ($order->payment_status === Order::PAYMENT_FAILED) {
            return redirect()->route('checkout.payment-failed', $order->id);
        }
        
        // Check if order has expired (24 hours)
        if ($order->created_at->diffInHours(now()) > 24) {
            $order->update([
                'payment_status' => Order::PAYMENT_FAILED,
                'order_status' => Order::STATUS_CANCELLED
            ]);
            
            return redirect()->route('checkout.payment-failed', $order->id)
                ->with('error', 'Pesanan telah kedaluwarsa.');
        }
        
        // For cash payments, redirect to confirmation
        if ($order->payment_method === 'cash') {
            return redirect()->route('checkout.confirmation', $order->id);
        }
        
        // Check if snap token exists for Midtrans payments
        if ($this->midtransService->usesMidtrans($order->payment_method) && !$order->snap_token) {
            try {
                $transactionParams = $this->midtransService->buildTransactionParams($order);
                $snapToken = $this->midtransService->createTransaction($transactionParams);
                
                $order->update(['snap_token' => $snapToken]);
            } catch (\Exception $e) {
                Log::error('Failed to create snap token for payment page', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage()
                ]);
                
                return redirect()->route('checkout.payment-failed', $order->id)
                    ->with('error', 'Tidak dapat memuat gateway pembayaran.');
            }
        }
        
        return view('checkout.payment', compact('order'));
    }

    /**
     * Display payment failed page.
     */
    public function paymentFailed(Order $order)
    {
        return view('checkout.payment-failed', compact('order'));
    }

    /**
     * Display order confirmation page - optimized loading.
     */
    public function confirmation(Order $order)
    {
        // Optimized loading with specific fields only
        $order->load(['orderItems:id,order_id,product_name,product_code,package_size,quantity,unit_price,subtotal']);
        
        return view('checkout.confirmation', compact('order'));
    }

    /**
     * Update payment status (for manual confirmation or webhook).
     */
    public function updatePaymentStatus(Request $request, Order $order)
    {
        // Validate request - make payment_status optional since we can infer it from success callback
        $validated = $request->validate([
            'payment_status' => 'sometimes|in:paid,failed,cancelled',
            'transaction_result' => 'sometimes|array'
        ]);

        // If no payment_status provided but we have transaction_result, assume it's paid
        $paymentStatus = $validated['payment_status'] ?? 'paid';

        try {
            DB::beginTransaction();

            // Lock the order for update to prevent concurrent modifications
            $order = Order::where('id', $order->id)->lockForUpdate()->first();
            
            if (!$order) {
                throw new \Exception('Order not found or locked by another process');
            }

            // Log the payment status update attempt
            Log::info('Updating payment status', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'current_payment_status' => $order->payment_status,
                'new_payment_status' => $paymentStatus,
                'transaction_result' => $validated['transaction_result'] ?? null
            ]);

            $oldStatus = $order->payment_status;
            
            // Check if status has already been updated by another process
            if ($order->payment_status === $paymentStatus) {
                DB::rollBack();
                Log::info('Payment status already updated by another process', [
                    'order_id' => $order->id,
                    'status' => $paymentStatus
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Status pembayaran sudah diperbarui.',
                    'order' => $order->fresh(['orderItems'])
                ]);
            }

            // Update order status
            $order->update([
                'payment_status' => $paymentStatus,
                'order_status' => $paymentStatus === 'paid' ? Order::STATUS_COMPLETED : Order::STATUS_CANCELLED,
                'paid_at' => $paymentStatus === 'paid' ? now() : null,
                'payment_confirmed_at' => $paymentStatus === 'paid' ? now() : null,
            ]);

            // Log payment status change for audit trail
            $this->auditService->logPaymentStatusChange($order, $oldStatus, $paymentStatus, 'frontend', [
                'transaction_result' => $validated['transaction_result'] ?? null,
                'user_initiated' => true
            ]);

            // Clear dashboard statistics cache immediately for real-time updates
            \Illuminate\Support\Facades\Cache::forget('dashboard_stats');
            \Illuminate\Support\Facades\Cache::forget('dashboard_stats_realtime');
            \Illuminate\Support\Facades\Cache::forget('dashboard_recent_orders');

            // Handle stock operations
            if ($paymentStatus === 'paid') {
                // Deduct stock using FEFO method only when payment is confirmed
                foreach ($order->orderItems as $item) {
                    try {
                        $this->stockService->deductStock($item->product_id, $item->quantity);
                        $this->auditService->logStockOperation($order, 'deduct', $item->product_id, $item->quantity, true);
                        Log::info('Stock deducted for paid order', [
                            'order_id' => $order->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity
                        ]);
                    } catch (\Exception $e) {
                        $this->auditService->logStockOperation($order, 'deduct', $item->product_id, $item->quantity, false, ['error' => $e->getMessage()]);
                        Log::warning('Stock deduction failed', [
                            'order_id' => $order->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            } else {
                // Release reserved stock if payment failed/cancelled
                foreach ($order->orderItems as $item) {
                    try {
                        $this->stockService->releaseReservedStock($item->product_id, $item->quantity);
                        $this->auditService->logStockOperation($order, 'release', $item->product_id, $item->quantity, true);
                        Log::info('Stock released for failed/cancelled order', [
                            'order_id' => $order->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity
                        ]);
                    } catch (\Exception $e) {
                        $this->auditService->logStockOperation($order, 'release', $item->product_id, $item->quantity, false, ['error' => $e->getMessage()]);
                        Log::warning('Stock release failed', [
                            'order_id' => $order->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }

            DB::commit();

            Log::info('Payment status updated successfully', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'payment_status' => $paymentStatus,
                'order_status' => $order->order_status
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status pembayaran berhasil diperbarui.',
                'order' => $order->fresh(['orderItems'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment Status Update Error: ' . $e->getMessage(), [
                'order_id' => $order->id ?? null,
                'order_number' => $order->order_number ?? null,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui status pembayaran: ' . $e->getMessage()
            ], 500);
        }
    }
}