# Requirements Document

## Introduction

This specification addresses the synchronization issues in the admin dashboard statistics, specifically the "Total Pesanan" (Total Orders) counter that does not update automatically when new orders are created or when order statuses change. Currently, the dashboard shows outdated statistics that don't reflect the real-time state of orders in the system.

## Glossary

-   **Admin Dashboard**: The administrative interface displaying key system statistics and metrics
-   **Total Pesanan**: The "Total Orders" counter showing the total number of orders in the system
-   **Order Statistics**: Real-time counters and metrics related to orders (total, pending, completed, etc.)
-   **Cache Synchronization**: The process of ensuring cached statistics match the actual database state
-   **Real-time Updates**: Immediate reflection of data changes in the dashboard without manual refresh

## Requirements

### Requirement 1

**User Story:** As an admin, I want the dashboard statistics to update automatically when new orders are created, so that I always see accurate order counts.

#### Acceptance Criteria

1. WHEN a new order is created THEN the "Total Pesanan" counter SHALL increment immediately
2. WHEN an order status changes THEN related statistics SHALL update within 30 seconds
3. WHEN the admin dashboard loads THEN all statistics SHALL reflect the current database state
4. WHEN multiple orders are created simultaneously THEN all counters SHALL update accurately
5. WHEN orders are deleted or cancelled THEN the total count SHALL decrease accordingly

### Requirement 2

**User Story:** As an admin, I want order status statistics to be synchronized across all dashboard sections, so that I can trust the displayed metrics.

#### Acceptance Criteria

1. WHEN order payment status changes THEN both "Total Pesanan" and status-specific counters SHALL update
2. WHEN order fulfillment status changes THEN all related dashboard sections SHALL reflect the change
3. WHEN viewing recent orders and statistics simultaneously THEN the numbers SHALL be consistent
4. WHEN the system processes bulk order updates THEN all statistics SHALL remain synchronized
5. WHEN cache expires or is cleared THEN statistics SHALL regenerate accurately from the database

### Requirement 3

**User Story:** As a system administrator, I want dashboard statistics to use minimal caching for critical metrics, so that accuracy is prioritized over performance for key indicators.

#### Acceptance Criteria

1. WHEN calculating total order counts THEN the system SHALL use cache duration of maximum 60 seconds
2. WHEN order-related operations occur THEN the system SHALL clear relevant statistic caches immediately
3. WHEN dashboard statistics are requested THEN the system SHALL validate cache consistency with database
4. WHEN high-priority metrics are displayed THEN the system SHALL prefer real-time data over cached data
5. WHEN cache invalidation fails THEN the system SHALL fall back to direct database queries

### Requirement 4

**User Story:** As an admin, I want the dashboard to automatically refresh statistics periodically, so that I don't need to manually refresh the page to see current data.

#### Acceptance Criteria

1. WHEN the dashboard is open THEN statistics SHALL refresh automatically every 2 minutes
2. WHEN critical changes occur THEN the dashboard SHALL update immediately without waiting for the refresh cycle
3. WHEN network connectivity is poor THEN the system SHALL handle refresh failures gracefully
4. WHEN the dashboard tab is not active THEN refresh frequency SHALL be reduced to conserve resources
5. WHEN automatic refresh fails THEN the system SHALL provide manual refresh options
