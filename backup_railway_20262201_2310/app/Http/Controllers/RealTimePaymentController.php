<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use App\Services\PaymentStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RealTimePaymentController extends Controller
{
    protected $midtransService;
    protected $paymentStatusService;

    public function __construct(MidtransService $midtransService, PaymentStatusService $paymentStatusService)
    {
        $this->midtransService = $midtransService;
        $this->paymentStatusService = $paymentStatusService;
    }

    /**
     * Server-Sent Events endpoint for real-time payment updates
     */
    public function streamPaymentUpdates(Request $request)
    {
        // Set headers for Server-Sent Events
        return response()->stream(function () {
            while (true) {
                // Check for pending orders
                $pendingOrders = Order::where('payment_status', 'pending')
                    ->whereNotNull('snap_token')
                    ->where('created_at', '>=', now()->subHours(2))
                    ->get();

                $updates = [];

                foreach ($pendingOrders as $order) {
                    try {
                        $status = $this->midtransService->getTransactionStatus($order->order_number);
                        
                        if ($status) {
                            $transactionStatus = $status->transaction_status ?? '';
                            
                            if (in_array($transactionStatus, ['settlement', 'capture', 'deny', 'expire', 'cancel'])) {
                                $notification = [
                                    'order_id' => $order->order_number,
                                    'transaction_status' => $transactionStatus,
                                    'fraud_status' => $status->fraud_status ?? '',
                                    'payment_type' => $status->payment_type ?? '',
                                    'transaction_time' => $status->transaction_time ?? now()->format('Y-m-d H:i:s'),
                                    'gross_amount' => $status->gross_amount ?? $order->total_amount,
                                    'status_code' => $status->status_code ?? '200'
                                ];

                                $result = $this->paymentStatusService->processPaymentNotification($notification);
                                
                                if ($result['success']) {
                                    $updates[] = [
                                        'order_number' => $order->order_number,
                                        'old_status' => 'pending',
                                        'new_payment_status' => $result['order']->payment_status,
                                        'new_order_status' => $result['order']->order_status,
                                        'updated_at' => now()->toISOString()
                                    ];
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        Log::error("Real-time check failed for order {$order->order_number}", [
                            'error' => $e->getMessage()
                        ]);
                    }
                }

                // Send updates if any
                if (!empty($updates)) {
                    echo "data: " . json_encode([
                        'type' => 'payment_updates',
                        'updates' => $updates,
                        'timestamp' => now()->toISOString()
                    ]) . "\n\n";
                    ob_flush();
                    flush();
                }

                // Send heartbeat
                echo "data: " . json_encode([
                    'type' => 'heartbeat',
                    'timestamp' => now()->toISOString()
                ]) . "\n\n";
                ob_flush();
                flush();

                // Wait 3 seconds before next check
                sleep(3);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no', // Disable nginx buffering
        ]);
    }

    /**
     * Instant payment check for specific order
     */
    public function instantCheck($orderNumber)
    {
        try {
            $order = Order::where('order_number', $orderNumber)->first();
            
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            // If already paid, return immediately
            if ($order->payment_status === 'paid') {
                return response()->json([
                    'success' => true,
                    'payment_status' => 'paid',
                    'order_status' => $order->order_status,
                    'message' => 'Already paid',
                    'updated' => false
                ]);
            }

            // Check with Midtrans immediately
            if ($order->snap_token) {
                $status = $this->midtransService->getTransactionStatus($order->order_number);
                
                if ($status) {
                    $transactionStatus = $status->transaction_status ?? '';
                    
                    if (in_array($transactionStatus, ['settlement', 'capture'])) {
                        $notification = [
                            'order_id' => $order->order_number,
                            'transaction_status' => $transactionStatus,
                            'fraud_status' => $status->fraud_status ?? '',
                            'payment_type' => $status->payment_type ?? '',
                            'transaction_time' => $status->transaction_time ?? now()->format('Y-m-d H:i:s'),
                            'gross_amount' => $status->gross_amount ?? $order->total_amount,
                            'status_code' => $status->status_code ?? '200'
                        ];

                        $result = $this->paymentStatusService->processPaymentNotification($notification);
                        
                        if ($result['success']) {
                            return response()->json([
                                'success' => true,
                                'payment_status' => $result['order']->payment_status,
                                'order_status' => $result['order']->order_status,
                                'message' => 'Payment confirmed instantly!',
                                'updated' => true,
                                'processing_time_ms' => $result['processing_time_ms']
                            ]);
                        }
                    }
                }
            }

            return response()->json([
                'success' => true,
                'payment_status' => $order->payment_status,
                'order_status' => $order->order_status,
                'message' => 'Still pending',
                'updated' => false
            ]);

        } catch (\Exception $e) {
            Log::error('Instant payment check failed', [
                'order_number' => $orderNumber,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Check failed'
            ], 500);
        }
    }
}