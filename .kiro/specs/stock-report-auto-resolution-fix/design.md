# Design Document

## Overview

Sistem stock report auto-resolution akan memperbaiki masalah dimana admin tidak dapat menyelesaikan laporan stok karena error 404, dan mengimplementasikan mekanisme otomatis untuk mengubah status laporan menjadi resolved ketika stok diperbarui. Sistem juga akan menangani cleanup notifikasi yang sudah tidak relevan.

## Architecture

Sistem akan menggunakan arsitektur event-driven dimana stock updates akan memicu auto-resolution checks. Komponen utama meliputi:

1. **StockReportController** - Menangani manual resolution dengan URL routing yang benar
2. **StockController** - Memicu auto-resolution ketika stok diupdate
3. **NotificationService** - Menangani cleanup notifikasi
4. **StockReportAutoResolver** - Service baru untuk menangani logic auto-resolution
5. **Frontend JavaScript** - Menggunakan Laravel route helpers untuk URL yang benar

## Components and Interfaces

### StockReportController

-   `resolve()` - Menyelesaikan laporan secara manual
-   `bulkUpdate()` - Menyelesaikan multiple laporan sekaligus
-   Menggunakan proper Laravel routing

### StockReportAutoResolver Service

```php
interface StockReportAutoResolverInterface
{
    public function checkAndResolveReports(int $productId, int $newStock): array;
    public function shouldResolveReport(StockReport $report, int $currentStock): bool;
    public function resolveReport(StockReport $report, string $reason, int $adminId): void;
}
```

### NotificationService (Enhanced)

-   `cleanupResolvedReportNotifications()` - Menghapus notifikasi untuk laporan yang resolved
-   `syncNotificationStatusAfterResolution()` - Sinkronisasi status notifikasi

### Frontend JavaScript

-   Menggunakan `{{ route() }}` helpers untuk URL generation
-   Proper error handling dengan pesan bahasa Indonesia
-   CSRF token handling

## Data Models

### StockReport (Enhanced)

```php
// Existing fields plus:
- resolved_at: timestamp (nullable)
- auto_resolved: boolean (default false)
- resolution_reason: string (nullable)
```

### Notification (Existing)

-   Akan diupdate untuk menangani cleanup berdasarkan resolved reports

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Manual Resolution Success

_For any_ valid stock report and admin user, when admin resolves the report manually, the report status should change to "resolved" and return success response
**Validates: Requirements 1.3, 1.4**

### Property 2: Bulk Resolution Consistency

_For any_ set of selected stock reports, when admin performs bulk resolution, all selected reports should have their status changed to "resolved"
**Validates: Requirements 1.2**

### Property 3: Auto-Resolution for Out of Stock

_For any_ product with "out_of_stock" reports, when stock is added (new stock > 0), all related out_of_stock reports should be automatically resolved
**Validates: Requirements 2.1**

### Property 4: Auto-Resolution for Low Stock

_For any_ product with "low_stock" reports, when stock is updated above threshold, all related low_stock reports should be automatically resolved
**Validates: Requirements 2.2**

### Property 5: Auto-Resolution Audit Trail

_For any_ automatically resolved report, the system should record the admin who performed the stock update and add appropriate resolution notes
**Validates: Requirements 2.4, 2.5**

### Property 6: Status Synchronization

_For any_ resolved stock report, the status should be consistently "resolved" across all dashboards (admin and staff)
**Validates: Requirements 3.1, 3.2**

### Property 7: Notification Cleanup on Resolution

_For any_ resolved stock report, if the product stock is adequate, all related notifications should be removed from user dashboards
**Validates: Requirements 3.3, 4.1, 4.2**

### Property 8: Stock Update Notification Cleanup

_For any_ stock update that brings stock above threshold, all stock alert notifications for that product should be removed
**Validates: Requirements 4.3**

### Property 9: Resolution Audit Logging

_For any_ notification cleanup operation, the system should create audit log entries
**Validates: Requirements 4.4**

### Property 10: Dashboard Notification Count Update

_For any_ notification cleanup, the notification counts on admin and staff dashboards should be updated to reflect the changes
**Validates: Requirements 4.5**

## Error Handling

### URL Routing Errors

-   Menggunakan Laravel route helpers untuk mencegah hardcoded URLs
-   Proper base path handling untuk deployment di subdirectory
-   Fallback error messages dalam bahasa Indonesia

### Auto-Resolution Errors

-   Graceful handling ketika product tidak ditemukan
-   Rollback mechanism jika auto-resolution gagal
-   Logging semua error untuk debugging

### Notification Cleanup Errors

-   Continue processing meskipun ada error pada individual notifications
-   Batch processing untuk performa yang lebih baik
-   Retry mechanism untuk transient errors

## Testing Strategy

### Unit Testing

-   Test individual methods untuk resolution logic
-   Mock dependencies untuk isolated testing
-   Test error conditions dan edge cases

### Property-Based Testing

-   Generate random stock reports dan stock levels
-   Test auto-resolution logic dengan berbagai kombinasi
-   Verify notification cleanup dengan random data sets
-   Test URL generation dengan berbagai route parameters

**Property-based testing requirements:**

-   Menggunakan library Pest dengan plugin property testing
-   Minimum 100 iterations per property test
-   Each property test harus memiliki comment yang reference design property
-   Format: `// Feature: stock-report-auto-resolution-fix, Property X: [property description]`

### Integration Testing

-   Test end-to-end flow dari stock update sampai notification cleanup
-   Test dashboard synchronization
-   Test bulk operations dengan multiple reports

## Performance Considerations

### Batch Processing

-   Auto-resolution akan diproses dalam batch untuk multiple reports
-   Notification cleanup menggunakan bulk delete operations
-   Cache invalidation yang efisien

### Database Optimization

-   Index pada stock_reports.product_id dan status
-   Efficient queries untuk checking pending reports
-   Minimize N+1 query problems

### Real-time Updates

-   Event broadcasting untuk real-time dashboard updates
-   Efficient cache management
-   Debounced notification cleanup untuk multiple rapid updates
