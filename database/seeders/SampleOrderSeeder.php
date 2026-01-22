<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

class SampleOrderSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get some products for the orders
        $products = Product::where('is_active', true)->take(5)->get();
        
        if ($products->isEmpty()) {
            $this->command->info('No products found. Please run ProductSeeder first.');
            return;
        }

        // Create sample orders for the last 6 months
        $orders = [
            [
                'order_number' => 'ORD-2024-001',
                'customer_name' => 'John Doe',
                'customer_phone' => '081234567890',
                'customer_address' => 'Jl. Merdeka No. 123, Jakarta',
                'total_amount' => 500000,
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'payment_method' => 'qris',
                'is_manual_entry' => false,
                'created_at' => Carbon::now()->subMonths(5),
            ],
            [
                'order_number' => 'ORD-2024-002',
                'customer_name' => 'Jane Smith',
                'customer_phone' => '081234567891',
                'customer_address' => 'Jl. Sudirman No. 456, Jakarta',
                'total_amount' => 750000,
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'payment_method' => 'transfer',
                'is_manual_entry' => false,
                'created_at' => Carbon::now()->subMonths(4),
            ],
            [
                'order_number' => 'ORD-2024-003',
                'customer_name' => 'Bob Johnson',
                'customer_phone' => '081234567892',
                'customer_address' => 'Jl. Thamrin No. 789, Jakarta',
                'total_amount' => 1200000,
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'payment_method' => 'cash',
                'is_manual_entry' => true,
                'created_at' => Carbon::now()->subMonths(3),
            ],
            [
                'order_number' => 'ORD-2024-004',
                'customer_name' => 'Alice Brown',
                'customer_phone' => '081234567893',
                'customer_address' => 'Jl. Gatot Subroto No. 321, Jakarta',
                'total_amount' => 850000,
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'payment_method' => 'qris',
                'is_manual_entry' => false,
                'created_at' => Carbon::now()->subMonths(2),
            ],
            [
                'order_number' => 'ORD-2024-005',
                'customer_name' => 'Charlie Wilson',
                'customer_phone' => '081234567894',
                'customer_address' => 'Jl. Kuningan No. 654, Jakarta',
                'total_amount' => 950000,
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'payment_method' => 'transfer',
                'is_manual_entry' => true,
                'created_at' => Carbon::now()->subMonth(),
            ],
            [
                'order_number' => 'ORD-2024-006',
                'customer_name' => 'Diana Davis',
                'customer_phone' => '081234567895',
                'customer_address' => 'Jl. Senayan No. 987, Jakarta',
                'total_amount' => 1100000,
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'payment_method' => 'qris',
                'is_manual_entry' => false,
                'created_at' => Carbon::now()->subWeeks(2),
            ],
            [
                'order_number' => 'ORD-2024-007',
                'customer_name' => 'Edward Miller',
                'customer_phone' => '081234567896',
                'customer_address' => 'Jl. Kemang No. 147, Jakarta',
                'total_amount' => 650000,
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'payment_method' => 'cash',
                'is_manual_entry' => true,
                'created_at' => Carbon::now()->subWeek(),
            ],
            [
                'order_number' => 'ORD-2024-008',
                'customer_name' => 'Fiona Garcia',
                'customer_phone' => '081234567897',
                'customer_address' => 'Jl. Menteng No. 258, Jakarta',
                'total_amount' => 800000,
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'payment_method' => 'qris',
                'is_manual_entry' => false,
                'created_at' => Carbon::now()->subDays(3),
            ],
        ];

        foreach ($orders as $orderData) {
            Order::create($orderData);
        }

        $this->command->info('Sample orders created successfully!');
        $this->command->info('Total Revenue: Rp ' . number_format(array_sum(array_column($orders, 'total_amount')), 0, ',', '.'));
    }
}