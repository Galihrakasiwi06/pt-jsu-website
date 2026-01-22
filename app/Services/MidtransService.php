<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Create Snap transaction token
     *
     * @param array $params
     * @return string Snap token
     */
    public function createTransaction($params)
    {
        try {
            $snapToken = Snap::getSnapToken($params);
            return $snapToken;
        } catch (\Exception $e) {
            throw new \Exception('Failed to create Midtrans transaction: ' . $e->getMessage());
        }
    }

    /**
     * Get transaction status
     *
     * @param string $orderId
     * @return object
     */
    public function getTransactionStatus($orderId)
    {
        try {
            $status = Transaction::status($orderId);
            return $status;
        } catch (\Exception $e) {
            throw new \Exception('Failed to get transaction status: ' . $e->getMessage());
        }
    }

    /**
     * Build transaction parameters for Snap
     *
     * @param \App\Models\Order $order
     * @return array
     */
    public function buildTransactionParams($order)
    {
        $items = [];
        foreach ($order->orderItems as $item) {
            $items[] = [
                'id' => $item->product_id,
                'price' => (int) $item->unit_price,
                'quantity' => $item->quantity,
                'name' => $item->product_name,
            ];
        }

        return [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total_amount,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $order->customer_name,
                'phone' => $order->customer_phone,
                'address' => $order->customer_address,
            ],
            'enabled_payments' => $this->getEnabledPayments($order->payment_method),
        ];
    }

    /**
     * Get enabled payment methods based on selected method
     *
     * @param string $paymentMethod
     * @return array
     */
    private function getEnabledPayments($paymentMethod)
    {
        switch ($paymentMethod) {
            case 'qris':
                return ['qris'];
            case 'transfer':
                return ['bank_transfer'];
            case 'cash':
                // COD tidak menggunakan Midtrans
                return [];
            default:
                // Enable only basic payment methods that are commonly available
                return ['qris', 'bank_transfer'];
        }
    }

    /**
     * Check if payment method uses Midtrans
     *
     * @param string $paymentMethod
     * @return bool
     */
    public function usesMidtrans($paymentMethod)
    {
        return in_array($paymentMethod, ['qris', 'transfer', 'other']);
    }
}
