# Design Document

## Overview

This design document outlines the solution for fixing the monthly sales report filter bug. The current implementation only sends the year parameter to the backend when a user selects a specific month, causing the system to return data for the entire year instead of the selected month. The fix involves modifying both the frontend JavaScript code to properly extract and send the month parameter, and potentially adjusting the backend to handle month-specific filtering.

## Architecture

The sales reporting system follows a standard MVC architecture with a service layer:

-   **Frontend (View Layer)**: Blade template with JavaScript for user interaction and AJAX requests
-   **Controller Layer**: `SalesReportController` handles HTTP requests and responses
-   **Service Layer**: `SalesReportService` contains business logic for data aggregation and formatting
-   **Model Layer**: `Order` model with query scopes for filtering paid orders

The fix will primarily affect the frontend JavaScript code that constructs API requests, with potential minor adjustments to the backend if needed.

## Components and Interfaces

### Frontend Components

**Month Selector Input**

-   HTML5 month input field (`<input type="month">`)
-   ID: `selectedMonth`
-   Format: `YYYY-MM` (e.g., "2025-11")

**Load Report Function**

-   JavaScript function that constructs API requests based on selected period type
-   Currently extracts year from month value but ignores the month component
-   Needs modification to extract and send both year and month

### Backend Components

**SalesReportController::getMonthlySales()**

-   Current parameters: `year` (integer)
-   Proposed parameters: `year` (integer), `month` (integer, optional)
-   Returns: JSON response with filtered data, chart data, and summary statistics

**SalesReportService::getMonthlySalesData()**

-   Current signature: `getMonthlySalesData(int $year): array`
-   Proposed signature: `getMonthlySalesData(int $year, ?int $month = null): array`
-   When month is provided, returns data for that specific month only
-   When month is null, returns data for all 12 months of the year

## Data Models

### Request Parameters

**Monthly Report Request**

```javascript
{
  year: 2025,      // Required: 4-digit year
  month: 11        // Optional: 1-12, when provided filters to specific month
}
```

### Response Data Structure

**Single Month Response**

```javascript
{
  success: true,
  data: [
    {
      day: 1,
      date: "2025-11-01",
      day_name: "Saturday",
      total_orders: 5,
      total_sales: 1250000,
      average_order_value: 250000
    },
    // ... one entry per day in the month
  ],
  chart: {
    labels: ["Nov 1", "Nov 2", ...],
    datasets: [...]
  },
  summary: {
    total_orders: 150,
    total_sales: 37500000,
    average_order_value: 250000,
    manual_percentage: 45.5
  }
}
```

**Full Year Response (existing behavior)**

```javascript
{
  success: true,
  data: [
    {
      month: 1,
      month_name: "January",
      year: 2025,
      total_orders: 100,
      total_sales: 25000000,
      average_order_value: 250000
    },
    // ... 12 entries, one per month
  ],
  chart: { ... },
  summary: { ... }
}
```

##

Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

After reviewing the acceptance criteria, many of them describe implementation details rather than universal properties that can be tested across multiple inputs. Since this is a bug fix for a specific UI interaction flow, most criteria are better validated through integration testing rather than property-based testing. However, we can identify a few key properties:

Property 1: Month parameter extraction correctness
_For any_ valid month input value in format "YYYY-MM", parsing should extract the correct year and month integers
**Validates: Requirements 1.1**

Property 2: Date range filtering correctness
_For any_ year and month parameters, all returned orders should have created_at timestamps within that month's date range
**Validates: Requirements 1.3, 2.1, 2.2**

Property 3: Summary calculation consistency
_For any_ set of orders from a specific month, the summary total sales should equal the sum of all order amounts in the dataset
**Validates: Requirements 2.1, 2.3**

Property 4: Chart data completeness
_For any_ selected month, the number of chart data points should equal the number of days in that month
**Validates: Requirements 3.1, 3.3**

Note: Most of the acceptance criteria in this bug fix are about specific UI behaviors and API integration rather than universal properties. The above properties focus on the core data correctness aspects that can be tested with property-based testing.

## Error Handling

### Frontend Error Handling

**Invalid Month Selection**

-   Validate that month input is not empty before making API request
-   Display user-friendly error message if validation fails
-   Prevent API call with invalid parameters

**API Request Failures**

-   Catch network errors and display appropriate message
-   Handle timeout scenarios gracefully
-   Show loading indicator during request and hide on completion or error

**Empty Data Response**

-   Display message when no sales data exists for selected month
-   Show chart with zero values rather than breaking
-   Maintain UI structure even with empty data

### Backend Error Handling

**Invalid Parameters**

-   Validate year is within acceptable range (2020 to current year + 1)
-   Validate month is between 1 and 12
-   Return 400 Bad Request with descriptive error message for invalid inputs

**Database Query Errors**

-   Catch and log database exceptions
-   Return 500 Internal Server Error with generic message to user
-   Ensure no sensitive information is leaked in error responses

**No Data Scenarios**

-   Return empty arrays with proper structure when no orders exist
-   Ensure summary calculations handle division by zero (e.g., average when no orders)
-   Return success response even when data is empty

## Testing Strategy

### Unit Testing

This bug fix involves primarily integration between frontend and backend components. Unit tests will focus on:

**Frontend Unit Tests**

-   Test month value parsing function extracts correct year and month
-   Test API URL construction includes correct parameters
-   Test summary calculation functions with mock data

**Backend Unit Tests**

-   Test `SalesReportService::getMonthlySalesData()` with specific month parameter
-   Test date range filtering logic returns only orders within specified month
-   Test summary statistics calculation with various data scenarios
-   Test edge cases: leap years, months with different day counts, empty data

### Property-Based Testing

Property-based tests will verify universal behaviors across many inputs:

**Property Test 1: Month parsing correctness**

-   Generate random valid month strings (YYYY-MM format)
-   Verify parsing always extracts correct year and month integers
-   Test with edge cases: January (01), December (12), various years

**Property Test 2: Date filtering correctness**

-   Generate random year/month combinations
-   Create test orders with various timestamps
-   Verify filtered results only include orders from specified month
-   Verify no orders from other months are included

**Property Test 3: Summary calculation consistency**

-   Generate random sets of orders for a month
-   Calculate expected totals independently
-   Verify service returns matching totals
-   Test with various order amounts and quantities

**Property Test 4: Chart data completeness**

-   Generate random year/month combinations
-   Verify chart has exactly the correct number of days for that month
-   Test with months of different lengths (28, 29, 30, 31 days)
-   Verify all dates in chart are within the month

### Integration Testing

**End-to-End Flow Test**

-   Simulate user selecting a specific month
-   Verify API request contains correct parameters
-   Verify response data is filtered correctly
-   Verify UI displays correct summary and chart

**Cross-Browser Testing**

-   Test month input behavior across different browsers
-   Verify date parsing works consistently
-   Test AJAX request handling

### Manual Testing Checklist

-   [ ] Select different months and verify report updates correctly
-   [ ] Verify summary cards show data for selected month only
-   [ ] Verify chart displays daily breakdown for selected month
-   [ ] Test with months that have no sales data
-   [ ] Test with current month vs historical months
-   [ ] Verify loading indicator appears and disappears correctly
-   [ ] Test error scenarios (network failure, invalid input)
