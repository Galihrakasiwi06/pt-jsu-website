# Design Document

## Overview

This design addresses the delay and reliability issues in the staff report system by implementing real-time updates, optimized caching strategies, and immediate notification mechanisms. The solution focuses on eliminating cache-related delays while maintaining system performance.

## Architecture

### Current Issues Identified

1. **Cache Delays**: The `getAutomaticPendingStockReports()` method uses 5-minute cache (`dashboard_staff_pending_reports`, 300 seconds)
2. **Inconsistent Cache Clearing**: Not all report creation/update operations clear the relevant caches
3. **Missing Real-time Updates**: No automatic refresh mechanism when new reports are created
4. **Notification Delays**: Staff report notifications may not appear immediately for admins

### Proposed Solution Architecture

```
Staff Report Creation → Immediate Cache Invalidation → Real-time Dashboard Update → Admin Notification
```

## Components and Interfaces

### 1. Enhanced DashboardController

-   Remove or significantly reduce cache duration for pending reports
-   Implement real-time data fetching for critical sections
-   Add cache invalidation triggers

### 2. Optimized StockReportController

-   Ensure all report operations clear relevant caches immediately
-   Add real-time notification triggers
-   Implement batch cache clearing for bulk operations

### 3. Real-time Update System

-   JavaScript-based polling for pending reports section
-   WebSocket integration (future enhancement)
-   Automatic UI updates without full page reload

### 4. Enhanced NotificationService

-   Immediate notification creation for urgent reports
-   Real-time notification delivery to admin dashboard
-   Notification batching for multiple simultaneous reports

## Data Models

### StockReport Model Enhancements

```php
// Add real-time update triggers
protected static function booted()
{
    static::created(function ($report) {
        // Clear caches immediately
        Cache::forget('dashboard_staff_pending_reports');
        Cache::forget('dashboard_pending_reports_count');

        // Trigger real-time update
        broadcast(new StockReportCreated($report));

        // Send immediate notification to admin
        NotificationService::sendUrgentStockAlert($report);
    });
}
```

### Cache Strategy

-   **Pending Reports**: Maximum 30 seconds cache or no cache for critical data
-   **Report Counts**: Real-time calculation with 1-minute cache maximum
-   **Historical Data**: Longer cache acceptable (5-10 minutes)

## Error Handling

### Cache Failure Scenarios

1. **Cache Server Down**: Fallback to direct database queries
2. **Cache Corruption**: Automatic cache regeneration
3. **High Load**: Graceful degradation with reduced cache times

### Network Issues

1. **Connection Timeouts**: Retry mechanism with exponential backoff
2. **Partial Updates**: Transaction-based cache clearing
3. **Concurrent Access**: Lock-based cache invalidation

## Testing Strategy

### Unit Tests

-   Cache invalidation timing tests
-   Real-time update mechanism tests
-   Notification delivery tests
-   Database query optimization tests

### Integration Tests

-   End-to-end report creation to dashboard display
-   Multi-user concurrent report submission
-   Cache invalidation across multiple operations
-   Notification system integration

### Performance Tests

-   Dashboard load time with real-time data
-   Cache invalidation performance impact
-   Concurrent user load testing
-   Memory usage optimization

## Implementation Plan

### Phase 1: Cache Optimization

1. Reduce cache duration for pending reports to 30 seconds maximum
2. Implement immediate cache clearing on all report operations
3. Add cache invalidation to bulk operations

### Phase 2: Real-time Updates

1. Implement JavaScript polling for pending reports section
2. Add automatic UI refresh without page reload
3. Implement smooth transitions for new reports

### Phase 3: Enhanced Notifications

1. Add immediate notification creation for urgent reports
2. Implement real-time notification delivery
3. Add notification batching for multiple reports

### Phase 4: Performance Optimization

1. Optimize database queries for real-time data
2. Implement selective cache invalidation
3. Add monitoring and alerting for system performance

## Security Considerations

### Data Integrity

-   Ensure cache invalidation doesn't compromise data consistency
-   Implement transaction-based operations for critical updates
-   Add validation for real-time update requests

### Access Control

-   Maintain proper authorization for real-time updates
-   Secure WebSocket connections (future enhancement)
-   Rate limiting for polling requests

## Monitoring and Metrics

### Key Performance Indicators

-   Time from report creation to dashboard display (target: < 5 seconds)
-   Cache hit/miss ratios for optimized sections
-   Notification delivery success rates
-   Dashboard load times with real-time data

### Alerting

-   High cache miss rates indicating system issues
-   Delayed report appearances (> 10 seconds)
-   Failed notification deliveries
-   Excessive database load from real-time queries
