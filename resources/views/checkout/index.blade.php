@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content: Product Details and Customer Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Product Details Section -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Detail Produk</h2>
                    
                    <div class="space-y-4">
                        @foreach($cartItems as $item)
                        @php
                            $product = \App\Models\Product::find($item['product_id']);
                            $primaryPhoto = $product ? $product->primaryPhoto : null;
                        @endphp
                        <div class="flex flex-wrap items-start gap-4 py-4 border-b last:border-b-0">
                            <!-- Product Image (80x80px) -->
                            <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0 border border-gray-200">
                                @if($primaryPhoto)
                                    <img src="{{ $primaryPhoto->thumbnail_url }}" 
                                         alt="{{ $item['name'] }}" 
                                         class="w-full h-full object-cover object-center">
                                @else
                                    <div class="bg-gradient-to-br from-green-500 to-green-600 w-full h-full flex items-center justify-center">
                                        <span class="text-white font-bold text-xs text-center px-1">{{ $item['code'] }}</span>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Product Information -->
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-900 text-base mb-1">{{ $item['name'] }}</h3>
                                <p class="text-sm text-gray-600 mb-2">Ukuran Kemasan: {{ $item['package_size'] }}</p>
                                <div class="flex items-center gap-4 text-sm">
                                    <span class="text-gray-600">Jumlah: <span class="font-medium text-gray-900">{{ $item['quantity'] }} kg</span></span>
                                    <span class="text-gray-600">Harga: <span class="font-medium text-gray-900">Rp {{ number_format($item['price'], 0, ',', '.') }}/kg</span></span>
                                </div>
                            </div>
                            
                            <!-- Subtotal -->
                            <div class="text-right flex-shrink-0 hidden sm:block">
                                <p class="text-sm text-gray-600 mb-1">Subtotal</p>
                                <p class="font-bold text-gray-900 text-lg">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                            </div>
                            <!-- Subtotal for mobile -->
                            <div class="w-full mt-2 sm:hidden">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Subtotal</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Total Section -->
                    <div class="mt-6 pt-6 border-t-2 border-gray-200">
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-gray-900">Total Pembayaran</span>
                            <span class="text-2xl font-bold text-green-600">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Informasi Pelanggan</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('customer_name') border-red-500 @enderror">
                            @error('customer_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Telepon <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('customer_phone') border-red-500 @enderror">
                            @error('customer_phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_address" class="block text-sm font-medium text-gray-700 mb-2">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea id="customer_address" name="customer_address" rows="4" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('customer_address') border-red-500 @enderror">{{ old('customer_address') }}</textarea>
                            @error('customer_address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 lg:sticky lg:top-24">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Ringkasan Pesanan</h2>
                    
                    <!-- Order Summary Details -->
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span class="font-medium">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Biaya Admin</span>
                            <span class="font-medium">Rp 0</span>
                        </div>
                        <div class="border-t pt-3 flex justify-between text-lg font-bold text-gray-900">
                            <span>Total</span>
                            <span class="text-green-600">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            <div class="text-sm text-blue-800">
                                <p class="font-semibold mb-1">Metode Pembayaran</p>
                                <p>Anda dapat memilih metode pembayaran (QRIS, Transfer Bank, Credit Card, E-Wallet, dll) di halaman berikutnya.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden input for payment method -->
                    <input type="hidden" name="payment_method" value="other">

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-6 rounded-lg transition duration-300 shadow-lg hover:shadow-xl">
                        Lanjutkan ke Pembayaran
                    </button>

                    <a href="{{ route('cart.index') }}" class="block w-full mt-3 text-center text-gray-600 hover:text-gray-800 text-sm">
                        ← Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Simple form submission - redirect to payment page
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action*="checkout/process"]');
    if (!form) {
        return;
    }
    
    form.addEventListener('submit', function(e) {
        // Disable submit button and show loading
        const submitButton = form.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.innerHTML;
        submitButton.disabled = true;
        submitButton.innerHTML = '<svg class="animate-spin h-5 w-5 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
        
        // Let the form submit normally - backend will redirect to payment page
    });
});
</script>
@endpush
