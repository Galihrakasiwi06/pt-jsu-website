<?php

namespace App\Services;

use App\Models\Order;
use App\Services\AuditLogService;
use App\Services\StockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentStatusService
{
    protected $auditLogService;
    protected $stockService;

    public function __construct(AuditLogService $auditLogService, StockService $stockService)
    {
        $this->auditLogService = $auditLogService;
        $this->stockService = $stockService;
    }

    /**
     * Process payment notification and update order status
     */
    public function processPaymentNotification(array $notification): array
    {
        $startTime = microtime(true);
        
        try {
            DB::beginTransaction();

            $orderId = $notification['order_id'] ?? null;
            $transactionStatus = $notification['transaction_status'] ?? '';
            $fraudStatus = $notification['fraud_status'] ?? '';

            if (!$orderId) {
                throw new \Exception('No order_id found in notification');
            }

            $order = Order::where('order_number', $orderId)->first();
            if (!$order) {
                throw new \Exception("Order not found: {$orderId}");
            }

            // Determine new status based on transaction status
            [$newPaymentStatus, $newOrderStatus] = $this->determineNewStatus($transactionStatus, $fraudStatus);

            // Update order status
            $this->updateOrderStatus($order, $newPaymentStatus, $newOrderStatus, $notification);

            // Handle stock operations based on payment status
            if ($newPaymentStatus === 'paid') {
                $this->handleSuccessfulPayment($order);
            } elseif (in_array($newPaymentStatus, ['failed', 'expired', 'cancelled'])) {
                $this->handleFailedPayment($order);
            }

            DB::commit();

            $processingTime = (microtime(true) - $startTime) * 1000;
            
            Log::info('Payment notification processed successfully', [
                'order_id' => $orderId,
                'old_payment_status' => $order->getOriginal('payment_status'),
                'new_payment_status' => $newPaymentStatus,
                'old_order_status' => $order->getOriginal('order_status'),
                'new_order_status' => $newOrderStatus,
                'processing_time_ms' => $processingTime
            ]);

            return [
                'success' => true,
                'order' => $order->fresh(),
                'processing_time_ms' => $processingTime
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            $processingTime = (microtime(true) - $startTime) * 1000;
            
            Log::error('Payment notification processing failed', [
                'order_id' => $orderId ?? 'unknown',
                'error' => $e->getMessage(),
                'processing_time_ms' => $processingTime
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'processing_time_ms' => $processingTime
            ];
        }
    }

    /**
     * Update order status with audit logging
     */
    public function updateOrderStatus(Order $order, string $paymentStatus, string $orderStatus, ?array $webhookData = null): void
    {
        $oldPaymentStatus = $order->payment_status;
        $oldOrderStatus = $order->order_status;

        Log::info('Updating order status', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'old_payment_status' => $oldPaymentStatus,
            'new_payment_status' => $paymentStatus,
            'old_order_status' => $oldOrderStatus,
            'new_order_status' => $orderStatus
        ]);

        // Update order
        $order->update([
            'payment_status' => $paymentStatus,
            'order_status' => $orderStatus,
            'paid_at' => $paymentStatus === 'paid' ? now() : null,
            'payment_confirmed_at' => $paymentStatus === 'paid' ? now() : null,
        ]);

        // Clear dashboard statistics cache immediately for real-time updates
        \Illuminate\Support\Facades\Cache::forget('dashboard_stats');
        \Illuminate\Support\Facades\Cache::forget('dashboard_stats_realtime');

        // Log the status change if audit service is available
        if ($this->auditLogService) {
            try {
                $this->auditLogService->logPaymentStatusChange(
                    $order,
                    $oldPaymentStatus,
                    $paymentStatus,
                    $oldOrderStatus,
                    $orderStatus,
                    null, // webhook signature handled separately
                    $webhookData
                );
            } catch (\Exception $e) {
                Log::warning('Failed to log payment status change', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info('Order status updated successfully', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_status' => $paymentStatus,
            'order_status' => $orderStatus
        ]);
    }

    /**
     * Handle successful payment - deduct stock using FEFO
     */
    public function handleSuccessfulPayment(Order $order): void
    {
        foreach ($order->orderItems as $item) {
            // Deduct stock using FEFO method
            $success = $this->stockService->deductStock($item->product_id, $item->quantity, 'fefo');
            
            if ($success) {
                // Log stock deduction
                $this->auditLogService->logStockMovement(
                    $item->product_id,
                    $item->quantity,
                    'deduction',
                    $order->id,
                    null, // batch_id will be determined by FEFO logic
                    "Payment confirmed for order {$order->order_number}"
                );
            } else {
                Log::warning('Insufficient stock for deduction', [
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity_requested' => $item->quantity
                ]);
            }
        }
    }

    /**
     * Handle failed payment - release reserved stock
     */
    public function handleFailedPayment(Order $order): void
    {
        foreach ($order->orderItems as $item) {
            // Release reserved stock
            $this->stockService->releaseReservedStock($item->product_id, $item->quantity);
            
            // Log stock release
            $this->auditLogService->logStockMovement(
                $item->product_id,
                $item->quantity,
                'release',
                $order->id,
                null,
                "Payment failed for order {$order->order_number}"
            );
        }
    }

    /**
     * Determine new payment and order status based on transaction status
     */
    private function determineNewStatus(string $transactionStatus, string $fraudStatus = ''): array
    {
        switch ($transactionStatus) {
            case 'capture':
                // Credit card transaction captured
                if ($fraudStatus === 'accept') {
                    return ['paid', 'completed'];
                }
                return ['pending', 'pending'];
                
            case 'settlement':
                // Payment settled (successful)
                return ['paid', 'completed'];
                
            case 'pending':
                return ['pending', 'pending'];
                
            case 'deny':
                return ['failed', 'cancelled'];
                
            case 'expire':
                return ['expired', 'cancelled'];
                
            case 'cancel':
                return ['cancelled', 'cancelled'];
                
            default:
                return ['pending', 'pending'];
        }
    }

    /**
     * Manual payment confirmation (for cash payments, etc.)
     */
    public function confirmPaymentManually(Order $order, string $reason = 'Manual confirmation'): array
    {
        try {
            DB::beginTransaction();

            $this->updateOrderStatus($order, 'paid', 'completed');
            $this->handleSuccessfulPayment($order);

            DB::commit();

            Log::info('Payment confirmed manually', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'reason' => $reason
            ]);

            return [
                'success' => true,
                'order' => $order->fresh()
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Manual payment confirmation failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}