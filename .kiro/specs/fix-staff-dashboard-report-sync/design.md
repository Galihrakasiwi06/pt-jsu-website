# Design Document

## Overview

This design addresses synchronization issues in the staff dashboard where the "Laporan Saya" (My Reports) section fails to update immediately when new reports are created. The solution involves implementing proper cache invalidation, real-time data fetching, and API endpoints for dynamic updates.

## Architecture

The fix involves three main components:

1. **Backend Cache Management**: Proper cache invalidation when reports are created
2. **API Endpoints**: Real-time data fetching endpoints for dashboard updates
3. **Frontend Updates**: JavaScript-based polling and UI updates

## Components and Interfaces

### Backend Components

#### StaffDashboardController

-   Enhanced with cache management for report data
-   New API endpoint for real-time report statistics
-   Optimized queries for better performance

#### StockReportController (Staff)

-   Enhanced cache invalidation on report creation
-   Improved quick report functionality with immediate cache clearing

### Frontend Components

#### Dashboard JavaScript

-   Real-time polling for report updates
-   Dynamic UI updates without page refresh
-   Error handling for network failures

### API Endpoints

#### GET /staff/dashboard/my-reports

-   Returns current report count and recent reports for authenticated staff
-   No caching to ensure real-time data
-   JSON response format for AJAX consumption

## Data Models

### Report Statistics Response

```json
{
    "success": true,
    "data": {
        "total_reports": 5,
        "recent_reports": [
            {
                "id": 1,
                "product": {
                    "id": 1,
                    "name": "Product Name",
                    "code": "PROD001"
                },
                "report_type": "out_of_stock",
                "status": "pending",
                "created_at": "2024-01-01T10:00:00Z",
                "time_ago": "2 minutes ago"
            }
        ]
    }
}
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Report Count Accuracy

_For any_ staff member, when they create a new report, their dashboard report count should increase by exactly one
**Validates: Requirements 1.1**

### Property 2: Cache Invalidation Effectiveness

_For any_ staff member, when they create a report and immediately view the dashboard, the displayed count should match the database count without cache delays
**Validates: Requirements 1.2**

### Property 3: User Isolation

_For any_ two different staff members, when each creates reports, each should see only their own accurate report count and not be affected by the other's reports
**Validates: Requirements 1.3**

### Property 4: Fresh Data Retrieval

_For any_ staff member, when the dashboard loads, the report count should always match the current database count for that user
**Validates: Requirements 1.4**

### Property 5: Quick Report Integration

_For any_ staff member, when they use the quick report function, the dashboard count should reflect the new report immediately
**Validates: Requirements 1.5**

### Property 6: Recent Reports Visibility

_For any_ staff member, when they create a new report, it should appear in their recent reports list immediately
**Validates: Requirements 2.1**

### Property 7: Recent Reports Freshness

_For any_ staff member, when they view their dashboard, the recent reports list should show the most current reports without cache delays
**Validates: Requirements 2.2**

### Property 8: Chronological Ordering

_For any_ staff member, when they create multiple reports, the reports should appear in the recent reports list ordered by creation time (newest first)
**Validates: Requirements 2.3**

### Property 9: List Size Limit

_For any_ staff member, when they have more than 5 reports, the recent reports list should show only the 5 most recent reports
**Validates: Requirements 2.4**

### Property 10: Cache Clearing Forces Fresh Data

_For any_ cached data, when the cache is cleared, subsequent requests should return fresh data from the database
**Validates: Requirements 3.3**

## Error Handling

### Cache Failures

-   Graceful degradation when cache operations fail
-   Direct database queries as fallback
-   Logging of cache-related errors

### Network Failures

-   Retry mechanisms for failed API calls
-   User-friendly error messages
-   Fallback to page refresh if AJAX fails

### Database Errors

-   Proper error responses with meaningful messages
-   Transaction rollback for failed operations
-   Comprehensive error logging

## Testing Strategy

### Unit Testing

-   Test cache invalidation logic
-   Test API endpoint responses
-   Test data retrieval accuracy
-   Test user isolation in queries

### Property-Based Testing

-   Use Laravel's testing framework for property tests
-   Generate random report data for comprehensive testing
-   Test with multiple concurrent users
-   Verify cache behavior under various conditions

### Integration Testing

-   Test complete report creation flow
-   Test dashboard update cycle
-   Test API endpoint integration
-   Test error handling scenarios

The testing approach will use both unit tests for specific functionality and property-based tests to verify the correctness properties across various input scenarios.
