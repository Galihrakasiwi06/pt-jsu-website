# Design Document

## Overview

Merancang ulang flow pembayaran untuk mengintegrasikan Midtrans payment gateway dengan benar. Sistem akan menampilkan payment gateway Midtrans setelah checkout, memproses pembayaran, dan kemudian mengarahkan ke invoice berdasarkan status pembayaran.

## Architecture

### Current Flow (Bermasalah)

```
Checkout → Create Order → Redirect to Invoice (langsung)
```

### New Flow (Diperbaiki)

```
Checkout → Create Order → Midtrans Payment Gateway → Payment Success/Failure → Invoice/Retry
```

## Components and Interfaces

### 1. CheckoutController Modifications

-   Modify `process()` method untuk redirect ke payment gateway
-   Add `payment()` method untuk menampilkan payment gateway
-   Modify `confirmation()` method untuk handle payment status

### 2. Payment Gateway View

-   Create `checkout/payment.blade.php` untuk menampilkan Midtrans Snap
-   Handle payment success/failure callbacks
-   Show loading states dan error handling

### 3. MidtransService Enhancements

-   Improve error handling dan timeout management
-   Add payment status validation
-   Enhance webhook processing

### 4. Payment Status Management

-   Real-time status updates via webhook
-   Dashboard cache clearing
-   Stock management based on payment status

## Data Models

### Order Model Updates

```php
// Add payment gateway fields
'snap_token' => 'string|nullable',
'payment_url' => 'string|nullable',
'payment_expired_at' => 'timestamp|nullable',
'payment_confirmed_at' => 'timestamp|nullable',
```

### Payment Status Flow

```
pending → processing → paid/failed/cancelled
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Payment Method Routing

_For any_ order with QRIS or Transfer payment method, the system should redirect to Midtrans payment gateway, while Cash orders should skip the gateway
**Validates: Requirements 1.1, 1.4**

### Property 2: Payment Status Consistency

_For any_ completed payment, the order status should be "completed" and payment status should be "paid"
**Validates: Requirements 2.1**

### Property 3: Payment Callback Handling

_For any_ successful payment callback from Midtrans, the system should redirect to invoice page with success status, and for failed payments should redirect to failure page
**Validates: Requirements 1.2, 1.3**

### Property 4: Dashboard Real-time Updates

_For any_ payment status change, the admin dashboard should immediately reflect the update and clear cache
**Validates: Requirements 2.2, 3.1, 3.3**

### Property 5: Webhook Processing Reliability

_For any_ valid webhook from Midtrans, the system should update payment status and prevent duplicate processing
**Validates: Requirements 2.3, 2.5**

### Property 6: Transaction List Consistency

_For any_ order with completed status, it should appear in the admin transactions list
**Validates: Requirements 3.2**

### Property 7: Concurrent Update Handling

_For any_ concurrent payment updates from webhook and manual confirmation, the system should handle them correctly without conflicts
**Validates: Requirements 2.4, 3.5**

### Property 8: Stock Management Consistency

_For any_ failed or cancelled payment, the reserved stock should be released back to inventory
**Validates: Requirements 4.2**

### Property 9: Error Handling Robustness

_For any_ Midtrans service unavailability, the system should show appropriate error messages and provide fallback options
**Validates: Requirements 4.1, 4.5**

### Property 10: Payment Retry Capability

_For any_ cancelled payment, the system should allow customer to retry payment
**Validates: Requirements 4.3**

### Property 11: Audit Logging Completeness

## Error Handling

### Payment Gateway Errors

-   Midtrans service unavailable
-   Invalid snap token
-   Network timeouts
-   Invalid payment parameters

### Payment Processing Errors

-   Duplicate payments
-   Expired payment sessions
-   Invalid webhook signatures
-   Database transaction failures

### User Experience Errors

-   Clear error messages
-   Retry options
-   Fallback payment methods
-   Support contact information

## Testing Strategy

### Unit Tests

-   Test payment gateway integration
-   Test webhook processing
-   Test error handling scenarios
-   Test stock management

### Property-Based Tests

-   Test payment flow consistency
-   Test concurrent payment handling
-   Test error recovery mechanisms
-   Test dashboard update reliability

### Integration Tests

-   Test complete payment flow
-   Test Midtrans webhook integration
-   Test dashboard real-time updates
-   Test multi-user scenarios
