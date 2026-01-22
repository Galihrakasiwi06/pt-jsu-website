@extends('layouts.staff')

@section('title', 'Dashboard Staff')
@section('page-title', 'Dashboard Staff')

@section('content')
<!-- Notifications Section -->
@if($notificationCount > 0)
<div class="mb-6 notification-section">
    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-lg">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM9 7h6m0 0V1m0 6l5-5M9 7L4 2v5h5z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800 notification-count-text">
                        🔔 Anda memiliki <span class="notification-count">{{ $notificationCount }}</span> notifikasi baru
                    </h3>
                </div>
            </div>
            <button class="mark-all-read-btn text-sm text-blue-600 hover:text-blue-800 font-medium">
                <span class="btn-text">Tandai Semua Dibaca</span>
                <div class="loading-indicator hidden">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-600 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Memproses...
                </div>
            </button>
        </div>
        
        <div class="mt-3 space-y-2">
            @foreach($notifications->take(3) as $notification)
            <div class="notification-item bg-white p-3 rounded border-l-2 border-blue-200">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $notification->time_ago }}</p>
                    </div>
                    <button class="mark-read-btn text-xs text-blue-600 hover:text-blue-800" data-notification-id="{{ $notification->id }}">
                        <span class="btn-text">Tandai Dibaca</span>
                        <div class="loading-indicator hidden">
                            <svg class="animate-spin h-3 w-3 text-blue-600 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Stock Overview -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Status Stok Keseluruhan</p>
                <div class="flex items-center space-x-4 mt-1">
                    <div class="text-center">
                        <p class="text-2xl font-bold text-green-600">{{ $stockSummary->ready }}</p>
                        <p class="text-xs text-gray-500">Ready</p>
                    </div>
                    @if($stockSummary->kritis > 0)
                    <div class="text-center">
                        <p class="text-lg font-bold text-yellow-600">{{ $stockSummary->kritis }}</p>
                        <p class="text-xs text-gray-500">Kritis</p>
                    </div>
                    @endif
                    @if($stockSummary->habis > 0)
                    <div class="text-center">
                        <p class="text-lg font-bold text-red-600">{{ $stockSummary->habis }}</p>
                        <p class="text-xs text-gray-500">Habis</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- My Reports -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Laporan Saya</p>
                <p class="text-2xl font-bold text-gray-900 my-reports-count">{{ $totalMyReports }}</p>
                <p class="text-xs text-gray-500">Total laporan</p>
            </div>
        </div>
    </div>

    <!-- Critical Products -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-red-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Produk Perlu Perhatian</p>
                <p class="text-2xl font-bold text-red-600">{{ $criticalProducts->count() }}</p>
                <p class="text-xs text-gray-500">Stok menipis/habis</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Critical Products List -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center">
                <h2 class="text-lg font-bold text-gray-900">Produk Perlu Perhatian</h2>
                <span class="ml-2 px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">🤖 Real-time</span>
            </div>
            @if($criticalProducts->count() > 0)
                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                    {{ $criticalProducts->count() }} Produk
                </span>
            @endif
        </div>
        <div class="p-6">
            @if($criticalProducts->count() > 0)
            <div class="space-y-4">
                @foreach($criticalProducts as $item)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div class="flex-1">
                        <div class="flex items-center mb-1">
                            @if($item['status'] == 'habis')
                                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                            @else
                                <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                            @endif
                            <p class="font-medium text-gray-900 text-sm">{{ $item['product']->name }}</p>
                            <span class="ml-2 px-1.5 py-0.5 text-xs bg-red-100 text-red-800 rounded-full">
                                {{ $item['status'] == 'habis' ? 'URGENT' : 'PERHATIAN' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-600">{{ $item['product']->code }}</p>
                        <p class="text-xs text-gray-500">Threshold: {{ $item['threshold'] }}kg</p>
                        <p class="text-xs text-blue-600">🤖 Terdeteksi otomatis oleh sistem</p>
                    </div>
                    <div class="text-right ml-3">
                        <p class="text-sm font-bold {{ $item['status'] == 'habis' ? 'text-red-600' : 'text-yellow-600' }}">
                            {{ $item['current_stock'] }} kg
                        </p>
                        <p class="text-xs {{ $item['status'] == 'habis' ? 'text-red-600' : 'text-yellow-600' }} font-medium">
                            {{ $item['status'] == 'habis' ? '🚨 HABIS' : '⚠️ MENIPIS' }}
                        </p>
                        <button onclick="quickReport({{ $item['product']->id }}, '{{ $item['status'] == 'habis' ? 'out_of_stock' : 'low_stock' }}')" 
                               class="inline-block mt-1 px-2 py-1 text-xs {{ $item['status'] == 'habis' ? 'bg-red-600 hover:bg-red-700' : 'bg-yellow-600 hover:bg-yellow-700' }} text-white rounded transition-colors">
                            {{ $item['status'] == 'habis' ? 'Laporkan Urgent' : 'Laporkan' }}
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex items-center justify-center">
                    <p class="text-xs text-gray-500">
                        <span class="inline-block w-2 h-2 bg-blue-500 rounded-full mr-1"></span>
                        Sistem otomatis memantau stok real-time
                    </p>
                </div>
            </div>
            @else
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-500 text-sm mt-2">✅ Semua produk stok aman</p>
                <p class="text-xs text-gray-400 mt-1">🤖 Sistem otomatis memantau stok real-time</p>
            </div>
            @endif
        </div>
    </div>

    <!-- My Recent Reports -->
    <div class="bg-white rounded-lg shadow my-recent-reports-section">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">Laporan Terbaru Saya</h2>
            <a href="{{ route('staff.stock-reports.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                Lihat Semua →
            </a>
        </div>
        <div class="p-6 my-recent-reports-content">
            @if($myReports->count() > 0)
            <div class="space-y-4">
                @foreach($myReports as $report)
                <div class="flex items-start justify-between py-3 border-b last:border-0">
                    <div class="flex-1">
                        <div class="flex items-center mb-1">
                            @if($report->report_type == 'out_of_stock')
                                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                            @elseif($report->report_type == 'low_stock')
                                <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                            @else
                                <div class="w-2 h-2 bg-orange-500 rounded-full mr-2"></div>
                            @endif
                            <p class="font-medium text-gray-900 text-sm">{{ $report->product->name }}</p>
                        </div>
                        <p class="text-xs text-gray-600">{{ $report->product->code }}</p>
                        <p class="text-xs text-gray-500">{{ $report->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="text-right ml-3">
                        <span class="inline-block px-2 py-1 text-xs rounded-full
                            @if($report->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($report->status == 'acknowledged') bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800
                            @endif">
                            {{ ucfirst($report->status) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-gray-500 text-sm mt-2">Belum ada laporan</p>
                <a href="{{ route('staff.stock-reports.create') }}" 
                   class="inline-block mt-2 px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition-colors">
                    Buat Laporan Pertama
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Quick report function
function quickReport(productId, reportType) {
    if (confirm('Apakah Anda yakin ingin melaporkan produk ini ke admin?')) {
        fetch('{{ route("staff.stock-reports.quick-report") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: productId,
                report_type: reportType
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Laporan berhasil dikirim ke admin!');
                
                // DISABLED: Endpoint doesn't exist, prevent 404 error
                // setTimeout(() => {
                //     fetch('/staff/dashboard/my-reports')
                //         .then(response => response.json())
                //         .then(updateData => {
                //             if (updateData.success) {
                //                 updateMyReportsSection(updateData.data);
                //             }
                //         })
                //         .catch(error => {
                //             console.error('Error updating reports after quick report:', error);
                //             // Fallback to page reload if update fails
                //             location.reload();
                //         });
                // }, 500); // Small delay to ensure backend processing is complete
            } else {
                alert(data.message || 'Gagal mengirim laporan.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengirim laporan.');
        });
    }
}



// Auto refresh every 30 seconds to get new notifications and stock updates - DISABLED
// setInterval(function() {
//     // Check for new notifications and stock changes - DISABLED for now to prevent 404 errors
//     // fetch('/staff/notifications')
//     //     .then(response => response.json())
//     //     .then(data => {
//     //         // Reload if notification count changed (either increased or decreased)
//     //         if (data.count !== {{ $notificationCount }}) {
//     //             location.reload();
//     //         }
//     //     })
//     //     .catch(error => {
//     //         console.error('Error checking notifications:', error);
//     //     });
// }, 30000);

// Add real-time report updates polling every 30 seconds
let reportUpdateFailures = 0;
const maxFailures = 3;

// DISABLED: Endpoint doesn't exist, prevent 404 error
// setInterval(function() {
//     // Check for report updates
//     fetch('/staff/dashboard/my-reports')
//         .then(response => {
//             if (!response.ok) {
//                 throw new Error(`HTTP ${response.status}: ${response.statusText}`);
//             }
//             return response.json();
//         })
//         .then(data => {
//             if (data.success) {
//                 updateMyReportsSection(data.data);
//                 reportUpdateFailures = 0; // Reset failure count on success
//             } else {
//                 throw new Error('API returned success: false');
//             }
//         })
//         .catch(error => {
//             console.error('Error checking report updates:', error);
//             reportUpdateFailures++;
//             
//             // If too many failures, show user-friendly message and offer page refresh
//             if (reportUpdateFailures >= maxFailures) {
//                 showReportUpdateError();
//                 reportUpdateFailures = 0; // Reset counter
//             }
//         });
// }, 30000); // Check every 30 seconds for report updates

// Initialize NotificationManager for staff dashboard
let notificationManager;

// Initialize notification manager when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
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
                console.log('Staff: Mark as read button clicked');
                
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
                console.log('Staff: Mark all as read button clicked');
                if (notificationManager) {
                    notificationManager.markAllAsRead();
                }
                return;
            }
        });
        
        console.log('Staff notification event listeners initialized');
        
    } catch (error) {
        console.error('Error initializing NotificationManager for staff:', error);
        
        // Fallback: Simple AJAX implementation without NotificationManager
        document.addEventListener('click', function(e) {
            const markReadBtn = e.target.closest('.mark-read-btn');
            if (markReadBtn) {
                e.preventDefault();
                console.log('Staff Fallback: Mark as read button clicked');
                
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
                    
                    console.log('Making request to:', `/staff/notifications/${notificationId}/read`);
                    console.log('CSRF token:', csrfToken.getAttribute('content'));
                    
                    // Simple AJAX call for staff
                    fetch(`{{ url('/staff/notifications') }}/${notificationId}/read`, {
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
                console.log('Staff Fallback: Mark all as read button clicked');
                
                fetch('{{ route('staff.notifications.read-all') }}', {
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

// Function to update My Reports section without full page reload
function updateMyReportsSection(data) {
    // Update report count in stats card using specific class
    const reportCountElement = document.querySelector('.my-reports-count');
    if (reportCountElement && data.total_reports !== undefined) {
        const currentCount = parseInt(reportCountElement.textContent) || 0;
        const newCount = data.total_reports;
        
        if (currentCount !== newCount) {
            // Add smooth animation for changes
            reportCountElement.style.transition = 'color 0.3s ease, transform 0.2s ease';
            reportCountElement.style.color = '#10B981'; // Green color for updates
            reportCountElement.style.transform = 'scale(1.1)';
            reportCountElement.textContent = newCount;
            
            // Reset styles after animation
            setTimeout(() => {
                reportCountElement.style.color = '';
                reportCountElement.style.transform = '';
            }, 1000);
            
            console.log('Staff report count updated:', currentCount, '->', newCount);
        }
    }
    
    // Update recent reports list using specific class
    const recentReportsContainer = document.querySelector('.my-recent-reports-content');
    if (recentReportsContainer && data.recent_reports !== undefined) {
        updateRecentReportsList(recentReportsContainer, data.recent_reports);
    }
}

// Function to update recent reports list
function updateRecentReportsList(container, reports) {
    if (reports && reports.length > 0) {
        // Build new content HTML
        let newContent = '<div class="space-y-4">';
        reports.forEach(report => {
            const statusColor = getStatusColor(report.status);
            const dotColor = getReportTypeDotColor(report.report_type);
            
            newContent += `
                <div class="flex items-start justify-between py-3 border-b last:border-0">
                    <div class="flex-1">
                        <div class="flex items-center mb-1">
                            <div class="w-2 h-2 ${dotColor} rounded-full mr-2"></div>
                            <p class="font-medium text-gray-900 text-sm">${report.product.name}</p>
                        </div>
                        <p class="text-xs text-gray-600">${report.product.code}</p>
                        <p class="text-xs text-gray-500">${report.time_ago}</p>
                    </div>
                    <div class="text-right ml-3">
                        <span class="inline-block px-2 py-1 text-xs rounded-full ${statusColor}">
                            ${report.status_label}
                        </span>
                    </div>
                </div>
            `;
        });
        newContent += '</div>';
        
        container.innerHTML = newContent;
    } else {
        // Show empty state
        container.innerHTML = `
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-gray-500 text-sm mt-2">Belum ada laporan</p>
                <a href="/staff/stock-reports/create" 
                   class="inline-block mt-2 px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition-colors">
                    Buat Laporan Pertama
                </a>
            </div>
        `;
    }
}

// Helper function to get status color classes
function getStatusColor(status) {
    switch(status) {
        case 'pending':
            return 'bg-yellow-100 text-yellow-800';
        case 'acknowledged':
            return 'bg-blue-100 text-blue-800';
        case 'resolved':
            return 'bg-green-100 text-green-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

// Helper function to get report type dot color
function getReportTypeDotColor(reportType) {
    switch(reportType) {
        case 'out_of_stock':
            return 'bg-red-500';
        case 'low_stock':
            return 'bg-yellow-500';
        case 'expired_stock':
            return 'bg-orange-500';
        default:
            return 'bg-gray-500';
    }
}

// Function to show error message for report update failures
function showReportUpdateError() {
    // Check if error message already exists
    if (document.querySelector('.report-update-error')) {
        return;
    }
    
    // Create error notification
    const errorDiv = document.createElement('div');
    errorDiv.className = 'report-update-error fixed top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded shadow-lg z-50';
    errorDiv.innerHTML = `
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-sm">Gagal memperbarui data laporan</span>
            </div>
            <div class="flex items-center space-x-2">
                <button onclick="location.reload()" class="text-sm bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition-colors">
                    Refresh
                </button>
                <button onclick="this.parentElement.parentElement.parentElement.remove()" class="text-red-700 hover:text-red-900">
                    ×
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(errorDiv);
    
    // Auto-remove after 10 seconds
    setTimeout(() => {
        if (errorDiv.parentNode) {
            errorDiv.remove();
        }
    }, 10000);
}
</script>
@endpush