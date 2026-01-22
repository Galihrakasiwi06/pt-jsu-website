@extends('layouts.staff')

@section('title', 'Produk')
@section('page-title', 'Daftar Produk')

@section('content')
<!-- Search -->
<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-6">
        <form method="GET" action="{{ route('staff.products') }}" class="flex items-center space-x-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Produk</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Nama produk atau kode produk"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition duration-200">
                    Cari
                </button>
                <a href="{{ route('staff.products') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md transition duration-200">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Products Grid -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-bold text-gray-900">Katalog Produk</h2>
    </div>
    
    @if($products->count() > 0)
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
            <div class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow duration-200">
                <!-- Product Image -->
                <div class="aspect-w-1 aspect-h-1 bg-gray-200">
                    @if($product->primaryPhoto)
                        <img src="{{ $product->primaryPhoto->thumbnail_url }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                            <span class="text-white font-bold text-lg">{{ $product->code }}</span>
                        </div>
                    @endif
                </div>
                
                <!-- Product Info -->
                <div class="p-4">
                    <h3 class="font-medium text-gray-900 mb-1">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-500 mb-2">{{ $product->code }}</p>
                    
                    <!-- Price -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-lg font-bold text-blue-600">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        <span class="text-sm text-gray-500">per kg</span>
                    </div>
                    
                    <!-- Stock Info -->
                    @php
                        $totalStock = $product->stockBatches->sum('quantity');
                    @endphp
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Stok:</span>
                        <span class="font-medium {{ $totalStock < 100 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $totalStock }} kg
                        </span>
                    </div>
                    
                    <!-- Status -->
                    <div class="mt-3 flex items-center justify-between">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                            @if($product->is_active) bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                        
                        <!-- Stock Report Button -->
                        @if($totalStock <= 50)
                            <div class="relative">
                                <button onclick="showReportModal({{ $product->id }}, '{{ $product->name }}', {{ $totalStock }})" 
                                        class="text-xs bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded-md transition-colors duration-200 flex items-center"
                                        title="Laporkan stok {{ $totalStock <= 0 ? 'habis' : 'menipis' }}">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                    {{ $totalStock <= 0 ? 'Habis' : 'Menipis' }}
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Enhanced Pagination -->
        <div class="mt-8">
            <div class="flex items-center justify-between">
                <!-- Info -->
                <div class="flex-1 flex justify-between sm:hidden">
                    <span class="text-sm text-gray-700">
                        Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}
                    </span>
                </div>
                
                <!-- Desktop Pagination -->
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Menampilkan
                            <span class="font-medium">{{ $products->firstItem() ?? 0 }}</span>
                            sampai
                            <span class="font-medium">{{ $products->lastItem() ?? 0 }}</span>
                            dari
                            <span class="font-medium">{{ $products->total() }}</span>
                            produk
                        </p>
                    </div>
                    
                    <!-- Navigation Buttons -->
                    <div class="flex items-center space-x-2">
                        @if ($products->onFirstPage())
                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 cursor-not-allowed rounded-md">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                                Sebelumnya
                            </span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                                Sebelumnya
                            </a>
                        @endif

                        <!-- Page Numbers -->
                        <div class="flex items-center space-x-1">
                            @foreach ($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                                @if ($page == $products->currentPage())
                                    <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-md">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors duration-200">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                            
                            @if($products->lastPage() > 5)
                                <!-- Go to Page Input -->
                                <div class="flex items-center ml-4">
                                    <span class="text-sm text-gray-600 mr-2">Ke halaman:</span>
                                    <form method="GET" action="{{ route('staff.products') }}" class="flex items-center">
                                        @if(request('search'))
                                            <input type="hidden" name="search" value="{{ request('search') }}">
                                        @endif
                                        <input type="number" name="page" min="1" max="{{ $products->lastPage() }}" 
                                               placeholder="{{ $products->currentPage() }}"
                                               class="w-16 px-2 py-1 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                                        <button type="submit" class="ml-1 px-2 py-1 text-xs bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                            Go
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors duration-200">
                                Selanjutnya
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        @else
                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 cursor-not-allowed rounded-md">
                                Selanjutnya
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        @endif
                    </div>
                </div>
                
                <!-- Mobile Pagination -->
                <div class="flex-1 flex justify-between sm:hidden">
                    @if ($products->onFirstPage())
                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 cursor-not-allowed rounded-md">
                            Sebelumnya
                        </span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Sebelumnya
                        </a>
                    @endif

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="ml-3 relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Selanjutnya
                        </a>
                    @else
                        <span class="ml-3 relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 cursor-not-allowed rounded-md">
                            Selanjutnya
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="p-6 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada produk</h3>
        <p class="mt-1 text-sm text-gray-500">Belum ada produk yang sesuai dengan pencarian.</p>
    </div>
    @endif
</div>
@endsection

<!-- Stock Report Modal -->
<div id="stockReportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Laporkan Stok Produk</h3>
                <button onclick="closeReportModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="mb-4">
                <p class="text-sm text-gray-600">Produk: <span id="modalProductName" class="font-medium"></span></p>
                <p class="text-sm text-gray-600">Stok saat ini: <span id="modalCurrentStock" class="font-medium"></span> kg</p>
            </div>
            
            <form id="stockReportForm">
                <input type="hidden" id="modalProductId" name="product_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Laporan</label>
                    <select name="report_type" id="reportType" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Pilih jenis laporan</option>
                        <option value="out_of_stock">Stok Habis</option>
                        <option value="low_stock">Stok Menipis</option>
                        <option value="expired_stock">Stok Kadaluarsa</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan (Opsional)</label>
                    <textarea name="message" rows="3" placeholder="Berikan detail tambahan jika diperlukan..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="flex items-center justify-end space-x-3">
                    <button type="button" onclick="closeReportModal()" 
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700 transition-colors duration-200">
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Keyboard navigation for pagination
    document.addEventListener('keydown', function(e) {
        // Left arrow key for previous page
        if (e.key === 'ArrowLeft' && e.ctrlKey) {
            e.preventDefault();
            const prevButton = document.querySelector('a[href*="page=' + ({{ $products->currentPage() }} - 1) + '"]');
            if (prevButton) {
                window.location.href = prevButton.href;
            }
        }
        
        // Right arrow key for next page
        if (e.key === 'ArrowRight' && e.ctrlKey) {
            e.preventDefault();
            const nextButton = document.querySelector('a[href*="page=' + ({{ $products->currentPage() }} + 1) + '"]');
            if (nextButton) {
                window.location.href = nextButton.href;
            }
        }
    });
    
    // Add tooltip for keyboard shortcuts
    const paginationContainer = document.querySelector('.hidden.sm\\:flex-1');
    if (paginationContainer) {
        const tooltip = document.createElement('div');
        tooltip.className = 'text-xs text-gray-500 mt-2 text-center';
        tooltip.innerHTML = 'Tip: Gunakan Ctrl + ← → untuk navigasi cepat';
        paginationContainer.appendChild(tooltip);
    }
});

// Stock Report Modal Functions
function showReportModal(productId, productName, currentStock) {
    document.getElementById('modalProductId').value = productId;
    document.getElementById('modalProductName').textContent = productName;
    document.getElementById('modalCurrentStock').textContent = currentStock;
    
    // Auto-select report type based on stock level
    const reportTypeSelect = document.getElementById('reportType');
    if (currentStock <= 0) {
        reportTypeSelect.value = 'out_of_stock';
    } else if (currentStock <= 50) {
        reportTypeSelect.value = 'low_stock';
    }
    
    document.getElementById('stockReportModal').classList.remove('hidden');
}

function closeReportModal() {
    document.getElementById('stockReportModal').classList.add('hidden');
    document.getElementById('stockReportForm').reset();
}

// Handle form submission
const stockReportForm = document.getElementById('stockReportForm');
if (stockReportForm) {
    stockReportForm.addEventListener('submit', function(e) {
        e.preventDefault();
    
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.textContent;
    
    // Show loading state
    submitButton.textContent = 'Mengirim...';
    submitButton.disabled = true;
    
    fetch('{{ route("staff.stock-reports.quick-report") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            showNotification(data.message, 'success');
            closeReportModal();
        } else {
            // Show error message
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan saat mengirim laporan.', 'error');
    })
    .finally(() => {
        // Reset button state
        submitButton.textContent = originalText;
        submitButton.disabled = false;
    });
});

// Notification function
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-md shadow-lg text-white ${
        type === 'success' ? 'bg-green-600' : 'bg-red-600'
    }`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Close modal when clicking outside
const stockReportModal = document.getElementById('stockReportModal');
if (stockReportModal) {
    stockReportModal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeReportModal();
        }
    });
}
});
</script>
@endpush