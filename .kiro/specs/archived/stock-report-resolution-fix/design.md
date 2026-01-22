# Design Document

## Overview

Sistem perbaikan stock report resolution dirancang untuk mengatasi masalah error 404 saat admin menyelesaikan laporan stok dan memastikan status laporan otomatis terupdate ketika stok diperbarui. Sistem ini akan memperbaiki workflow laporan stok agar berjalan lancar dengan auto-resolution, real-time updates, dan bulk processing capabilities.

## Architecture

Sistem menggunakan arsitektur MVC Laravel dengan komponen-komponen berikut:

1. **Controller Layer**: `StockReportController` untuk menangani resolve operations
2. **Service Layer**: `NotificationService` dan `StockService` untuk business logic
3. **Model Layer**: `StockReport`, `Product`, `Notification` untuk data management
4. **Event System**: Real-time updates menggunakan Laravel Events
5. **Cache Management**: Redis/File cache untuk performance optimization

## Components and Interfaces

### StockReportController

-   `resolve(Request $request, StockReport $stockReport)`: Menyelesaikan laporan stok
-   `bulkUpdate(Request $request)`: Bulk resolve multiple laporan
-   `checkAndRemoveNotifications(Product $product)`: Helper untuk cleanup notifikasi

### StockService

-   `autoResolveStockReports(int $productId)`: Auto-resolve laporan ketika stok diperbarui
-   `checkReportResolutionCriteria(StockReport $report, int $currentStock)`: Cek kriteria resolution
-   `resolveReport(StockReport $report, User $admin, string $notes)`: Core resolve logic

### NotificationService

-   `checkAndRemoveNotificationsBasedOnStock(Product $product)`: Cleanup notifikasi berdasarkan stok
-   `removeResolvedReportNotifications(StockReport $report)`: Hapus notifikasi untuk laporan yang resolved

### StockReportResolutionEvent

-   Event yang di-trigger ketika laporan diselesaikan
-   Payload: report_id, admin_id, resolution_type (manual/auto), notes

## Data Models

### StockReport Model Updates

```php
// Additional fields for resolution tracking
'resolved_at' => 'datetime',
'resolution_type' => 'string', // 'manual' or 'auto'
'auto_resolution_reason' => 'text'
```

### Resolution Log Model (New)

```php
'id' => 'bigint',
'stock_report_id' => 'bigint',
'admin_id' => 'bigint',
'resolution_type' => 'enum(manual,auto)',
'old_status' => 'string',
'new_status' => 'string',
'notes' => 'text',
'stock_before' => 'integer',
'stock_after' => 'integer',
'created_at' => 'timestamp'
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

Property 1: Route accessibility
_For any_ valid stock report ID and authenticated admin, accessing the resolve endpoint should return HTTP 200, not 404
**Validates: Requirements 1.1**

Property 2: Status update consistency
_For any_ stock report that is resolved, the status field should change to "resolved" and remain consistent across all database queries
**Validates: Requirements 1.2**

Property 3: Admin tracking completeness
_For any_ resolved stock report, the acknowledged_by field should contain the admin ID and acknowledged_at should contain a valid timestamp
**Validates: Requirements 1.3**

Property 4: Notification cleanup on resolution
_For any_ stock report that is resolved when stock is sufficient, all related stock notifications should be removed from the system
**Validates: Requirements 1.4**

Property 5: Admin notes persistence
_For any_ resolve operation with admin notes, the notes should be stored in the admin_notes field and retrievable in subsequent queries
**Validates: Requirements 1.5**

Property 6: Auto-resolution for out of stock
_For any_ product with "out_of_stock" reports, when stock is added (quantity > 0), all related out_of_stock reports should be automatically resolved
**Validates: Requirements 2.1**

Property 7: Auto-resolution for low stock
_For any_ product with "low_stock" reports, when stock exceeds the threshold, all related low_stock reports should be automatically resolved
**Validates: Requirements 2.2**

Property 8: Auto-resolution notes generation
_For any_ automatically resolved report, the admin_notes field should contain an auto-generated explanation of the resolution
**Validates: Requirements 2.3**

Property 9: Notification cleanup on auto-resolution
_For any_ automatically resolved report, all related notifications should be removed from the notification system
**Validates: Requirements 2.4**

Property 10: Batch auto-resolution
_For any_ product with multiple pending reports of the same type, when resolution criteria are met, all applicable reports should be resolved simultaneously
**Validates: Requirements 2.5**

Property 11: Real-time status visibility
_For any_ resolved report, the status should be immediately visible as "Selesai" in the staff dashboard without requiring page refresh
**Validates: Requirements 3.1**

Property 12: Auto-resolution note visibility
_For any_ automatically resolved report, the auto-generated notes should be visible to the staff member who created the report
**Validates: Requirements 3.2**

Property 13: Notification update propagation
_For any_ status change from pending/acknowledged to resolved, the notification count in staff dashboard should decrease accordingly
**Validates: Requirements 3.3**

Property 14: Admin note accessibility
_For any_ report with admin notes, the staff member should be able to view the complete admin notes through the dashboard
**Validates: Requirements 3.4**

Property 15: Stock-based notification removal
_For any_ product where stock becomes sufficient (above threshold), all "stok habis" and "stok menipis" notifications should be automatically removed
**Validates: Requirements 3.5**

Property 16: Pending report examination
_For any_ stock update operation, the system should examine all pending reports for that specific product
**Validates: Requirements 4.1**

Property 17: Sufficient stock auto-resolution
_For any_ pending report where current stock meets resolution criteria, the report should be automatically resolved
**Validates: Requirements 4.2**

Property 18: Cache invalidation on resolution
_For any_ report resolution (manual or auto), relevant dashboard caches should be cleared to ensure fresh data display
**Validates: Requirements 4.3**

Property 19: Irrelevant notification cleanup
_For any_ notification that becomes irrelevant due to stock changes, the notification should be automatically removed from all user dashboards
**Validates: Requirements 4.4**

Property 20: Error logging completeness
_For any_ error occurring during resolution processes, a detailed log entry should be created with sufficient information for debugging
**Validates: Requirements 4.5**

Property 21: Bulk resolve processing completeness
_For any_ bulk resolve operation, all selected reports should be processed and their status updated to resolved
**Validates: Requirements 5.2**

Property 22: Bulk resolve feedback accuracy
_For any_ completed bulk resolve operation, the success feedback should accurately reflect the number of reports that were successfully resolved
**Validates: Requirements 5.3**

Property 23: Bulk resolve error reporting
_For any_ bulk resolve operation with failures, the error report should specify exactly which reports failed and why
**Validates: Requirements 5.4**

Property 24: Bulk resolve audit trail
_For any_ bulk resolve operation, an audit log entry should be created recording the admin, timestamp, and affected report IDs
**Validates: Requirements 5.5**

## Error Handling

### Route Resolution Errors

-   Implement proper route model binding untuk StockReport
-   Add middleware untuk memastikan admin authorization
-   Provide fallback error pages dengan pesan yang jelas

### Auto-Resolution Errors

-   Wrap auto-resolution dalam try-catch blocks
-   Log semua errors dengan context yang lengkap
-   Implement retry mechanism untuk transient failures
-   Provide manual override jika auto-resolution gagal

### Notification Cleanup Errors

-   Handle race conditions dalam notification removal
-   Implement idempotent cleanup operations
-   Log cleanup failures untuk monitoring
-   Provide manual cleanup tools untuk admin

### Bulk Operation Errors

-   Implement transaction rollback untuk bulk failures
-   Provide partial success handling
-   Log individual failure reasons
-   Implement progress tracking untuk large bulk operations

## Testing Strategy

### Unit Testing

-   Test individual controller methods dengan mock dependencies
-   Test service layer methods dengan isolated database transactions
-   Test model relationships dan accessors
-   Test notification cleanup logic dengan various stock scenarios

### Property-Based Testing

-   Use Laravel's testing framework dengan Faker untuk data generation
-   Generate random stock reports dengan various states dan types
-   Test auto-resolution logic dengan random stock levels
-   Test bulk operations dengan random report selections
-   Verify notification cleanup dengan random notification states
-   Test cache invalidation dengan random cache states

**Property-Based Testing Requirements:**

-   Use PHPUnit dengan custom property test generators
-   Configure minimum 100 iterations per property test
-   Tag each test dengan format: "**Feature: stock-report-resolution-fix, Property {number}: {property_text}**"
-   Each correctness property must be implemented by a single property-based test
-   Generate realistic test data yang mencerminkan production scenarios

### Integration Testing

-   Test complete workflow dari report creation hingga resolution
-   Test real-time updates menggunakan browser automation
-   Test notification system integration dengan actual database
-   Test cache behavior dengan Redis/File cache backends

### Performance Testing

-   Test bulk resolution dengan large datasets (1000+ reports)
-   Test auto-resolution performance dengan concurrent stock updates
-   Test notification cleanup performance dengan large notification counts
-   Monitor memory usage selama bulk operations
