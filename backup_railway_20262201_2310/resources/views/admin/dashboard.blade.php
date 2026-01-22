@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Notifications Section -->
@if($notificationCount > 0)
<div class="mb-6 notification-section">
    <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-lg">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM9 7h6m0 0V1m0 6l5-5M9 7L4 2v5h5z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-green-800 notification-count-text">
                        📋 Anda memiliki <span class="notification-count">{{ $notificationCount }}</span> notifikasi baru dari staff
                    </h3>
                </div>
            </div>
            <button class="mark-all-read-btn text-sm text-green-600 hover:text-green-800 font-medium">
                <span class="btn-text">Tandai Semua Dibaca</span>
                <div class="loading-indicator hidden">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-green-600 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Memproses...
                </div>
            </button>
        </div>
        
        <div class="mt-3 space-y-2">
            @foreach($notifications->take(3) as $notification)
            <div class="notification-item bg-white p-3 rounded border-l-2 border-green-200">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $notification->time_ago }}</p>
                    </div>
                    <button class="mark-read-btn text-xs text-green-600 hover:text-green-800" data-notification-id="{{ $notification->id }}">
                        <span class="btn-text">Tandai Dibaca</span>
                        <div class="loading-indicator hidden">
                            <svg class="animate-spin h-3 w-3 text-green-600 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        
        @if($notificationCount > 3)
        <div class="mt-3 text-center">
            <a href="{{ route('admin.stock-reports.index') }}" class="text-sm text-green-600 hover:text-green-800 font-medium">
                Lihat Semua Laporan (<span class="notification-count">{{ $notificationCount - 3 }}</span> lainnya) →
            </a>
        </div>
        @endif
    </div>
</div>
@endif

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <!-- Total Products -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Total Produk</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_products'] }}</p>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Total Pesanan</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
            </div>
        </div>
    </div>

    <!-- Stock Availability -->
    @php
        $hasStockIssues = ($stockMonitoringStats['out_of_stock_found'] ?? 0) > 0 || 
                         ($stockMonitoringStats['critical_stock_found'] ?? 0) > 0 || 
                         ($stockMonitoringStats['low_stock_found'] ?? 0) > 0;
    @endphp
    
    @if($hasStockIssues)
    <!-- Show stock issues -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-400">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-red-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-red-600 font-medium">⚠️ Perhatian Stok</p>
                <div class="flex items-center space-x-4 mt-1">
                    @if(($stockMonitoringStats['out_of_stock_found'] ?? 0) > 0)
                    <div class="text-center">
                        <p class="text-xl font-bold text-red-600">{{ $stockMonitoringStats['out_of_stock_found'] ?? 0 }}</p>
                        <span class="text-xs text-gray-500">habis</span>
                    </div>
                    @endif
                    @if(($stockMonitoringStats['critical_stock_found'] ?? 0) > 0)
                    <div class="text-center">
                        <p class="text-xl font-bold text-yellow-600">{{ $stockMonitoringStats['critical_stock_found'] ?? 0 }}</p>
                        <span class="text-xs text-gray-500">kritis</span>
                    </div>
                    @endif
                    @if(($stockMonitoringStats['low_stock_found'] ?? 0) > 0)
                    <div class="text-center">
                        <p class="text-xl font-bold text-orange-600">{{ $stockMonitoringStats['low_stock_found'] ?? 0 }}</p>
                        <span class="text-xs text-gray-500">menipis</span>
                    </div>
                    @endif
                    @php
                        $readyCount = ($stockMonitoringStats['checked'] ?? 0) - 
                                     ($stockMonitoringStats['out_of_stock_found'] ?? 0) - 
                                     ($stockMonitoringStats['critical_stock_found'] ?? 0) - 
                                     ($stockMonitoringStats['low_stock_found'] ?? 0);
                    @endphp
                    @if($readyCount > 0)
                    <div class="text-center">
                        <p class="text-lg font-bold text-green-600">{{ $readyCount }}</p>
                        <span class="text-xs text-gray-500">ready</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Show positive stock status -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-400">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-green-600 font-medium">✅ Semua Stok Ready</p>
                <div class="flex items-center space-x-3 mt-1">
                    <div class="text-center">
                        <p class="text-2xl font-bold text-green-600">{{ $stockMonitoringStats['checked'] ?? 0 }}</p>
                        <span class="text-xs text-gray-500">produk siap</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Stock Status Alert -->
@if($hasStockIssues)
<div class="mb-6">
    <div class="bg-gradient-to-r from-red-50 to-yellow-50 border-l-4 border-red-400 p-4 rounded-lg">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="ml-3 flex-1">
                <h3 class="text-sm font-medium text-red-800">
                    ⚠️ Perhatian: Ada Produk yang Memerlukan Restok
                </h3>
                <div class="mt-2 text-sm text-red-700">
                    <div class="flex items-center space-x-6 flex-wrap">
                        @if(($stockMonitoringStats['out_of_stock_found'] ?? 0) > 0)
                            <div class="flex items-center">
                                <span class="font-bold text-red-600">{{ $stockMonitoringStats['out_of_stock_found'] }}</span>
                                <span class="ml-1">produk habis (0kg)</span>
                            </div>
                        @endif
                        @if(($stockMonitoringStats['critical_stock_found'] ?? 0) > 0)
                            <div class="flex items-center">
                                <span class="font-bold text-yellow-600">{{ $stockMonitoringStats['critical_stock_found'] }}</span>
                                <span class="ml-1">produk kritis (≤50kg)</span>
                            </div>
                        @endif
                        @if(($stockMonitoringStats['low_stock_found'] ?? 0) > 0)
                            <div class="flex items-center">
                                <span class="font-bold text-orange-600">{{ $stockMonitoringStats['low_stock_found'] }}</span>
                                <span class="ml-1">produk menipis (51-100kg)</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="ml-3">
                <a href="{{ route('admin.stock-reports.index') }}?status=pending" 
                   class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                    Lihat Laporan
                </a>
            </div>
        </div>
    </div>
</div>
@else
<!-- Positive Stock Status Message -->
<div class="mb-6">
    <div class="bg-gradient-to-r from-green-50 to-blue-50 border-l-4 border-green-400 p-4 rounded-lg">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-3 flex-1">
                <h3 class="text-sm font-medium text-green-800">
                    ✅ Semua Stok Dalam Kondisi Baik
                </h3>
                <div class="mt-2 text-sm text-green-700">
                    <p>Tidak ada produk yang memerlukan perhatian khusus. Semua stok tersedia dan dalam kondisi ready.</p>
                </div>
            </div>
            <div class="ml-3">
                <a href="{{ route('admin.stock.index') }}" 
                   class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                    Lihat Stok
                </a>
            </div>
        </div>
    </div>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Pending Stock Reports -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center">
                <h2 class="text-lg font-bold text-gray-900">Laporan Stok Pending</h2>
                <span class="ml-2 px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">👥 Staff</span>
            </div>
            @if($pendingStockReports->count() > 0)
                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                    {{ $pendingStockReports->count() }} Laporan
                </span>
            @endif
        </div>
        <div class="p-6">
            @if($pendingStockReports->count() > 0)
            <div class="space-y-4">
                @foreach($pendingStockReports as $report)
                <div class="flex items-start justify-between py-3 border-b last:border-0">
                    <div class="flex-1">
                        <div class="flex items-center mb-1">
                            @if($report->report_type == 'out_of_stock')
                                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                            @elseif($report->report_type == 'low_stock')
                                <div class="w-2 h-2 bg-orange-500 rounded-full mr-2"></div>
                            @else
                                <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                            @endif
                            <p class="font-medium text-gray-900 text-sm">{{ $report->product->name }}</p>
                        </div>
                        <p class="text-xs text-gray-600">{{ $report->product->code }}</p>
                        <p class="text-xs text-gray-500">{{ $report->report_type_label }}</p>
                        <p class="text-xs text-green-600">
                            Staff: {{ $report->reporter->name }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ $report->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <div class="text-right ml-3">
                        <div class="text-xs text-gray-500 mb-1">
                            Threshold: {{ $report->threshold ?? 10 }} kg
                        </div>
                        <p class="text-sm font-bold {{ $report->current_stock <= 0 ? 'text-red-600' : ($report->current_stock <= ($report->threshold ?? 10) ? 'text-yellow-600' : 'text-green-600') }}">
                            Stok: {{ $report->current_stock }} kg
                        </p>
                        <div class="text-xs {{ $report->status == 'habis' ? 'text-red-600' : ($report->status == 'kritis' ? 'text-yellow-600' : 'text-orange-600') }} mb-1 font-medium">
                            Status: {{ ucfirst($report->status) }}
                        </div>
                        <a href="{{ route('admin.stock.index') }}?product={{ $report->product->id }}" 
                           class="inline-block mt-1 px-2 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
                            Kelola Stok
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs text-gray-500">
                        <span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                        Laporan dari staff untuk stok habis dan menipis
                    </p>
                    <a href="{{ route('admin.stock-reports.index') }}" 
                       class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                        Lihat Semua Laporan →
                    </a>
                </div>
            </div>
            @else
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-500 text-sm mt-2">Tidak ada laporan pending dari staff</p>
                <p class="text-xs text-gray-400 mt-1">Laporan stok habis dan menipis dari staff akan muncul di sini</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Recently Resolved Reports - Simplified -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">Laporan Selesai (24 Jam)</h2>
            @if($recentlyResolvedReports->count() > 0)
                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                    {{ $recentlyResolvedReports->count() }} Selesai
                </span>
            @endif
        </div>
        <div class="p-6">
            @if($recentlyResolvedReports->count() > 0)
            <!-- Simple List -->
            <div class="space-y-2">
                @foreach($recentlyResolvedReports as $report)
                <div class="flex items-center justify-between py-2 px-3 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $report->product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $report->report_type_label }} • {{ $report->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                        ✓ Selesai
                    </span>
                </div>
                @endforeach
            </div>
            
            <!-- View All Button -->
            <div class="mt-4 pt-4 border-t border-gray-200 text-center">
                <a href="{{ route('admin.stock-reports.index') }}?status=resolved" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    Lihat Semua Laporan Selesai
                </a>
            </div>
            @else
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-500 text-sm mt-2">Belum ada laporan selesai hari ini</p>
                <div class="mt-4">
                    <a href="{{ route('admin.stock-reports.index') }}" 
                       class="text-sm text-green-600 hover:text-green-800 font-medium">
                        Lihat Semua Laporan →
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-lg shadow mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Pesanan Pending</h2>
        </div>
        <div class="p-6">
            @if($recentOrders->count() > 0)
            <div class="space-y-4">
                @foreach($recentOrders as $order)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div>
                        <p class="font-medium text-gray-900">{{ $order->order_number }}</p>
                        <p class="text-sm text-gray-600">{{ $order->customer_name }}</p>
                        <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        <div class="flex flex-col space-y-1">
                            <span class="inline-block px-2 py-1 text-xs rounded-full
                                @if($order->payment_status == 'paid') bg-green-100 text-green-800
                                @elseif($order->payment_status == 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                Bayar: {{ ucfirst($order->payment_status) }}
                            </span>
                            <span class="inline-block px-2 py-1 text-xs rounded-full
                                @if($order->order_status == 'completed') bg-green-100 text-green-800
                                @elseif($order->order_status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->order_status == 'processing') bg-blue-100 text-blue-800
                                @else bg-red-100 text-red-800
                                @endif">
                                Order: {{ ucfirst($order->order_status) }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-center py-8">Tidak ada pesanan pending</p>
            @endif
        </div>
    </div>

<!-- Expiring Products -->
@if(count($expiringProducts) > 0)
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-bold text-gray-900">Produk Akan Kadaluarsa (30 Hari)</h2>
    </div>
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Batch</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Kadaluarsa</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sisa Hari</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach(array_slice($expiringProducts, 0, 10) as $item)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900">{{ $item['product']->name }}</p>
                            <p class="text-sm text-gray-500">{{ $item['product']->code }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-700">{{ $item['batch']->package_size }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $item['batch']->quantity }} kg</td>
                        <td class="px-4 py-3 text-gray-700">{{ $item['batch']->expiry_date->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $item['days_until_expiry'] }} hari</td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-1 text-xs rounded-full
                                @if($item['urgency'] == 'critical') bg-red-100 text-red-800
                                @elseif($item['urgency'] == 'warning') bg-yellow-100 text-yellow-800
                                @else bg-blue-100 text-blue-800
                                @endif">
                                {{ ucfirst($item['urgency']) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
// Auto-refresh dashboard every 30 seconds
let autoRefreshInterval;
let paymentCheckInterval;

function startAutoRefresh() {
    // Refresh page every 60 seconds (lebih wajar untuk dashboard)
    autoRefreshInterval = setInterval(function() {
        window.location.reload();
    }, 60000);
    
    // Check payment status every 30 seconds (tidak terlalu agresif)
    paymentCheckInterval = setInterval(function() {
        checkPendingPayments();
    }, 30000);
}

function stopAutoRefresh() {
    if (autoRefreshInterval) {
        clearInterval(autoRefreshInterval);
    }
    if (paymentCheckInterval) {
        clearInterval(paymentCheckInterval);
    }
}

function checkPendingPayments() {
    // Only check if there are pending orders visible on the page
    const pendingOrdersSection = document.querySelector('.space-y-4');
    if (!pendingOrdersSection || pendingOrdersSection.children.length === 0) {
        return; // Skip check if no pending orders
    }
    
    // DISABLED for now to prevent 404 errors
    // fetch('/payment/check-all-pending')
    //     .then(response => response.json())
    //     .then(data => {
    //         if (data.success && data.updated > 0) {
    //             console.log(`Updated ${data.updated} orders`);
    //             // Only reload if updates were found
    //             window.location.reload();
    //         }
    //     })
    //     .catch(error => {
    //         console.error('Error checking payments:', error);
    //     });
}

// Initialize NotificationManager for admin dashboard
let notificationManager;

// Start auto-refresh when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Only start auto-refresh, disable real-time updates for better performance
    startAutoRefresh();
    
    // Add notification check interval - DISABLED to prevent unnecessary polling
    // setInterval(function() {
    //     // Check for notification changes (both increases and decreases)
    //     fetch('{{ route('admin.notifications.unread') }}')
    //         .then(response => response.json())
    //         .then(data => {
    //             // Reload if notification count changed
    //             if (data.count !== {{ $notificationCount }}) {
    //                 location.reload();
    //             }
    //         })
    //         .catch(error => {
    //             console.error('Error checking notifications:', error);
    //         });
    // }, 15000); // Check every 15 seconds for admin (more frequent)
    
    // Add real-time pending reports check
    setInterval(function() {
        // Check for pending reports changes - DISABLED for now to prevent 404 errors
        // fetch('{{ route('admin.dashboard.pending-reports') }}')
        //     .then(response => response.json())
        //     .then(data => {
        //         if (data.success) {
        //             updatePendingReportsSection(data.reports, data.count);
        //         }
        //     })
        //     .catch(error => {
        //         console.error('Error checking pending reports:', error);
        //     });
    }, 10000); // Check every 10 seconds for pending reports
    
    // Add real-time statistics refresh - DISABLED for now to prevent 404 errors
    setInterval(function() {
        // Check for statistics changes every 2 minutes - DISABLED
        // fetch('{{ route('admin.dashboard.statistics') }}')
        //     .then(response => response.json())
        //     .then(data => {
        //         if (data.success) {
        //             updateDashboardStatistics(data.statistics);
        //         }
        //     })
        //     .catch(error => {
        //         console.error('Error checking statistics:', error);
        //     });
    }, 120000); // Check every 2 minutes for statistics
    
    // Add visual indicator for auto-refresh
    const indicator = document.createElement('div');
    indicator.innerHTML = `
        <div class="fixed bottom-4 right-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg text-sm">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                <span>Dashboard Aktif</span>
                <button onclick="stopAutoRefresh(); this.parentElement.parentElement.parentElement.remove();" class="ml-2 text-white hover:text-gray-200">
                    ×
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(indicator);
    
    // Initialize NotificationManager for admin dashboard
    try {
        // FORCE USE FALLBACK: Disable NotificationManager to use simple fallback
        throw new Error('Using fallback implementation');
        
        // Check if NotificationManager is available
        if (typeof NotificationManager === 'undefined') {
            console.error('NotificationManager not loaded');
            return;
        }
        
        // Initialize NotificationManager with auto-detection
        notificationManager = new NotificationManager();
        
        // Bind event listeners for individual mark as read buttons
        document.addEventListener('click', function(e) {
            // Handle mark as read button clicks (including nested elements)
            const markReadBtn = e.target.closest('.mark-read-btn');
            if (markReadBtn) {
                e.preventDefault();
                console.log('Admin: Mark as read button clicked');
                
                const notificationId = markReadBtn.dataset.notificationId;
                const notificationElement = markReadBtn.closest('.notification-item');
                
                console.log('Notification ID:', notificationId);
                console.log('Notification Element:', notificationElement);
                
                if (notificationId && notificationElement && notificationManager) {
                    notificationManager.markAsRead(notificationId, notificationElement);
                } else {
                    console.error('Missing notification ID, element, or manager');
                }
                return;
            }
            
            // Handle mark all as read button clicks (including nested elements)
            const markAllBtn = e.target.closest('.mark-all-read-btn');
            if (markAllBtn) {
                e.preventDefault();
                console.log('Admin: Mark all as read button clicked');
                if (notificationManager) {
                    notificationManager.markAllAsRead();
                }
                return;
            }
        });
        
        console.log('Admin notification event listeners initialized');
        
    } catch (error) {
        console.error('Error initializing NotificationManager for admin:', error);
        
        // Fallback: Simple AJAX implementation without NotificationManager
        document.addEventListener('click', function(e) {
            const markReadBtn = e.target.closest('.mark-read-btn');
            if (markReadBtn) {
                e.preventDefault();
                console.log('Admin Fallback: Mark as read button clicked');
                
                const notificationId = markReadBtn.dataset.notificationId;
                const notificationElement = markReadBtn.closest('.notification-item');
                
                if (notificationId && notificationElement) {
                    // Show loading state
                    const btnText = markReadBtn.querySelector('.btn-text');
                    const loadingIndicator = markReadBtn.querySelector('.loading-indicator');
                    
                    if (btnText) btnText.style.display = 'none';
                    if (loadingIndicator) loadingIndicator.classList.remove('hidden');
                    
                    // Get CSRF token
                    const csrfToken = document.querySelector('meta[name="csrf-token"]');
                    if (!csrfToken) {
                        console.error('CSRF token not found');
                        alert('CSRF token tidak ditemukan. Silakan refresh halaman.');
                        return;
                    }
                    
                    console.log('Making request to:', `/admin/notifications/${notificationId}/read`);
                    console.log('CSRF token:', csrfToken.getAttribute('content'));
                    
                    // Simple AJAX call for admin
                    fetch(`{{ url('/admin/notifications') }}/${notificationId}/read`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        console.log('Response headers:', response.headers);
                        
                        // Check if response is ok
                        if (!response.ok) {
                            // Try to get error text for debugging
                            return response.text().then(text => {
                                console.error('Error response text:', text);
                                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                            });
                        }
                        
                        // Check content type
                        const contentType = response.headers.get('content-type');
                        console.log('Content-Type:', contentType);
                        
                        if (!contentType || !contentType.includes('application/json')) {
                            // Get the actual response text for debugging
                            return response.text().then(text => {
                                console.error('Non-JSON response:', text);
                                throw new Error('Response is not JSON. Got: ' + contentType);
                            });
                        }
                        
                        return response.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);
                        
                        if (data.success) {
                            // Hide notification with simple animation
                            notificationElement.style.transition = 'opacity 300ms ease-out';
                            notificationElement.style.opacity = '0';
                            setTimeout(() => {
                                notificationElement.remove();
                                
                                // Check if no notifications left
                                const remainingNotifications = document.querySelectorAll('.notification-item');
                                if (remainingNotifications.length === 0) {
                                    const notificationSection = document.querySelector('.notification-section');
                                    if (notificationSection) {
                                        notificationSection.style.transition = 'opacity 400ms ease-out';
                                        notificationSection.style.opacity = '0';
                                        setTimeout(() => {
                                            notificationSection.style.display = 'none';
                                        }, 400);
                                    }
                                }
                            }, 300);
                        } else {
                            alert('Gagal menandai notifikasi sebagai dibaca: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan: ' + error.message);
                        
                        // Reset loading state
                        if (btnText) btnText.style.display = '';
                        if (loadingIndicator) loadingIndicator.classList.add('hidden');
                    });
                }
                return;
            }
            
            const markAllBtn = e.target.closest('.mark-all-read-btn');
            if (markAllBtn) {
                e.preventDefault();
                console.log('Admin Fallback: Mark all as read button clicked');
                
                fetch('{{ route('admin.notifications.read-all') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const notificationSection = document.querySelector('.notification-section');
                        if (notificationSection) {
                            notificationSection.style.transition = 'opacity 400ms ease-out';
                            notificationSection.style.opacity = '0';
                            setTimeout(() => {
                                notificationSection.style.display = 'none';
                            }, 400);
                        }
                    } else {
                        alert('Gagal menandai semua notifikasi sebagai dibaca');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan, silakan coba lagi');
                });
            }
        });
    }
});

// Function to update dashboard statistics without full page reload
function updateDashboardStatistics(stats) {
    // Update Total Products
    const totalProductsElement = document.querySelector('.bg-blue-100').closest('.bg-white').querySelector('.text-2xl.font-bold');
    if (totalProductsElement && stats.total_products !== undefined) {
        totalProductsElement.textContent = stats.total_products;
    }
    
    // Update Total Orders
    const totalOrdersElement = document.querySelector('.bg-green-100').closest('.bg-white').querySelector('.text-2xl.font-bold');
    if (totalOrdersElement && stats.total_orders !== undefined) {
        // Add smooth animation for changes
        const currentValue = parseInt(totalOrdersElement.textContent) || 0;
        const newValue = stats.total_orders;
        
        if (currentValue !== newValue) {
            totalOrdersElement.style.transition = 'color 0.3s ease';
            totalOrdersElement.style.color = '#10B981'; // Green color for updates
            totalOrdersElement.textContent = newValue;
            
            // Reset color after animation
            setTimeout(() => {
                totalOrdersElement.style.color = '';
            }, 1000);
        }
    }
    
    console.log('Dashboard statistics updated:', stats);
}

// Function to update pending reports section without full page reload
function updatePendingReportsSection(reports, count) {
    const pendingSection = document.querySelector('.bg-white.rounded-lg.shadow .px-6.py-4.border-b.border-gray-200');
    if (!pendingSection) return;
    
    const parentSection = pendingSection.closest('.bg-white.rounded-lg.shadow');
    const contentSection = parentSection.querySelector('.p-6');
    
    // Update count badge
    const countBadge = pendingSection.querySelector('.bg-red-100.text-red-800');
    if (countBadge && count > 0) {
        countBadge.textContent = `${count} Laporan`;
        countBadge.style.display = 'inline-block';
    } else if (countBadge && count === 0) {
        countBadge.style.display = 'none';
    }
    
    // Update content
    if (reports && reports.length > 0) {
        // Build new content HTML
        let newContent = '<div class="space-y-4">';
        reports.forEach(report => {
            const statusColor = report.current_stock <= 0 ? 'text-red-600' : 
                               (report.current_stock <= (report.threshold || 10) ? 'text-yellow-600' : 'text-green-600');
            const dotColor = report.report_type === 'out_of_stock' ? 'bg-red-500' : 'bg-orange-500';
            const statusText = report.current_stock <= 0 ? 'habis' : 
                              (report.current_stock <= 50 ? 'kritis' : 'menipis');
            const statusTextColor = statusText === 'habis' ? 'text-red-600' : 
                                   (statusText === 'kritis' ? 'text-yellow-600' : 'text-orange-600');
            
            newContent += `
                <div class="flex items-start justify-between py-3 border-b last:border-0">
                    <div class="flex-1">
                        <div class="flex items-center mb-1">
                            <div class="w-2 h-2 ${dotColor} rounded-full mr-2"></div>
                            <p class="font-medium text-gray-900 text-sm">${report.product.name}</p>
                        </div>
                        <p class="text-xs text-gray-600">${report.product.code}</p>
                        <p class="text-xs text-gray-500">${report.report_type_label}</p>
                        <p class="text-xs text-green-600">Staff: ${report.reporter.name}</p>
                        <p class="text-xs text-gray-400">${report.time_ago || 'Baru saja'}</p>
                    </div>
                    <div class="text-right ml-3">
                        <div class="text-xs text-gray-500 mb-1">Threshold: ${report.threshold || 10} kg</div>
                        <p class="text-sm font-bold ${statusColor}">Stok: ${report.current_stock} kg</p>
                        <div class="text-xs ${statusTextColor} mb-1 font-medium">Status: ${statusText.charAt(0).toUpperCase() + statusText.slice(1)}</div>
                        <a href="/admin/stock?product=${report.product.id}" class="inline-block mt-1 px-2 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">Kelola Stok</a>
                    </div>
                </div>
            `;
        });
        newContent += '</div>';
        
        // Add footer
        newContent += `
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs text-gray-500">
                        <span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                        Laporan dari staff untuk stok habis dan menipis
                    </p>
                    <a href="/admin/stock-reports" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Lihat Semua Laporan →</a>
                </div>
            </div>
        `;
        
        contentSection.innerHTML = newContent;
    } else {
        // Show empty state
        contentSection.innerHTML = `
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-500 text-sm mt-2">Tidak ada laporan pending dari staff</p>
                <p class="text-xs text-gray-400 mt-1">Laporan stok habis dan menipis dari staff akan muncul di sini</p>
            </div>
        `;
    }
}

// Stop auto-refresh when user is about to leave the page
window.addEventListener('beforeunload', function() {
    stopAutoRefresh();
});
</script>
@endpush
