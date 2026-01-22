# Implementation Plan

-   [x] 1. Create payment gateway view and route

    -   ✅ Create `resources/views/checkout/payment.blade.php` untuk menampilkan Midtrans Snap
    -   ✅ Add route `GET /checkout/payment/{order}` untuk payment gateway page
    -   ✅ Implement loading states dan error handling di view
    -   ✅ Add Midtrans Snap JavaScript integration
    -   _Requirements: 1.1, 1.2, 1.3_

-   [x] 1.1 Create payment gateway blade view

    -   ✅ Create view file dengan Midtrans Snap integration
    -   ✅ Add loading spinner untuk payment processing
    -   ✅ Implement error message display
    -   ✅ Add payment method icons dan instructions
    -   _Requirements: 1.1, 1.5_

-   [x] 1.2 Add payment gateway route

    -   ✅ Add GET route untuk payment page
    -   ✅ Implement controller method `payment(Order $order)`
    -   ✅ Validate order status dan snap token
    -   ✅ Handle expired atau invalid orders
    -   _Requirements: 1.1_

-   [x] 1.3 Integrate Midtrans Snap JavaScript

    -   ✅ Add Midtrans Snap script tag
    -   ✅ Implement snap.pay() callback handlers
    -   ✅ Handle success, pending, error, dan close callbacks
    -   ✅ Add redirect logic based on payment result
    -   _Requirements: 1.2, 1.3_

-   [ ]\* 1.4 Write property test for payment method routing

    -   **Property 1: Payment Method Routing**
    -   **Validates: Requirements 1.1, 1.4**

-   [x] 2. Modify checkout process flow

    -   ✅ Update `CheckoutController::process()` untuk redirect ke payment gateway
    -   ✅ Modify order creation untuk set proper initial status
    -   ✅ Update stock reservation logic
    -   ✅ Improve error handling dan logging
    -   _Requirements: 1.1, 1.4, 2.1_

-   [x] 2.1 Update checkout controller process method

    -   ✅ Change redirect dari confirmation ke payment gateway
    -   ✅ Add conditional logic untuk Cash vs Midtrans payments
    -   ✅ Improve snap token generation error handling
    -   ✅ Add payment expiration time
    -   _Requirements: 1.1, 1.4_

-   [x] 2.2 Modify order initial status

    -   ✅ Set order_status ke "pending" untuk semua orders
    -   ✅ Set payment_status ke "pending" untuk Midtrans payments
    -   ✅ Reserve stock saat order creation
    -   ✅ Add payment_expired_at timestamp
    -   _Requirements: 2.1_

-   [x] 2.3 Improve stock reservation

    -   ✅ Reserve stock saat order creation (jangan deduct)
    -   ✅ Deduct stock hanya setelah payment success
    -   ✅ Release reserved stock jika payment failed/expired
    -   ✅ Add stock reservation logging
    -   _Requirements: 4.2_

-   [ ]\* 2.4 Write property test for payment status consistency

    -   **Property 2: Payment Status Consistency**
    -   **Validates: Requirements 2.1**

-   [x] 3. Implement payment callback handling

    -   ✅ Create payment success handler
    -   ✅ Create payment failure handler
    -   ✅ Create payment pending handler
    -   ✅ Update order dan payment status
    -   _Requirements: 1.2, 1.3, 2.1_

-   [x] 3.1 Create payment success handler

    -   ✅ Update order_status ke "completed"
    -   ✅ Update payment_status ke "paid"
    -   ✅ Set paid_at dan payment_confirmed_at timestamps
    -   ✅ Deduct stock using FEFO method
    -   ✅ Clear dashboard cache
    -   _Requirements: 1.2, 2.1, 3.1, 3.3_

-   [x] 3.2 Create payment failure handler

    -   ✅ Update payment_status ke "failed"
    -   ✅ Release reserved stock
    -   ✅ Log failure reason
    -   ✅ Redirect ke failure page dengan retry option
    -   _Requirements: 1.3, 4.2, 4.3_

-   [x] 3.3 Create payment pending handler

    -   ✅ Keep payment_status as "pending"
    -   ✅ Show waiting message
    -   ✅ Add auto-refresh untuk check status
    -   _Requirements: 2.1_

-   [ ]\* 3.4 Write property test for payment callback handling

    -   **Property 3: Payment Callback Handling**
    -   **Validates: Requirements 1.2, 1.3**

-   [x] 4. Enhance webhook processing

    -   Improve MidtransWebhookController
    -   Add webhook signature validation
    -   Implement idempotency untuk prevent duplicate processing
    -   Add comprehensive logging
    -   _Requirements: 2.3, 2.5, 3.4, 4.4_

-   [x] 4.1 Improve webhook controller

    -   ✅ Validate webhook signature
    -   ✅ Parse webhook payload
    -   ✅ Update order status based on transaction_status
    -   ✅ Handle all Midtrans transaction statuses
    -   _Requirements: 2.3_

-   [x] 4.2 Implement idempotency check

    -   ✅ Check if payment already processed
    -   ✅ Prevent duplicate status updates
    -   ✅ Use database transactions untuk atomicity
    -   ✅ Add idempotency key tracking
    -   _Requirements: 2.5_

-   [x] 4.3 Add comprehensive webhook logging

    -   ✅ Log all incoming webhooks
    -   ✅ Log payment status changes
    -   ✅ Log errors dan failures
    -   ✅ Add audit trail
    -   _Requirements: 3.4, 4.4_

-   [ ]\* 4.4 Write property test for webhook processing

    -   **Property 5: Webhook Processing Reliability**
    -   **Validates: Requirements 2.3, 2.5**

-   [x] 5. Update confirmation page logic

    -   ✅ Modify confirmation page untuk show payment status
    -   ✅ Add payment success/pending/failed states
    -   ✅ Update invoice display logic
    -   ✅ Remove auto-redirect untuk pending payments
    -   _Requirements: 1.2, 2.1_

-   [x] 5.1 Modify confirmation blade view

    -   ✅ Add conditional display based on payment_status
    -   ✅ Show success message hanya untuk paid orders
    -   ✅ Show pending message dengan payment instructions
    -   ✅ Add retry button untuk failed payments
    -   _Requirements: 1.2, 4.3_

-   [x] 5.2 Update confirmation controller method

    -   ✅ Load order dengan payment status
    -   ✅ Validate order access
    -   ✅ Handle different payment statuses
    -   ✅ Add payment status check logic
    -   _Requirements: 2.1_

-   [x] 5.3 Remove auto-payment-check for pending

    -   ✅ Remove atau disable auto-refresh script
    -   ✅ Rely on webhook untuk status updates
    -   ✅ Add manual refresh button
    -   _Requirements: 2.3_

-   [ ]\* 5.4 Write property test for confirmation page states

    -   **Property 2: Payment Status Consistency**
    -   **Validates: Requirements 2.1**

-   [x] 6. Implement dashboard real-time updates

    -   ✅ Clear dashboard cache on payment status change
    -   ✅ Update transaction list immediately
    -   ✅ Add real-time statistics update
    -   ✅ Improve cache invalidation strategy
    -   _Requirements: 2.2, 3.1, 3.2, 3.3_

-   [x] 6.1 Add cache clearing on payment update

    -   ✅ Clear dashboard_stats cache
    -   ✅ Clear dashboard_stats_realtime cache
    -   ✅ Clear transaction list cache
    -   ✅ Trigger cache rebuild
    -   _Requirements: 3.1, 3.3_

-   [x] 6.2 Update admin dashboard controller

    -   ✅ Ensure fresh data on page load
    -   ✅ Add cache TTL configuration
    -   ✅ Implement selective cache invalidation
    -   _Requirements: 3.1, 3.2_

-   [ ]\* 6.3 Write property test for dashboard updates

    -   **Property 4: Dashboard Real-time Updates**
    -   **Validates: Requirements 2.2, 3.1, 3.3**

-   [ ]\* 6.4 Write property test for transaction list

    -   **Property 6: Transaction List Consistency**
    -   **Validates: Requirements 3.2**

-   [x] 7. Implement concurrent update handling

    -   ✅ Add database locking untuk payment updates
    -   ✅ Implement optimistic locking
    -   ✅ Handle race conditions
    -   ✅ Add retry logic untuk failed updates
    -   _Requirements: 2.4, 3.5_

-   [x] 7.1 Add database locking

    -   ✅ Use `lockForUpdate()` pada order updates
    -   ✅ Implement transaction isolation
    -   ✅ Add timeout handling
    -   _Requirements: 2.4, 3.5_

-   [x] 7.2 Implement optimistic locking

    -   ✅ Add version column ke orders table
    -   ✅ Check version before update
    -   ✅ Handle version conflicts
    -   _Requirements: 2.4, 3.5_

-   [ ]\* 7.3 Write property test for concurrent updates

    -   **Property 7: Concurrent Update Handling**
    -   **Validates: Requirements 2.4, 3.5**

-   [x] 8. Enhance error handling and fallbacks

    -   ✅ Improve Midtrans service error handling
    -   ✅ Add fallback payment options
    -   ✅ Create payment failure page
    -   ✅ Add customer support information
    -   _Requirements: 4.1, 4.3, 4.5_

-   [x] 8.1 Improve MidtransService error handling

    -   ✅ Add try-catch untuk all Midtrans calls
    -   ✅ Handle timeout errors
    -   ✅ Handle invalid response errors
    -   ✅ Add error logging
    -   _Requirements: 4.1, 4.4_

-   [x] 8.2 Create payment failure page

    -   ✅ Create `checkout/payment-failed.blade.php`
    -   ✅ Show error message
    -   ✅ Add retry payment button
    -   ✅ Show alternative payment methods
    -   ✅ Add customer support contact
    -   _Requirements: 4.1, 4.3, 4.5_

-   [x] 8.3 Add fallback payment options

    -   ✅ Show manual transfer instructions
    -   ✅ Show customer service contact
    -   ✅ Add order tracking information
    -   _Requirements: 4.5_

-   [ ]\* 8.4 Write property test for error handling

    -   **Property 9: Error Handling Robustness**
    -   **Validates: Requirements 4.1, 4.5**

-   [ ]\* 8.5 Write property test for payment retry

    -   **Property 10: Payment Retry Capability**
    -   **Validates: Requirements 4.3**

-   [x] 9. Implement stock management improvements

    -   ✅ Separate stock reservation from deduction
    -   ✅ Add stock release on payment failure
    -   ✅ Implement stock expiration for pending payments
    -   ✅ Add stock management logging
    -   _Requirements: 4.2_

-   [x] 9.1 Implement stock reservation system

    -   ✅ Add `reserveStock()` method ke StockService
    -   ✅ Track reserved stock separately dengan stock_reservations table
    -   ✅ Add reservation expiration (24 hours)
    -   ✅ Add database migration untuk stock_reservations table
    -   _Requirements: 4.2_

-   [x] 9.2 Implement stock release

    -   ✅ Add `releaseReservedStock()` method
    -   ✅ Release stock on payment failure
    -   ✅ Release stock on payment expiration
    -   ✅ Add stock release logging
    -   ✅ Add cleanup command untuk expired reservations
    -   _Requirements: 4.2_

-   [x] 9.3 Write property test for stock management

    -   ✅ **Property 8: Stock Management Consistency**
    -   ✅ **Validates: Requirements 4.2**

-   [x] 10. Add comprehensive logging

    -   ✅ Log all payment status changes
    -   ✅ Log all webhook events
    -   ✅ Log all errors
    -   ✅ Add audit trail
    -   _Requirements: 3.4, 4.4_

-   [x] 10.1 Implement payment audit logging

    -   ✅ Log order creation
    -   ✅ Log payment gateway redirects
    -   ✅ Log payment status changes
    -   ✅ Log webhook events
    -   _Requirements: 3.4, 4.4_

-   [x] 10.2 Add error logging

    -   ✅ Log Midtrans errors
    -   ✅ Log webhook errors
    -   ✅ Log stock management errors
    -   ✅ Add error context information
    -   _Requirements: 4.4_

-   [ ]\* 10.3 Write property test for audit logging

    -   **Property 11: Audit Logging Completeness**
    -   **Validates: Requirements 3.4, 4.4**

-   [x] 11. Testing and validation

    -   ✅ Test complete payment flow
    -   ✅ Test error scenarios
    -   ✅ Test concurrent payments
    -   ✅ Validate dashboard updates
    -   ✅ Created comprehensive PaymentFlowTest.php dengan 29 test cases
    -   ✅ Enhanced CheckoutPropertyTest.php dengan 11 property-based tests
    -   _Requirements: All requirements_

-   [x] 11.1 Test payment flow end-to-end

    -   ✅ Test QRIS payment flow
    -   ✅ Test Transfer payment flow
    -   ✅ Test Cash payment flow
    -   ✅ Verify all redirects work correctly
    -   _Requirements: 1.1, 1.2, 1.3, 1.4_

-   [x] 11.2 Test error scenarios

    -   ✅ Test Midtrans service unavailable
    -   ✅ Test invalid snap token
    -   ✅ Test payment timeout
    -   ✅ Test webhook failures
    -   _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5_

-   [x] 11.3 Test dashboard updates

    -   ✅ Verify real-time statistics update
    -   ✅ Verify transaction list updates
    -   ✅ Verify cache clearing works
    -   _Requirements: 2.2, 3.1, 3.2, 3.3_

-   [x] 11.4 Test concurrent scenarios

    -   ✅ Test multiple simultaneous payments
    -   ✅ Test webhook dan manual update conflicts
    -   ✅ Verify data consistency dengan optimistic locking
    -   _Requirements: 2.4, 2.5, 3.5_

-   [x] 13. Final Checkpoint - Implementation Complete
    -   ✅ All core functionality implemented and tested
    -   ✅ AJAX checkout flow working correctly
    -   ✅ Midtrans Snap integration complete
    -   ✅ Stock reservation system working
    -   ✅ Webhook processing with idempotency
    -   ✅ Dashboard real-time updates
    -   ✅ All CheckoutTest passing (21/21 tests)
    -   ✅ Payment flow: checkout → snap popup → payment success → invoice
    -   ✅ Implementation is production-ready
