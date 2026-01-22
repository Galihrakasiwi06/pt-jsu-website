@extends('layouts.admin')

@section('title', 'Manajemen Stok')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Manajemen Stok Produk</h1>
            <p class="text-gray-600 mt-1">Kelola stok produk</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.stock.index') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold {{ !request('filter') ? 'ring-4 ring-blue-300' : '' }}">
                Semua Stok
            </a>
            <a href="{{ route('admin.stock.index', ['filter' => 'ready']) }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold {{ request('filter') == 'ready' ? 'ring-4 ring-green-300' : '' }}">
                Stok Ready
            </a>
            <a href="{{ route('admin.stock.low') }}" 
               class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg font-semibold">
                Stok Menipis
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @php
        $readyCount = $stockOverview->filter(fn($item) => $item['total_stock'] >= 50)->count();
        $lowCount = $stockOverview->filter(fn($item) => $item['total_stock'] < 50 && $item['total_stock'] > 0)->count();
        $emptyCount = $stockOverview->filter(fn($item) => $item['total_stock'] == 0)->count();
    @endphp

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-green-700 font-medium">Stok Ready</p>
                    <p class="text-2xl font-bold text-green-800">{{ $readyCount }}</p>
                </div>
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-yellow-700 font-medium">Stok Menipis</p>
                    <p class="text-2xl font-bold text-yellow-800">{{ $lowCount }}</p>
                </div>
                <svg class="w-10 h-10 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
        </div>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-red-700 font-medium">Stok Habis</p>
                    <p class="text-2xl font-bold text-red-800">{{ $emptyCount }}</p>
                </div>
                <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Filter Info -->
    @if(request('filter') == 'ready')
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <div>
                        <p class="text-green-700 font-semibold">Filter Aktif: Stok Ready</p>
                        <p class="text-sm text-green-600">Menampilkan {{ $stockOverview->count() }} produk dengan stok >= 50 kg</p>
                    </div>
                </div>
                <a href="{{ route('admin.stock.index') }}" 
                   class="text-green-700 hover:text-green-900 font-semibold text-sm underline">
                    Tampilkan Semua
                </a>
            </div>
        </div>
    @elseif($stockOverview->count() > 0)
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-lg">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-blue-700">Menampilkan semua produk ({{ $stockOverview->count() }} produk), diurutkan dari stok terendah</p>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Total Stok</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($stockOverview as $item)
                    @php
                        $isLowStock = $item['total_stock'] < 50;
                        $isEmpty = $item['total_stock'] == 0;
                        $isCritical = $item['total_stock'] < 10 && $item['total_stock'] > 0;
                        
                        // Determine row background
                        $rowBg = '';
                        if ($isEmpty) {
                            $rowBg = 'bg-red-50 border-l-4 border-red-500';
                        } elseif ($isCritical) {
                            $rowBg = 'bg-orange-50 border-l-4 border-orange-500';
                        } elseif ($isLowStock) {
                            $rowBg = 'bg-yellow-50 border-l-4 border-yellow-400';
                        }
                    @endphp
                    <tr class="hover:bg-gray-50 {{ $rowBg }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                @if($isEmpty)
                                    <span class="text-red-600 text-xl" title="Stok Habis">🚨</span>
                                @elseif($isCritical)
                                    <span class="text-orange-600 text-xl" title="Stok Kritis">⚠️</span>
                                @elseif($isLowStock)
                                    <span class="text-yellow-600 text-xl" title="Stok Menipis">⚡</span>
                                @else
                                    <span class="text-green-600 text-xl" title="Stok Aman">✅</span>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $item['product']->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $item['product']->code }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-2xl font-bold {{ $item['total_stock'] < 10 ? 'text-red-600' : ($item['total_stock'] < 50 ? 'text-yellow-600' : 'text-green-600') }}">
                                    {{ number_format($item['total_stock']) }}
                                </span>
                                <span class="text-xs text-gray-500">kg</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($item['total_stock'] == 0)
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-red-600 text-white border-2 border-red-800 shadow-md">HABIS</span>
                            @elseif($item['total_stock'] < 10)
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-red-500 text-white border-2 border-red-700 shadow-md">KRITIS</span>
                            @elseif($item['total_stock'] < 50)
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-orange-500 text-white border-2 border-orange-600 shadow-md">MENIPIS</span>
                            @else
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-green-500 text-white border-2 border-green-700 shadow-md">READY</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button onclick="openEditModal({{ $item['product']->id }}, '{{ addslashes($item['product']->name) }}', {{ $item['total_stock'] }})" 
                                    class="inline-flex items-center justify-center {{ $isLowStock ? 'bg-red-600 hover:bg-red-700 ring-2 ring-red-300' : 'bg-gray-900 hover:bg-black' }} text-white px-6 py-3 rounded-lg text-base font-bold transition shadow-lg hover:shadow-xl border-2 {{ $isLowStock ? 'border-red-700' : 'border-gray-800' }}">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                {{ $isLowStock ? '⚠️ UPDATE STOK' : '✏️ EDIT STOK' }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            @if(request('filter') == 'ready')
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-20 h-20 text-yellow-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                    <p class="text-xl font-bold text-gray-700 mb-2">Tidak Ada Produk Ready</p>
                                    <p class="text-gray-600 mb-4">Semua produk memiliki stok di bawah 50 kg</p>
                                    <a href="{{ route('admin.stock.index') }}" 
                                       class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        Lihat Semua Produk
                                    </a>
                                </div>
                            @else
                                <p class="text-gray-500">Tidak ada data produk</p>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Edit Stok -->
    <div id="editStockModal" class="hidden fixed inset-0 bg-green-100 bg-opacity-80 overflow-y-auto h-full w-full z-[9999]">
        <div class="relative top-10 mx-auto p-4 border border-gray-300 w-full max-w-md shadow-xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-3 pb-2 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900">✏️ Edit Stok</h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-red-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="editStockForm" method="POST" action="">
                @csrf
                @method('PATCH')
                
                <div class="mb-3 bg-blue-50 p-2 rounded border border-blue-200">
                    <label class="block text-xs font-semibold text-blue-900 mb-1">📦 Produk</label>
                    <p id="modalProductName" class="text-sm text-gray-900 font-bold"></p>
                </div>

                <div class="mb-3 bg-green-50 p-2 rounded border border-green-200">
                    <label class="block text-xs font-semibold text-green-900 mb-1">📊 Stok Saat Ini</label>
                    <p id="modalCurrentStock" class="text-xl font-bold text-green-700"></p>
                </div>

                <div class="mb-3">
                    <label for="newStock" class="block text-sm font-bold text-gray-900 mb-1">
                        🔢 Stok Baru <span class="text-red-600">*</span>
                    </label>
                    <input type="number" 
                           id="newStock" 
                           name="new_stock" 
                           min="0" 
                           required
                           class="w-full px-3 py-2 text-base font-semibold border border-gray-300 rounded focus:ring-2 focus:ring-blue-300 focus:border-blue-500">
                    <p class="text-xs text-gray-600 mt-1">💡 Masukkan jumlah stok baru (kg)</p>
                </div>

                <div class="mb-3">
                    <label for="adjustmentNote" class="block text-sm font-bold text-gray-900 mb-1">
                        📝 Catatan <span class="text-gray-500 text-xs font-normal">(Opsional)</span>
                    </label>
                    <textarea id="adjustmentNote" 
                              name="adjustment_note" 
                              rows="2"
                              class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-300 focus:border-blue-500"
                              placeholder="Contoh: Pembelian stok baru, Koreksi stok fisik, dll..."></textarea>
                </div>

                <div class="flex gap-2 mt-4 pt-3 border-t border-gray-200">
                    <button type="button" 
                            onclick="closeEditModal()" 
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded transition shadow hover:shadow-md text-sm">
                        ❌ Batal
                    </button>
                    <button type="submit" 
                            class="flex-1 bg-gray-900 hover:bg-black text-white font-bold py-2 px-4 rounded transition shadow-lg hover:shadow-xl text-sm border-2 border-gray-800">
                        ✅ SIMPAN
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function openEditModal(productId, productName, currentStock) {
    document.getElementById('editStockModal').classList.remove('hidden');
    document.getElementById('modalProductName').textContent = productName;
    document.getElementById('modalCurrentStock').textContent = currentStock + ' kg';
    document.getElementById('newStock').value = currentStock;
    document.getElementById('adjustmentNote').value = '';
    
    // Set form action URL using Laravel route helper
    const form = document.getElementById('editStockForm');
    const baseUrl = '{{ url("admin/stock") }}';
    form.action = `${baseUrl}/${productId}/update-manual`;
}

function closeEditModal() {
    document.getElementById('editStockModal').classList.add('hidden');
}

// Close modal when clicking outside
const editStockModal = document.getElementById('editStockModal');
if (editStockModal) {
    editStockModal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });
}

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeEditModal();
    }
});
</script>
@endpush
