@extends('layouts.admin')

@section('title', 'Detail Laporan Stok')
@section('page-title', 'Detail Laporan Stok')

@section('content')
<!-- Back Button -->
<div class="mb-6">
    <a href="{{ route('admin.stock-reports.index') }}" 
       class="inline-flex items-center text-blue-600 hover:text-blue-800 transition-colors duration-200">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Kembali ke Daftar Laporan
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Report Details -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900">Informasi Laporan</h2>
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-{{ $stockReport->status_color }}-100 text-{{ $stockReport->status_color }}-800">
                        {{ $stockReport->status_label }}
                    </span>
                </div>
            </div>
            
            <div class="p-6">
                <!-- Product Information -->
                <div class="mb-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-3">Informasi Produk</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                                <p class="text-sm text-gray-900 font-medium">{{ $stockReport->product->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kode Produk</label>
                                <p class="text-sm text-gray-900">{{ $stockReport->product->code }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Stok Saat Laporan</label>
                                <p class="text-sm font-bold {{ $stockReport->current_stock <= 0 ? 'text-red-600' : ($stockReport->current_stock <= 50 ? 'text-yellow-600' : 'text-green-600') }}">
                                    {{ $stockReport->current_stock }} kg
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Stok Saat Ini</label>
                                <p class="text-sm font-bold {{ $currentStock <= 0 ? 'text-red-600' : ($currentStock <= 50 ? 'text-yellow-600' : 'text-green-600') }}">
                                    {{ $currentStock }} kg
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Report Information -->
                <div class="mb-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-3">Detail Laporan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Laporan</label>
                            <div class="flex items-center mt-1">
                                @if($stockReport->report_type == 'out_of_stock')
                                    <div class="w-3 h-3 bg-red-400 rounded-full mr-2"></div>
                                @elseif($stockReport->report_type == 'low_stock')
                                    <div class="w-3 h-3 bg-yellow-400 rounded-full mr-2"></div>
                                @else
                                    <div class="w-3 h-3 bg-orange-400 rounded-full mr-2"></div>
                                @endif
                                <span class="text-sm text-gray-900">{{ $stockReport->report_type_label }}</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Laporan</label>
                            <p class="text-sm text-gray-900">{{ $stockReport->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        @if($stockReport->requested_quantity)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah Diminta</label>
                            <p class="text-sm text-gray-900 font-medium">{{ $stockReport->requested_quantity }} kg</p>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Staff Information -->
                <div class="mb-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-3">Informasi Staff</h3>
                    <div class="bg-blue-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Staff</label>
                                <p class="text-sm text-gray-900 font-medium">{{ $stockReport->reporter->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Role</label>
                                <p class="text-sm text-gray-900">{{ ucfirst($stockReport->reporter->role) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Messages -->
                @if($stockReport->message)
                <div class="mb-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-3">Catatan Staff</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-700">{{ $stockReport->message }}</p>
                    </div>
                </div>
                @endif
                
                @if($stockReport->admin_notes)
                <div class="mb-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-3">Respon Admin</h3>
                    <div class="bg-blue-50 rounded-lg p-4">
                        <p class="text-sm text-gray-700">{{ $stockReport->admin_notes }}</p>
                        @if($stockReport->acknowledger)
                            <p class="text-xs text-gray-500 mt-2">
                                Oleh: {{ $stockReport->acknowledger->name }} 
                                @if($stockReport->acknowledged_at)
                                    pada {{ $stockReport->acknowledged_at->format('d M Y, H:i') }}
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Actions Panel -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-bold text-gray-900">Aksi</h2>
            </div>
            
            <div class="p-6 space-y-4">
                <!-- Status Actions -->
                @if($stockReport->status == 'pending')
                    <button onclick="acknowledgeReport()" 
                            class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md transition duration-200 flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Akui Laporan
                    </button>
                @endif
                
                @if($stockReport->status != 'resolved')
                    <button onclick="resolveReport()" 
                            class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md transition duration-200 flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Selesaikan Laporan
                    </button>
                @endif
                
                <!-- Stock Management -->
                <a href="{{ route('admin.stock.index') }}?product={{ $stockReport->product->id }}" 
                   class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition duration-200 flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Kelola Stok Produk
                </a>
                
                <!-- Product Management -->
                <a href="{{ route('admin.products.edit', $stockReport->product) }}" 
                   class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md transition duration-200 flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit Produk
                </a>
            </div>
        </div>
        
        <!-- Stock Batches Info -->
        @if($stockReport->product->stockBatches->count() > 0)
        <div class="bg-white rounded-lg shadow mt-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-bold text-gray-900">Batch Stok Saat Ini</h2>
            </div>
            
            <div class="p-6">
                <div class="space-y-3">
                    @foreach($stockReport->product->stockBatches->take(5) as $batch)
                    <div class="flex items-center justify-between py-2 border-b last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $batch->package_size }}</p>
                            @if($batch->expiry_date)
                                <p class="text-xs text-gray-500">Exp: {{ $batch->expiry_date->format('d M Y') }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900">{{ $batch->quantity }} kg</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                @if($stockReport->product->stockBatches->count() > 5)
                    <div class="mt-3 pt-3 border-t border-gray-200">
                        <p class="text-xs text-gray-500 text-center">
                            Dan {{ $stockReport->product->stockBatches->count() - 5 }} batch lainnya
                        </p>
                    </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Action Modal -->
<div id="actionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="modalTitle" class="text-lg font-medium text-gray-900 mb-4"></h3>
            
            <form id="actionForm">
                <input type="hidden" id="actionType" name="action_type">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Admin</label>
                    <textarea name="admin_notes" rows="4" placeholder="Berikan catatan atau instruksi untuk staff..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Catatan ini akan dilihat oleh staff yang melaporkan.</p>
                </div>
                
                <div class="flex items-center justify-end space-x-3">
                    <button type="button" onclick="closeActionModal()" 
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit" id="submitButton"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 transition-colors duration-200">
                        Konfirmasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function acknowledgeReport() {
    showActionModal('acknowledge', 'Akui Laporan Stok');
}

function resolveReport() {
    showActionModal('resolve', 'Selesaikan Laporan Stok');
}

function showActionModal(action, title) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('actionType').value = action;
    document.getElementById('actionModal').classList.remove('hidden');
}

function closeActionModal() {
    document.getElementById('actionModal').classList.add('hidden');
    document.getElementById('actionForm').reset();
}

// Handle form submission
const actionForm = document.getElementById('actionForm');
if (actionForm) {
    actionForm.addEventListener('submit', function(e) {
        e.preventDefault();
    
    const formData = new FormData(this);
    const actionType = formData.get('action_type');
    
    const submitButton = document.getElementById('submitButton');
    const originalText = submitButton.textContent;
    
    submitButton.textContent = 'Memproses...';
    submitButton.disabled = true;
    
    const url = actionType === 'acknowledge' 
        ? '{{ route("admin.stock-reports.acknowledge", $stockReport) }}'
        : '{{ route("admin.stock-reports.resolve", $stockReport) }}';
    
    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            if (response.status === 401 || response.status === 403) {
                throw new Error('Sesi Anda telah berakhir. Silakan login kembali.');
            } else if (response.status === 404) {
                throw new Error('Laporan tidak ditemukan atau URL tidak valid.');
            } else {
                throw new Error(`Terjadi kesalahan server (${response.status}). Silakan coba lagi.`);
            }
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success !== false) {
            window.location.reload();
        } else {
            throw new Error(data?.message || 'Terjadi kesalahan saat memproses laporan.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        
        if (error.message.includes('401') || error.message.includes('403') || error.message.includes('login')) {
            alert('Sesi Anda telah berakhir. Silakan login kembali.');
            window.location.href = '{{ route("admin.login") }}';
        } else if (error.name === 'TypeError' && error.message.includes('fetch')) {
            alert('Koneksi bermasalah. Silakan periksa koneksi internet Anda dan coba lagi.');
        } else {
            alert('Gagal memproses laporan: ' + error.message);
        }
    })
    .finally(() => {
        submitButton.textContent = originalText;
        submitButton.disabled = false;
    });
    });
}

// Close modal when clicking outside
const actionModal = document.getElementById('actionModal');
if (actionModal) {
    actionModal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeActionModal();
        }
    });
}
</script>
@endpush