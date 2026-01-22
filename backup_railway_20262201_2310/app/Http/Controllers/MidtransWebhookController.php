<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use App\Services\AuditLogService;
use App\Services\PaymentStatusService;
use App\Services\StockService;
use App\Services\PaymentAuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class MidtransWebhookController extends Controller
{
    protected $midtransService;
    protected $auditLogService;
    protected $paymentStatusService;
    protected $auditService;

    public function __construct(
        MidtransService $midtransService, 
        AuditLogService $auditLogService,
        PaymentStatusService $paymentStatusService,
        PaymentAuditService $auditService
    ) {
        $this->midtransService = $midtransService;
        $this->auditLogService = $auditLogService;
        $this->paymentStatusService = $paymentStatusService;
        $this->auditService = $auditService;
    }

    /**
     * Handle Midtrans payment notification webhook
     */
    public function notification(Request $request)
    {
        $startTime = microtime(true);
        $notification = $request->all();
        
        try {
            // Log incoming webhook for audit trail
            Log::info('Midtrans Webhook Received:', [
                'notification' => $notification,
                'headers' => $request->headers->all(),
                'ip' => $request->ip(),
                'timestamp' => now()->toISOString()
            ]);

            // Log webhook event for audit
            $this->auditService->logWebhookEvent($notification, null, 'received');

            // Validate webhook signature for security
            if (!$this->validateWebhookSignature($request, $notification)) {
                Log::warning('Invalid webhook signature', [
                    'notification' => $notification,
                    'ip' => $request->ip()
                ]);
                $this->auditService->logWebhookEvent($notification, null, 'failed', ['reason' => 'invalid_signature']);
                return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 401);
            }

            // Extract and validate required fields
            $orderId = $notification['order_id'] ?? null;
            $transactionStatus = $notification['transaction_status'] ?? '';
            $fraudStatus = $notification['fraud_status'] ?? '';
            $paymentType = $notification['payment_type'] ?? '';
            $statusCode = $notification['status_code'] ?? '';
            
            if (!$orderId) {
                Log::error('Missing order_id in webhook notification', $notification);
                $this->auditService->logWebhookEvent($notification, null, 'failed', ['reason' => 'missing_order_id']);
                return response()->json(['status' => 'error', 'message' => 'Missing order_id'], 400);
            }

            // Find order by order_number
            $order = Order::where('order_number', $orderId)->first();
            
            if (!$order) {
                Log::error('Order not found for webhook notification', [
                    'order_id' => $orderId,
                    'notification' => $notification
                ]);
                $this->auditService->logWebhookEvent($notification, null, 'failed', ['reason' => 'order_not_found']);
                return response()->json(['status' => 'error', 'message' => 'Order not found'], 404);
            }

            // Generate webhook signature for idempotency check
            $webhookSignature = $this->generateWebhookSignature($notification);
            
            // Check if this webhook was already processed (idempotency)
            if ($order->isWebhookAlreadyProcessed($webhookSignature)) {
                Log::info('Webhook already processed (idempotent)', [
                    'order_id' => $orderId,
                    'signature' => $webhookSignature
                ]);
                $this->auditService->logWebhookEvent($notification, $order, 'ignored', ['reason' => 'already_processed']);
                return response()->json(['status' => 'success', 'message' => 'Already processed']);
            }

            Log::info('Processing webhook notification', [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'payment_type' => $paymentType,
                'status_code' => $statusCode,
                'current_payment_status' => $order->payment_status,
                'current_order_status' => $order->order_status
            ]);

            // Determine payment status based on Midtrans transaction status
            $paymentStatus = $this->mapMidtransStatusToPaymentStatus($transactionStatus, $fraudStatus, $statusCode);
            
            if ($paymentStatus === null) {
                Log::warning('Unhandled Midtrans transaction status', [
                    'order_id' => $orderId,
                    'transaction_status' => $transactionStatus,
                    'fraud_status' => $fraudStatus,
                    'status_code' => $statusCode
                ]);
                return response()->json(['status' => 'success', 'message' => 'Status not actionable']);
            }

            // Update order payment status
            $updateResult = $this->updateOrderPaymentStatus($order, $paymentStatus, $notification, $webhookSignature);
            
            if ($updateResult['success']) {
                $processingTime = (microtime(true) - $startTime) * 1000;
                
                Log::info('Webhook processed successfully', [
                    'order_id' => $orderId,
                    'old_status' => $updateResult['old_status'],
                    'new_status' => $paymentStatus,
                    'processing_time_ms' => $processingTime
                ]);
                
                // Log successful webhook processing
                $this->auditService->logWebhookEvent($notification, $order, 'processed', [
                    'old_status' => $updateResult['old_status'],
                    'new_status' => $paymentStatus,
                    'processing_time_ms' => $processingTime
                ]);
                
                return response()->json(['status' => 'success']);
            } else {
                throw new \Exception($updateResult['error']);
            }

        } catch (\Exception $e) {
            $processingTime = (microtime(true) - $startTime) * 1000;
            
            Log::error('Midtrans Webhook Error: ' . $e->getMessage(), [
                'notification' => $notification,
                'processing_time_ms' => $processingTime,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }



    /**
     * Validate webhook signature for security
     */
    private function validateWebhookSignature(Request $request, array $notification): bool
    {
        // Skip signature validation in development/testing
        if (app()->environment(['local', 'testing'])) {
            return true;
        }
        
        // Get signature from header
        $receivedSignature = $request->header('X-Midtrans-Signature');
        
        if (!$receivedSignature) {
            return false;
        }

        // Generate expected signature
        $serverKey = config('midtrans.server_key');
        $orderId = $notification['order_id'] ?? '';
        $statusCode = $notification['status_code'] ?? '';
        $grossAmount = $notification['gross_amount'] ?? '';
        
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        
        return hash_equals($expectedSignature, $receivedSignature);
    }

    /**
     * Generate webhook signature for duplicate detection
     */
    private function generateWebhookSignature(array $notification): string
    {
        $orderId = $notification['order_id'] ?? '';
        $transactionStatus = $notification['transaction_status'] ?? '';
        $timestamp = $notification['transaction_time'] ?? '';
        $statusCode = $notification['status_code'] ?? '';
        
        return hash('sha256', $orderId . $transactionStatus . $timestamp . $statusCode);
    }

    /**
     * Map Midtrans transaction status to our payment status
     */
    private function mapMidtransStatusToPaymentStatus(string $transactionStatus, string $fraudStatus, string $statusCode): ?string
    {
        // Handle fraud status first
        if ($fraudStatus === 'challenge') {
            Log::info('Payment flagged for fraud challenge', [
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus
            ]);
            return 'pending'; // Keep as pending for manual review
        }
        
        if ($fraudStatus === 'deny') {
            Log::info('Payment denied due to fraud', [
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus
            ]);
            return 'failed';
        }

        // Map transaction status to payment status
        switch ($transactionStatus) {
            case 'capture':
                // For credit card, capture means payment is successful
                return 'paid';
                
            case 'settlement':
                // Payment has been settled, successful
                return 'paid';
                
            case 'pending':
                // Payment is still pending (e.g., bank transfer waiting for payment)
                return 'pending';
                
            case 'deny':
                // Payment was denied
                return 'failed';
                
            case 'cancel':
                // Payment was cancelled
                return 'failed';
                
            case 'expire':
                // Payment has expired
                return 'failed';
                
            case 'failure':
                // Payment failed
                return 'failed';
                
            case 'refund':
                // Payment was refunded - we might want to handle this differently
                Log::info('Payment refunded', [
                    'transaction_status' => $transactionStatus,
                    'status_code' => $statusCode
                ]);
                return 'failed'; // For now, treat as failed
                
            case 'partial_refund':
                // Partial refund - keep as paid but log it
                Log::info('Partial refund processed', [
                    'transaction_status' => $transactionStatus,
                    'status_code' => $statusCode
                ]);
                return null; // Don't change status for partial refunds
                
            default:
                // Unknown status
                Log::warning('Unknown Midtrans transaction status', [
                    'transaction_status' => $transactionStatus,
                    'fraud_status' => $fraudStatus,
                    'status_code' => $statusCode
                ]);
                return null; // Don't change status for unknown statuses
        }
    }

    /**
     * Update order payment status with database transaction and stock management
     */
    private function updateOrderPaymentStatus(Order $order, string $paymentStatus, array $notification, string $webhookSignature): array
    {
        try {
            DB::beginTransaction();

            // Lock the order for update to prevent concurrent modifications
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->first();
            
            if (!$lockedOrder) {
                throw new \Exception('Order not found or locked by another process');
            }

            $oldStatus = $lockedOrder->payment_status;
            
            // Skip if status hasn't changed
            if ($oldStatus === $paymentStatus) {
                DB::rollBack();
                return [
                    'success' => true,
                    'old_status' => $oldStatus,
                    'message' => 'Status unchanged'
                ];
            }

            // Check if webhook was already processed (race condition check)
            if ($lockedOrder->isWebhookAlreadyProcessed($webhookSignature)) {
                DB::rollBack();
                return [
                    'success' => true,
                    'old_status' => $oldStatus,
                    'message' => 'Webhook already processed'
                ];
            }

            // Update order status
            $lockedOrder->update([
                'payment_status' => $paymentStatus,
                'order_status' => $paymentStatus === 'paid' ? Order::STATUS_COMPLETED : 
                                 ($paymentStatus === 'failed' ? Order::STATUS_CANCELLED : Order::STATUS_PENDING),
                'paid_at' => $paymentStatus === 'paid' ? now() : null,
                'payment_confirmed_at' => $paymentStatus === 'paid' ? now() : null,
            ]);

            // Mark webhook as processed for idempotency
            $lockedOrder->markAsWebhookProcessed($webhookSignature);

            // Handle stock operations
            if ($paymentStatus === 'paid' && $oldStatus !== 'paid') {
                // Deduct stock using FEFO method when payment is confirmed
                foreach ($lockedOrder->orderItems as $item) {
                    try {
                        app(StockService::class)->deductStock($item->product_id, $item->quantity);
                        Log::info('Stock deducted via webhook', [
                            'order_id' => $lockedOrder->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity
                        ]);
                    } catch (\Exception $e) {
                        Log::warning('Stock deduction failed via webhook', [
                            'order_id' => $lockedOrder->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            } elseif ($paymentStatus === 'failed' && $oldStatus !== 'failed') {
                // Release reserved stock if payment failed
                foreach ($lockedOrder->orderItems as $item) {
                    try {
                        app(StockService::class)->releaseReservedStock($item->product_id, $item->quantity);
                        Log::info('Stock released via webhook', [
                            'order_id' => $lockedOrder->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity
                        ]);
                    } catch (\Exception $e) {
                        Log::warning('Stock release failed via webhook', [
                            'order_id' => $lockedOrder->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }

            // Clear dashboard cache for real-time updates
            \Illuminate\Support\Facades\Cache::forget('dashboard_stats');
            \Illuminate\Support\Facades\Cache::forget('dashboard_stats_realtime');

            DB::commit();

            Log::info('Order payment status updated via webhook', [
                'order_id' => $lockedOrder->id,
                'order_number' => $lockedOrder->order_number,
                'old_status' => $oldStatus,
                'new_status' => $paymentStatus,
                'notification' => $notification
            ]);

            return [
                'success' => true,
                'old_status' => $oldStatus
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to update order payment status via webhook', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}
