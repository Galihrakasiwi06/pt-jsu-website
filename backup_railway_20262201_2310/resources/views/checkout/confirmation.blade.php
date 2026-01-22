@extends('layouts.app')

@section('title', 'Invoice Pesanan')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Success Message -->
    <div class="text-center mb-8">
        @if($order->payment_status === 'paid')
            <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-4">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pembayaran Berhasil!</h1>
            <p class="text-gray-600">Terima kasih telah berbelanja di PT Jaya Satwa Unggul</p>
        @elseif($order->payment_status === 'pending')
            <div class="inline-flex items-center justify-center w-20 h-20 bg-yellow-100 rounded-full mb-4">
                <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Menunggu Pembayaran</h1>
            <p class="text-gray-600">Silakan lakukan pembayaran untuk menyelesaikan pesanan Anda</p>
        @else
            <div class="inline-flex items-center justify-center w-20 h-20 bg-red-100 rounded-full mb-4">
                <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pembayaran Gagal</h1>
            <p class="text-gray-600">Terjadi masalah dengan pembayaran Anda</p>
        @endif
    </div>

    <!-- Invoice -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-green-600 text-white px-6 py-4">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold">INVOICE</h2>
                <button onclick="window.print()" class="bg-white text-green-600 px-4 py-2 rounded hover:bg-gray-100 transition duration-300 text-sm font-medium">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Cetak
                </button>
            </div>
        </div>

        <div class="p-6">
            <!-- Order Number & Date -->
            <div class="mb-6 pb-6 border-b">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Nomor Invoice</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $order->order_number }}</p>
                    </div>
                    <div class="text-left sm:text-right">
                        <p class="text-sm text-gray-600 mb-1">Tanggal</p>
                        <p class="text-lg font-medium text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="mb-6 pb-6 border-b">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Pelanggan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Nama</p>
                        <p class="font-medium text-gray-900">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Telepon</p>
                        <p class="font-medium text-gray-900">{{ $order->customer_phone }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-600">Alamat</p>
                        <p class="font-medium text-gray-900">{{ $order->customer_address }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="mb-6 pb-6 border-b">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Produk yang Dipesan</h3>
                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                    @php
                        $product = \App\Models\Product::find($item->product_id);
                        $primaryPhoto = $product ? $product->primaryPhoto : null;
                    @endphp
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <!-- Product Image -->
                            <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0 border border-gray-200">
                                @if($primaryPhoto)
                                    <img src="{{ $primaryPhoto->thumbnail_url }}" 
                                         alt="{{ $item->product_name }}" 
                                         class="w-full h-full object-cover object-center">
                                @else
                                    <div class="bg-gradient-to-br from-green-500 to-green-600 w-full h-full flex items-center justify-center">
                                        <span class="text-white font-bold text-xs text-center px-1">{{ $item->product_code }}</span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                <p class="text-sm text-gray-500">{{ $item->package_size }} × {{ $item->quantity }} kg</p>
                                <p class="text-sm text-gray-500">@ Rp {{ number_format($item->unit_price, 0, ',', '.') }}/kg</p>
                            </div>
                        </div>
                        <p class="font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Payment Method Information -->
            <div class="mb-6 pb-6 border-b">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Metode Pembayaran</h3>
                
                @if($order->payment_method === 'qris')
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-blue-900">QRIS</p>
                                <p class="text-sm text-blue-700">Scan QR Code untuk melakukan pembayaran</p>
                            </div>
                        </div>
                        
                        @if($order->qris_merchant_name)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <p class="text-sm text-blue-600">Merchant</p>
                                    <p class="font-medium text-blue-900">{{ $order->qris_merchant_name }}</p>
                                </div>
                                @if($order->qris_nmid)
                                    <div>
                                        <p class="text-sm text-blue-600">NMID</p>
                                        <p class="font-medium text-blue-900">{{ $order->qris_nmid }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif
                        
                        <div class="flex justify-center">
                            <div class="bg-white p-4 rounded-lg border border-blue-200">
                                <img src="{{ asset('images/qris/placeholder.svg') }}" 
                                     alt="QRIS QR Code" 
                                     class="w-48 h-48 object-contain">
                            </div>
                        </div>
                        
                        <p class="text-sm text-blue-700 text-center mt-3">
                            Gunakan aplikasi mobile banking atau e-wallet untuk scan QR Code di atas
                        </p>
                    </div>
                    
                @elseif($order->payment_method === 'transfer')
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-green-900">Transfer Bank</p>
                                <p class="text-sm text-green-700">Transfer ke rekening bank berikut</p>
                            </div>
                        </div>
                        
                        <div class="bg-white border border-green-200 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-green-600">Bank</p>
                                    <p class="font-semibold text-green-900">BCA</p>
                                </div>
                                <div>
                                    <p class="text-sm text-green-600">No. Rekening</p>
                                    <p class="font-semibold text-green-900">1234567890</p>
                                </div>
                                <div class="md:col-span-2">
                                    <p class="text-sm text-green-600">Atas Nama</p>
                                    <p class="font-semibold text-green-900">PT Jaya Satwa Unggul</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-sm text-yellow-800">
                                <strong>Penting:</strong> Setelah transfer, mohon kirim bukti transfer via WhatsApp ke 
                                <strong>6281315103677</strong> dengan menyertakan nomor invoice: 
                                <strong>{{ $order->order_number }}</strong>
                            </p>
                        </div>
                    </div>
                    
                @elseif($order->payment_method === 'cash')
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <div class="w-8 h-8 bg-orange-600 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-orange-900">Cash on Delivery</p>
                                <p class="text-sm text-orange-700">Bayar saat barang diterima</p>
                            </div>
                        </div>
                        
                        <div class="bg-white border border-orange-200 rounded-lg p-4">
                            <div class="space-y-3">
                                <div class="flex items-start">
                                    <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                        <span class="text-orange-600 font-semibold text-sm">1</span>
                                    </div>
                                    <p class="text-sm text-orange-800">Pesanan akan diproses dan dikirim ke alamat Anda</p>
                                </div>
                                <div class="flex items-start">
                                    <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                        <span class="text-orange-600 font-semibold text-sm">2</span>
                                    </div>
                                    <p class="text-sm text-orange-800">Kurir akan menghubungi Anda sebelum pengiriman</p>
                                </div>
                                <div class="flex items-start">
                                    <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                        <span class="text-orange-600 font-semibold text-sm">3</span>
                                    </div>
                                    <p class="text-sm text-orange-800">Bayar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> saat barang diterima</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                            <p class="text-sm text-blue-800">
                                <strong>COD</strong> tersedia untuk area Sukabumi dan sekitarnya. 
                                Untuk area lain, silakan pilih metode pembayaran Transfer Bank atau QRIS.
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Total -->
            <div class="flex justify-between items-center text-xl font-bold text-gray-900">
                <span>Total Pembayaran</span>
                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Thank You Message -->
    @if($order->payment_status === 'paid')
        <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-green-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <div class="text-sm text-green-800">
                    <p class="font-semibold mb-2">Pembayaran Anda telah berhasil diproses!</p>
                    <p>Pesanan Anda akan segera kami proses dan kirimkan sesuai alamat yang tertera. Kami akan menghubungi Anda untuk konfirmasi pengiriman.</p>
                </div>
            </div>
        </div>
    @elseif($order->payment_status === 'pending')
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-yellow-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <div class="text-sm text-yellow-800">
                    <p class="font-semibold mb-2">Pembayaran Anda sedang diproses</p>
                    @if($order->payment_method === 'cash')
                        <p>Pesanan COD Anda telah dikonfirmasi. Tim kami akan segera memproses dan menghubungi Anda untuk pengiriman.</p>
                    @else
                        <p>Kami sedang menunggu konfirmasi pembayaran. Jika Anda sudah melakukan pembayaran, mohon tunggu beberapa saat untuk konfirmasi otomatis.</p>
                        <div class="mt-3 space-x-3">
                            <a href="{{ route('checkout.payment', $order->id) }}" 
                               class="inline-block bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded transition duration-300">
                                Lakukan Pembayaran
                            </a>
                            <button onclick="refreshPaymentStatus()" id="refresh-status-btn"
                                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-300">
                                Periksa Status
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-6">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-red-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <div class="text-sm text-red-800">
                    <p class="font-semibold mb-2">Pembayaran Gagal</p>
                    <p>Terjadi masalah dengan pembayaran Anda. Silakan coba lagi atau hubungi customer service kami.</p>
                    <div class="mt-3 space-x-3">
                        <a href="{{ route('checkout.payment', $order->id) }}" 
                           class="inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-300">
                            Coba Lagi
                        </a>
                        <a href="{{ route('checkout.payment-failed', $order->id) }}" 
                           class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded transition duration-300">
                            Lihat Opsi Lain
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('products.index') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white text-center font-bold py-3 px-8 rounded-lg transition duration-300">
            Lanjut Belanja
        </a>
        <a href="{{ route('home') }}" class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 text-center font-bold py-3 px-8 rounded-lg transition duration-300">
            Kembali ke Home
        </a>
    </div>

    <!-- Contact Information -->
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-900 mb-3">Informasi Kontak</h3>
        <p class="text-gray-700 mb-3">Jika Anda memiliki pertanyaan tentang pesanan ini, silakan hubungi kami:</p>
        <div class="space-y-2 text-gray-700">
            <p><strong>Telepon:</strong> 0813-1510-3677</p>
            <p><strong>WhatsApp:</strong> 6281315103677</p>
            <p><strong>Email:</strong> info@jayasatwaunggul.com</p>
        </div>
    </div>

    <!-- Order Tracking Info -->
    <div class="mt-8 text-center text-sm text-gray-600">
        <p>Simpan invoice ini sebagai bukti pembayaran Anda.</p>
        <p class="mt-1">Nomor Invoice: <strong class="text-gray-900">{{ $order->order_number }}</strong></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Payment status check - only for pending payments
document.addEventListener('DOMContentLoaded', function() {
    // Only check if order is still pending and not cash payment
    @if($order->payment_status === 'pending' && $order->payment_method !== 'cash')
    // Check payment status immediately when page loads
    checkPaymentStatusImmediate();
    
    // Continue checking every 15 seconds for 5 minutes only
    let checkCount = 0;
    const maxChecks = 20; // Check for 5 minutes (20 * 15 seconds)
    
    const immediateCheckInterval = setInterval(function() {
        checkCount++;
        checkPaymentStatusImmediate();
        
        if (checkCount >= maxChecks) {
            clearInterval(immediateCheckInterval);
            console.log('Payment status check stopped after 5 minutes');
        }
    }, 15000); // Check every 15 seconds
    @endif
});

function checkPaymentStatusImmediate() {
    const orderNumber = '{{ $order->order_number }}';
    
    // Use instant check endpoint with timeout for faster response
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 8000); // 8 second timeout
    
    fetch(`/payment/instant-check/${orderNumber}`, {
        signal: controller.signal,
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
        .then(response => {
            clearTimeout(timeoutId);
            return response.json();
        })
        .then(data => {
            if (data.success && data.updated) {
                console.log('Payment status updated!', data);
                
                // Show success notification and redirect
                showSuccessNotification('Pembayaran berhasil dikonfirmasi!');
                
                // Refresh page after 2 seconds to show updated status
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            }
        })
        .catch(error => {
            clearTimeout(timeoutId);
            if (error.name !== 'AbortError') {
                console.error('Error checking payment status:', error);
            }
        });
}

function showSuccessNotification(message) {
    const notification = document.createElement('div');
    notification.innerHTML = `
        <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                ${message}
            </div>
        </div>
    `;
    document.body.appendChild(notification);
    
    // Remove notification after 5 seconds
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Manual refresh button for pending payments
@if($order->payment_status === 'pending' && $order->payment_method !== 'cash')
function refreshPaymentStatus() {
    const button = document.getElementById('refresh-status-btn');
    if (button) {
        button.disabled = true;
        button.innerHTML = 'Memeriksa...';
        
        checkPaymentStatusImmediate();
        
        setTimeout(() => {
            button.disabled = false;
            button.innerHTML = 'Periksa Status';
        }, 3000);
    }
}
@endif
</script>
@endpush
