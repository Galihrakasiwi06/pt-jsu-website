# Sales Report Authentication Fix - Design Document

## Overview

This design addresses authentication issues in the sales report system where AJAX requests fail with 401/404 errors due to missing session credentials. The solution involves enhancing the frontend JavaScript to properly handle authentication, implementing robust error handling, and ensuring seamless user experience.

## Architecture

The fix involves three main components:

1. **Frontend Authentication Handler**: Enhanced JavaScript to manage session state and authentication headers
2. **Error Response Processor**: Improved error handling to distinguish between different failure types
3. **Session State Manager**: Component to handle session expiry and renewal

## Components and Interfaces

### Frontend Authentication Handler

**Purpose**: Ensure all AJAX requests include proper authentication credentials

**Key Methods**:

-   `makeAuthenticatedRequest(url, options)`: Wrapper for fetch with authentication
-   `getCSRFToken()`: Retrieve current CSRF token
-   `isAuthenticated()`: Check current authentication state
-   `handleAuthError(response)`: Process authentication failures

### Error Response Processor

**Purpose**: Handle different types of errors gracefully with user-friendly messages

**Key Methods**:

-   `processError(error, response)`: Classify and handle errors
-   `showAuthError(message)`: Display authentication error messages
-   `redirectToLogin()`: Handle login redirects
-   `showRetryOption()`: Provide retry mechanisms

### Session State Manager

**Purpose**: Manage session lifecycle and handle expiry scenarios

**Key Methods**:

-   `checkSessionValidity()`: Verify session is still valid
-   `refreshSession()`: Attempt to refresh expired session
-   `handleSessionExpiry()`: Manage session expiry scenarios
-   `maintainSessionState()`: Keep session active during long operations

## Data Models

### Authentication State

```javascript
{
  isAuthenticated: boolean,
  csrfToken: string,
  sessionExpiry: timestamp,
  lastActivity: timestamp,
  retryCount: number
}
```

### Error Response

```javascript
{
  type: 'auth' | 'network' | 'server' | 'validation',
  message: string,
  code: number,
  canRetry: boolean,
  requiresLogin: boolean
}
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

Property 1: Authentication header inclusion
_For any_ AJAX request to admin endpoints, the request should include valid CSRF token and session cookies
**Validates: Requirements 1.1, 1.2**

Property 2: Authentication failure handling
_For any_ authentication failure response, the system should redirect to login page instead of showing 404 error
**Validates: Requirements 1.3**

Property 3: Session expiry graceful handling
_For any_ session expiry scenario, the system should display proper error message and provide recovery options
**Validates: Requirements 1.4, 2.2**

Property 4: Successful authentication flow
_For any_ valid authenticated session, reports should load without authentication errors
**Validates: Requirements 1.5**

Property 5: Indonesian error messages
_For any_ authentication error, the system should display user-friendly messages in Indonesian language
**Validates: Requirements 2.1**

Property 6: Error type classification
_For any_ error response, the system should correctly distinguish between authentication, network, and server errors
**Validates: Requirements 2.3**

Property 7: Automatic token refresh
_For any_ invalid CSRF token scenario, the system should attempt automatic token refresh when possible
**Validates: Requirements 2.4**

Property 8: Retry loop prevention
_For any_ sequence of authentication failures, the system should prevent infinite retry loops by limiting attempts
**Validates: Requirements 2.5**

Property 9: Authentication state persistence
_For any_ UI interaction (period switching, page refresh, navigation), the authentication state should be maintained properly
**Validates: Requirements 3.1, 3.2, 3.4**

Property 10: Multi-tab session handling
_For any_ multi-tab scenario, the shared session state should be handled consistently across all tabs
**Validates: Requirements 3.3**

Property 11: Seamless re-authentication
_For any_ auto-refresh scenario requiring re-authentication, the process should be seamless without user interruption
**Validates: Requirements 3.5**

## Error Handling

### Authentication Errors (401/403)

-   Display Indonesian error message
-   Provide login redirect option
-   Clear invalid session data
-   Prevent retry loops

### Network Errors

-   Show network connectivity message
-   Provide retry mechanism
-   Cache requests for offline scenarios
-   Detect connection restoration

### Session Expiry

-   Detect session expiry automatically
-   Attempt silent session refresh
-   Fallback to login redirect
-   Preserve user's current work state

### CSRF Token Issues

-   Detect invalid/expired tokens
-   Fetch new token automatically
-   Retry original request with new token
-   Handle token refresh failures

## Testing Strategy

### Unit Testing

-   Test authentication header inclusion in requests
-   Test error classification logic
-   Test session state management
-   Test CSRF token handling
-   Test retry mechanism limits

### Property-Based Testing

-   Use fast-check library for JavaScript property testing
-   Configure each test to run minimum 100 iterations
-   Test authentication flows with random valid/invalid sessions
-   Test error handling with various error scenarios
-   Test session management across different timing scenarios

**Property Test Requirements**:

-   Each property-based test must run 100+ iterations
-   Tests must be tagged with format: **Feature: sales-report-authentication-fix, Property {number}: {property_text}**
-   Each correctness property must be implemented by a single property-based test
-   Tests should generate realistic authentication scenarios and edge cases
