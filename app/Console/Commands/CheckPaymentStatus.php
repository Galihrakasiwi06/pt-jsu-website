<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Services\MidtransService;
use App\Services\PaymentStatusService;
use Illuminate\Support\Facades\Log;

class CheckPaymentStatus extends Command
{
    protected $signature = 'payment:check-status';
    protected $description = 'Check payment status for pending orders from Midtrans';

    protected $midtransService;
    protected $paymentStatusService;

    public function __construct(MidtransService $midtransService, PaymentStatusService $paymentStatusService)
    {
        parent::__construct();
        $this->midtransService = $midtransService;
        $this->paymentStatusService = $paymentStatusService;
    }

    public function handle()
    {
        $this->info('Checking payment status for pending orders...');

        // Get all pending orders with snap_token (online payments)
        $pendingOrders = Order::where('payment_status', 'pending')
            ->whereNotNull('snap_token')
            ->where('created_at', '>=', now()->subHours(24)) // Only check orders from last 24 hours
            ->get();

        if ($pendingOrders->isEmpty()) {
            $this->info('No pending orders found.');
            return;
        }

        $this->info("Found {$pendingOrders->count()} pending orders to check.");

        foreach ($pendingOrders as $order) {
            try {
                $this->info("Checking order: {$order->order_number}");

                // Get transaction status from Midtrans
                $status = $this->midtransService->getTransactionStatus($order->order_number);

                if ($status) {
                    $transactionStatus = $status->transaction_status ?? '';
                    $fraudStatus = $status->fraud_status ?? '';

                    $this->info("Order {$order->order_number}: {$transactionStatus}");

                    // Create notification array similar to webhook
                    $notification = [
                        'order_id' => $order->order_number,
                        'transaction_status' => $transactionStatus,
                        'fraud_status' => $fraudStatus,
                        'payment_type' => $status->payment_type ?? '',
                        'transaction_time' => $status->transaction_time ?? now()->format('Y-m-d H:i:s'),
                        'gross_amount' => $status->gross_amount ?? $order->total_amount,
                        'status_code' => $status->status_code ?? '200'
                    ];

                    // Process if status changed
                    if (in_array($transactionStatus, ['settlement', 'capture', 'deny', 'expire', 'cancel'])) {
                        $result = $this->paymentStatusService->processPaymentNotification($notification);
                        
                        if ($result['success']) {
                            $this->info("✅ Order {$order->order_number} updated successfully!");
                        } else {
                            $this->error("❌ Failed to update order {$order->order_number}: {$result['error']}");
                        }
                    }
                }

            } catch (\Exception $e) {
                $this->error("Error checking order {$order->order_number}: " . $e->getMessage());
                Log::error("Payment status check failed for order {$order->order_number}", [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        $this->info('Payment status check completed.');
    }
}