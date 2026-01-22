@extends('layouts.staff')

@section('title', 'Laporan Stok')
@section('page-title', 'Laporan Stok Saya')

@section('content')
<!-- Header Actions -->
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-gray-600">Kelola laporan stok yang telah Anda kirim ke admin.</p>
    </div>
    <a href="{{ route('staff.stock-reports.create') }}" 
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition duration-200 flex items-center">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        Buat Laporan Baru
    </a>
</div>

<!-- Reports List -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-bold text-gray-900">Daftar Laporan Stok</h2>
    </div>
    
    @if($reports->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Laporan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Saat Lapor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($reports as $report)
                <tr class="hover:bg-gray-50">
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
                        <span class="text-sm font-medium {{ $report->current_stock <= 0 ? 'text-red-600' : ($report->current_stock <= 50 ? 'text-yellow-600' : 'text-green-600') }}">
                            {{ $report->current_stock }} kg
                        </span>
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
                </tr>
                @if($report->message)
                <tr class="bg-gray-50">
                    <td colspan="5" class="px-6 py-2">
                        <div class="text-sm text-gray-600">
                            <strong>Catatan:</strong> {{ $report->message }}
                        </div>
                        @if($report->admin_notes)
                            <div class="text-sm text-blue-600 mt-1">
                                <strong>Respon Admin:</strong> {{ $report->admin_notes }}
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
        {{ $reports->links() }}
    </div>
    @else
    <div class="p-6 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada laporan stok</h3>
        <p class="mt-1 text-sm text-gray-500">Anda belum pernah melaporkan masalah stok produk.</p>
        <div class="mt-6">
            <a href="{{ route('staff.stock-reports.create') }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Buat Laporan Pertama
            </a>
        </div>
    </div>
    @endif
</div>

<!-- Status Legend -->
<div class="mt-6 bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Keterangan Status</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="flex items-center">
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 mr-3">
                Menunggu
            </span>
            <span class="text-sm text-gray-600">Laporan baru dikirim, menunggu respon admin</span>
        </div>
        <div class="flex items-center">
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 mr-3">
                Diketahui Admin
            </span>
            <span class="text-sm text-gray-600">Admin sudah melihat dan memproses laporan</span>
        </div>
        <div class="flex items-center">
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 mr-3">
                Selesai
            </span>
            <span class="text-sm text-gray-600">Masalah stok sudah diselesaikan</span>
        </div>
    </div>
</div>
@endsection