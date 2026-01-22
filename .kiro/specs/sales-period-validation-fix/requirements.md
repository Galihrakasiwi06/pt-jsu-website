# Requirements Document

## Introduction

This document specifies the requirements for fixing the validation error that occurs when updating sales data with different period types (daily, weekly, monthly, yearly). The current system shows "validation.required" errors when submitting the edit form because hidden period fields are still being validated by the backend.

## Glossary

-   **Period Type**: The time granularity for recording sales data (daily, weekly, monthly, or yearly)
-   **Sales Entry**: A record of a sales transaction in the system
-   **Form Validation**: The process of checking that user input meets specified requirements
-   **Hidden Field**: An HTML form input that is not visible to the user but may still be submitted with the form

## Requirements

### Requirement 1

**User Story:** As an admin user, I want to update sales data with different period types, so that I can correct or modify existing sales records without encountering validation errors.

#### Acceptance Criteria

1. WHEN an admin selects a period type THEN the system SHALL display only the input fields relevant to that period type
2. WHEN an admin submits the edit form THEN the system SHALL validate only the fields relevant to the selected period type
3. WHEN hidden period fields exist in the form THEN the system SHALL NOT validate those hidden fields
4. WHEN the form is submitted with a specific period type THEN the system SHALL accept the submission if all required fields for that period type are filled
5. WHEN validation fails THEN the system SHALL display clear error messages indicating which specific fields are missing or invalid

### Requirement 2

**User Story:** As an admin user, I want the form to automatically clear irrelevant period fields, so that I don't accidentally submit incorrect data for the selected period type.

#### Acceptance Criteria

1. WHEN an admin changes the period type THEN the system SHALL clear the values of fields not relevant to the new period type
2. WHEN the form is submitted THEN the system SHALL only include field values relevant to the selected period type
3. WHEN a period field is hidden THEN the system SHALL either disable that field or exclude it from form submission
4. WHEN the page loads with existing data THEN the system SHALL populate only the fields relevant to the current period type

### Requirement 3

**User Story:** As a developer, I want the validation logic to be consistent between frontend and backend, so that users don't encounter unexpected validation errors.

#### Acceptance Criteria

1. WHEN the frontend validates a form THEN the validation rules SHALL match the backend validation rules
2. WHEN a period type is selected THEN both frontend and backend SHALL agree on which fields are required
3. WHEN validation occurs THEN the system SHALL use the same period type value for determining required fields
4. WHEN an error occurs THEN the system SHALL log sufficient information to diagnose the validation failure
