# Design Document

## Overview

The staff dashboard routing issue occurs because the current authentication and middleware system has inconsistencies in how it handles role-based redirects. The system correctly identifies user roles but may have conflicts in route resolution or middleware execution order that causes staff users to see admin dashboards.

## Architecture

The fix involves three main components:

1. **Authentication Controller** - Ensures proper role-based redirects after login
2. **Middleware System** - Validates role access and prevents unauthorized access
3. **Route Configuration** - Ensures proper route naming and middleware application

## Components and Interfaces

### AuthController Enhancement

-   Verify `redirectBasedOnRole()` method correctly handles staff redirects
-   Ensure route names are correctly referenced
-   Add logging for debugging redirect issues

### Middleware Validation

-   **StaffMiddleware**: Validate staff access and redirect logic
-   **AdminMiddleware**: Ensure admin middleware doesn't interfere with staff routes
-   Check middleware execution order in route definitions

### Route Configuration

-   Verify staff route group configuration
-   Ensure middleware is properly applied to staff routes
-   Validate route naming consistency

## Data Models

No data model changes required. The issue is in routing and middleware logic, not data structure.

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

Property 1: Staff login redirect consistency
_For any_ user with role 'staff', logging in successfully should always redirect to the staff dashboard route
**Validates: Requirements 1.1**

Property 2: Staff dashboard view correctness
_For any_ authenticated staff user, accessing the staff dashboard should display staff-specific navigation and content elements
**Validates: Requirements 1.2**

Property 3: Staff access control enforcement
_For any_ staff user attempting to access admin-only routes, the system should prevent access and redirect appropriately
**Validates: Requirements 1.3**

Property 4: Staff dashboard data consistency
_For any_ staff user loading their dashboard, the displayed data should include their specific reports, notifications, and stock information
**Validates: Requirements 1.4**

Property 5: Staff logout redirect consistency
_For any_ staff user logging out, the system should redirect to the login page
**Validates: Requirements 1.5**

Property 6: Admin login redirect consistency
_For any_ user with role 'admin' or 'super_admin', logging in successfully should always redirect to the admin dashboard route
**Validates: Requirements 2.1**

Property 7: Admin dashboard view correctness
_For any_ authenticated admin user, accessing the admin dashboard should display admin-specific navigation and content elements
**Validates: Requirements 2.2**

Property 8: Admin privilege access
_For any_ admin user accessing staff routes, the system should allow access due to higher privileges
**Validates: Requirements 2.3**

Property 9: Admin dashboard data consistency
_For any_ admin user loading their dashboard, the displayed data should include all reports, analytics, and management features
**Validates: Requirements 2.4**

Property 10: Role permission validation
_For any_ user and route combination, the system should verify the user's role matches the required access level before granting access
**Validates: Requirements 3.1**

Property 11: Route-level role validation
_For any_ route access attempt, the system should validate the user's role before allowing access
**Validates: Requirements 3.2**

Property 12: Role validation failure handling
_For any_ failed role validation, the system should redirect to the login page with an appropriate error message
**Validates: Requirements 3.3**

Property 13: Middleware consistency
_For any_ protected route, middleware should consistently apply role checking regardless of the specific route accessed
**Validates: Requirements 3.4**

## Error Handling

### Authentication Errors

-   Invalid role redirects should log the issue and redirect to login
-   Missing route definitions should throw clear error messages
-   Middleware conflicts should be logged with user context

### Route Access Errors

-   Unauthorized access attempts should be logged
-   Clear error messages for users trying to access wrong dashboards
-   Graceful fallback to appropriate dashboard based on role

## Testing Strategy

### Unit Testing

-   Test `redirectBasedOnRole()` method with different user roles
-   Test middleware behavior for staff and admin users
-   Test route resolution for staff dashboard

### Integration Testing

-   Test complete login flow for staff users
-   Test dashboard access after login
-   Test middleware chain execution
-   Verify staff users cannot access admin-only routes (unless they have admin privileges)

**Property-Based Testing Library**: PHPUnit with custom generators for user roles and route testing.
