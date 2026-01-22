# Implementation Plan

-   [x] 1. Update service layer untuk handle customer default values




    -   Modify `ManualSalesService::validateManualSaleData()` method
    -   Change customer field validation rules to nullable for all period types
    -   Add logic to set default values for all submissions (customer_name: "Penjualan Manual", customer_phone: "-", customer_address: "-")
    -   Remove period-specific customer validation logic
    -   _Requirements: 2.1, 2.2, 2.4, 2.5_

-   [ ]\* 1.1 Write property test for default customer values

    -   **Property 1: Default customer values are always set**
    -   **Validates: Requirements 2.1, 2.2, 2.4**

-   [x] 2. Remove customer information section from create form



    -   Open `resources/views/admin/manual-sales/create.blade.php`
    -   Remove entire `<div id="customerInfoSection">` section
    -   Remove JavaScript function `handleCustomerInfoRequirements()`
    -   Simplify `handlePeriodChange()` function to only handle period input switching
    -   Remove customer-related variables and DOM manipulation code
    -   _Requirements: 1.1, 1.2_

-   [ ]\* 2.1 Write property test for form submission without customer data

    -   **Property 2: Form submission without customer data succeeds**
    -   **Validates: Requirements 1.3**

-   [x] 3. Remove customer information section from edit form




    -   Open `resources/views/admin/manual-sales/edit.blade.php`
    -   Remove entire `<div id="customerInfoSection">` section
    -   Remove customer-related JavaScript code
    -   Ensure form submission works without customer fields
    -   _Requirements: 1.5_

-   [x]\* 3.1 Write property test for backend validation



    -   **Property 4: Backend validation accepts null customer fields**
    -   **Validates: Requirements 2.5**

-   [ ] 4. Verify display views handle default customer values

    -   Check `resources/views/admin/manual-sales/show.blade.php` displays default values correctly
    -   Check `resources/views/admin/manual-sales/index.blade.php` displays default values correctly
    -   Ensure no errors when displaying orders with default customer data
    -   _Requirements: 3.1, 3.2, 3.3_




-   [ ]\* 4.1 Write property test for existing orders accessibility

    -   **Property 3: Existing orders remain accessible**
    -   **Validates: Requirements 3.1, 3.2**

-   [ ] 5. Checkpoint - Ensure all tests pass
    -   Ensure all tests pass, ask the user if questions arise.
