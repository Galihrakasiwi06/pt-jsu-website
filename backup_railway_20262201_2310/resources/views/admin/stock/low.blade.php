@extends('layouts.admin')

@section('title', 'Stok Menipis')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('admin.stock.index') }}" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Produk dengan Stok Menipis</h1>
                <p class="text-gray-600 mt-1">Produk yang perlu segera di-restock</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('admin.stock.low') }}" class="flex items-end gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Batas Minimum Stok (kg)</label>
                <input type="number" name="threshold" value="{{ $threshold }}" min="1"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            </div>
            <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-lg font-semibold">
                Filter
            </button>
        </form>
    </div>

    @if($lowStockProducts->count() > 0)
        <div class="bg-red-50 border-l-4 border-red-500 p-6 mb-6">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <p class="text-red-700 text-lg">Ada <strong>{{ $lowStockProducts->count() }} produk</strong> dengan stok di bawah {{ $threshold }} kg yang perlu segera di-restock!</p>
            </div>
        </div>
    @else
        <div class="bg-green-50 border-l-4 border-green-500 p-6 mb-6">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-green-700 text-lg font-semibold">Semua Stok Ready! Tidak ada produk dengan stok di bawah {{ $threshold }} kg.</p>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stok Tersisa</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($lowStockProducts as $product)
                    <tr class="hover:bg-gray-50 {{ $product['total_stock'] == 0 ? 'bg-red-50' : '' }}">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $product['product']->name }}</div>
                            <div class="text-sm text-gray-500">{{ $product['product']->code }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-3xl font-bold {{ $product['total_stock'] == 0 ? 'text-red-600' : 'text-orange-600' }}">
                                    {{ number_format($product['total_stock']) }}
                                </span>
                                <span class="text-xs text-gray-500 mt-1">kg</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($product['total_stock'] == 0)
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-600 text-white">
                                    HABIS
                                </span>
                            @elseif($product['total_stock'] < 10)
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-500 text-white">
                                    KRITIS
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-orange-500 text-white">
                                    MENIPIS
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.stock.index') }}" 
                               class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Tambah Stok
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-20 h-20 text-green-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-2xl font-bold text-green-700 mb-2">Semua Stok Ready!</p>
                                <p class="text-gray-600">Tidak ada produk dengan stok di bawah {{ $threshold }} kg</p>
                                <a href="{{ route('admin.stock.index') }}" 
                                   class="mt-4 inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Kembali ke Manajemen Stok
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
