<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PaymentAuditService
{
    /**
     * Log order creation
     */
    public function logOrderCreation(Order $order, array $context = []): void
    {
        Log::info('ORDER_CREATED', [
            'event_type' => 'order_creation',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'customer_phone' => $order->customer_phone,
            'total_amount' => $order->total_amount,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'order_status' => $order->order_status,
            'is_manual_entry' => $order->is_manual_entry,
            'created_by' => $order->created_by ?? Auth::id(),
            'user_agent' => request()->userAgent(),
            'ip_address' => request()->ip(),
            'session_id' => session()->getId(),
            'timestamp' => now()->toISOString(),
            'context' => $context
        ]);
    }

    /**
     * Log payment gateway redirect
     */
    public function logPaymentGatewayRedirect(Order $order, array $context = []): void
    {
        Log::info('PAYMENT_GATEWAY_REDIRECT', [
            'event_type' => 'payment_gateway_redirect',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_method' => $order->payment_method,
            'snap_token' => $order->snap_token ? 'present' : 'missing',
            'redirect_url' => request()->url(),
            'user_agent' => request()->userAgent(),
            'ip_address' => request()->ip(),
            'timestamp' => now()->toISOString(),
            'context' => $context
        ]);
    }

    /**
     * Log payment status changes
     */
    public function logPaymentStatusChange(Order $order, string $oldStatus, string $newStatus, string $source = 'unknown', array $context = []): void
    {
        Log::info('PAYMENT_STATUS_CHANGED', [
            'event_type' => 'payment_status_change',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'old_payment_status' => $oldStatus,
            'new_payment_status' => $newStatus,
            'old_order_status' => $order->getOriginal('order_status'),
            'new_order_status' => $order->order_status,
            'source' => $source, // 'webhook', 'manual', 'frontend'
            'payment_method' => $order->payment_method,
            'total_amount' => $order->total_amount,
            'paid_at' => $order->paid_at?->toISOString(),
            'payment_confirmed_at' => $order->payment_confirmed_at?->toISOString(),
            'user_id' => Auth::id(),
            'user_agent' => request()->userAgent(),
            'ip_address' => request()->ip(),
            'timestamp' => now()->toISOString(),
            'context' => $context
        ]);
    }

    /**
     * Log webhook events
     */
    public function logWebhookEvent(array $notification, Order $order = null, string $status = 'received', array $context = []): void
    {
        Log::info('WEBHOOK_EVENT', [
            'event_type' => 'webhook_event',
            'webhook_status' => $status, // 'received', 'processed', 'failed', 'ignored'
            'order_id' => $order?->id,
            'order_number' => $notification['order_id'] ?? null,
            'transaction_status' => $notification['transaction_status'] ?? null,
            'fraud_status' => $notification['fraud_status'] ?? null,
            'payment_type' => $notification['payment_type'] ?? null,
            'status_code' => $notification['status_code'] ?? null,
            'gross_amount' => $notification['gross_amount'] ?? null,
            'transaction_time' => $notification['transaction_time'] ?? null,
            'signature_key' => $notification['signature_key'] ?? null,
            'webhook_signature' => isset($context['webhook_signature']) ? 'present' : 'missing',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'headers' => request()->headers->all(),
            'timestamp' => now()->toISOString(),
            'context' => $context
        ]);
    }

    /**
     * Log payment errors
     */
    public function logPaymentError(string $errorType, string $message, Order $order = null, array $context = []): void
    {
        Log::error('PAYMENT_ERROR', [
            'event_type' => 'payment_error',
            'error_type' => $errorType, // 'midtrans_api', 'webhook_validation', 'stock_operation', 'database'
            'error_message' => $message,
            'order_id' => $order?->id,
            'order_number' => $order?->order_number,
            'payment_method' => $order?->payment_method,
            'payment_status' => $order?->payment_status,
            'user_id' => Auth::id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()->toISOString(),
            'context' => $context
        ]);
    }

    /**
     * Log stock operations related to payments
     */
    public function logStockOperation(Order $order, string $operation, int $productId, int $quantity, bool $success = true, array $context = []): void
    {
        Log::info('PAYMENT_STOCK_OPERATION', [
            'event_type' => 'payment_stock_operation',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'operation' => $operation, // 'reserve', 'deduct', 'release'
            'product_id' => $productId,
            'quantity' => $quantity,
            'success' => $success,
            'payment_status' => $order->payment_status,
            'order_status' => $order->order_status,
            'timestamp' => now()->toISOString(),
            'context' => $context
        ]);
    }

    /**
     * Log concurrent update attempts
     */
    public function logConcurrentUpdate(Order $order, string $updateType, bool $success = true, array $context = []): void
    {
        Log::info('CONCURRENT_UPDATE_ATTEMPT', [
            'event_type' => 'concurrent_update',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'update_type' => $updateType, // 'payment_status', 'order_status'
            'success' => $success,
            'version' => $order->version ?? null,
            'payment_status' => $order->payment_status,
            'order_status' => $order->order_status,
            'user_id' => Auth::id(),
            'ip_address' => request()->ip(),
            'timestamp' => now()->toISOString(),
            'context' => $context
        ]);
    }

    /**
     * Log cache operations
     */
    public function logCacheOperation(string $operation, string $cacheKey, Order $order = null, array $context = []): void
    {
        Log::debug('PAYMENT_CACHE_OPERATION', [
            'event_type' => 'cache_operation',
            'operation' => $operation, // 'clear', 'refresh', 'hit', 'miss'
            'cache_key' => $cacheKey,
            'order_id' => $order?->id,
            'order_number' => $order?->order_number,
            'timestamp' => now()->toISOString(),
            'context' => $context
        ]);
    }

    /**
     * Log performance metrics
     */
    public function logPerformanceMetric(string $operation, float $duration, Order $order = null, array $context = []): void
    {
        Log::info('PAYMENT_PERFORMANCE', [
            'event_type' => 'performance_metric',
            'operation' => $operation, // 'webhook_processing', 'payment_update', 'stock_operation'
            'duration_ms' => $duration,
            'order_id' => $order?->id,
            'order_number' => $order?->order_number,
            'timestamp' => now()->toISOString(),
            'context' => $context
        ]);
    }

    /**
     * Generate audit trail summary for an order
     */
    public function generateAuditTrail(Order $order): array
    {
        // This would typically query log files or a dedicated audit table
        // For now, return a summary structure
        return [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'created_at' => $order->created_at->toISOString(),
            'current_status' => [
                'payment_status' => $order->payment_status,
                'order_status' => $order->order_status,
                'version' => $order->version
            ],
            'audit_summary' => 'Full audit trail available in application logs',
            'log_search_query' => "order_number:{$order->order_number} OR order_id:{$order->id}"
        ];
    }
}