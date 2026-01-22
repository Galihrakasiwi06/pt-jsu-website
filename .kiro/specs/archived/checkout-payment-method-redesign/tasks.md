# Implementation Plan

-   [x] 1. Update checkout view layout and product display

    -   Restructure checkout page to show product details prominently
    -   Add product images with proper sizing (80x80px thumbnails)
    -   Display product name, package size, quantity, and price for each cart item
    -   Add placeholder for products without photos
    -   Update grid layout for better visual hierarchy
    -   _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5_

-   [x] 2. Add payment method selection interface

    -   Create payment method options array (QRIS, Transfer Bank, COD)
    -   Add radio button group for payment method selection
    -   Add icons and descriptions for each payment method
    -   Style selected payment method with visual highlight
    -   Add hover effects for better UX
    -   _Requirements: 2.1, 2.2, 2.3_

-   [x] 3. Update form validation for payment method

    -   Add payment_method as required field in validation rules
    -   Add client-side validation to prevent submission without payment method
    -   Display validation error message for missing payment method
    -   Update CheckoutController process() method to validate payment_method
    -   _Requirements: 2.4, 3.2, 3.3_

-   [x] 4. Update checkout button and form submission

    -   Change button text from "Proses Pesanan" to "Bayar Sekarang"
    -   Update button styling for better visibility
    -   Ensure form submits selected payment method
    -   Update CheckoutController to handle payment_method parameter
    -   Store payment_method in order record
    -   _Requirements: 2.5, 3.1, 3.4_

-   [ ] 5. Move QRIS information to confirmation page

    -   Remove QRIS QR code and merchant info from checkout page
    -   Update confirmation page to conditionally display QRIS info
    -   Show QRIS QR code only when payment_method is 'qris'
    -   Display payment-specific instructions based on selected method
    -   Add placeholder for missing QRIS QR code image
    -   _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5_

-   [x] 6. Improve responsive layout

    -   Update CSS for two-column layout on desktop (>= 1024px)
    -   Update CSS for single-column layout on mobile (< 1024px)
    -   Ensure product images maintain aspect ratio
    -   Make payment summary sticky on desktop
    -   Test layout on various screen sizes
    -   _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5_

-   [x] 7. Write unit tests for checkout functionality

    -   Test payment method validation in CheckoutController
    -   Test order creation with different payment methods (qris, bank_transfer, cod)
    -   Test cart total calculation accuracy
    -   Test product photo retrieval (with and without photos)
    -   Test form validation with missing required fields
    -   _Requirements: 2.4, 2.5, 3.2, 3.3_

-   [x] 8. Write property-based tests

-   [x] 8.1 Property test for product display completeness

    -   **Property 1: Product display completeness**
    -   **Validates: Requirements 1.2, 1.3**
    -   Generate random cart items with primary photos
    -   Verify thumbnail images are displayed with correct dimensions and alt text

-   [x] 8.2 Property test for payment method validation

    -   **Property 3: Payment method validation**
    -   **Validates: Requirements 2.4**
    -   Generate random form submissions without payment method
    -   Verify system prevents submission and displays validation error

-   [x] 8.3 Property test for order creation atomicity

    -   **Property 6: Order creation atomicity**
    -   **Validates: Requirements 3.4**
    -   Simulate failures at different stages of order creation
    -   Verify all operations succeed together or all fail together

-   [x] 8.4 Property test for total calculation accuracy

    -   **Property 10: Total calculation accuracy**
    -   **Validates: Requirements 1.5**
    -   Generate random sets of cart items with various quantities and prices
    -   Verify displayed total equals sum of all item subtotals

-   [x] 9. Checkpoint - Ensure all tests pass

    -   Ensure all tests pass, ask the user if questions arise.

-   [x] 10. Write integration tests for complete checkout flow

    -   Test checkout flow from cart to confirmation with QRIS payment
    -   Test checkout flow with bank transfer payment
    -   Test checkout flow with COD payment
    -   Test checkout with products that have photos
    -   Test checkout with products without photos
    -   Test error handling for insufficient stock
    -   Test error handling for empty cart
    -   _Requirements: 1.1, 2.1, 3.4, 4.1_

-   [x] 11. Final Checkpoint - Ensure all tests pass

    -   Ensure all tests pass, ask the user if questions arise.
