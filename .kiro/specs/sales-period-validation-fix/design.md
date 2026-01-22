# Design Document

## Overview

This design addresses the validation error that occurs when updating sales data with different period types. The root cause is that the edit form contains all period input fields (daily, weekly, monthly, yearly), but only shows the relevant ones based on the selected period type. When the form is submitted, hidden fields may still be sent to the backend, causing validation failures because the backend expects only the fields relevant to the selected period type.

The solution involves two approaches:

1. **Frontend**: Disable or clear hidden period fields so they are not submitted
2. **Backend**: Make validation more lenient by only validating fields that are actually present and relevant

## Architecture

The system follows Laravel's MVC pattern:

-   **View Layer**: Blade template (`edit.blade.php`) with JavaScript for dynamic form behavior
-   **Controller Layer**: `ManualSalesController` handles HTTP requests and responses
-   **Service Layer**: `ManualSalesService` contains business logic and validation
-   **Model Layer**: `Order` model represents sales data

The fix will primarily affect:

-   Frontend JavaScript in `edit.blade.php` to properly handle field disabling
-   Backend validation logic in `ManualSalesService` to be more flexible

## Components and Interfaces

### Frontend Component (edit.blade.php)

**Current Behavior:**

-   Shows/hides period input fields based on selected period type
-   Sets/removes `required` attribute on visible fields
-   All fields remain enabled and may be submitted

**New Behavior:**

-   Shows/hides period input fields based on selected period type
-   Sets/removes `required` attribute on visible fields
-   **Disables** hidden fields so they are not submitted with the form
-   Clears values of hidden fields when period type changes

**JavaScript Functions:**

```javascript
function handlePeriodChange() {
    // 1. Get selected period type
    // 2. Hide all period inputs
    // 3. Remove required attribute from all period inputs
    // 4. DISABLE all period inputs
    // 5. CLEAR values of all period inputs
    // 6. Show relevant period input
    // 7. Set required attribute on relevant input
    // 8. ENABLE relevant input
    // 9. Update info text
}
```

### Backend Component (ManualSalesService)

**Current Behavior:**

-   Validates all period-specific fields based on `period_type`
-   Throws validation exception if required fields are missing

**New Behavior:**

-   Validates only period-specific fields that are relevant to the selected `period_type`
-   Ignores or skips validation for fields that are not relevant
-   Provides clear error messages for missing required fields

**Validation Logic:**

```php
public function validateManualSaleData(array $data): array
{
    $periodType = $data['period_type'] ?? 'daily';

    // Base validation rules (always apply)
    $baseRules = [
        'period_type' => 'required|in:daily,weekly,monthly,yearly',
        'payment_method' => 'required|in:cash,transfer,qris',
        'payment_status' => 'required|in:pending,paid',
        'total_amount' => 'required|numeric|min:0',
        'items' => 'required|array|min:1',
        // ... other base rules
    ];

    // Period-specific rules (conditional)
    $periodRules = [];
    switch ($periodType) {
        case 'daily':
            $periodRules['sale_date'] = 'required|date';
            break;
        case 'weekly':
            $periodRules['sale_week'] = 'required|string';
            break;
        case 'monthly':
            $periodRules['sale_month'] = 'required|string';
            $periodRules['monthly_day'] = 'required|integer|min:1|max:31';
            break;
        case 'yearly':
            $periodRules['yearly_date'] = 'required|date';
            break;
    }

    // Merge rules and validate
    $validator = Validator::make($data, array_merge($baseRules, $periodRules));

    if ($validator->fails()) {
        throw new ValidationException($validator);
    }

    return $data;
}
```

## Data Models

### Order Model

The `Order` model already has the `period_type` field:

```php
protected $fillable = [
    // ... other fields
    'period_type',  // enum: 'daily', 'weekly', 'monthly', 'yearly'
];
```

The `created_at` timestamp is used to store the actual sale date, which is determined by the `determineSaleDate()` method based on the period type and period-specific input fields.

### Form Data Structure

**Daily Period:**

```php
[
    'period_type' => 'daily',
    'sale_date' => '2025-12-07',
    // other fields...
]
```

**Weekly Period:**

```php
[
    'period_type' => 'weekly',
    'sale_week' => '2025-W49',
    // other fields...
]
```

**Monthly Period:**

```php
[
    'period_type' => 'monthly',
    'sale_month' => '2025-12',
    'monthly_day' => 15,
    // other fields...
]
```

**Yearly Period:**

```php
[
    'period_type' => 'yearly',
    'yearly_date' => '2025-12-07',
    // other fields...
]
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Period field visibility consistency

_For any_ selected period type, only the input fields relevant to that period type should be visible and enabled in the form.

**Validates: Requirements 1.1, 2.1**

### Property 2: Validation scope matches period type

_For any_ form submission with a specific period type, the backend validation should only check the required fields for that period type and should not fail due to missing fields from other period types.

**Validates: Requirements 1.2, 1.3, 3.2**

### Property 3: Hidden field exclusion

_For any_ form submission, disabled or hidden period fields should not be included in the submitted data or should be ignored by validation.

**Validates: Requirements 1.3, 2.3**

### Property 4: Period type change clears irrelevant data

_For any_ period type change in the form, the values of fields not relevant to the new period type should be cleared.

**Validates: Requirements 2.1, 2.2**

### Property 5: Successful submission with valid period data

_For any_ period type, if all required fields for that period type are filled with valid values, the form submission should succeed without validation errors.

**Validates: Requirements 1.4**

### Property 6: Clear error messages

_For any_ validation failure, the system should display error messages that clearly indicate which specific fields are missing or invalid.

**Validates: Requirements 1.5**

## Error Handling

### Frontend Error Handling

1. **Form Validation**: HTML5 validation will catch missing required fields before submission
2. **User Feedback**: Clear visual indicators (red borders, error messages) for invalid fields
3. **Period Change**: Automatically clear and disable irrelevant fields to prevent confusion

### Backend Error Handling

1. **Validation Exceptions**: Catch `ValidationException` and return to form with error messages
2. **Logging**: Log validation failures with context (period type, submitted data) for debugging
3. **User-Friendly Messages**: Convert technical validation errors to user-friendly Indonesian messages

### Error Scenarios

| Scenario                        | Frontend Handling                      | Backend Handling                               |
| ------------------------------- | -------------------------------------- | ---------------------------------------------- |
| Missing required period field   | HTML5 validation prevents submission   | Validation exception with specific field error |
| Invalid date format             | HTML5 date input validation            | Laravel date validation with error message     |
| Period type mismatch            | Disabled fields prevent submission     | Validation only checks relevant fields         |
| Network error during submission | Show error message, preserve form data | N/A                                            |

## Testing Strategy

### Unit Tests

Unit tests will verify specific behaviors:

1. **Test period field disabling**: Verify that `handlePeriodChange()` correctly disables hidden fields
2. **Test validation rules**: Verify that validation only checks relevant fields for each period type
3. **Test date determination**: Verify that `determineSaleDate()` correctly parses period-specific inputs

### Property-Based Tests

Property-based tests will verify universal properties across many inputs using **Pest PHP** with the **Pest Property Testing** plugin.

Each property-based test will:

-   Run a minimum of 100 iterations
-   Generate random valid inputs for different period types
-   Verify that the correctness properties hold

**Property Test 1: Validation accepts valid period data**

-   **Feature: sales-period-validation-fix, Property 2: Validation scope matches period type**
-   Generate random valid data for each period type
-   Verify that validation passes for all valid inputs
-   Verify that validation fails only for truly invalid inputs (not missing irrelevant fields)

**Property Test 2: Date determination consistency**

-   **Feature: sales-period-validation-fix, Property 5: Successful submission with valid period data**
-   Generate random period-specific inputs
-   Verify that `determineSaleDate()` produces consistent, valid dates
-   Verify that the same input always produces the same date

### Integration Tests

Integration tests will verify end-to-end functionality:

1. **Test form submission with each period type**: Submit the edit form with valid data for daily, weekly, monthly, and yearly periods
2. **Test period type switching**: Change period type in the form and verify that irrelevant fields are cleared
3. **Test validation error display**: Submit invalid data and verify that error messages are displayed correctly

### Manual Testing Checklist

1. Load edit form for an existing order
2. Change period type to each option (daily, weekly, monthly, yearly)
3. Verify that only relevant fields are shown and enabled
4. Fill in required fields for each period type
5. Submit form and verify successful update
6. Verify that validation errors are clear and specific
7. Test with different browsers (Chrome, Firefox, Edge)

## Implementation Notes

### Frontend Changes

1. Modify `handlePeriodChange()` function to disable hidden fields
2. Add field value clearing when period type changes
3. Ensure disabled fields are not submitted (HTML standard behavior)

### Backend Changes

1. Update `validateManualSaleData()` to only validate relevant period fields
2. Improve error messages to be more specific and user-friendly
3. Add logging for validation failures to aid debugging

### Backward Compatibility

-   Existing orders with any period type will continue to work
-   The `period_type` field already exists in the database
-   No database migrations required
-   Existing validation logic is being made more lenient, not stricter

### Performance Considerations

-   Frontend changes have negligible performance impact (simple DOM manipulation)
-   Backend validation changes have negligible performance impact (same number of validation rules, just conditional)
-   No additional database queries required
