# Requirements Document

## Introduction

Sistem saat ini memerlukan pembaruan otomatis status order ketika customer melakukan pembayaran dan pembayaran berhasil. Status di dashboard admin harus otomatis berubah menjadi "paid" untuk payment status dan "completed" untuk order status, serta melakukan deduction stock yang sesuai.

## Glossary

-   **Payment_Gateway**: Sistem pembayaran eksternal (Midtrans) yang memproses transaksi pembayaran
-   **Webhook_Handler**: Komponen sistem yang menerima notifikasi dari payment gateway
-   **Order_Status**: Status pesanan (pending, processing, completed, cancelled)
-   **Payment_Status**: Status pembayaran (pending, paid, failed)
-   **Stock_Service**: Layanan yang mengelola stok produk dan reservasi
-   **Admin_Dashboard**: Interface admin untuk melihat dan mengelola pesanan

## Requirements

### Requirement 1

**User Story:** As a customer, I want my order status to automatically update when my payment is successful, so that I don't have to wait for manual confirmation.

#### Acceptance Criteria

1. WHEN a payment gateway sends a successful payment notification THEN the system SHALL update the payment status to "paid"
2. WHEN a payment status is updated to "paid" THEN the system SHALL update the order status to "completed"
3. WHEN an order status is updated to "completed" THEN the system SHALL set the paid_at timestamp to the current time
4. WHEN a payment is confirmed as successful THEN the system SHALL deduct the reserved stock using FEFO method
5. WHEN stock deduction occurs THEN the system SHALL log the stock movement for audit purposes

### Requirement 2

**User Story:** As an admin, I want to see real-time updates of order statuses in my dashboard, so that I can track successful payments immediately.

#### Acceptance Criteria

1. WHEN an order payment status changes to "paid" THEN the admin dashboard SHALL display the updated status immediately
2. WHEN an order status changes to "completed" THEN the admin dashboard SHALL show the completion timestamp
3. WHEN viewing order details THEN the system SHALL display the payment confirmation timestamp
4. WHEN filtering orders by status THEN the system SHALL include recently updated orders in the appropriate status category
5. WHEN an order status updates THEN the system SHALL maintain data consistency across all related records

### Requirement 3

**User Story:** As a system administrator, I want robust webhook handling for payment notifications, so that no successful payments are missed or incorrectly processed.

#### Acceptance Criteria

1. WHEN receiving a webhook notification THEN the system SHALL validate the notification signature for security
2. WHEN processing a webhook notification THEN the system SHALL handle duplicate notifications gracefully
3. WHEN a webhook processing fails THEN the system SHALL log the error with sufficient detail for debugging
4. WHEN webhook processing succeeds THEN the system SHALL return appropriate HTTP status codes to the payment gateway
5. WHEN webhook data is invalid THEN the system SHALL reject the notification and log the validation errors

### Requirement 4

**User Story:** As a business owner, I want failed or cancelled payments to be handled properly, so that stock is not incorrectly reserved and orders are properly managed.

#### Acceptance Criteria

1. WHEN a payment fails THEN the system SHALL update payment status to "failed" and order status to "cancelled"
2. WHEN a payment is cancelled THEN the system SHALL release any reserved stock back to available inventory
3. WHEN a payment expires THEN the system SHALL update payment status to "expired" and order status to "cancelled"
4. WHEN stock is released due to payment failure THEN the system SHALL log the stock movement for audit purposes
5. WHEN an order is cancelled due to payment issues THEN the system SHALL maintain the order record for reporting purposes
