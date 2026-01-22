<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentAuditLog;
use App\Models\StockMovementLog;
use Illuminate\Support\Facades\Log;

class AuditLogService
{
    /**
     * Log payment status change.
     */
    public function logPaymentStatusChange(
        Order $order,
        ?string $oldPaymentStatus,
        string $newPaymentStatus,
        ?string $oldOrderStatus,
        string $newOrderStatus,
        ?string $webhookSignature = null,
        ?array $webhookData = null,
        ?int $processingDurationMs = null
    ): PaymentAuditLog {
        $auditLog = PaymentAuditLog::create([
            'order_id' => $order->id,
            'old_payment_status' => $oldPaymentStatus,
            'new_payment_status' => $newPaymentStatus,
            'old_order_status' => $oldOrderStatus,
            'new_order_status' => $newOrderStatus,
            'webhook_signature' => $webhookSignature,
            'processed_at' => now(),
            'processing_duration_ms' => $processingDurationMs,
            'webhook_data' => $webhookData,
        ]);

        Log::info('Payment status change logged', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'old_payment_status' => $oldPaymentStatus,
            'new_payment_status' => $newPaymentStatus,
            'old_order_status' => $oldOrderStatus,
            'new_order_status' => $newOrderStatus,
        ]);

        return $auditLog;
    }

    /**
     * Log stock movement.
     */
    public function logStockMovement(
        int $productId,
        int $quantity,
        string $movementType,
        ?int $orderId = null,
        ?int $batchId = null,
        ?string $reason = null
    ): StockMovementLog {
        $movementLog = StockMovementLog::create([
            'product_id' => $productId,
            'order_id' => $orderId,
            'movement_type' => $movementType,
            'quantity' => $quantity,
            'batch_id' => $batchId,
            'reason' => $reason,
            'processed_at' => now(),
        ]);

        Log::info('Stock movement logged', [
            'product_id' => $productId,
            'order_id' => $orderId,
            'movement_type' => $movementType,
            'quantity' => $quantity,
            'batch_id' => $batchId,
            'reason' => $reason,
        ]);

        return $movementLog;
    }

    /**
     * Log webhook processing result.
     */
    public function logWebhookProcessing(
        array $notification,
        bool $success,
        ?string $errorMessage = null,
        ?int $processingDurationMs = null
    ): void {
        $logData = [
            'webhook_notification' => $notification,
            'success' => $success,
            'processing_duration_ms' => $processingDurationMs,
        ];

        if ($errorMessage) {
            $logData['error_message'] = $errorMessage;
        }

        if ($success) {
            Log::info('Webhook processed successfully', $logData);
        } else {
            Log::error('Webhook processing failed', $logData);
        }
    }

    /**
     * Get payment audit logs for an order.
     */
    public function getPaymentAuditLogs(int $orderId): \Illuminate\Database\Eloquent\Collection
    {
        return PaymentAuditLog::where('order_id', $orderId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get stock movement logs for a product.
     */
    public function getStockMovementLogs(int $productId): \Illuminate\Database\Eloquent\Collection
    {
        return StockMovementLog::where('product_id', $productId)
            ->with(['order', 'stockBatch'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get stock movement logs for an order.
     */
    public function getOrderStockMovements(int $orderId): \Illuminate\Database\Eloquent\Collection
    {
        return StockMovementLog::where('order_id', $orderId)
            ->with(['product', 'stockBatch'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Log order deletion for audit purposes.
     */
    public function logOrderDeleted(Order $order): void
    {
        Log::info('Order deleted', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'total_amount' => $order->total_amount,
            'payment_status' => $order->payment_status,
            'order_status' => $order->order_status,
            'deleted_at' => now(),
            'deleted_by' => auth()->id() ?? 'system',
        ]);

        // Optionally, you can also create a specific audit log entry
        // if you want to track deletions in the database
        PaymentAuditLog::create([
            'order_id' => $order->id,
            'old_payment_status' => $order->payment_status,
            'new_payment_status' => 'deleted',
            'old_order_status' => $order->order_status,
            'new_order_status' => 'deleted',
            'processed_at' => now(),
            'webhook_data' => [
                'action' => 'order_deleted',
                'deleted_by' => auth()->id() ?? 'system',
                'reason' => 'Manual deletion from admin panel'
            ],
        ]);
    }
}