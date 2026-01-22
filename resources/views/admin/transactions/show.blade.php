@extends('layouts.admin')

@section('title', 'Detail Transaksi')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Detail Transaksi</h1>
            <p class="text-gray-600 mt-2">Order #{{ $order->order_number }}</p>
        </div>
        <a href="{{ route('admin.transactions.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition duration-300">
            Kembali
        </a>
    </div>
</div>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Customer Information -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Pelanggan</h2>
            <div class="space-y-3">
                <div class="flex">
                    <span class="w-32 text-gray-600 font-medium">Nama:</span>
                    <span class="text-gray-900">{{ $order->customer_name }}</span>
                </div>
                <div class="flex">
                    <span class="w-32 text-gray-600 font-medium">Telepon:</span>
                    <span class="text-gray-900">{{ $order->customer_phone }}</span>
                </div>
                <div class="flex">
                    <span class="w-32 text-gray-600 font-medium">Alamat:</span>
                    <span class="text-gray-900">{{ $order->customer_address }}</span>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Item Pesanan</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kemasan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $item->product_name }}</div>
                                <div class="text-sm text-gray-500">{{ $item->product_code }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $item->package_size }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $item->quantity }} kg</td>
                            <td class="px-4 py-3 text-sm font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-right font-bold text-gray-900">Total:</td>
                            <td class="px-4 py-3 text-lg font-bold text-green-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Order Status & Actions -->
    <div class="space-y-6">
        <!-- Order Status -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Status Order</h2>
            <form action="{{ route('admin.transactions.updateStatus', $order) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Order</label>
                    <select name="order_status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ $order->order_status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Pembayaran</label>
                    <select name="payment_status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                    Update Status
                </button>
            </form>
        </div>

        <!-- Payment Information -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Pembayaran</h2>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Metode:</span>
                    <span class="text-gray-900 font-medium uppercase">{{ $order->payment_method }}</span>
                </div>
                @if($order->qris_merchant_name)
                <div class="flex justify-between">
                    <span class="text-gray-600">Merchant:</span>
                    <span class="text-gray-900">{{ $order->qris_merchant_name }}</span>
                </div>
                @endif
                @if($order->qris_nmid)
                <div class="flex justify-between">
                    <span class="text-gray-600">NMID:</span>
                    <span class="text-gray-900">{{ $order->qris_nmid }}</span>
                </div>
                @endif
                @if($order->paid_at)
                <div class="flex justify-between">
                    <span class="text-gray-600">Dibayar:</span>
                    <span class="text-gray-900">{{ $order->paid_at->format('d M Y H:i') }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Order Timeline -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Timeline</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Dibuat:</span>
                    <span class="text-gray-900">{{ $order->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Diupdate:</span>
                    <span class="text-gray-900">{{ $order->updated_at->format('d M Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
