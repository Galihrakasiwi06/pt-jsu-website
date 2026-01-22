@extends('layouts.admin')

@section('title', 'Data Penjualan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Data Penjualan</h1>
            <p class="text-gray-600 mt-1">Kelola data penjualan </p>
        </div>
        <a href="{{ route('admin.manual-sales.create') }}" 
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Penjualan
        </a>
    </div>

    <!-- Success/Error Messages -->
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

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('admin.manual-sales.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
                <select name="period_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="">Semua Periode</option>
                    <option value="daily" {{ ($filters['period_type'] ?? '') == 'daily' ? 'selected' : '' }}>Harian</option>
                    <option value="weekly" {{ ($filters['period_type'] ?? '') == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                    <option value="monthly" {{ ($filters['period_type'] ?? '') == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                    <option value="yearly" {{ ($filters['period_type'] ?? '') == 'yearly' ? 'selected' : '' }}>Tahunan</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Pembayaran</label>
                <select name="payment_status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ ($filters['payment_status'] ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ ($filters['payment_status'] ?? '') == 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="failed" {{ ($filters['payment_status'] ?? '') == 'failed' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="No. Order, Nama, atau Telepon"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
            </div>
            <div class="md:col-span-4 flex gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Filter
                </button>
                <a href="{{ route('admin.manual-sales.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg font-semibold flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Reset
                </a>
            </div>
        </form>
        
        <!-- Active Filters Display -->
        @if(!empty($filters['search']) || !empty($filters['start_date']) || !empty($filters['end_date']) || !empty($filters['payment_status']) || !empty($filters['period_type']))
        <div class="mt-4 pt-4 border-t border-gray-200">
            <div class="flex items-center flex-wrap gap-2">
                <span class="text-sm font-medium text-gray-700">Filter Aktif:</span>
                @if(!empty($filters['search']))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-green-100 text-green-800">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Pencarian: "{{ $filters['search'] }}"
                    </span>
                @endif
                @if(!empty($filters['start_date']))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                        Dari: {{ \Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') }}
                    </span>
                @endif
                @if(!empty($filters['end_date']))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                        Sampai: {{ \Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') }}
                    </span>
                @endif
                @if(!empty($filters['period_type']))
                    @php
                        $periodLabels = [
                            'daily' => 'Harian',
                            'weekly' => 'Mingguan',
                            'monthly' => 'Bulanan',
                            'yearly' => 'Tahunan'
                        ];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-indigo-100 text-indigo-800">
                        Periode: {{ $periodLabels[$filters['period_type']] ?? ucfirst($filters['period_type']) }}
                    </span>
                @endif
                @if(!empty($filters['payment_status']))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-purple-100 text-purple-800">
                        Status: {{ ucfirst($filters['payment_status']) }}
                    </span>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Order</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="min-width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($manualSales as $sale)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-gray-900">{{ $sale->order_number }}</span>
                                @if($sale->is_manual_entry)
                                    <span class="text-xs text-gray-500 mt-1">
                                        <svg class="w-3 h-3 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Manual Entry
                                    </span>
                                @else
                                    <span class="text-xs text-green-600 mt-1">
                                        <svg class="w-3 h-3 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        Online Order
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $periodLabels = [
                                    'daily' => 'Harian',
                                    'weekly' => 'Mingguan',
                                    'monthly' => 'Bulanan',
                                    'yearly' => 'Tahunan'
                                ];
                                $periodType = $sale->period_type ?? 'daily';
                            @endphp
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $periodLabels[$periodType] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="font-medium">{{ $sale->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</div>
                            @if($sale->created_at != $sale->updated_at)
                                <div class="text-xs text-gray-400">Diupdate: {{ $sale->updated_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $sale->customer_name }}</div>
                            <div class="text-sm text-gray-500">{{ $sale->customer_phone }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($sale->payment_status === 'paid')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Lunas
                                </span>
                            @elseif($sale->payment_status === 'pending')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Pending
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Gagal
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-medium">
                            <div class="flex gap-2 items-center flex-nowrap">
                                <a href="{{ route('admin.manual-sales.show', $sale->id) }}" 
                                   class="text-blue-600 hover:text-blue-900 p-1 hover:bg-blue-50 rounded transition inline-flex items-center flex-shrink-0" title="Lihat Detail">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                                @if($sale->is_manual_entry)
                                <a href="{{ route('admin.manual-sales.edit', $sale->id) }}" 
                                   class="text-yellow-600 hover:text-yellow-900 p-1 hover:bg-yellow-50 rounded transition inline-flex items-center flex-shrink-0" title="Edit Penjualan Manual">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                @else
                                <a href="{{ route('admin.transactions.show', $sale->id) }}" 
                                   class="text-yellow-600 hover:text-yellow-900 p-1 hover:bg-yellow-50 rounded transition inline-flex items-center flex-shrink-0" title="Edit Status Transaksi">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                @endif
                                <form action="{{ route('admin.manual-sales.destroy', $sale->id) }}" method="POST" 
                                      onsubmit="return confirm('⚠️ PERHATIAN!\n\nAnda akan menghapus {{ $sale->is_manual_entry ? 'data penjualan manual' : 'transaksi online' }}:\n• No. Order: {{ $sale->order_number }}\n• Customer: {{ $sale->customer_name }}\n• Total: Rp {{ number_format($sale->total_amount, 0, ',', '.') }}\n\n{{ $sale->is_manual_entry ? 'Data akan dihapus dari Data Penjualan.' : 'Data akan dihapus dari Data Penjualan dan Transaksi.' }}\nStok produk akan dikembalikan secara otomatis.\n\nApakah Anda yakin ingin melanjutkan?')"
                                      class="inline-block flex-shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 p-1 hover:bg-red-50 rounded transition inline-flex items-center" title="Hapus {{ $sale->is_manual_entry ? 'Penjualan Manual' : 'Transaksi Online' }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-gray-500 font-medium mb-2">Tidak ada data penjualan yang ditemukan</p>
                            @if(!empty($filters['search']) || !empty($filters['start_date']) || !empty($filters['end_date']) || !empty($filters['payment_status']))
                                <p class="text-sm text-gray-400 mb-4">Coba ubah filter pencarian Anda</p>
                                <a href="{{ route('admin.manual-sales.index') }}" class="inline-flex items-center text-green-600 hover:text-green-700 font-medium">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Reset Filter
                                </a>
                            @else
                                <p class="text-sm text-gray-400">Belum ada data penjualan yang tercatat</p>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($manualSales->hasPages())
        <div class="mt-6 bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center text-sm text-gray-700">
                    <span>Menampilkan {{ $manualSales->firstItem() ?? 0 }} - {{ $manualSales->lastItem() ?? 0 }} dari {{ $manualSales->total() }} data penjualan</span>
                </div>
                <div class="flex items-center space-x-2">
                    @if ($manualSales->onFirstPage())
                        <span class="px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 rounded-lg cursor-not-allowed">
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Sebelumnya
                        </span>
                    @else
                        <a href="{{ $manualSales->previousPageUrl() }}" class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-700 transition">
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Sebelumnya
                        </a>
                    @endif

                    <div class="flex space-x-1">
                        @php
                            $start = max(1, $manualSales->currentPage() - 2);
                            $end = min($manualSales->lastPage(), $manualSales->currentPage() + 2);
                        @endphp
                        
                        @if($start > 1)
                            <a href="{{ $manualSales->url(1) }}" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-700 transition">1</a>
                            @if($start > 2)
                                <span class="px-3 py-2 text-sm font-medium text-gray-400">...</span>
                            @endif
                        @endif
                        
                        @for ($page = $start; $page <= $end; $page++)
                            @if ($page == $manualSales->currentPage())
                                <span class="px-3 py-2 text-sm font-medium bg-green-600 text-white rounded-lg">{{ $page }}</span>
                            @else
                                <a href="{{ $manualSales->url($page) }}" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-700 transition">{{ $page }}</a>
                            @endif
                        @endfor
                        
                        @if($end < $manualSales->lastPage())
                            @if($end < $manualSales->lastPage() - 1)
                                <span class="px-3 py-2 text-sm font-medium text-gray-400">...</span>
                            @endif
                            <a href="{{ $manualSales->url($manualSales->lastPage()) }}" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-700 transition">{{ $manualSales->lastPage() }}</a>
                        @endif
                    </div>

                    @if ($manualSales->hasMorePages())
                        <a href="{{ $manualSales->nextPageUrl() }}" class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-700 transition">
                            Selanjutnya
                            <svg class="w-4 h-4 ml-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    @else
                        <span class="px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 rounded-lg cursor-not-allowed">
                            Selanjutnya
                            <svg class="w-4 h-4 ml-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </span>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
