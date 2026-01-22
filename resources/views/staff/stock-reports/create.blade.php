@extends('layouts.staff')

@section('title', 'Buat Laporan Stok')
@section('page-title', 'Buat Laporan Stok Baru')

@section('content')
<!-- Back Button -->
<div class="mb-6">
    <a href="{{ route('staff.stock-reports.index') }}" 
       class="inline-flex items-center text-blue-600 hover:text-blue-800 transition-colors duration-200">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Kembali ke Daftar Laporan
    </a>
</div>

<!-- Form -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-bold text-gray-900">Formulir Laporan Stok</h2>
        <p class="text-sm text-gray-600 mt-1">Laporkan masalah stok produk kepada admin untuk ditindaklanjuti.</p>
    </div>
    
    <form method="POST" action="{{ route('staff.stock-reports.store') }}" class="p-6">
        @csrf
        
        <!-- Product Selection -->
        <div class="mb-6">
            <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">
                Pilih Produk <span class="text-red-500">*</span>
            </label>
            <select name="product_id" id="product_id" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('product_id') border-red-500 @enderror">
                <option value="">-- Pilih Produk --</option>
                @foreach(\App\Models\Product::where('is_active', true)->orderBy('name')->get() as $productOption)
                    <option value="{{ $productOption->id }}" 
                            data-stock="{{ $productOption->stockBatches->sum('quantity') }}"
                            {{ (old('product_id', $product?->id) == $productOption->id) ? 'selected' : '' }}>
                        {{ $productOption->name }} ({{ $productOption->code }}) - 
                        Stok: {{ $productOption->stockBatches->sum('quantity') }} kg
                    </option>
                @endforeach
            </select>
            @error('product_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Current Stock Display -->
        <div id="currentStockInfo" class="mb-6 p-4 bg-gray-50 rounded-md {{ $product ? '' : 'hidden' }}">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">Stok Saat Ini:</span>
                <span id="currentStockValue" class="text-lg font-bold {{ $product && $product->stockBatches->sum('quantity') <= 50 ? 'text-red-600' : 'text-green-600' }}">
                    {{ $product ? $product->stockBatches->sum('quantity') : 0 }} kg
                </span>
            </div>
        </div>
        
        <!-- Report Type -->
        <div class="mb-6">
            <label for="report_type" class="block text-sm font-medium text-gray-700 mb-2">
                Jenis Laporan <span class="text-red-500">*</span>
            </label>
            <select name="report_type" id="report_type" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('report_type') border-red-500 @enderror">
                <option value="">-- Pilih Jenis Laporan --</option>
                <option value="out_of_stock" {{ old('report_type') == 'out_of_stock' ? 'selected' : '' }}>
                    Stok Habis - Produk sudah tidak tersedia
                </option>
                <option value="low_stock" {{ old('report_type') == 'low_stock' ? 'selected' : '' }}>
                    Stok Menipis - Produk perlu segera diisi ulang
                </option>
                <option value="expired_stock" {{ old('report_type') == 'expired_stock' ? 'selected' : '' }}>
                    Stok Kadaluarsa - Ada produk yang sudah kadaluarsa
                </option>
            </select>
            @error('report_type')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Requested Quantity (Optional) -->
        <div class="mb-6">
            <label for="requested_quantity" class="block text-sm font-medium text-gray-700 mb-2">
                Jumlah Stok yang Dibutuhkan (kg) <span class="text-gray-500">(Opsional)</span>
            </label>
            <input type="number" name="requested_quantity" id="requested_quantity" min="1" step="1"
                   value="{{ old('requested_quantity') }}"
                   placeholder="Contoh: 100"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('requested_quantity') border-red-500 @enderror">
            <p class="mt-1 text-sm text-gray-500">Berikan perkiraan jumlah stok yang dibutuhkan untuk membantu admin dalam perencanaan.</p>
            @error('requested_quantity')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Message -->
        <div class="mb-6">
            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                Catatan Tambahan <span class="text-gray-500">(Opsional)</span>
            </label>
            <textarea name="message" id="message" rows="4" maxlength="500"
                      placeholder="Berikan detail tambahan tentang masalah stok ini..."
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
            <div class="flex justify-between mt-1">
                <p class="text-sm text-gray-500">Jelaskan detail masalah atau informasi penting lainnya.</p>
                <span id="messageCounter" class="text-sm text-gray-400">0/500</span>
            </div>
            @error('message')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
            <a href="{{ route('staff.stock-reports.index') }}" 
               class="px-6 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors duration-200">
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 transition-colors duration-200 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                </svg>
                Kirim Laporan
            </button>
        </div>
    </form>
</div>

<!-- Help Section -->
<div class="mt-6 bg-blue-50 rounded-lg p-6">
    <div class="flex items-start">
        <svg class="w-6 h-6 text-blue-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <h3 class="text-lg font-medium text-blue-900 mb-2">Panduan Laporan Stok</h3>
            <div class="text-sm text-blue-800 space-y-2">
                <p><strong>Stok Habis:</strong> Gunakan ketika produk benar-benar sudah tidak tersedia (0 kg).</p>
                <p><strong>Stok Menipis:</strong> Gunakan ketika stok produk sudah sedikit dan perlu segera diisi ulang.</p>
                <p><strong>Stok Kadaluarsa:</strong> Gunakan ketika ada batch produk yang sudah melewati tanggal kadaluarsa.</p>
                <p class="mt-3"><strong>Tips:</strong> Berikan informasi yang detail dalam catatan tambahan untuk membantu admin memahami situasi dengan lebih baik.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.getElementById('product_id');
    const currentStockInfo = document.getElementById('currentStockInfo');
    const currentStockValue = document.getElementById('currentStockValue');
    const reportTypeSelect = document.getElementById('report_type');
    const messageTextarea = document.getElementById('message');
    const messageCounter = document.getElementById('messageCounter');
    
    // Update stock info when product changes
    productSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (this.value) {
            const stock = selectedOption.dataset.stock || 0;
            currentStockValue.textContent = stock + ' kg';
            
            // Update color based on stock level
            currentStockValue.className = stock <= 50 ? 'text-lg font-bold text-red-600' : 'text-lg font-bold text-green-600';
            
            // Auto-select report type based on stock level
            if (stock <= 0) {
                reportTypeSelect.value = 'out_of_stock';
            } else if (stock <= 50) {
                reportTypeSelect.value = 'low_stock';
            }
            
            currentStockInfo.classList.remove('hidden');
        } else {
            currentStockInfo.classList.add('hidden');
            reportTypeSelect.value = '';
        }
    });
    
    // Character counter for message
    messageTextarea.addEventListener('input', function() {
        const length = this.value.length;
        messageCounter.textContent = length + '/500';
        
        if (length > 450) {
            messageCounter.className = 'text-sm text-red-500';
        } else if (length > 400) {
            messageCounter.className = 'text-sm text-yellow-500';
        } else {
            messageCounter.className = 'text-sm text-gray-400';
        }
    });
    
    // Initialize counter
    messageCounter.textContent = messageTextarea.value.length + '/500';
    
    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const productId = productSelect.value;
        const reportType = reportTypeSelect.value;
        
        if (!productId) {
            e.preventDefault();
            alert('Silakan pilih produk terlebih dahulu.');
            productSelect.focus();
            return;
        }
        
        if (!reportType) {
            e.preventDefault();
            alert('Silakan pilih jenis laporan.');
            reportTypeSelect.focus();
            return;
        }
        
        // Show loading state
        const submitButton = this.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;
        submitButton.innerHTML = '<svg class="w-4 h-4 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>Mengirim...';
        submitButton.disabled = true;
    });
});
</script>
@endpush