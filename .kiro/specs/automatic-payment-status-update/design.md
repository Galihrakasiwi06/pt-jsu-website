# Design Document

## Overview

The automatic payment status update system ensures that when customers complete payments through external payment gateways (primarily Midtrans), the order status in the admin dashboard is automatically updated without manual intervention. This system handles the complete payment lifecycle from notification receipt to stock deduction and audit logging.

## Architecture

The system follows a webhook-driven architecture where external payment gateways send HTTP notifications to our application when payment status changes occur. The architecture consists of:

1. **Webhook Receiver**: Handles incoming payment notifications
2. **Payment Processor**: Validates and processes payment status changes
3. **Order Manager**: Updates order and payment statuses
4. **Stock Manager**: Handles stock deduction and reservation management
5. **Audit Logger**: Records all payment and stock movements

```mermaid
sequenceDiagram
    participant PG as Payment Gateway
    participant WH as Webhook Handler
    participant PP as Payment Processor
    participant OM as Order Manager
    participant SM as Stock Manager
    participant AL as Audit Logger
    participant DB as Database

    PG->>WH: Payment Notification
    WH->>PP: Validate & Process
    PP->>OM: Update Order Status
    OM->>SM: Deduct Stock (FEFO)
    SM->>AL: Log Stock Movement
    AL->>DB: Store Audit Record
    OM->>DB: Update Order Record
    WH->>PG: HTTP 200 Response
```

## Components and Interfaces

### WebhookController

-   **Purpose**: Receives and validates incoming webhook notifications
-   **Key Methods**:
    -   `notification(Request $request)`: Main webhook endpoint
    -   `validateSignature($notification)`: Security validation
    -   `handleDuplicateNotification($orderId)`: Idempotency handling

### PaymentStatusService

-   **Purpose**: Processes payment status changes and coordinates updates
-   **Key Methods**:
    -   `processPaymentNotification($notification)`: Main processing logic
    -   `updateOrderStatus($order, $paymentStatus, $orderStatus)`: Status updates
    -   `handleSuccessfulPayment($order)`: Success flow coordination
    -   `handleFailedPayment($order)`: Failure flow coordination

### Enhanced StockService

-   **Purpose**: Manages stock deduction and reservation with audit logging
-   **Key Methods**:
    -   `deductStockWithAudit($productId, $quantity, $orderId)`: Stock deduction with logging
    -   `releaseReservedStockWithAudit($productId, $quantity, $orderId)`: Stock release with logging
    -   `logStockMovement($productId, $quantity, $type, $orderId)`: Audit logging

### AuditLogService

-   **Purpose**: Centralized audit logging for payment and stock operations
-   **Key Methods**:
    -   `logPaymentStatusChange($order, $oldStatus, $newStatus)`: Payment audit
    -   `logStockMovement($productId, $quantity, $type, $orderId)`: Stock audit
    -   `logWebhookProcessing($notification, $result)`: Webhook audit

## Data Models

### Enhanced Order Model

```php
// Additional fields for audit and tracking
protected $fillable = [
    // ... existing fields
    'webhook_processed_at',
    'payment_confirmed_at',
    'last_webhook_signature',
];

// New methods
public function markAsWebhookProcessed()
public function isWebhookAlreadyProcessed($signature)
```

### PaymentAuditLog Model

```php
protected $fillable = [
    'order_id',
    'old_payment_status',
    'new_payment_status',
    'old_order_status',
    'new_order_status',
    'webhook_signature',
    'processed_at',
    'processing_duration_ms',
];
```

### StockMovementLog Model

```php
protected $fillable = [
    'product_id',
    'order_id',
    'movement_type', // 'deduction', 'release', 'reservation'
    'quantity',
    'batch_id',
    'reason',
    'processed_at',
];
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property Reflection

After reviewing all identified properties, several can be consolidated:

-   Properties 1.1 and 1.2 can be combined into a comprehensive payment-to-completion flow property
-   Properties 4.1 and 4.3 both handle failure scenarios and can be unified
-   Properties 1.5 and 4.4 both deal with audit logging and can be combined into a comprehensive audit property
-   Properties 3.1, 3.4, and 3.5 all deal with webhook validation and can be consolidated

### Core Properties

**Property 1: Payment success triggers complete order flow**
_For any_ successful payment notification, the system should update payment status to "paid", order status to "completed", set paid_at timestamp, and deduct stock using FEFO method
**Validates: Requirements 1.1, 1.2, 1.3, 1.4**

**Property 2: Stock movements are always audited**
_For any_ stock deduction or release operation, the system should create corresponding audit log entries with complete movement details
**Validates: Requirements 1.5, 4.4**

**Property 3: Order filtering includes status updates**
_For any_ order status filter query, recently updated orders should appear in the appropriate status category based on their current status
**Validates: Requirements 2.4**

**Property 4: Data consistency across related records**
_For any_ order status update, all related records (order items, stock batches, audit logs) should maintain referential integrity and consistent state
**Validates: Requirements 2.5**

**Property 5: Webhook validation and processing**
_For any_ webhook notification, the system should validate signatures, handle duplicates gracefully, return appropriate HTTP codes, and log processing results
**Validates: Requirements 3.1, 3.2, 3.3, 3.4, 3.5**

**Property 6: Payment failure handling**
_For any_ failed or expired payment notification, the system should update statuses to failed/cancelled, release reserved stock, and maintain order records
**Validates: Requirements 4.1, 4.2, 4.3, 4.5**

## Error Handling

### Webhook Processing Errors

-   **Invalid Signature**: Return 401, log security violation
-   **Malformed Data**: Return 400, log validation errors
-   **Order Not Found**: Return 404, log missing order
-   **Database Errors**: Return 500, log technical details, implement retry logic

### Stock Management Errors

-   **Insufficient Stock**: Log error, maintain order in pending state
-   **Batch Processing Errors**: Log batch details, attempt alternative batches
-   **Concurrent Stock Access**: Implement database-level locking

### Payment Gateway Communication

-   **Network Timeouts**: Implement exponential backoff retry
-   **Invalid Responses**: Log full response, alert administrators
-   **Rate Limiting**: Implement queue-based processing

## Testing Strategy

### Dual Testing Approach

The system will use both unit testing and property-based testing to ensure comprehensive coverage:

**Unit Testing**:

-   Specific webhook notification scenarios (success, failure, malformed data)
-   Edge cases like duplicate notifications and concurrent processing
-   Integration points between services
-   Error handling paths and recovery mechanisms

**Property-Based Testing**:

-   Uses PHPUnit with Eris library for property-based testing in PHP
-   Each property-based test configured to run minimum 100 iterations
-   Tests universal properties across all valid inputs
-   Each test tagged with format: **Feature: automatic-payment-status-update, Property {number}: {property_text}**

**Property-Based Test Requirements**:

-   Each correctness property implemented by a SINGLE property-based test
-   Tests generate random valid webhook notifications, orders, and stock scenarios
-   Verify properties hold across all generated test cases
-   Focus on invariants that must always be true regardless of specific input values

**Test Coverage Areas**:

-   Webhook signature validation across various payload formats
-   Payment status transitions for all supported payment methods
-   Stock deduction using FEFO across different batch configurations
-   Audit logging completeness for all operation types
-   Idempotency handling for duplicate webhook notifications
-   Error recovery and rollback scenarios
