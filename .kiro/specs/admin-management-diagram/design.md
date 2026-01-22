# Design Document - Admin Management Activity Diagram

## Overview

Sistem ini akan menghasilkan serangkaian diagram activity yang menggambarkan alur lengkap manajemen admin untuk website PT Jaya Satwa Unggul. Desain ini mencakup 5 diagram utama yang saling terintegrasi untuk memberikan pandangan komprehensif tentang workflow administratif.

## Architecture

### Diagram Structure

```
Admin Management Diagrams
├── 1. Product Management Flow
├── 2. Stock Management Flow
├── 3. Transaction Management Flow
├── 4. Manual Sales Entry Flow
└── 5. Reporting & Analytics Flow
```

### Integration Points

-   Semua diagram terhubung melalui shared data entities (Product, Order, Stock)
-   Audit trail system mencatat aktivitas lintas semua modul
-   Authentication dan authorization berlaku untuk semua workflow

## Components and Interfaces

### 1. Product Management Component

**Input:** Admin credentials, product data, image files
**Process:** CRUD operations, photo management, validation
**Output:** Updated product catalog, success/error messages

**Key Activities:**

-   Product listing with search/filter
-   Create new product with validation
-   Upload and manage product photos
-   Edit product information
-   Activate/deactivate products

### 2. Stock Management Component

**Input:** Stock data, adjustment requests, configuration settings
**Process:** FIFO/FEFO logic, inventory tracking, alert generation
**Output:** Updated stock levels, alerts, recommendations

**Key Activities:**

-   Add new stock batches
-   Apply FIFO/FEFO consumption logic
-   Generate low stock alerts
-   Manual stock adjustments
-   View stock analytics and trends

### 3. Transaction Management Component

**Input:** Order data, status updates, payment confirmations
**Process:** Order processing, status management, payment handling
**Output:** Updated orders, notifications, reports

**Key Activities:**

-   View transaction list with filters
-   Update order status
-   Confirm payments
-   Process refunds
-   View order details

### 4. Manual Sales Entry Component

**Input:** Customer data, product selections, payment information
**Process:** Offline sales recording, stock validation, audit logging
**Output:** New orders, updated stock, audit records

**Key Activities:**

-   Create manual sales entry
-   Validate product availability
-   Process stock deduction
-   Edit/delete manual entries
-   Maintain audit trail

### 5. Reporting & Analytics Component

**Input:** Date ranges, filter criteria, report parameters
**Process:** Data aggregation, analysis, visualization
**Output:** Reports, charts, downloadable files

**Key Activities:**

-   Generate sales reports by period
-   Analyze product performance
-   View stock analytics
-   Export reports
-   Display interactive dashboards

## Data Models

### Core Entities

```
Product {
  id, code, name, category, price, is_active
  photos[], stock_batches[]
}

StockBatch {
  id, product_id, quantity, entry_date, expiry_date
}

Order {
  id, order_number, customer_info, payment_status
  is_manual_entry, created_by, order_items[]
}

AuditLog {
  id, user_id, action, entity_type, entity_id
  old_values, new_values, timestamp
}
```

### Workflow States

```
Product States: draft → active → inactive
Order States: pending → processing → completed/cancelled
Payment States: pending → paid → refunded
Stock States: available → reserved → consumed
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

Property 1: Complete module representation
_For any_ generated admin management diagram set, all five core modules (Product Management, Stock Management, Transaction Management, Manual Sales Entry, Reporting & Analytics) should be represented
**Validates: Requirements 1.1**

Property 2: Product management workflow completeness
_For any_ product management diagram, all CRUD operations (Create, Read, Update, Delete), photo management workflows, and category handling processes should be present
**Validates: Requirements 1.2**

Property 3: Stock management workflow completeness
_For any_ stock management diagram, FIFO/FEFO logic decision points, stock adjustment workflows, and low stock alert mechanisms should be included
**Validates: Requirements 1.3**

Property 4: Transaction management workflow completeness
_For any_ transaction management diagram, order processing workflows, status update mechanisms, and payment confirmation processes should be represented
**Validates: Requirements 1.4**

Property 5: Manual sales workflow completeness
_For any_ manual sales diagram, offline sales entry processes, stock validation steps, and audit trail mechanisms should be present
**Validates: Requirements 1.5**

Property 6: Product listing interface completeness
_For any_ product management diagram, the initial access point should include search capabilities and filter mechanisms
**Validates: Requirements 2.1**

Property 7: Product creation workflow validation
_For any_ product creation workflow in the diagram, validation steps for required fields and save operations should be represented
**Validates: Requirements 2.2**

Property 8: Photo management workflow completeness
_For any_ photo management workflow, multi-image handling and primary photo selection processes should be shown
**Validates: Requirements 2.3**

Property 9: Product update integrity preservation
_For any_ product update workflow, data integrity checks and timestamp update operations should be represented
**Validates: Requirements 2.4**

Property 10: Product deactivation workflow effects
_For any_ product deactivation workflow, the process should show prevention of new orders while preserving historical data
**Validates: Requirements 2.5**

Property 11: Stock addition data completeness
_For any_ stock addition workflow, entry date, expiry date, and quantity fields should be captured in the process
**Validates: Requirements 3.1**

Property 12: Stock consumption logic representation
_For any_ stock consumption workflow, both FIFO and FEFO decision points should be represented based on configuration
**Validates: Requirements 3.2**

Property 13: Low stock alert generation
_For any_ stock monitoring workflow, low stock detection and restock recommendation processes should be shown
**Validates: Requirements 3.3**

Property 14: Manual stock adjustment audit trail
_For any_ manual stock adjustment workflow, audit trail creation and quantity update operations should be represented
**Validates: Requirements 3.4**

Property 15: Stock analytics display completeness
_For any_ stock analytics workflow, current levels, trends, and expiring products should be displayed
**Validates: Requirements 3.5**

Property 16: Transaction list interface features
_For any_ transaction list workflow, filtering and pagination elements should be represented
**Validates: Requirements 4.1**

Property 17: Order status update validation
_For any_ order status update workflow, validation steps and stakeholder notification processes should be shown
**Validates: Requirements 4.2**

Property 18: Payment confirmation workflow completeness
_For any_ payment confirmation workflow, status updates and timestamp recording should be represented
**Validates: Requirements 4.3**

Property 19: Order detail information completeness
_For any_ order detail display workflow, complete customer and product information should be shown
**Validates: Requirements 4.4**

Property 20: Refund processing workflow completeness
_For any_ refund processing workflow, stock restoration and financial record updates should be represented
**Validates: Requirements 4.5**

Property 21: Manual sale creation validation
_For any_ manual sale creation workflow, customer information validation and product availability checks should be shown
**Validates: Requirements 5.1**

Property 22: Product selection stock validation
_For any_ product selection workflow in manual sales, stock level checking and overselling prevention should be represented
**Validates: Requirements 5.2**

Property 23: Manual sale completion workflow
_For any_ manual sale completion workflow, FEFO logic application and order record creation should be shown
**Validates: Requirements 5.3**

Property 24: Manual sale editing workflow
_For any_ manual sale editing workflow, stock level adjustments and audit trail maintenance should be represented
**Validates: Requirements 5.4**

Property 25: Manual sale deletion workflow
_For any_ manual sale deletion workflow, stock restoration and deletion action logging should be shown
**Validates: Requirements 5.5**

Property 26: Sales report time period options
_For any_ sales reporting workflow, multiple time period options (daily, weekly, monthly, yearly) should be represented
**Validates: Requirements 6.1**

Property 27: Sales analytics data source inclusion
_For any_ sales analytics generation workflow, both online and manual sales data sources should be included
**Validates: Requirements 6.2**

Property 28: Product performance display completeness
_For any_ product performance workflow, best-selling products ranking and trend components should be shown
**Validates: Requirements 6.3**

Property 29: Stock report analysis completeness
_For any_ stock report analysis workflow, inventory levels, turnover rates, and expiry warnings should be displayed
**Validates: Requirements 6.4**

Property 30: Report export workflow completeness
_For any_ report export workflow, export processes and standard format options (CSV, PDF) should be shown
**Validates: Requirements 6.5**

Property 31: CRUD operation audit logging
_For any_ CRUD operation workflow, audit logging steps with user, timestamp, and change details should be represented
**Validates: Requirements 7.1**

Property 32: Audit log display features
_For any_ audit log display workflow, chronological ordering and filtering capabilities should be represented
**Validates: Requirements 7.2**

Property 33: Stock change logging completeness
_For any_ stock level change workflow, logging of reason, quantity, and responsible user should be shown
**Validates: Requirements 7.3**

Property 34: Payment status change logging
_For any_ payment status change workflow, transition logging and authorization details should be represented
**Validates: Requirements 7.4**

Property 35: Audit report generation completeness
_For any_ audit report generation workflow, comprehensive activity summary processes should be shown
**Validates: Requirements 7.5**

<function_calls>
<invoke name="prework">
<parameter name="featureName">admin-management-diagram

## Error Handling

### Validation Errors

-   Invalid input data should trigger clear error messages
-   Missing required fields should prevent workflow progression
-   Stock availability conflicts should display alternative options

### System Errors

-   Database connection failures should show retry mechanisms
-   File upload errors should provide fallback options
-   Network timeouts should trigger automatic retry logic

### User Errors

-   Unauthorized access attempts should redirect to login
-   Insufficient permissions should display appropriate messages
-   Concurrent modification conflicts should show merge options

## Testing Strategy

### Dual Testing Approach

The system will use both unit testing and property-based testing approaches:

**Unit Testing:**

-   Specific workflow examples and edge cases
-   Integration points between diagram components
-   Error condition handling

**Property-Based Testing:**

-   Universal properties across all diagram workflows
-   Completeness validation for all required elements
-   Consistency checks across related diagrams

**Property-Based Testing Requirements:**

-   Use a property-based testing library for the target language (JavaScript/TypeScript with fast-check)
-   Configure each property-based test to run a minimum of 100 iterations
-   Tag each property-based test with format: '**Feature: admin-management-diagram, Property {number}: {property_text}**'
-   Each correctness property must be implemented by a single property-based test

### Testing Framework

-   **Unit Tests:** Jest for specific examples and integration testing
-   **Property Tests:** fast-check for universal property validation
-   **Visual Tests:** Automated diagram validation for completeness and accuracy
