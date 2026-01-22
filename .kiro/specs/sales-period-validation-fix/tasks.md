# Implementation Plan

-   [ ] 1. Fix frontend form handling for period fields

    -   [x] 1.1 Update `handlePeriodChange()` function to disable hidden period fields



        -   Modify the function to set `disabled` attribute on hidden period input fields
        -   Clear values of hidden fields when period type changes
        -   Ensure only the relevant period field is enabled and has a value
        -   _Requirements: 1.1, 2.1, 2.2, 2.3_


    -   [ ] 1.2 Test form submission with different period types
        -   Manually test form submission with daily, weekly, monthly, and yearly period types
        -   Verify that only relevant period fields are submitted
        -   Verify that hidden fields are not included in form data
        -   _Requirements: 1.1, 1.3, 2.3_

-   [x] 2. Update backend validation logic



    -   [ ] 2.1 Modify `validateManualSaleData()` method in ManualSalesService

        -   Update validation rules to only validate period-specific fields based on `period_type`
        -   Ensure validation does not fail due to missing irrelevant period fields

        -   Keep existing validation for base fields (customer info, payment, items)
        -   _Requirements: 1.2, 1.3, 3.2_

    -   [ ] 2.2 Improve error messages for validation failures

        -   Ensure error messages clearly indicate which specific fields are missing
        -   Use user-friendly Indonesian language for error messages
        -   Add logging for validation failures with context
        -   _Requirements: 1.5_

    -   [x]\* 2.3 Write unit tests for validation logic

        -   Test validation with valid data for each period type (daily, weekly, monthly, yearly)
        -   Test validation with missing required fields for each period type
        -   Test that validation ignores irrelevant period fields
        -   _Requirements: 1.2, 1.3, 3.2_


-   [ ] 3. Checkpoint - Ensure all tests pass

    -   Ensure all tests pass, ask the user if questions arise.

-   [ ] 4. Test the complete fix

    -   [ ] 4.1 Manual end-to-end testing

        -   Load edit form for existing orders with different period types
        -   Change period type and verify field behavior
        -   Submit form with valid data for each period type
        -   Verify successful updates without validation errors
        -   _Requirements: 1.1, 1.2, 1.4, 2.1_



    -   [ ]\* 4.2 Write integration tests for form submission
        -   Test form submission with each period type (daily, weekly, monthly, yearly)
        -   Test period type switching and field clearing
        -   Test validation error display
        -   _Requirements: 1.4, 1.5, 2.1, 2.2_

-   [ ] 5. Final Checkpoint - Make sure all tests are passing
    -   Ensure all tests pass, ask the user if questions arise.
