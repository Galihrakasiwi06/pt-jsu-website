@extends('layouts.admin')

@section('title', 'Laporan Stok')
@section('page-title', 'Kelola Laporan Stok')

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Total Laporan</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Menunggu</p>
                <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Diketahui</p>
                <p class="text-2xl font-bold text-blue-600">{{ $stats['acknowledged'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Selesai</p>
                <p class="text-2xl font-bold text-green-600">{{ $stats['resolved'] }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-6">
        <form method="GET" action="{{ route('admin.stock-reports.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Produk atau staff..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="acknowledged" {{ request('status') == 'acknowledged' ? 'selected' : '' }}>Diketahui</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            
            <!-- Report Type Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Laporan</label>
                <select name="report_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Jenis</option>
                    <option value="out_of_stock" {{ request('report_type') == 'out_of_stock' ? 'selected' : '' }}>Stok Habis</option>
                    <option value="low_stock" {{ request('report_type') == 'low_stock' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="expired_stock" {{ request('report_type') == 'expired_stock' ? 'selected' : '' }}>Stok Kadaluarsa</option>
                </select>
            </div>
            
            <!-- Product Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Produk</label>
                <select name="product_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} ({{ $product->code }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Actions -->
            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition duration-200">
                    Filter
                </button>
                <a href="{{ route('admin.stock-reports.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md transition duration-200">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Reports List -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h2 class="text-lg font-bold text-gray-900">Daftar Laporan Stok</h2>
        
        <!-- Bulk Actions -->
        <div class="flex items-center space-x-3">
            <div id="bulkActions" class="hidden">
                <select id="bulkAction" class="px-3 py-2 border border-gray-300 rounded-md text-sm">
                    <option value="">Pilih Aksi</option>
                    <option value="acknowledge">Akui Laporan</option>
                    <option value="resolve">Selesaikan Laporan</option>
                </select>
                <button onclick="executeBulkAction()" class="ml-2 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm transition duration-200">
                    Jalankan
                </button>
            </div>
            <span id="selectedCount" class="text-sm text-gray-600 hidden">0 dipilih</span>
        </div>
    </div>
    
    @if($reports->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">
                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Laporan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Staff</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Saat Lapor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Terkini</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($reports as $report)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" name="report_ids[]" value="{{ $report->id }}" 
                               class="report-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                               {{ $report->status == 'resolved' ? 'disabled' : '' }}>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div>
                            <div class="text-sm font-medium text-gray-900">{{ $report->product->name }}</div>
                            <div class="text-sm text-gray-500">{{ $report->product->code }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            @if($report->report_type == 'out_of_stock')
                                <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                            @elseif($report->report_type == 'low_stock')
                                <div class="w-2 h-2 bg-yellow-400 rounded-full mr-2"></div>
                            @else
                                <div class="w-2 h-2 bg-orange-400 rounded-full mr-2"></div>
                            @endif
                            <span class="text-sm text-gray-900">{{ $report->report_type_label }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $report->reporter->name }}</div>
                        <div class="text-sm text-gray-500">{{ ucfirst($report->reporter->role) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium {{ $report->current_stock <= 0 ? 'text-red-600' : ($report->current_stock <= 50 ? 'text-yellow-600' : 'text-green-600') }}">
                            {{ $report->current_stock }} kg
                        </span>
                        @if($report->requested_quantity)
                            <div class="text-xs text-gray-500">Diminta: {{ $report->requested_quantity }} kg</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $currentStock = $report->product->stockBatches->sum('quantity');
                            $stockDifference = $currentStock - $report->current_stock;
                        @endphp
                        <div class="flex flex-col">
                            <span class="text-sm font-medium {{ $currentStock <= 0 ? 'text-red-600' : ($currentStock <= 50 ? 'text-yellow-600' : 'text-green-600') }}">
                                {{ $currentStock }} kg
                            </span>
                            @if($stockDifference != 0)
                                <div class="text-xs {{ $stockDifference > 0 ? 'text-green-600' : 'text-red-600' }} flex items-center">
                                    @if($stockDifference > 0)
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                                        </svg>
                                        +{{ $stockDifference }} kg
                                    @else
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                                        </svg>
                                        {{ $stockDifference }} kg
                                    @endif
                                </div>
                            @else
                                <div class="text-xs text-gray-400">Tidak berubah</div>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-{{ $report->status_color }}-100 text-{{ $report->status_color }}-800">
                            {{ $report->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <div>{{ $report->created_at->format('d M Y') }}</div>
                        <div>{{ $report->created_at->format('H:i') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.stock-reports.show', $report) }}" 
                               class="text-blue-600 hover:text-blue-900 transition-colors">
                                Detail
                            </a>
                            @if($report->status == 'pending')
                                <button onclick="quickAcknowledge({{ $report->id }})" 
                                        class="text-green-600 hover:text-green-900 transition-colors">
                                    Akui
                                </button>
                            @endif
                            @if($report->status != 'resolved')
                                <button onclick="quickResolve({{ $report->id }})" 
                                        class="text-purple-600 hover:text-purple-900 transition-colors">
                                    Selesai
                                </button>
                            @endif
                            <a href="{{ route('admin.stock.index') }}?product={{ $report->product->id }}" 
                               class="text-indigo-600 hover:text-indigo-900 transition-colors">
                                Kelola Stok
                            </a>
                        </div>
                    </td>
                </tr>
                @if($report->message || $report->admin_notes)
                <tr class="bg-gray-50">
                    <td colspan="9" class="px-6 py-3">
                        @if($report->message)
                            <div class="text-sm text-gray-600 mb-2">
                                <strong>Catatan Staff:</strong> {{ $report->message }}
                            </div>
                        @endif
                        @if($report->admin_notes)
                            <div class="text-sm text-blue-600">
                                <strong>Respon Admin:</strong> {{ $report->admin_notes }}
                                @if($report->acknowledger)
                                    <span class="text-gray-500">({{ $report->acknowledger->name }})</span>
                                @endif
                            </div>
                        @endif
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $reports->appends(request()->query())->links() }}
    </div>
    @else
    <div class="p-6 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada laporan stok</h3>
        <p class="mt-1 text-sm text-gray-500">Belum ada laporan stok dari staff.</p>
    </div>
    @endif
</div>

<!-- Quick Action Modals -->
<div id="quickActionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="modalTitle" class="text-lg font-medium text-gray-900 mb-4"></h3>
            
            <form id="quickActionForm">
                <input type="hidden" id="reportId" name="report_id">
                <input type="hidden" id="actionType" name="action_type">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Admin (Opsional)</label>
                    <textarea name="admin_notes" rows="3" placeholder="Berikan catatan atau instruksi..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="flex items-center justify-end space-x-3">
                    <button type="button" onclick="closeQuickActionModal()" 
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
// Checkbox handling
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const reportCheckboxes = document.querySelectorAll('.report-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCount = document.getElementById('selectedCount');
    
    if (!selectAllCheckbox || reportCheckboxes.length === 0) {
        console.log('Stock reports: Required elements not found, skipping checkbox handling');
        return;
    }
    
    // Select all functionality
    selectAllCheckbox.addEventListener('change', function() {
        reportCheckboxes.forEach(checkbox => {
            if (!checkbox.disabled) {
                checkbox.checked = this.checked;
            }
        });
        updateBulkActions();
    });
    
    // Individual checkbox handling
    reportCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActions);
    });
    
    function updateBulkActions() {
        const checkedBoxes = document.querySelectorAll('.report-checkbox:checked');
        const count = checkedBoxes.length;
        
        if (count > 0) {
            bulkActions.classList.remove('hidden');
            selectedCount.classList.remove('hidden');
            selectedCount.textContent = `${count} dipilih`;
        } else {
            bulkActions.classList.add('hidden');
            selectedCount.classList.add('hidden');
        }
    }
});

// Quick actions
function quickAcknowledge(reportId) {
    showQuickActionModal(reportId, 'acknowledge', 'Akui Laporan Stok');
}

function quickResolve(reportId) {
    showQuickActionModal(reportId, 'resolve', 'Selesaikan Laporan Stok');
}

function showQuickActionModal(reportId, action, title) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('reportId').value = reportId;
    document.getElementById('actionType').value = action;
    document.getElementById('quickActionModal').classList.remove('hidden');
}

function closeQuickActionModal() {
    document.getElementById('quickActionModal').classList.add('hidden');
    document.getElementById('quickActionForm').reset();
}

// Handle quick action form submission
const quickActionForm = document.getElementById('quickActionForm');
if (quickActionForm) {
    quickActionForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const reportId = formData.get('report_id');
        const actionType = formData.get('action_type');
        const adminNotes = formData.get('admin_notes');
        
        const submitButton = document.getElementById('submitButton');
        const originalText = submitButton.textContent;
        
        submitButton.textContent = 'Memproses...';
        submitButton.disabled = true;
        
        const url = actionType === 'acknowledge' 
            ? `{{ url('/admin/stock-reports') }}/${reportId}/acknowledge`
            : `{{ url('/admin/stock-reports') }}/${reportId}/resolve`;
        
        fetch(url, {
            method: 'POST',
            body: new FormData(this),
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

// Bulk actions
function executeBulkAction() {
    const action = document.getElementById('bulkAction').value;
    const checkedBoxes = document.querySelectorAll('.report-checkbox:checked');
    
    if (!action) {
        alert('Silakan pilih aksi terlebih dahulu.');
        return;
    }
    
    if (checkedBoxes.length === 0) {
        alert('Silakan pilih laporan terlebih dahulu.');
        return;
    }
    
    const reportIds = Array.from(checkedBoxes).map(cb => cb.value);
    const adminNotes = prompt('Catatan admin (opsional):');
    
    if (adminNotes === null) return; // User cancelled
    
    const formData = new FormData();
    formData.append('action', action);
    formData.append('admin_notes', adminNotes);
    reportIds.forEach(id => formData.append('report_ids[]', id));
    
    fetch('{{ route("admin.stock-reports.bulk-update") }}', {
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
                throw new Error('Endpoint tidak ditemukan atau URL tidak valid.');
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
            throw new Error(data?.message || 'Terjadi kesalahan saat memproses laporan bulk.');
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
            alert('Gagal memproses laporan bulk: ' + error.message);
        }
    });
}

// Close modal when clicking outside
const quickActionModal = document.getElementById('quickActionModal');
if (quickActionModal) {
    quickActionModal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeQuickActionModal();
        }
    });
}
</script>
@endpush