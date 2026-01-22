# Design Document

## Overview

This design addresses the dashboard synchronization issues by implementing real-time statistics updates, optimized caching strategies, and automatic cache invalidation when orders are created or modified. The solution ensures that dashboard statistics accurately reflect the current state of the system.

## Architecture

### Current Issues Identified

1. **Stale Cache Data**: Dashboard statistics use long-duration cache (30 minutes) causing outdated displays
2. **Missing Cache Invalidation**: Order creation/updates don't clear dashboard statistics cache
3. **No Real-time Sync**: Dashboard doesn't automatically refresh when data changes
4. **Inconsistent Counting**: Different sections may show different numbers due to cache inconsistencies

### Proposed Solution Architecture

```
Order Creation/Update → Immediate Cache Invalidation → Real-time Dashboard Update → Accurate Statistics
```

## Components and Interfaces

### 1. Enhanced DashboardController

-   Reduce cache duration for critical statistics (from 30 minutes to 1 minute)
-   Implement cache validation and consistency checks
-   Add real-time statistics API endpoints
-   Implement fallback mechanisms for cache failures

### 2. Order Event Listeners

-   Create event listeners for order creation, updates, and deletions
-   Implement immediate cache clearing for affected statistics
-   Add batch cache invalidation for bulk operations
-   Ensure proper error handling for cache operations

### 3. Real-time Statistics API

-   Create dedicated endpoints for fetching current statistics
-   Implement optimized database queries for real-time data
-   Add caching with very short duration (60 seconds maximum)
-   Provide detailed statistics breakdown

### 4. Frontend Auto-refresh System

-   JavaScript-based periodic statistics refresh (every 2 minutes)
-   Immediate updates for critical changes
-   Graceful handling of network failures
-   Reduced refresh rate when tab is inactive

## Data Models

### Order Statistics Structure

```php
[
    'total_orders' => int,           // All orders count
    'pending_orders' => int,         // Orders with pending status
    'completed_orders' => int,       // Orders with completed status
    'paid_orders' => int,           // Orders with paid payment status
    'revenue_today' => float,        // Today's revenue
    'last_updated' => timestamp      // Cache timestamp
]
```

### Cache Strategy

-   **Critical Statistics**: Maximum 60 seconds cache
-   **Order Counts**: Real-time calculation with 1-minute cache
-   **Revenue Data**: 5-minute cache (less critical for real-time)
-   **Historical Data**: Longer cache acceptable (30 minutes)

## Error Handling

### Cache Failure Scenarios

1. **Cache Server Down**: Fallback to direct database queries
2. **Cache Corruption**: Automatic cache regeneration
3. **Inconsistent Data**: Cache validation and correction
4. **High Load**: Graceful degradation with reduced cache times

### Network Issues

1. **API Timeouts**: Retry mechanism with exponential backoff
2. **Connection Loss**: Display last known values with warning
3. **Partial Updates**: Transaction-based cache operations
4. **Concurrent Access**: Lock-based cache invalidation

## Testing Strategy

### Unit Tests

-   Cache invalidation timing tests
-   Statistics calculation accuracy tests
-   API endpoint response validation
-   Error handling scenario tests

### Integration Tests

-   End-to-end order creation to dashboard update
-   Multi-user concurrent order processing
-   Cache consistency across operations
-   Real-time update mechanism validation

### Performance Tests

-   Dashboard load time with real-time data
-   Cache invalidation performance impact
-   Concurrent user load testing
-   Memory usage optimization

## Implementation Plan

### Phase 1: Cache Optimization

1. Reduce cache duration for order statistics to 60 seconds
2. Implement immediate cache clearing on order operations
3. Add cache validation and consistency checks
4. Create fallback mechanisms for cache failures

### Phase 2: Real-time API

1. Create dedicated statistics API endpoints
2. Implement optimized database queries
3. Add proper error handling and validation
4. Test API performance and accuracy

### Phase 3: Frontend Updates

1. Implement JavaScript auto-refresh for statistics
2. Add smooth UI transitions for updates
3. Handle network failures gracefully
4. Optimize refresh frequency based on tab visibility

### Phase 4: Event-driven Updates

1. Create order event listeners
2. Implement immediate cache invalidation
3. Add batch processing for bulk operations
4. Monitor and log cache operations

## Security Considerations

### Data Integrity

-   Ensure cache invalidation doesn't compromise data consistency
-   Implement transaction-based operations for critical updates
-   Add validation for real-time update requests
-   Secure API endpoints with proper authentication

### Access Control

-   Maintain proper authorization for statistics API
-   Rate limiting for auto-refresh requests
-   Secure cache operations against unauthorized access
-   Audit logging for cache invalidation operations

## Monitoring and Metrics

### Key Performance Indicators

-   Time from order creation to dashboard update (target: < 60 seconds)
-   Cache hit/miss ratios for statistics
-   API response times for real-time data
-   Dashboard accuracy compared to database state

### Alerting

-   High cache miss rates indicating system issues
-   Delayed statistics updates (> 2 minutes)
-   Failed cache invalidation operations
-   Excessive API response times (> 1 second)
