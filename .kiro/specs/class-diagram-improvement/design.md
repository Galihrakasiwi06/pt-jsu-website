# Design Document

## Overview

This design document outlines the approach for creating a clean, well-organized class diagram for the PT Jaya Satwa Unggul e-commerce system. The design will transform the existing cluttered diagram into a professional UML-compliant visualization that clearly shows all entity relationships, proper cardinalities, and logical groupings.

The improved class diagram will serve as the primary architectural reference for the system, making it easier for developers, architects, and stakeholders to understand the system structure and component interactions.

## Architecture

### Layout Strategy

The class diagram will use a **sectioned layout approach** with the following organization:

1. **Horizontal Sections**: Different functional areas arranged from left to right
2. **Vertical Grouping**: Related classes grouped vertically within each section
3. **Relationship Flow**: Connections designed to flow naturally with minimal crossing lines
4. **Color Coding**: Each functional area will have a distinct color scheme

### Section Organization

```
[User Management] → [Product Management] → [Order Management] → [Payment Management]
        ↓                    ↓                     ↓                    ↓
[Notification System] → [Stock Management] → [Audit & Logging] → [System Components]
```

## Components and Interfaces

### 1. User Management Section

**Location**: Top-left section
**Color Scheme**: Yellow/Orange tones
**Classes**:

- `User` (base class)
- `Admin` (inherits from User)
- `Customer` (inherits from User)
- `Staff` (inherits from User)

**Key Relationships**:

- User → Admin (inheritance)
- User → Customer (inheritance)
- User → Staff (inheritance)
- User → Notification (1:\*)

### 2. Product Management Section

**Location**: Top-center section
**Color Scheme**: Blue tones
**Classes**:

- `Product` (central class)
- `ProductPhoto`

**Key Relationships**:

- Product → ProductPhoto (1:\*)
- Product → StockBatch (1:\*)
- Product → OrderItem (1:\*)

### 3. Order Management Section

**Location**: Top-right section
**Color Scheme**: Green tones
**Classes**:

- `Order`
- `OrderItem`

**Key Relationships**:

- Customer → Order (1:\*)
- Order → OrderItem (1:\*)
- OrderItem → Product (\*:1)

### 4. Payment Management Section

**Location**: Far-right section
**Color Scheme**: Orange tones
**Classes**:

- `Payment`

**Key Relationships**:

- Order → Payment (1:\*)

### 5. Stock Management Section

**Location**: Bottom-center section
**Color Scheme**: Red/Pink tones
**Classes**:

- `StockBatch`
- `StockReport`
- `StockMovementLog`

**Key Relationships**:

- Product → StockBatch (1:\*)
- Product → StockReport (1:\*)
- User → StockReport (1:\*) [reported_by]
- User → StockReport (1:\*) [acknowledged_by]

### 6. Notification System Section

**Location**: Bottom-left section
**Color Scheme**: Purple tones
**Classes**:

- `Notification`

**Key Relationships**:

- User → Notification (1:\*)

### 7. Audit & Logging Section

**Location**: Bottom-right section
**Color Scheme**: Gray tones
**Classes**:

- `SalesAuditLog`
- `PaymentAuditLog`

**Key Relationships**:

- Order → SalesAuditLog (1:\*)
- Payment → PaymentAuditLog (1:\*)

## Data Models

### Class Attribute Standards

Each class will follow this structure:

```
ClassName
─────────────────
- id: int [PK]
- attribute1: type
- attribute2: type
+ timestamps
─────────────────
+ method1(): returnType
+ method2(): returnType
+ relationship(): RelationType
```

### Key Classes with Detailed Attributes

#### User Class

```
User
─────────────────
- id: int [PK]
- name: string
- email: string
- password: string
- avatar: string
- role: string
- email_verified_at: datetime
- created_at: datetime
- updated_at: datetime
─────────────────
+ login(): boolean
+ logout(): void
+ updateProfile(): boolean
+ notifications(): HasMany
+ stockReports(): HasMany
+ acknowledgedReports(): HasMany
```

#### Product Class

```
Product
─────────────────
- id: int [PK]
- code: string
- name: string
- feed_type: string
- crude_protein: string
- target_livestock: string
- form: string
- price: decimal
- description: text
- image: string
- category: string
- is_active: boolean
- stock_threshold: int
- created_at: datetime
- updated_at: datetime
─────────────────
+ updatePrice(): boolean
+ updateStock(): boolean
+ activate(): void
+ deactivate(): void
+ stockBatches(): HasMany
+ orderItems(): HasMany
+ photos(): HasMany
+ primaryPhoto(): HasOne
+ stockReports(): HasMany
+ getTotalStockAttribute(): int
+ getStockStatusAttribute(): string
```

#### Order Class

```
Order
─────────────────
- id: int [PK]
- order_number: string
- customer_name: string
- customer_phone: string
- customer_address: text
- total_amount: decimal
- payment_method: string
- payment_status: string
- order_status: string
- is_manual_entry: boolean
- period_type: string
- created_by: int [FK]
- paid_at: datetime
- payment_expired_at: datetime
- created_at: datetime
- updated_at: datetime
─────────────────
+ calculateTotal(): decimal
+ updateStatus(): boolean
+ cancel(): boolean
+ processPayment(): boolean
+ generateInvoice(): string
+ markAsPaid(): void
+ orderItems(): HasMany
+ creator(): BelongsTo
+ auditLogs(): HasMany
```

### Relationship Specifications

#### Inheritance Relationships

- User → Admin (IS-A)
- User → Customer (IS-A)
- User → Staff (IS-A)

#### Association Relationships

- Customer → Order (1:\*) "places"
- Order → OrderItem (1:\*) "contains"
- OrderItem → Product (\*:1) "references"
- Product → StockBatch (1:\*) "has"
- Product → ProductPhoto (1:\*) "has"
- Product → StockReport (1:\*) "generates"
- User → Notification (1:\*) "receives"
- User → StockReport (1:\*) "reports" [reported_by]
- User → StockReport (1:\*) "acknowledges" [acknowledged_by]
- Order → Payment (1:\*) "has"

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

<function_calls>
<invoke name="prework">
<parameter name="featureName">class-diagram-improvement

### Property Reflection

After reviewing the prework analysis, I identified several areas where properties can be consolidated:

**Consolidation Opportunities:**

- Properties 1.1, 1.2, 1.4 can be combined into a comprehensive "Section Organization" property
- Properties 2.1-2.5 are specific examples that should remain separate for clarity
- Properties 3.1-3.6 can be grouped into "Class Content Accuracy" properties
- Properties 4.1-4.4 can be combined into "UML Compliance" properties
- Properties 6.1-6.5 can be consolidated into "Visual Quality" properties

### Converting EARS to Properties

Based on the prework analysis, here are the testable correctness properties:

**Property 1: Section Organization Consistency**
_For any_ functional area in the class diagram, all classes within that area should have consistent color coding, proper section headers, and be positioned within the designated section boundaries
**Validates: Requirements 1.1, 1.2, 1.4**

**Property 2: Relationship Line Optimization**
_For any_ class diagram layout, the number of crossing relationship lines should be minimized and remain below an acceptable threshold for readability
**Validates: Requirements 1.3, 6.4**

**Property 3: Spacing Consistency**
_For any_ pair of adjacent classes in the diagram, the spacing between them should meet minimum readability standards and follow consistent alignment rules
**Validates: Requirements 1.5, 6.2**

**Property 4: Cardinality Completeness**
_For any_ relationship line in the diagram, it should include proper cardinality indicators (1, \*, 0..1) at both ends
**Validates: Requirements 2.6**

**Property 5: UML Notation Compliance**
_For any_ relationship in the diagram, it should use the correct UML notation (solid lines for associations, hollow arrows for inheritance) according to the relationship type
**Validates: Requirements 2.7, 4.2**

**Property 6: Class Content Accuracy**
_For any_ class in the diagram, it should contain all key attributes from the corresponding Laravel model with correct data types and visibility indicators
**Validates: Requirements 3.1, 3.2, 3.5**

**Property 7: Primary Key Identification**
_For any_ class with an id field, the id field should be marked with [PK] or equivalent primary key notation
**Validates: Requirements 3.3**

**Property 8: Method Completeness**
_For any_ class in the diagram, it should include important methods from the corresponding Laravel model, including relationship methods (hasMany, belongsTo, hasOne)
**Validates: Requirements 3.4, 3.6**

**Property 9: UML Class Structure**
_For any_ class in the diagram, it should follow standard UML notation with exactly three sections (class name, attributes, methods) in the correct order
**Validates: Requirements 4.1**

**Property 10: Relationship Labeling**
_For any_ association relationship in the diagram, it should include descriptive labels where appropriate to clarify the relationship meaning
**Validates: Requirements 4.3**

**Property 11: Visual Consistency**
_For any_ text element in the diagram, it should use consistent font sizes and styles throughout the diagram
**Validates: Requirements 4.4**

**Property 12: Canvas Optimization**
_For any_ class diagram, the canvas size should be appropriate to accommodate all classes without overcrowding, and all text should meet minimum readability standards
**Validates: Requirements 6.1, 6.3**

**Property 13: Color Accessibility**
_For any_ color combination used in the diagram, it should provide good contrast ratios that meet accessibility standards
**Validates: Requirements 6.5**

## Error Handling

### Diagram Validation Errors

1. **Missing Relationships**: If required relationships are missing, the validation should identify which specific relationships need to be added
2. **Incorrect Cardinalities**: If cardinality indicators are wrong or missing, the validation should specify the correct cardinalities
3. **Layout Issues**: If classes are positioned incorrectly or spacing is inadequate, the validation should provide specific positioning guidance
4. **UML Compliance Issues**: If notation doesn't follow UML standards, the validation should specify the correct notation to use

### File Format Errors

1. **Invalid DrawIO Format**: If the diagram file is corrupted or invalid, provide clear error messages about the specific format issues
2. **Missing Elements**: If required diagram elements are missing, specify exactly which elements need to be added
3. **Coordinate Issues**: If class positions are invalid or cause overlaps, provide specific coordinate corrections

## Testing Strategy

### Dual Testing Approach

The testing strategy will use both **unit tests** and **property-based tests** to ensure comprehensive validation:

**Unit Tests** will verify:

- Specific examples of required relationships (User→Admin inheritance, Product→StockBatch association)
- Presence of required section headers
- Existence of specific classes (User, Product, Order, etc.)
- Correct placement of specific elements

**Property-Based Tests** will verify:

- Universal properties across all classes (consistent formatting, proper UML notation)
- Relationship completeness across all entity pairs
- Visual consistency across all diagram elements
- Layout optimization across all possible arrangements

### Property Test Configuration

Each property test will:

- Run minimum 100 iterations to ensure comprehensive coverage
- Generate various diagram configurations to test universal properties
- Use the **fast-check** library for JavaScript-based property testing
- Tag each test with: **Feature: class-diagram-improvement, Property {number}: {property_text}**

### Test Implementation Framework

**Testing Library**: fast-check (JavaScript property-based testing)
**Unit Testing**: Jest for specific example validation
**Diagram Parsing**: Custom DrawIO XML parser for extracting diagram elements
**Validation Engine**: Custom validation functions for UML compliance and relationship verification

### Test Categories

1. **Structure Tests**: Verify diagram structure and organization
2. **Content Tests**: Verify class attributes, methods, and relationships
3. **Visual Tests**: Verify layout, spacing, and visual consistency
4. **Compliance Tests**: Verify UML standard compliance
5. **Completeness Tests**: Verify all required elements are present
