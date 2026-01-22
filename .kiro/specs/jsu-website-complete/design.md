# Design Document - PT Jaya Satwa Unggul E-Commerce Website

## Overview

PT Jaya Satwa Unggul E-Commerce Website adalah aplikasi web berbasis Laravel yang menyediakan platform penjualan online untuk produk pakan ternak. Sistem ini mengimplementasikan arsitektur MVC dengan service layer untuk business logic, menggunakan MySQL sebagai database, dan terintegrasi dengan Midtrans untuk payment gateway.

Aplikasi ini dirancang untuk menangani operasi e-commerce lengkap mulai dari katalog produk, manajemen keranjang belanja, pemrosesan pesanan, pembayaran, hingga manajemen stok dengan metode FIFO/FEFO yang canggih.

## Architecture

### High-Level Architecture

```mermaid
graph TB
    subgraph "Frontend Layer"
        A[Blade Templates]
        B[Tailwind CSS]
        C[Alpine.js]
        D[JavaScript]
    end

    subgraph "Application Layer"
        E[Controllers]
        F[Middleware]
        G[Services]
        H[Models]
    end

    subgraph "Data Layer"
        I[MySQL Database]
        J[File Storage]
        K[Session Storage]
    end

    subgraph "External Services"
        L[Midtrans Payment Gateway]
        M[QRIS Provider]
    end

    A --> E
    B --> A
    C --> A
    D --> A
    E --> F
    E --> G
    G --> H
    H --> I
    E --> J
    F --> K
    G --> L
    L --> M
```

### Service Layer Architecture

```mermaid
graph LR
    subgraph "Core Services"
        A[StockService]
        B[CartService]
        C[MidtransService]
        D[PaymentAuditService]
    end

    subgraph "Supporting Services"
        E[NotificationService]
        F[AnalyticsService]
        G[AuditLogService]
        H[StockMonitoringService]
    end

    subgraph "Controllers"
        I[CheckoutController]
        J[AdminController]
        K[StockController]
    end

    I --> A
    I --> B
    I --> C
    I --> D
    J --> E
    J --> F
    K --> A
    K --> H
    A --> G
    C --> D
```

## Components and Interfaces

### 1. Product Management Component

**ProductController**

-   Handles public product catalog display
-   Supports search and filtering functionality
-   Manages product detail views

**AdminProductController**

-   CRUD operations for products
-   Product photo management
-   Stock threshold configuration

**ProductPhotoController**

-   Multiple photo upload with size variants (thumbnail, medium, original)
-   Primary photo selection
-   Photo ordering and management

### 2. Shopping Cart Component

**CartService**

-   Session-based cart storage
-   Add/update/remove cart items
-   Cart total calculation
-   Stock availability validation

**CartController**

-   RESTful cart operations
-   AJAX support for dynamic updates
-   Cart persistence across sessions

### 3. Order Processing Component

**CheckoutController**

-   Multi-step checkout process
-   Payment method selection
-   Order creation and validation
-   Stock reservation during checkout

**OrderModel**

-   Order lifecycle management
-   Payment status tracking
-   Optimistic locking for concurrent updates

### 4. Stock Management Component

**StockService**

-   FIFO/FEFO stock rotation algorithms
-   Stock reservation system
-   Batch-based inventory tracking
-   Audit logging for all stock movements

**StockController**

-   Admin stock management interface
-   Bulk stock operations
-   Low stock monitoring

**StockBatch Model**

-   Individual stock batch tracking
-   Entry and expiry date management
-   Package size variants

### 5. Payment Processing Component

**MidtransService**

-   Snap token generation
-   Transaction status checking
-   Webhook processing
-   Payment method configuration

**PaymentAuditService**

-   Payment activity logging
-   Fraud detection support
-   Transaction reconciliation

### 6. User Management Component

**AuthController**

-   Admin/staff authentication
-   Role-based access control
-   Session management

**User Model**

-   Multi-role support (admin, staff)
-   Profile management
-   Permission handling

### 7. Notification System Component

**NotificationService**

-   Real-time notification delivery
-   Auto-cleanup of old notifications
-   Multi-channel notification support

**NotificationController**

-   AJAX notification endpoints
-   Mark as read functionality
-   Notification history

### 8. Analytics and Reporting Component

**AnalyticsService**

-   Sales performance metrics
-   Stock analytics
-   Revenue calculations

**SalesReportController**

-   Periodic sales reports
-   Export functionality
-   Date range filtering

## Data Models

### Core Entities

```mermaid
erDiagram
    PRODUCTS ||--o{ STOCK_BATCHES : has
    PRODUCTS ||--o{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ PRODUCT_PHOTOS : has
    ORDERS ||--o{ ORDER_ITEMS : contains
    USERS ||--o{ ORDERS : creates
    USERS ||--o{ STOCK_REPORTS : reports
    PRODUCTS ||--o{ STOCK_REPORTS : about

    PRODUCTS {
        int id PK
        string code UK
        string name
        string feed_type
        string crude_protein
        string target_livestock
        string form
        decimal price
        text description
        enum category
        boolean is_active
        int stock_threshold
        timestamps created_at
        timestamps updated_at
    }

    STOCK_BATCHES {
        int id PK
        int product_id FK
        int quantity
        date entry_date
        date expiry_date
        enum package_size
        timestamps created_at
        timestamps updated_at
    }

    ORDERS {
        int id PK
        string order_number UK
        string customer_name
        string customer_phone
        text customer_address
        decimal total_amount
        enum payment_method
        enum payment_status
        enum order_status
        string snap_token
        boolean is_manual_entry
        int created_by FK
        timestamp paid_at
        timestamp payment_expired_at
        int version
        timestamps created_at
        timestamps updated_at
    }

    ORDER_ITEMS {
        int id PK
        int order_id FK
        int product_id FK
        string product_name
        string product_code
        enum package_size
        int quantity
        decimal unit_price
        decimal subtotal
        timestamps created_at
        timestamps updated_at
    }

    USERS {
        int id PK
        string name
        string email UK
        string password
        enum role
        string avatar
        timestamps created_at
        timestamps updated_at
    }
```

### Supporting Entities

```mermaid
erDiagram
    STOCK_REPORTS ||--o{ NOTIFICATIONS : triggers
    PAYMENT_AUDIT_LOGS }o--|| ORDERS : tracks
    STOCK_MOVEMENT_LOGS }o--|| PRODUCTS : tracks

    STOCK_REPORTS {
        int id PK
        int product_id FK
        int reported_by FK
        int acknowledged_by FK
        enum report_type
        enum status
        text message
        int current_stock
        timestamp acknowledged_at
        timestamps created_at
        timestamps updated_at
    }

    NOTIFICATIONS {
        int id PK
        int user_id FK
        string type
        text title
        text message
        json data
        boolean is_read
        timestamp read_at
        timestamps created_at
        timestamps updated_at
    }

    PAYMENT_AUDIT_LOGS {
        int id PK
        int order_id FK
        string event_type
        string old_status
        string new_status
        string source
        json metadata
        timestamps created_at
    }

    STOCK_MOVEMENT_LOGS {
        int id PK
        int product_id FK
        int order_id FK
        int batch_id FK
        enum movement_type
        int quantity
        text notes
        timestamps created_at
    }
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property Reflection

After analyzing all acceptance criteria, I identified several areas where properties can be consolidated to eliminate redundancy:

-   **Stock Status Properties**: Multiple criteria about stock status calculation can be combined into comprehensive stock status properties
-   **Cart Operations**: Cart add/update/remove operations can be consolidated into cart consistency properties
-   **Payment Processing**: Payment-related properties can be grouped by payment method and lifecycle
-   **Notification Properties**: Various notification triggers can be consolidated into notification creation properties
-   **Audit Logging**: Multiple audit logging requirements can be combined into comprehensive audit trail properties

### Core Correctness Properties

**Property 1: Product Display Completeness**
_For any_ active product, the display function should include name, code, price, and primary photo
**Validates: Requirements 1.1**

**Property 2: Search Result Relevance**
_For any_ search query, all returned results should match the search criteria based on name, code, or category
**Validates: Requirements 1.2**

**Property 3: Category Filter Accuracy**
_For any_ category filter, all returned products should belong to that specific category
**Validates: Requirements 1.3**

**Property 4: Product Detail Completeness**
_For any_ product, the detail view should display complete product information including specifications and photos
**Validates: Requirements 1.4**

**Property 5: Stock Status Calculation**
_For any_ product, the stock status should be correctly calculated as ready, kritis, or habis based on current stock and threshold
**Validates: Requirements 1.5, 5.1**

**Property 6: Category Validation**
_For any_ product creation or update, only the 6 valid categories (silase, konsentrat, fermentasi, suplemen, probiotik, molases) should be accepted
**Validates: Requirements 1.6**

**Property 7: Cart Storage Consistency**
_For any_ product added to cart, the item should be stored with correct product details, package size, and quantity
**Validates: Requirements 2.1**

**Property 8: Cart Calculation Accuracy**
_For any_ cart operation (add, update, remove), the subtotals and total should be recalculated correctly
**Validates: Requirements 2.2, 2.3**

**Property 9: Stock Availability Validation**
_For any_ cart operation, stock availability should be validated before allowing the operation
**Validates: Requirements 2.4, 3.1**

**Property 10: Cart Session Persistence**
_For any_ cart data, it should persist correctly across browser sessions
**Validates: Requirements 2.5**

**Property 11: Cart Count Display**
_For any_ cart state, the floating cart button should display the correct item count
**Validates: Requirements 2.6**

**Property 12: Order Number Uniqueness**
_For any_ order creation, the generated order number should be unique across all orders
**Validates: Requirements 3.2**

**Property 13: Stock Reservation**
_For any_ order creation, stock should be reserved for 24 hours for all order items
**Validates: Requirements 3.3**

**Property 14: Payment Method Validation**
_For any_ order, only valid payment methods (QRIS, cash, transfer, other) should be accepted
**Validates: Requirements 3.4, 11.2**

**Property 15: QRIS Integration**
_For any_ QRIS payment order, Midtrans snap token should be generated correctly
**Validates: Requirements 3.5, 10.1**

**Property 16: FEFO Stock Deduction**
_For any_ paid order, stock should be deducted using FEFO method (First Expired First Out) and order marked as paid
**Validates: Requirements 3.6, 4.2**

**Property 17: Stock Batch Creation**
_For any_ stock addition, a stock batch should be created with entry date and expiry date
**Validates: Requirements 4.1**

**Property 18: FIFO Stock Deduction**
_For any_ stock deduction when no expiry dates exist, FIFO method (First In First Out) should be used
**Validates: Requirements 4.3**

**Property 19: Package Size Validation**
_For any_ stock batch, only valid package sizes (7kg, 20kg, 40kg, 50kg) should be accepted
**Validates: Requirements 4.4**

**Property 20: Stock Movement Audit Trail**
_For any_ stock movement, an audit log should be created tracking the movement details
**Validates: Requirements 4.5, 7.6**

**Property 21: Stock Non-Negativity**
_For any_ stock deduction attempt, the system should prevent negative stock quantities
**Validates: Requirements 4.6**

**Property 22: Low Stock Notification Creation**
_For any_ product where stock falls below threshold, a low stock notification should be created for admin
**Validates: Requirements 5.2, 12.1**

**Property 23: Out of Stock Notification Creation**
_For any_ product where stock reaches zero, an out of stock notification should be created
**Validates: Requirements 5.3**

**Property 24: Expiring Products Alert**
_For any_ product with batches expiring within 30 days, expiring product alerts should be shown
**Validates: Requirements 5.4, 6.4**

**Property 25: Custom Stock Threshold**
_For any_ product, custom stock thresholds should be respected in stock status calculations
**Validates: Requirements 5.5**

**Property 26: Dashboard Metrics Accuracy**
_For any_ dashboard view, key metrics (total orders, revenue, product count, stock status) should be calculated correctly
**Validates: Requirements 6.1**

**Property 27: Recent Orders Display**
_For any_ dashboard view, recent orders should be displayed with correct payment status
**Validates: Requirements 6.2**

**Property 28: Pending Reports Display**
_For any_ dashboard view, pending stock reports from staff should be displayed correctly
**Validates: Requirements 6.3**

**Property 29: Dashboard Cache Behavior**
_For any_ dashboard data request, caching should work correctly with configurable TTL
**Validates: Requirements 6.6**

**Property 30: Stock Report Creation**
_For any_ staff user, stock report creation should work correctly for all report types
**Validates: Requirements 7.1**

**Property 31: Report Type Validation**
_For any_ stock report, only valid report types (out_of_stock, low_stock, damaged, expired) should be accepted
**Validates: Requirements 7.2**

**Property 32: Report Notification Creation**
_For any_ stock report created by staff, admin users should be notified
**Validates: Requirements 7.3, 12.2**

**Property 33: Report Status Validation**
_For any_ stock report, only valid statuses (pending, acknowledged, resolved) should be accepted
**Validates: Requirements 7.4**

**Property 34: Report Status Transitions**
_For any_ stock report, admin should be able to acknowledge and resolve reports correctly
**Validates: Requirements 7.5**

**Property 35: User Role Validation**
_For any_ user, only valid roles (admin, staff, customer) should be accepted
**Validates: Requirements 8.1**

**Property 36: Admin Access Control**
_For any_ admin user login, access to all management features should be provided
**Validates: Requirements 8.2**

**Property 37: Staff Access Control**
_For any_ staff user login, only limited access to stock reporting and order viewing should be provided
**Validates: Requirements 8.3**

**Property 38: Password Hashing Security**
_For any_ password storage, bcrypt hashing should be used
**Validates: Requirements 8.4**

**Property 39: CSRF Protection**
_For any_ form submission, CSRF protection should be implemented
**Validates: Requirements 8.5**

**Property 40: Session Management**
_For any_ user session, configurable timeout should be maintained correctly
**Validates: Requirements 8.6**

**Property 41: Photo Size Generation**
_For any_ product photo upload, multiple sizes (thumbnail, medium, original) should be created
**Validates: Requirements 9.1**

**Property 42: Image Format Validation**
_For any_ photo upload, only valid formats (JPEG, JPG, PNG, WebP) should be accepted
**Validates: Requirements 9.2**

**Property 43: Primary Photo Uniqueness**
_For any_ product, only one photo should be marked as primary at a time
**Validates: Requirements 9.3**

**Property 44: Photo Sorting**
_For any_ product with multiple photos, sorting functionality should work correctly
**Validates: Requirements 9.4**

**Property 45: Image File Size Validation**
_For any_ photo upload, file size should be validated (max 2MB)
**Validates: Requirements 9.5**

**Property 46: Image Serving**
_For any_ image request, images should be served correctly through optimized storage routes
**Validates: Requirements 9.6**

**Property 47: Webhook Processing**
_For any_ payment webhook received, order status should be updated correctly
**Validates: Requirements 10.2, 10.3**

**Property 48: Duplicate Webhook Prevention**
_For any_ duplicate webhook, the system should prevent duplicate processing
**Validates: Requirements 10.4**

**Property 49: Payment Audit Logging**
_For any_ payment activity, audit logs should be created
**Validates: Requirements 10.5, 14.5**

**Property 50: Payment Expiration Handling**
_For any_ order, payment expiration (24 hours) should be handled correctly
**Validates: Requirements 10.6**

**Property 51: Manual Sales Stock Validation**
_For any_ manual sales entry, stock availability should be validated
**Validates: Requirements 11.1**

**Property 52: Manual Sales Stock Deduction**
_For any_ manual sale creation, stock should be deducted immediately
**Validates: Requirements 11.3**

**Property 53: Manual Entry Flagging**
_For any_ manual sales entry, the is_manual_entry flag should be set correctly
**Validates: Requirements 11.4**

**Property 54: Manual Entry Creator Tracking**
_For any_ manual sales entry, the creator should be tracked correctly
**Validates: Requirements 11.5**

**Property 55: Manual Sales Report Inclusion**
_For any_ report or analytics, manual sales should be included correctly
**Validates: Requirements 11.6**

**Property 56: Payment Notification Creation**
_For any_ payment received, a notification should be created
**Validates: Requirements 12.3**

**Property 57: Notification Read Functionality**
_For any_ notification, marking as read should work correctly
**Validates: Requirements 12.4**

**Property 58: Notification Auto-Cleanup**
_For any_ old notification, auto-cleanup should work after configurable time
**Validates: Requirements 12.5**

**Property 59: Sales Report Generation**
_For any_ period (daily, weekly, monthly, yearly), sales reports should be generated correctly
**Validates: Requirements 13.1**

**Property 60: Revenue Calculation**
_For any_ revenue calculation, only paid orders should be included
**Validates: Requirements 13.2**

**Property 61: Date Range Filtering**
_For any_ report with date range filter, filtering should work correctly
**Validates: Requirements 13.3**

**Property 62: Order Type Separation**
_For any_ report, online orders and manual entries should be separated correctly
**Validates: Requirements 13.4**

**Property 63: Report Export Functionality**
_For any_ report, export functionality should work correctly
**Validates: Requirements 13.5**

**Property 64: Report Data Caching**
_For any_ report data, caching should work correctly for performance
**Validates: Requirements 13.6**

**Property 65: Payment Status Checking**
_For any_ order, instant payment status checking should work correctly
**Validates: Requirements 14.2**

**Property 66: Concurrent Payment Updates**
_For any_ concurrent payment updates, the system should handle them safely
**Validates: Requirements 14.4**

**Property 67: Manual Payment Confirmation**
_For any_ payment, manual confirmation should work correctly
**Validates: Requirements 14.6**

**Property 68: Company Profile Storage**
_For any_ company profile data, storage and retrieval should work correctly
**Validates: Requirements 15.1**

**Property 69: Company Information Display**
_For any_ public page, company information should be displayed correctly
**Validates: Requirements 15.2**

**Property 70: Company Profile Updates**
_For any_ company profile update, changes should be saved correctly
**Validates: Requirements 15.3**

**Property 71: Company Info in Order Confirmations**
_For any_ order confirmation, company information should be included
**Validates: Requirements 15.4**

**Property 72: WhatsApp Integration**
_For any_ WhatsApp contact link, integration should work correctly
**Validates: Requirements 15.5**

**Property 73: Single Company Profile Constraint**
_For any_ company profile operation, only one company profile record should be maintained
**Validates: Requirements 15.6**

<function_calls>
<invoke name="prework">
<parameter name="featureName">jsu-website-complete

## Error Handling

### Exception Handling Strategy

The system implements comprehensive error handling across all layers:

**Controller Level**

-   Input validation with Laravel Form Requests
-   Try-catch blocks for service layer operations
-   Graceful error responses (JSON for AJAX, redirects for web)
-   User-friendly error messages

**Service Level**

-   Business logic validation
-   Database transaction rollbacks on failures
-   Detailed error logging for debugging
-   Exception propagation with context

**Model Level**

-   Database constraint validation
-   Eloquent model validation rules
-   Relationship integrity checks

### Critical Error Scenarios

**Stock Management Errors**

-   Insufficient stock during checkout → Prevent order creation, show stock availability
-   Concurrent stock updates → Use database locking and optimistic concurrency control
-   FIFO/FEFO calculation failures → Log errors, fallback to manual stock adjustment

**Payment Processing Errors**

-   Midtrans API failures → Log error, allow manual payment confirmation
-   Webhook processing failures → Retry mechanism with exponential backoff
-   Duplicate payment processing → Idempotency checks using order signatures

**File Upload Errors**

-   Invalid image formats → Validation before processing, clear error messages
-   File size exceeded → Pre-upload validation, progress indicators
-   Storage failures → Fallback to default images, retry mechanisms

**Session and Authentication Errors**

-   Session timeout → Graceful redirect to login with return URL
-   Invalid CSRF tokens → Clear error message, form re-rendering
-   Unauthorized access → Redirect to appropriate login page

### Error Recovery Mechanisms

**Database Failures**

-   Transaction rollbacks for data consistency
-   Connection retry with exponential backoff
-   Graceful degradation for non-critical features

**External Service Failures**

-   Circuit breaker pattern for Midtrans integration
-   Fallback payment methods when gateway is down
-   Cached data serving when real-time updates fail

**Performance Degradation**

-   Cache warming strategies
-   Database query optimization
-   Background job processing for heavy operations

## Testing Strategy

### Dual Testing Approach

The system requires both unit testing and property-based testing for comprehensive coverage:

**Unit Tests**

-   Verify specific examples and edge cases
-   Test integration points between components
-   Validate error conditions and exception handling
-   Focus on concrete scenarios and business rules

**Property-Based Tests**

-   Verify universal properties across all inputs
-   Test system behavior with randomized data
-   Validate correctness properties defined in this document
-   Ensure comprehensive input coverage through randomization

### Property-Based Testing Configuration

**Framework Selection**: PHPUnit with Eris library for property-based testing in PHP

-   Minimum 100 iterations per property test due to randomization
-   Each property test references its design document property
-   Tag format: **Feature: jsu-website-complete, Property {number}: {property_text}**

**Test Categories**

**Stock Management Properties**

-   FIFO/FEFO algorithm correctness across all stock scenarios
-   Stock reservation and release consistency
-   Stock status calculation accuracy
-   Audit trail completeness for all stock movements

**Cart and Order Properties**

-   Cart calculation accuracy across all operations
-   Order creation and uniqueness validation
-   Payment method validation and processing
-   Stock availability validation during checkout

**User Authentication Properties**

-   Role-based access control validation
-   Password hashing and session management
-   CSRF protection across all forms
-   Permission enforcement for all user types

**Data Validation Properties**

-   Input validation for all forms and APIs
-   File upload validation and processing
-   Database constraint enforcement
-   Business rule validation across all scenarios

### Testing Data Generation

**Smart Generators**

-   Product generators with realistic categories and specifications
-   Stock batch generators with varied entry and expiry dates
-   Order generators with different payment methods and statuses
-   User generators with appropriate roles and permissions

**Edge Case Coverage**

-   Boundary value testing for stock quantities and thresholds
-   Date boundary testing for expiry and payment expiration
-   File size and format boundary testing for uploads
-   Concurrent operation testing for race conditions

### Integration Testing

**External Service Integration**

-   Midtrans payment gateway integration testing
-   File storage system integration testing
-   Email notification system testing
-   Database transaction integrity testing

**End-to-End Workflows**

-   Complete customer purchase journey
-   Admin stock management workflows
-   Staff reporting and notification workflows
-   Payment processing and webhook handling

### Performance Testing

**Load Testing Scenarios**

-   Concurrent user checkout processes
-   High-volume stock updates and calculations
-   Dashboard real-time updates under load
-   File upload and image processing performance

**Caching Validation**

-   Cache hit/miss ratios for dashboard data
-   Cache invalidation correctness
-   Session storage performance
-   Database query optimization validation

### Test Environment Management

**Database State Management**

-   Factory-based test data generation
-   Database transactions for test isolation
-   Seeded data for consistent test scenarios
-   Migration testing for schema changes

**External Service Mocking**

-   Midtrans API response mocking
-   File storage system mocking
-   Email service mocking
-   Time-based testing with frozen time

This comprehensive testing strategy ensures that all correctness properties are validated while maintaining system reliability and performance under various conditions.
