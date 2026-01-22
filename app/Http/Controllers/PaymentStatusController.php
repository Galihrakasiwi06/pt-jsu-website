<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use App\Services\PaymentStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentStatusController extends Controller
{
    protected $midtransService;
    protected $paymentStatusService;

    public function __construct(MidtransService $midtransService, PaymentStatusService $paymentStatusService)
    {
        $this->midtransService = $midtransService;
        $this->paymentStatusService = $paymentStatusService;
    }

    /**
     * Check payment status for a specific order
     */
    public function checkStatus(Request $request, $orderNumber)
    {
        try {
            $order = Order::where('order_number', $orderNumber)->first();
            
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            // If already paid, return current status
            if ($order->payment_status === 'paid') {
                return response()->json([
                    'success' => true,
                    'payment_status' => $order->payment_status,
                    'order_status' => $order->order_status,
                    'message' => 'Payment already completed'
                ]);
            }

            // Check with Midtrans if order has snap_token
            if ($order->snap_token) {
                $status = $this->midtransService->getTransactionStatus($order->order_number);
                
                if ($status) {
                    $transactionStatus = $status->transaction_status ?? '';
                    
                    // If status changed, update the order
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
                            $order = $result['order'];
                            
                            return response()->json([
                                'success' => true,
                                'payment_status' => $order->payment_status,
                                'order_status' => $order->order_status,
                                'message' => 'Payment status updated',
                                'status_changed' => true
                            ]);
                        }
                    }
                }
            }

            // Return current status if no change
            return response()->json([
                'success' => true,
                'payment_status' => $order->payment_status,
                'order_status' => $order->order_status,
                'message' => 'No status change',
                'status_changed' => false
            ]);

        } catch (\Exception $e) {
            Log::error('Payment status check failed', [
                'order_number' => $orderNumber,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to check payment status'
            ], 500);
        }
    }

    /**
     * Check all pending orders and update their status
     */
    public function checkAllPending()
    {
        try {
            $pendingOrders = Order::where('payment_status', 'pending')
                ->whereNotNull('snap_token')
                ->where('created_at', '>=', now()->subHours(24))
                ->get();

            $updated = 0;
            $errors = 0;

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
                                $updated++;
                            } else {
                                $errors++;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $errors++;
                    Log::error("Failed to check order {$order->order_number}", [
                        'error' => $e->getMessage()
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Checked {$pendingOrders->count()} orders, updated {$updated}, errors {$errors}",
                'total_checked' => $pendingOrders->count(),
                'updated' => $updated,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to check pending orders'
            ], 500);
        }
    }
}