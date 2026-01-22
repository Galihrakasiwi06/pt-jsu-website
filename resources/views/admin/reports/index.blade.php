@extends('layouts.admin')

@section('title', 'Sales Reports')

@section('content')
<div class="bg-green-50 min-h-screen">
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Sales Reports</h1>
        <p class="text-gray-600 mt-2">Analyze sales performance across different time periods</p>
    </div>

    <!-- All-Time Revenue Overview - Modern Style -->
    @if(isset($totalRevenueStats) && (float)$totalRevenueStats['total_revenue'] > 0)
    <div class="bg-green-600 rounded-2xl shadow-xl p-6 text-white mb-6">
        <div class="flex items-center justify-between">
            <!-- Main Revenue Section -->
            <div class="flex-1">
                <div class="flex items-center mb-4">
                    <div class="bg-white bg-opacity-20 rounded-full p-2 mr-3">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-white">Total Pendapatan Keseluruhan</h2>
                </div>
                <div class="text-3xl font-bold mb-1 text-white">
                    Rp {{ number_format($totalRevenueStats['total_revenue'], 0, ',', '.') }}
                </div>
                <div class="text-white text-sm opacity-90">
                    Dari {{ number_format($totalRevenueStats['total_orders']) }} pesanan total (semua status)
                </div>
            </div>
            
            <!-- Growth Stats -->
            <div class="text-right">
                <div class="text-2xl font-bold mb-1 {{ $totalRevenueStats['monthly_growth_rate'] >= 0 ? 'text-white' : 'text-red-200' }}">
                    {{ $totalRevenueStats['monthly_growth_rate'] >= 0 ? '+' : '' }}{{ $totalRevenueStats['monthly_growth_rate'] }}%
                </div>
                <div class="text-white text-sm opacity-90">
                    Pertumbuhan
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- No Revenue Data Message -->
    <div class="bg-green-600 rounded-2xl shadow-xl p-6 text-white mb-6">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <div class="flex items-center mb-4">
                    <div class="bg-white bg-opacity-20 rounded-full p-2 mr-3">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-white">Total Pendapatan Keseluruhan</h2>
                </div>
                <div class="text-3xl font-bold mb-1 text-white">Rp 0</div>
                <div class="text-white text-sm opacity-90">Belum ada penjualan</div>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold mb-1 text-white">0%</div>
                <div class="text-white text-sm opacity-90">Pertumbuhan</div>
            </div>
        </div>
    </div>
    @endif

    <!-- Period Filter -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-wrap items-center gap-4">
            <!-- Period Type Selector -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Report Period</label>
                <select id="periodType" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    <option value="year">Yearly</option>
                    <option value="month" selected>Monthly</option>
                    <option value="week">Weekly</option>
                    <option value="day">Daily</option>
                </select>
            </div>

            <!-- Year Selector (for yearly view) -->
            <div id="yearSelector" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                <select id="selectedYear" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    @php
                        $startYear = 2020;
                        $endYear = date('Y') + 5; // 5 years into the future
                        $currentYear = date('Y');
                    @endphp
                    @for($year = $startYear; $year <= $endYear; $year++)
                        <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                    @endfor
                </select>
            </div>

            <!-- Month Selector (for monthly view) -->
            <div id="monthSelector" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Month</label>
                <input type="month" id="selectedMonth" value="{{ date('Y-m') }}" 
                       class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Week Selector (for weekly view) -->
            <div id="weekSelector" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Week</label>
                <input type="week" id="selectedWeek" value="{{ date('Y') }}-W{{ date('W') }}" 
                       class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Date Range (for daily view) -->
            <div id="dateRangeSelector" class="hidden flex gap-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                    <input type="date" id="startDate" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                    <input type="date" id="endDate" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Load Button -->
            <div class="self-end">
                <button id="loadReport" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                    Load Report
                </button>
            </div>
        </div>
    </div>

    <!-- Loading Indicator -->
    <div id="loadingIndicator" class="hidden text-center py-8">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
        <p class="text-gray-600 mt-4">Loading report data...</p>
    </div>

    <!-- Total Revenue Highlight -->
    <div id="totalRevenueHighlight" class="hidden mb-6">
        <div class="bg-green-600 rounded-lg shadow-lg p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center mb-2">
                        <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h2 class="text-2xl font-bold">Total Pendapatan</h2>
                    </div>
                    <div id="totalRevenueAmount" class="text-5xl font-bold mb-2">Rp 0</div>
                    <div id="revenuePeriod" class="text-lg opacity-90">Periode yang dipilih</div>
                </div>
                <div class="text-right">
                    <div id="revenueGrowth" class="text-2xl font-bold mb-2">-</div>
                    <div class="text-sm opacity-90">Pertumbuhan</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div id="summaryCards" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <div class="text-sm text-gray-600 mb-1">Total Pesanan</div>
                    <div id="totalOrders" class="text-2xl font-bold text-gray-900">0</div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <div class="text-sm text-gray-600 mb-1">Rata-rata Nilai Pesanan</div>
                    <div id="avgOrderValue" class="text-2xl font-bold text-gray-900">Rp 0</div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <div class="text-sm text-gray-600 mb-1">Penjualan Manual</div>
                    <div id="manualSales" class="text-2xl font-bold text-gray-900">0%</div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <div class="text-sm text-gray-600 mb-1">Penjualan Online</div>
                    <div id="onlineSales" class="text-2xl font-bold text-gray-900">0%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Container -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Sales Trend</h2>
        <canvas id="salesChart" height="100"></canvas>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Detailed Data</h2>
        <div class="overflow-x-auto">
            <table id="dataTable" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Period</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Orders</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Sales</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Order Value</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Growth</th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="bg-white divide-y divide-gray-200">
                    <!-- Data will be populated by JavaScript -->
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Controls -->
        <div id="paginationControls" class="flex items-center justify-between mt-6 pt-4 border-t border-gray-200">
            <div class="flex items-center text-sm text-gray-700">
                <span>Menampilkan <span id="currentPageInfo">1-10</span> dari <span id="totalRecords">0</span> data</span>
            </div>
            <div class="flex items-center space-x-2">
                <button id="prevPageBtn" class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Sebelumnya
                </button>
                <span id="pageNumbers" class="flex space-x-1">
                    <!-- Page numbers will be populated by JavaScript -->
                </span>
                <button id="nextPageBtn" class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    Selanjutnya
                    <svg class="w-4 h-4 ml-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
let salesChart = null;
let currentPage = 1;
let itemsPerPage = 5;
let totalItems = 0;
let allData = [];

// Helper function to get date from ISO week
function getDateOfISOWeek(week, year) {
    const simple = new Date(year, 0, 1 + (week - 1) * 7);
    const dow = simple.getDay();
    const ISOweekStart = simple;
    if (dow <= 4)
        ISOweekStart.setDate(simple.getDate() - simple.getDay() + 1);
    else
        ISOweekStart.setDate(simple.getDate() + 8 - simple.getDay());
    return ISOweekStart;
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    updateFilterVisibility();
    loadReport();
    
    // Initialize pagination controls
    updatePaginationControls();
    
    // Event listeners
    const periodType = document.getElementById('periodType');
    const loadReportBtn = document.getElementById('loadReport');
    const prevPageBtn = document.getElementById('prevPageBtn');
    const nextPageBtn = document.getElementById('nextPageBtn');
    
    if (periodType) periodType.addEventListener('change', updateFilterVisibility);
    if (loadReportBtn) loadReportBtn.addEventListener('click', loadReport);
    if (prevPageBtn) prevPageBtn.addEventListener('click', () => changePage(currentPage - 1));
    if (nextPageBtn) nextPageBtn.addEventListener('click', () => changePage(currentPage + 1));
    
    // Set default dates for daily view
    const today = new Date();
    const lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, today.getDate());
    document.getElementById('startDate').value = lastMonth.toISOString().split('T')[0];
    document.getElementById('endDate').value = today.toISOString().split('T')[0];
});

function updateFilterVisibility() {
    const periodType = document.getElementById('periodType').value;
    const yearSelector = document.getElementById('yearSelector');
    const monthSelector = document.getElementById('monthSelector');
    const weekSelector = document.getElementById('weekSelector');
    const dateRangeSelector = document.getElementById('dateRangeSelector');
    
    // Hide all selectors first
    yearSelector.classList.add('hidden');
    monthSelector.classList.add('hidden');
    weekSelector.classList.add('hidden');
    dateRangeSelector.classList.add('hidden');
    
    // Show relevant selectors based on period type
    switch(periodType) {
        case 'year':
            yearSelector.classList.remove('hidden');
            break;
        case 'month':
            monthSelector.classList.remove('hidden');
            break;
        case 'week':
            weekSelector.classList.remove('hidden');
            break;
        case 'day':
            dateRangeSelector.classList.remove('hidden');
            break;
    }
}

function loadReport() {
    const periodType = document.getElementById('periodType').value;
    const loadingIndicator = document.getElementById('loadingIndicator');
    const summaryCards = document.getElementById('summaryCards');
    
    loadingIndicator.classList.remove('hidden');
    summaryCards.classList.add('hidden');
    
    let url = '';
    let params = {};
    
    switch(periodType) {
        case 'year':
            url = '{{ route("admin.reports.yearly") }}';
            const selectedYear = parseInt(document.getElementById('selectedYear').value);
            params = {
                start_year: selectedYear - 4,
                end_year: selectedYear
            };
            break;
        case 'month':
            url = '{{ route("admin.reports.monthly") }}';
            const monthValue = document.getElementById('selectedMonth').value; // Format: YYYY-MM
            
            // Validate month input
            if (!monthValue) {
                alert('Please select a month');
                loadingIndicator.classList.add('hidden');
                return;
            }
            
            const [year, month] = monthValue.split('-');
            
            // Validate year and month
            if (!year || !month) {
                alert('Invalid month format');
                loadingIndicator.classList.add('hidden');
                return;
            }
            
            params = {
                year: parseInt(year),
                month: parseInt(month)
            };
            break;
        case 'week':
            url = '{{ route("admin.reports.weekly") }}';
            const weekValue = document.getElementById('selectedWeek').value; // Format: YYYY-Www
            const weekParts = weekValue.split('-W');
            const weekYear = weekParts[0];
            const weekNumber = weekParts[1];
            // Calculate the month from week number (approximate)
            const weekDate = getDateOfISOWeek(weekNumber, weekYear);
            params = {
                year: weekYear,
                month: weekDate.getMonth() + 1
            };
            break;
        case 'day':
            url = '{{ route("admin.reports.daily") }}';
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            // Validate date inputs
            if (!startDate || !endDate) {
                alert('Please select both start and end dates');
                loadingIndicator.classList.add('hidden');
                return;
            }
            
            // Validate date range
            if (new Date(startDate) > new Date(endDate)) {
                alert('Start date must be before end date');
                loadingIndicator.classList.add('hidden');
                return;
            }
            
            params = {
                start_date: startDate,
                end_date: endDate
            };
            break;
    }
    
    // Build query string
    const queryString = new URLSearchParams(params).toString();
    const fullUrl = `${url}?${queryString}`;
    
    console.log('Making request to:', fullUrl);
    console.log('Request params:', params);
    
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    
    fetch(fullUrl, {
        method: 'GET',
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        
        if (!response.ok) {
            if (response.status === 401 || response.status === 403) {
                alert('Sesi Anda telah berakhir. Silakan login kembali.');
                window.location.href = '/admin/login';
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        
        if (data && data.success) {
            updateChart(data.chart);
            // When viewing a specific month, display as daily data
            const displayType = (periodType === 'month' && params.month) ? 'day' : periodType;
            updateTable(data.data, displayType);
            
            console.log('Data loaded:', data.data.length, 'items');
            if (data.data && data.data.length > 0) {
                document.getElementById('paginationControls').classList.remove('hidden');
            }
            if (data.summary) {
                updateSummary(data.summary);
            }
        } else {
            alert('Error loading report: ' + (data?.message || 'Unknown error occurred'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        
        if (error.message.includes('401') || error.message.includes('403')) {
            alert('Sesi Anda telah berakhir. Silakan login kembali.');
            window.location.href = '/admin/login';
        } else if (error.name === 'TypeError' && error.message.includes('fetch')) {
            alert('Koneksi bermasalah. Silakan periksa koneksi internet Anda dan coba lagi.');
        } else {
            alert('Gagal memuat data laporan. Error: ' + error.message);
        }
    })
    .finally(() => {
        loadingIndicator.classList.add('hidden');
    });
}

function updateChart(chartData) {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    if (salesChart) {
        salesChart.destroy();
    }
    
    salesChart = new Chart(ctx, {
        type: 'line',
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
}

function updateTable(data, periodType) {
    // Store all data for pagination
    allData = data || [];
    totalItems = allData.length;
    currentPage = 1;
    
    console.log('updateTable called with', totalItems, 'items');
    
    // Handle empty data
    if (totalItems === 0) {
        const tbody = document.getElementById('tableBody');
        tbody.innerHTML = '';
        const row = document.createElement('tr');
        row.innerHTML = `
            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                No sales data available for the selected period
            </td>
        `;
        tbody.appendChild(row);
        document.getElementById('paginationControls').classList.add('hidden');
        return;
    }
    
    // Show pagination if there are items (always show for testing)
    if (totalItems > 0) {
        document.getElementById('paginationControls').classList.remove('hidden');
    } else {
        document.getElementById('paginationControls').classList.add('hidden');
    }
    
    // Display first page
    displayPage(1, periodType);
    
    // Initialize pagination info even with no data
    updatePaginationControls();
}

function displayPage(page, periodType) {
    const tbody = document.getElementById('tableBody');
    tbody.innerHTML = '';
    
    const startIndex = (page - 1) * itemsPerPage;
    const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
    const pageData = allData.slice(startIndex, endIndex);
    
    pageData.forEach((item, index) => {
        const row = document.createElement('tr');
        
        let periodLabel = '';
        switch(periodType) {
            case 'year':
                periodLabel = item.year;
                break;
            case 'month':
                periodLabel = item.month_name;
                break;
            case 'week':
                periodLabel = `Week ${item.week} (${item.start_date} to ${item.end_date})`;
                break;
            case 'day':
                periodLabel = `${item.date} (${item.day_name})`;
                break;
        }
        
        const growth = item.growth_rate !== undefined 
            ? `<span class="${item.growth_rate >= 0 ? 'text-green-600' : 'text-red-600'}">${item.growth_rate}%</span>`
            : '-';
        
        row.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${periodLabel}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.total_orders}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp ${parseFloat(item.total_sales).toLocaleString('id-ID')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp ${parseFloat(item.average_order_value || 0).toLocaleString('id-ID')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">${growth}</td>
        `;
        
        tbody.appendChild(row);
    });
    
    updatePaginationControls();
}

function changePage(newPage) {
    const totalPages = Math.ceil(totalItems / itemsPerPage);
    
    if (newPage < 1 || newPage > totalPages) {
        return;
    }
    
    currentPage = newPage;
    const periodType = document.getElementById('periodType').value;
    const displayType = (periodType === 'month' && document.getElementById('selectedMonth').value) ? 'day' : periodType;
    displayPage(currentPage, displayType);
}

function updatePaginationControls() {
    const totalPages = Math.ceil(totalItems / itemsPerPage) || 1;
    const startItem = totalItems > 0 ? (currentPage - 1) * itemsPerPage + 1 : 0;
    const endItem = Math.min(currentPage * itemsPerPage, totalItems);
    
    // Update info text
    document.getElementById('currentPageInfo').textContent = totalItems > 0 ? `${startItem}-${endItem}` : '0-0';
    document.getElementById('totalRecords').textContent = totalItems;
    
    // Update buttons
    const prevBtn = document.getElementById('prevPageBtn');
    const nextBtn = document.getElementById('nextPageBtn');
    
    prevBtn.disabled = currentPage <= 1;
    nextBtn.disabled = currentPage >= totalPages;
    
    // Update page numbers
    const pageNumbers = document.getElementById('pageNumbers');
    pageNumbers.innerHTML = '';
    
    // Show page numbers (max 5 pages visible)
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
    
    // Adjust start page if we're near the end
    if (endPage - startPage < maxVisiblePages - 1) {
        startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }
    
    for (let i = startPage; i <= endPage; i++) {
        const pageBtn = document.createElement('button');
        pageBtn.textContent = i;
        pageBtn.className = `px-3 py-2 text-sm font-medium rounded-lg ${
            i === currentPage 
                ? 'bg-blue-600 text-white' 
                : 'text-gray-500 bg-white border border-gray-300 hover:bg-gray-50 hover:text-gray-700'
        }`;
        pageBtn.addEventListener('click', () => changePage(i));
        pageNumbers.appendChild(pageBtn);
    }
}

function updateSummary(summary) {
    // Update total revenue highlight
    const totalRevenueAmount = document.getElementById('totalRevenueAmount');
    const totalRevenueHighlight = document.getElementById('totalRevenueHighlight');
    const revenuePeriod = document.getElementById('revenuePeriod');
    const revenueGrowth = document.getElementById('revenueGrowth');
    
    totalRevenueAmount.textContent = 'Rp ' + parseFloat(summary.total_sales).toLocaleString('id-ID');
    
    // Set period description
    const periodType = document.getElementById('periodType').value;
    let periodDescription = '';
    switch(periodType) {
        case 'year':
            const selectedYear = document.getElementById('selectedYear').value;
            periodDescription = `Tahun ${selectedYear}`;
            break;
        case 'month':
            const monthValue = document.getElementById('selectedMonth').value;
            if (monthValue) {
                const [year, month] = monthValue.split('-');
                const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                periodDescription = `${monthNames[parseInt(month) - 1]} ${year}`;
            }
            break;
        case 'week':
            const weekValue = document.getElementById('selectedWeek').value;
            periodDescription = `Minggu ${weekValue}`;
            break;
        case 'day':
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            periodDescription = `${startDate} sampai ${endDate}`;
            break;
    }
    revenuePeriod.textContent = periodDescription;
    
    // Calculate and display growth (if available)
    if (summary.growth_rate !== undefined) {
        const growthValue = parseFloat(summary.growth_rate);
        const growthText = growthValue >= 0 ? `+${growthValue}%` : `${growthValue}%`;
        const growthColor = growthValue >= 0 ? 'text-green-200' : 'text-red-200';
        revenueGrowth.textContent = growthText;
        revenueGrowth.className = `text-2xl font-bold mb-2 ${growthColor}`;
    } else {
        revenueGrowth.textContent = '-';
        revenueGrowth.className = 'text-2xl font-bold mb-2';
    }
    
    totalRevenueHighlight.classList.remove('hidden');
    
    // Update summary cards
    document.getElementById('totalOrders').textContent = summary.total_orders;
    document.getElementById('avgOrderValue').textContent = 'Rp ' + parseFloat(summary.average_order_value).toLocaleString('id-ID');
    document.getElementById('manualSales').textContent = summary.manual_percentage + '%';
    
    // Calculate and display online sales percentage
    const onlinePercentage = 100 - summary.manual_percentage;
    document.getElementById('onlineSales').textContent = onlinePercentage + '%';
    
    document.getElementById('summaryCards').classList.remove('hidden');
}
</script>
@endpush
@endsection
