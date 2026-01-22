<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index(Request $request)
    {
        $query = Order::with('orderItems.product')->latest();

        // Search by order number, customer name, or phone
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $search . '%');
            });
        }

        // Filter by order status
        if ($request->has('status') && $request->status != '') {
            $query->where('order_status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status != '') {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by period type
        if ($request->has('period_type') && $request->period_type != '') {
            $query->where('period_type', $request->period_type);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $orders = $query->paginate(20)->appends($request->all());

        return view('admin.transactions.index', compact('orders'));
    }

    /**
     * Display the specified transaction.
     */
    public function show(Order $order)
    {
        $order->load('orderItems.product');
        
        return view('admin.transactions.show', compact('order'));
    }

    /**
     * Update the order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,processing,completed,cancelled',
            'payment_status' => 'nullable|in:pending,paid,failed',
        ]);

        $order->update([
            'order_status' => $request->order_status,
        ]);

        if ($request->has('payment_status')) {
            $order->update([
                'payment_status' => $request->payment_status,
            ]);

            if ($request->payment_status === 'paid' && !$order->paid_at) {
                $order->markAsPaid();
            }
        }

        // Clear dashboard cache when order status is updated
        // This ensures pending orders list is refreshed immediately
        \Illuminate\Support\Facades\Cache::forget('dashboard_recent_orders');
        \Illuminate\Support\Facades\Cache::forget('dashboard_stats');
        \Illuminate\Support\Facades\Cache::forget('dashboard_stats_realtime');

        return redirect()
            ->route('admin.transactions.show', $order)
            ->with('success', 'Status transaksi berhasil diperbarui.');
    }
}
