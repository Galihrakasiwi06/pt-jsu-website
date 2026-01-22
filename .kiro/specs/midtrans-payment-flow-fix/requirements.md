# Requirements Document

## Introduction

Memperbaiki flow pembayaran Midtrans agar customer dapat melakukan pembayaran melalui gateway Midtrans terlebih dahulu sebelum diarahkan ke invoice pembayaran berhasil. Saat ini sistem langsung mengarahkan ke halaman invoice tanpa menampilkan payment gateway, sehingga pembayaran tidak dapat diproses dengan benar.

## Glossary

-   **Payment Gateway**: Interface pembayaran Midtrans yang menampilkan opsi pembayaran (QRIS, Transfer Bank, dll)
-   **Snap Token**: Token yang digunakan untuk menampilkan payment gateway Midtrans
-   **Invoice Page**: Halaman konfirmasi pembayaran yang menampilkan detail pesanan
-   **Order Status**: Status pesanan (pending, completed, cancelled)
-   **Payment Status**: Status pembayaran (pending, paid, failed)

## Requirements

### Requirement 1

**User Story:** As a customer, I want to see the Midtrans payment gateway after placing an order, so that I can complete my payment before seeing the invoice.

#### Acceptance Criteria

1. WHEN a customer completes checkout with QRIS or Transfer payment method, THE system SHALL redirect to Midtrans payment gateway
2. WHEN payment is successfully completed in Midtrans, THE system SHALL redirect to invoice page with payment success status
3. WHEN payment fails or is cancelled in Midtrans, THE system SHALL redirect to payment failure page
4. WHEN customer uses Cash payment method, THE system SHALL skip Midtrans and go directly to invoice page
5. THE system SHALL display appropriate loading states during payment processing

### Requirement 2

**User Story:** As a customer, I want to see my payment status updated in real-time, so that I know when my payment has been processed successfully.

#### Acceptance Criteria

1. WHEN payment is completed successfully, THE system SHALL update order status to "completed" and payment status to "paid"
2. WHEN payment status changes, THE system SHALL automatically appear in admin dashboard with correct status
3. THE system SHALL send webhook notifications to update payment status automatically
4. THE system SHALL handle payment status updates from both webhook and manual confirmation
5. THE system SHALL prevent duplicate payment processing

### Requirement 3

**User Story:** As an admin, I want to see completed payments automatically appear in the dashboard, so that I can track sales in real-time.

#### Acceptance Criteria

1. WHEN a payment is completed, THE system SHALL immediately update dashboard statistics
2. WHEN order status changes to completed, THE system SHALL appear in admin transactions list
3. THE system SHALL clear dashboard cache to show real-time updates
4. THE system SHALL log all payment status changes for audit purposes
5. THE system SHALL handle concurrent payment updates correctly

### Requirement 4

**User Story:** As a developer, I want proper error handling for payment failures, so that customers have a good experience even when payments fail.

#### Acceptance Criteria

1. WHEN Midtrans service is unavailable, THE system SHALL show appropriate error message
2. WHEN payment fails, THE system SHALL release reserved stock
3. WHEN payment is cancelled, THE system SHALL allow customer to retry payment
4. THE system SHALL log all payment errors for debugging
5. THE system SHALL provide fallback options when payment gateway fails
