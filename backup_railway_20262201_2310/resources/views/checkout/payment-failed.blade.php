@extends('layouts.app')

@section('title', 'Pembayaran Gagal - ' . $order->order_number)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-red-100 rounded-full mb-4">
            <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Pembayaran Gagal</h1>
        <p class="text-gray-600">Terjadi kesalahan saat memproses pembayaran Anda</p>
    </div>

    <!-- Order Summary -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-red-600 text-white px-6 py-4">
            <h2 class="text-xl font-bold">Detail Pesanan</h2>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Nomor Pesanan</p>
                    <p class="text-xl font-bold text-gray-900">{{ $order->order_number }}</p>
                </div>
                <div class="text-left sm:text-right">
                    <p class="text-sm text-gray-600 mb-1">Total Pembayaran</p>
                    <p class="text-2xl font-bold text-red-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
            
            <div class="border-t pt-4">
                <p class="text-sm text-gray-600 mb-1">Pelanggan</p>
                <p class="font-medium text-gray-900">{{ $order->customer_name }}</p>
                <p class="text-sm text-gray-600">{{ $order->customer_phone }}</p>
            </div>
        </div>
    </div>

    <!-- Error Information -->
    <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-6">
        <div class="flex items-start">
            <svg class="w-6 h-6 text-red-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <div>
                <h3 class="text-lg font-bold text-red-900 mb-2">Pembayaran Tidak Berhasil</h3>
                <p class="text-red-800 mb-4">
                    @if(session('error'))
                        {{ session('error') }}
                    @else
                        Pembayaran Anda tidak dapat diproses. Hal ini bisa terjadi karena berbagai alasan seperti koneksi internet yang tidak stabil, saldo tidak mencukupi, atau masalah teknis lainnya.
                    @endif
                </p>
                
                <div class="space-y-2 text-sm text-red-700">
                    <p><strong>Kemungkinan penyebab:</strong></p>
                    <ul class="list-disc list-inside space-y-1 ml-4">
                        <li>Koneksi internet tidak stabil</li>
                        <li>Saldo atau limit kartu tidak mencukupi</li>
                        <li>Informasi pembayaran tidak valid</li>
                        <li>Sesi pembayaran telah kedaluwarsa</li>
                        <li>Gangguan sementara pada sistem pembayaran</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Retry Payment -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-blue-600 text-white px-6 py-4">
            <h2 class="text-xl font-bold">Coba Lagi</h2>
        </div>
        
        <div class="p-6">
            <p class="text-gray-700 mb-6">
                Anda dapat mencoba melakukan pembayaran lagi dengan mengklik tombol di bawah ini. 
                Pastikan koneksi internet Anda stabil dan informasi pembayaran sudah benar.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('checkout.payment', $order->id) }}" 
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-center font-bold py-3 px-8 rounded-lg transition duration-300">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Coba Bayar Lagi
                </a>
                
                <a href="{{ route('checkout.index') }}" 
                   class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 text-center font-bold py-3 px-8 rounded-lg transition duration-300">
                    Ubah Metode Pembayaran
                </a>
            </div>
        </div>
    </div>

    <!-- Alternative Payment Methods -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-green-600 text-white px-6 py-4">
            <h2 class="text-xl font-bold">Metode Pembayaran Alternatif</h2>
        </div>
        
        <div class="p-6">
            <p class="text-gray-700 mb-6">
                Jika masih mengalami kesulitan, Anda dapat menggunakan metode pembayaran manual berikut:
            </p>
            
            <!-- Manual Transfer -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                <div class="flex items-center mb-3">
                    <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-green-900">Transfer Bank Manual</p>
                        <p class="text-sm text-green-700">Transfer langsung ke rekening kami</p>
                    </div>
                </div>
                
                <div class="bg-white border border-green-200 rounded-lg p-4 mb-4">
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
                        <div class="md:col-span-2">
                            <p class="text-sm text-green-600">Jumlah Transfer</p>
                            <p class="font-semibold text-green-900 text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <p class="text-sm text-yellow-800">
                        <strong>Penting:</strong> Setelah transfer, kirim bukti transfer via WhatsApp ke 
                        <strong>0813-1510-3677</strong> dengan menyertakan nomor pesanan: 
                        <strong>{{ $order->order_number }}</strong>
                    </p>
                </div>
            </div>

            <!-- Cash on Delivery -->
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="flex items-center mb-3">
                    <div class="w-8 h-8 bg-orange-600 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-orange-900">Cash on Delivery (COD)</p>
                        <p class="text-sm text-orange-700">Bayar saat barang diterima</p>
                    </div>
                </div>
                
                <p class="text-sm text-orange-800 mb-3">
                    Hubungi customer service kami untuk mengubah metode pembayaran menjadi COD.
                </p>
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <p class="text-sm text-blue-800">
                        <strong>COD</strong> tersedia untuk area Sukabumi dan sekitarnya.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Support -->
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-900 mb-3">Butuh Bantuan?</h3>
        <p class="text-gray-700 mb-4">
            Tim customer service kami siap membantu Anda menyelesaikan masalah pembayaran. 
            Jangan ragu untuk menghubungi kami:
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">WhatsApp</p>
                    <a href="https://wa.me/6281315103677?text=Halo,%20saya%20mengalami%20masalah%20pembayaran%20untuk%20pesanan%20{{ $order->order_number }}" 
                       class="text-green-600 hover:underline">0813-1510-3677</a>
                </div>
            </div>
            
            <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Email</p>
                    <a href="mailto:info@jayasatwaunggul.com?subject=Masalah%20Pembayaran%20-%20{{ $order->order_number }}" 
                       class="text-blue-600 hover:underline">info@jayasatwaunggul.com</a>
                </div>
            </div>
        </div>
        
        <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
            <p class="text-sm text-blue-800">
                <strong>Tips:</strong> Saat menghubungi customer service, sertakan nomor pesanan 
                <strong>{{ $order->order_number }}</strong> untuk mempercepat proses bantuan.
            </p>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('products.index') }}" 
           class="inline-block bg-green-600 hover:bg-green-700 text-white text-center font-bold py-3 px-8 rounded-lg transition duration-300">
            Lanjut Belanja
        </a>
        <a href="{{ route('home') }}" 
           class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 text-center font-bold py-3 px-8 rounded-lg transition duration-300">
            Kembali ke Home
        </a>
    </div>

    <!-- Order Info -->
    <div class="mt-8 text-center text-sm text-gray-600">
        <p>Pesanan Anda masih tersimpan dan dapat dibayar kapan saja.</p>
        <p class="mt-1">Nomor Pesanan: <strong class="text-gray-900">{{ $order->order_number }}</strong></p>
    </div>
</div>
@endsection