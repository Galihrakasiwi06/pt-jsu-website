@extends('layouts.admin')

@section('title', 'Detail Data Penjualan ')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.manual-sales.index') }}" 
                   class="text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Detail Data Penjualan </h1>
                    <p class="text-gray-600 mt-1">Order #{{ $order->order_number }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                @if($order->is_manual_entry)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-800">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Manual Entry
                    </span>
                    <a href="{{ route('admin.manual-sales.edit', $order->id) }}" 
                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-semibold">
                        Edit
                    </a>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-green-100 text-green-800">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        Online Order
                    </span>
                    <a href="{{ route('admin.transactions.show', $order->id) }}" 
                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-semibold">
                        Edit Status
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Order</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">No. Order</p>
                        <p class="font-semibold">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Dibuat</p>
                        <p class="font-semibold">{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
                        @if($order->created_at != $order->updated_at)
                            <p class="text-xs text-gray-500 mt-1">Terakhir diupdate: {{ $order->updated_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status Pembayaran</p>
                        <p>
                            @if($order->payment_status === 'paid')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Lunas
                                </span>
                            @elseif($order->payment_status === 'pending')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Pending
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    Gagal
                                </span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Metode Pembayaran</p>
                        <p class="font-semibold">
                            @if($order->payment_method === 'cash')
                                Tunai
                            @elseif($order->payment_method === 'transfer')
                                Transfer Bank
                            @elseif($order->payment_method === 'qris')
                                QRIS
                            @else
                                {{ ucfirst($order->payment_method) }}
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Dibuat Oleh</p>
                        <p class="font-semibold">{{ $order->creator->name ?? 'System' }}</p>
                    </div>
                    @if($order->notes)
                        <div class="col-span-2">
                            <p class="text-sm text-gray-600">Catatan</p>
                            <p class="font-semibold">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Customer Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Pelanggan</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Nama</p>
                        <p class="font-semibold">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">No. Telepon</p>
                        <p class="font-semibold">{{ $order->customer_phone }}</p>
                    </div>
                    @if($order->customer_email)
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="font-semibold">{{ $order->customer_email }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-600">Alamat</p>
                        <p class="font-semibold">{{ $order->customer_address }}</p>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Produk</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Harga</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="px-4 py-4">
                                        <div class="font-medium text-gray-900">{{ $item->product->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $item->product->code }}</div>
                                    </td>
                                    <td class="px-4 py-4 text-right text-gray-900">
                                        Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4 text-center text-gray-900">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-4 py-4 text-right font-semibold text-gray-900">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Audit Trail -->
            @if($order->auditLogs->count() > 0)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Riwayat Perubahan</h2>
                    <div class="space-y-3">
                        @foreach($order->auditLogs as $log)
                            <div class="border-l-4 border-blue-500 pl-4 py-2">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $log->action }}</p>
                                        <p class="text-sm text-gray-600">{{ $log->user->name ?? 'System' }}</p>
                                    </div>
                                    <p class="text-sm text-gray-500">{{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
                                </div>
                                @if($log->changes)
                                    <div class="mt-2 text-sm text-gray-600">
                                        <pre class="bg-gray-50 p-2 rounded">{{ json_encode($log->changes, JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column - Summary -->
        <div class="space-y-6">
            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Ringkasan</h2>
                
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal:</span>
                        <span class="font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t pt-3">
                        <div class="flex justify-between text-lg font-bold text-gray-800">
                            <span>Total:</span>
                            <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 space-y-2">
                    @if($order->is_manual_entry)
                        <a href="{{ route('admin.manual-sales.edit', $order->id) }}" 
                           class="block w-full text-center bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                            Edit Penjualan
                        </a>
                    @else
                        <a href="{{ route('admin.transactions.show', $order->id) }}" 
                           class="block w-full text-center bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                            Edit Status Transaksi
                        </a>
                    @endif
                    <a href="{{ route('admin.manual-sales.index') }}" 
                       class="block w-full text-center bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg font-semibold transition duration-300">
                        Kembali
                    </a>
                    <form action="{{ route('admin.manual-sales.destroy', $order->id) }}" method="POST" 
                          onsubmit="return confirm('⚠️ PERHATIAN!\n\nAnda akan menghapus {{ $order->is_manual_entry ? 'data penjualan manual' : 'transaksi online' }}:\n• No. Order: {{ $order->order_number }}\n• Customer: {{ $order->customer_name }}\n• Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}\n\n{{ $order->is_manual_entry ? 'Data akan dihapus dari Data Penjualan.' : 'Data akan dihapus dari Data Penjualan dan Transaksi.' }}\nStok produk akan dikembalikan secara otomatis.\n\nApakah Anda yakin ingin melanjutkan?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                            Hapus {{ $order->is_manual_entry ? 'Penjualan' : 'Transaksi' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
