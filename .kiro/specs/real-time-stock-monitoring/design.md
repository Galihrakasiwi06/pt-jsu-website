# Design Document - Real-Time Stock Monitoring System

## Overview

The Real-Time Stock Monitoring System provides automatic updates to stock status displays when administrators modify product inventory. The system categorizes products into three states (habis, kritis, ready) and updates dashboard widgets in real-time using WebSocket connections and event-driven architecture.

## Architecture

The system follows an event-driven architecture with the following components:

```mermaid
graph TD
    A[Admin Stock Update] --> B[Stock Service]
    B --> C[Stock Event Dispatcher]
    C --> D[Real-Time Broadcaster]
    C --> E[Stock Calculator Service]
    E --> F[Database Update]
    D --> G[WebSocket Clients]
    G --> H[Dashboard Widget Update]
```

### Core Components

1. **Stock Event System**: Captures and dispatches stock change events
2. **Real-Time Broadcasting**: WebSocket-based communication for live updates
3. **Stock Calculator Service**: Handles categorization logic and threshold management
4. **Dashboard Widget**: Frontend component displaying monitoring data

## Components and Interfaces

### StockMonitoringService

```php
interface StockMonitoringServiceInterface
{
    public function calculateStockStatus(): StockStatusSummary;
    public function getProductsByStatus(string $status): Collection;
    public function updateStockThreshold(int $productId, int $threshold): bool;
    public function broadcastStockUpdate(StockUpdateEvent $event): void;
}
```

### StockUpdateEvent

```php
class StockUpdateEvent
{
    public int $productId;
    public int $oldStock;
    public int $newStock;
    public string $updatedBy;
    public Carbon $timestamp;
}
```

### StockStatusSummary

```php
class StockStatusSummary
{
    public int $habis;      // Products with 0 stock
    public int $kritis;     // Products with stock between 1 and threshold
    public int $ready;      // Products with stock above threshold
    public int $total;      // Total active products
}
```

## Data Models

### Product Model Extensions

```php
// Add to existing Product model
class Product extends Model
{
    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) return 'habis';
        if ($this->stock <= $this->stock_threshold) return 'kritis';
        return 'ready';
    }

    public function getStockThresholdAttribute(): int
    {
        return $this->threshold ?? config('stock.default_threshold', 10);
    }
}
```

### Stock Monitoring Cache

```php
// Redis cache structure for real-time data
{
    "stock_monitoring": {
        "habis": 5,
        "kritis": 12,
        "ready": 83,
        "total": 100,
        "last_updated": "2025-12-12T10:30:00Z"
    }
}
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Stock categorization correctness

_For any_ product with stock level and threshold, the categorization should be: "habis" if stock is 0, "kritis" if stock is between 1 and threshold, "ready" if stock is above threshold
**Validates: Requirements 2.1, 2.2, 2.3**

### Property 2: Threshold configuration respect

_For any_ product with a configured threshold, the categorization should use that specific threshold value rather than the default
**Validates: Requirements 2.4**

### Property 3: Stock update triggers recalculation

_For any_ stock update operation, the system should recalculate all affected product categories and update the monitoring summary
**Validates: Requirements 1.1**

### Property 4: Category totals consistency

_For any_ stock monitoring calculation, the sum of habis + kritis + ready should equal the total number of active products
**Validates: Requirements 3.1**

### Property 5: Product addition/removal consistency

_For any_ product addition or removal operation, the total count in the monitoring summary should reflect the change accurately
**Validates: Requirements 3.2**

### Property 6: Dashboard display accuracy

_For any_ monitoring summary calculation, the displayed counts should exactly match the calculated values for each category
**Validates: Requirements 3.4**

### Property 7: Dashboard load correctness

_For any_ dashboard load operation, the displayed counts should reflect the current actual state of all products
**Validates: Requirements 1.3**

## Error Handling

### Stock Update Failures

-   Failed stock updates should not affect monitoring display until successful completion
-   Rollback mechanisms ensure data consistency
-   Error notifications to admin users for failed operations

### WebSocket Connection Issues

-   Graceful degradation to polling when WebSocket fails
-   Automatic reconnection attempts with exponential backoff
-   Fallback to manual refresh option for users

### Calculation Errors

-   Input validation for stock values and thresholds
-   Safe defaults when configuration is missing
-   Logging of calculation errors for debugging

## Testing Strategy

### Unit Testing Approach

The system will use PHPUnit for unit testing with focus on:

-   Stock categorization logic with various input combinations
-   Threshold handling and default value application
-   Summary calculation accuracy
-   Event dispatching and handling

### Property-Based Testing Approach

The system will use Pest with property-based testing capabilities for:

-   Testing categorization logic across all possible stock levels and thresholds
-   Verifying consistency of totals across random product sets
-   Ensuring correct behavior with random stock updates
-   Validating threshold configuration handling

**Property-based testing requirements:**

-   Each property-based test will run a minimum of 100 iterations
-   Tests will use Pest's property testing features with custom generators
-   Each test will be tagged with comments referencing the design document properties
-   Tag format: `**Feature: real-time-stock-monitoring, Property {number}: {property_text}**`

### Integration Testing

-   WebSocket broadcasting functionality
-   Database transaction handling
-   Real-time update performance
-   Concurrent access scenarios

### Test Data Generation

-   Random product generators with various stock levels
-   Threshold configuration generators
-   Stock update event generators
-   Multi-user scenario generators
