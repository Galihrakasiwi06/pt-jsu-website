# Design Document - PT Jaya Satwa Unggul Website

## Overview

Website PT Jaya Satwa Unggul adalah aplikasi web e-commerce berbasis Laravel untuk penjualan pakan ternak. Sistem ini menyediakan katalog produk responsif, keranjang belanja, pembayaran QRIS, panel administrasi, modul analitik untuk penjualan dan stok dengan manajemen FIFO/FEFO, serta fitur pelaporan interaktif multi-periode dan input penjualan manual untuk manajemen data yang lebih komprehensif.

## Architecture

### System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                        Frontend Layer                        │
│  (Blade Templates + Tailwind CSS + Alpine.js + Chart.js)   │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                     Application Layer                        │
│              (Laravel Controllers + Services)                │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                      Business Logic Layer                    │
│         (Models + Repositories + FIFO/FEFO Logic)           │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                        Data Layer                            │
│                    (MySQL Database)                          │
└─────────────────────────────────────────────────────────────┘
```

### Technology Stack

-   **Backend**: Laravel 11.x (PHP 8.2+)
-   **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
-   **Database**: MySQL 8.0+
-   **Charts**: Chart.js 4.x
-   **Authentication**: Laravel Breeze/Sanctum
-   **Payment**: QRIS Static QR Code

## Components and Interfaces

### 1. Public Website Components

#### HomeController

-   `index()`: Display homepage with company profile, featured products
-   `about()`: Display about us page with vision, mission, history
-   `contact()`: Display contact information

#### ProductController

-   `index()`: List all products with filtering and search
-   `show($id)`: Display single product details
-   `filterByCategory($category)`: Filter products by feed category

#### CartController

-   `index()`: Display shopping cart
-   `add(Request $request)`: Add product to cart
-   `update(Request $request, $id)`: Update cart item quantity
-   `remove($id)`: Remove item from cart
-   `clear()`: Clear entire cart

#### CheckoutController

-   `index()`: Display checkout page
-   `process(Request $request)`: Process order and show QRIS payment
-   `confirm(Request $request)`: Confirm payment completion

### 2. Admin Panel Components

#### Admin\DashboardController

-   `index()`: Display admin dashboard with key metrics

#### Admin\ProductController

-   `index()`: List all products
-   `create()`: Show create product form
-   `store(Request $request)`: Save new product
-   `edit($id)`: Show edit product form
-   `update(Request $request, $id)`: Update product
-   `destroy($id)`: Delete product

#### Admin\StockController

-   `index()`: Display stock management page
-   `addStock(Request $request)`: Add stock with entry and expiry dates
-   `adjustStock(Request $request, $id)`: Adjust stock quantity
-   `lowStock()`: Display products with low stock

#### Admin\TransactionController

-   `index()`: List all transactions
-   `show($id)`: Display transaction details
-   `updateStatus(Request $request, $id)`: Update order status
-   `confirmPayment(Request $request, $id)`: Mark payment as received (pending → paid)
-   `getPaymentHistory($id)`: Get payment status change history from audit logs

#### Admin\AnalyticsController

-   `sales()`: Display sales analytics with charts
-   `stock()`: Display stock analytics
-   `fifoFefo()`: Display FIFO/FEFO tracking

#### Admin\SalesReportController

-   `index()`: Display interactive sales reporting dashboard
-   `getYearlySales(Request $request)`: Get sales data grouped by year
-   `getMonthlySales(Request $request)`: Get sales data grouped by month for selected year
-   `getWeeklySales(Request $request)`: Get sales data grouped by week for selected month
-   `getDailySales(Request $request)`: Get sales data grouped by day for selected period
-   `exportReport(Request $request)`: Export sales report to PDF or Excel

#### Admin\ManualSalesController

-   `index()`: List all manual sales entries
-   `create()`: Show manual sales entry form
-   `store(Request $request)`: Save new manual sales entry
-   `edit($id)`: Show edit form for manual sales entry
-   `update(Request $request, $id)`: Update manual sales entry
-   `destroy($id)`: Delete manual sales entry (with stock adjustment)

### 3. Services

#### CartService

-   `addToCart($productId, $quantity, $packageSize)`: Add product to session cart
-   `getCartItems()`: Retrieve cart items with product details
-   `calculateTotal()`: Calculate cart total
-   `clearCart()`: Empty cart after checkout

#### StockService

-   `deductStock($productId, $quantity, $method)`: Deduct stock using FIFO or FEFO
-   `addStock($productId, $quantity, $entryDate, $expiryDate)`: Add stock batch
-   `getNextBatch($productId, $method)`: Get next batch to consume
-   `checkLowStock()`: Identify products below threshold

#### AnalyticsService

-   `getDailySales($startDate, $endDate)`: Get daily sales data
-   `getMonthlySales($year)`: Get monthly sales data
-   `getBestSellingProducts($limit)`: Get top selling products
-   `getTotalRevenue($startDate, $endDate)`: Calculate total revenue
-   `getStockTrends()`: Calculate stock movement trends
-   `getExpiringProducts($days)`: Get products expiring within days

#### SalesReportService

-   `getYearlySalesData($startYear, $endYear)`: Aggregate sales by year with comparisons
-   `getMonthlySalesData($year)`: Aggregate sales by month for specific year
-   `getWeeklySalesData($year, $month)`: Aggregate sales by week for specific month
-   `getDailySalesData($startDate, $endDate)`: Aggregate sales by day for date range
-   `calculateGrowthRate($current, $previous)`: Calculate percentage growth
-   `formatChartData($data, $period)`: Format data for Chart.js visualization

#### ManualSalesService

-   `createManualSale($data)`: Create manual sales entry with validation
-   `updateManualSale($id, $data)`: Update existing manual sale
-   `deleteManualSale($id)`: Delete manual sale and restore stock
-   `validateManualSaleData($data)`: Validate manual sales input
-   `adjustStockForManualSale($orderItems)`: Deduct stock using FIFO/FEFO
-   `restoreStockForManualSale($orderItems)`: Restore stock when deleting manual sale

## Data Models

### Product Model

```php
- id: bigint (PK)
- code: string (unique) // e.g., "SIL-B", "KOM"
- name: string
- feed_type: string
- crude_protein: string // e.g., "11-12%"
- target_livestock: string
- form: string
- price: decimal(10,2)
- description: text (nullable)
- category: enum('silase', 'complete_feed', 'konsentrat_fermentasi', 'konsentrat_serbuk', 'suplemen')
- is_active: boolean
- created_at: timestamp
- updated_at: timestamp

Relationships:
- hasMany(StockBatch)
- hasMany(OrderItem)
```

### StockBatch Model

```php
- id: bigint (PK)
- product_id: bigint (FK)
- quantity: integer
- entry_date: date
- expiry_date: date (nullable)
- package_size: enum('7kg', '20kg', '40kg', '50kg')
- created_at: timestamp
- updated_at: timestamp

Relationships:
- belongsTo(Product)
```

### Order Model

```php
- id: bigint (PK)
- order_number: string (unique)
- customer_name: string
- customer_phone: string
- customer_address: text
- total_amount: decimal(12,2)
- payment_method: enum('qris', 'cash', 'transfer', 'other')
- payment_status: enum('pending', 'paid', 'failed')
- order_status: enum('pending', 'processing', 'completed', 'cancelled')
- qris_merchant_name: string (nullable)
- qris_nmid: string (nullable)
- is_manual_entry: boolean (default: false)
- manual_entry_notes: text (nullable)
- created_by: bigint (FK to users, nullable)
- paid_at: timestamp (nullable)
- created_at: timestamp
- updated_at: timestamp

Relationships:
- hasMany(OrderItem)
- hasMany(SalesAuditLog)
- belongsTo(User, 'created_by')
```

### OrderItem Model

```php
- id: bigint (PK)
- order_id: bigint (FK)
- product_id: bigint (FK)
- product_name: string
- product_code: string
- quantity: integer
- package_size: string
- unit_price: decimal(10,2)
- subtotal: decimal(12,2)
- created_at: timestamp
- updated_at: timestamp

Relationships:
- belongsTo(Order)
- belongsTo(Product)
```

### User Model (Admin)

```php
- id: bigint (PK)
- name: string
- email: string (unique)
- password: string (hashed)
- role: enum('admin', 'super_admin')
- created_at: timestamp
- updated_at: timestamp
```

### CompanyProfile Model

```php
- id: bigint (PK)
- company_name: string
- vision: text
- mission: text
- history: text
- address: text
- phone: string
- email: string
- whatsapp: string
- created_at: timestamp
- updated_at: timestamp
```

### SalesAuditLog Model

```php
- id: bigint (PK)
- order_id: bigint (FK)
- user_id: bigint (FK)
- action: enum('created', 'updated', 'deleted', 'status_changed')
- old_values: json (nullable)
- new_values: json (nullable)
- ip_address: string (nullable)
- user_agent: string (nullable)
- created_at: timestamp

Relationships:
- belongsTo(Order)
- belongsTo(User)
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Acceptance Criteria Testing Prework

1.1 WHEN a visitor accesses the homepage THEN the JSU System SHALL display company profile, vision, mission, history, banner photos, and company advantages
Thoughts: This is about what content should be present on a specific page. We can test that the homepage contains all required elements.
Testable: yes - example

1.2 WHEN the homepage loads THEN the JSU System SHALL display featured products from the catalog
Thoughts: This is testing that featured products appear on the homepage. We can verify that the homepage query returns products and they are rendered.
Testable: yes - property

1.3 WHEN the homepage is accessed from any device THEN the JSU System SHALL render a responsive layout that adapts to desktop, laptop, tablet, and mobile screen sizes
Thoughts: This is about responsive design which involves CSS and viewport behavior. This is difficult to test programmatically without browser automation.
Testable: no

1.4 WHEN the homepage loads THEN the JSU System SHALL display a navigation menu containing Home, Produk, Tentang Kami, Kontak, and Login Admin links
Thoughts: This is testing that specific navigation elements exist on the page.
Testable: yes - example

1.5 WHEN the navigation menu is displayed THEN the JSU System SHALL present a clean and professional design
Thoughts: "Clean and professional" is subjective and not measurable.
Testable: no

2.1 WHEN a customer accesses the product catalog THEN the JSU System SHALL display all 17 products with their complete specifications
Thoughts: This tests that all products are retrieved and displayed with required fields. We can verify the count and presence of all specification fields.
Testable: yes - property

2.2 WHEN displaying product information THEN the JSU System SHALL show packaging options of 7 kg, 20 kg, 40 kg, and 50 kg
Thoughts: This tests that packaging options are available for products.
Testable: yes - example

2.3 WHEN displaying fermented feed products THEN the JSU System SHALL indicate weight reduction of 0.2-0.8 kg
Thoughts: This tests that fermented feed products have a specific attribute displayed.
Testable: yes - property

2.4 WHEN displaying custom concentrate information THEN the JSU System SHALL show minimum order of 500 kg
Thoughts: This is testing that specific information is displayed for custom orders.
Testable: yes - example

2.5 WHEN a customer filters products THEN the JSU System SHALL organize products by category
Thoughts: This tests that filtering returns only products matching the selected category. We can test with random categories.
Testable: yes - property

3.1 WHEN the website is displayed THEN the JSU System SHALL show a floating cart button with yellow color (#FFD400)
Thoughts: This tests that a specific UI element exists with specific styling.
Testable: yes - example

3.2 WHEN the cart button is rendered THEN the JSU System SHALL apply rounded corners and modern styling
Thoughts: "Modern styling" is subjective, but rounded corners can be verified.
Testable: no

3.3 WHEN the website is accessed on mobile devices THEN the JSU System SHALL display the cart button as a floating element
Thoughts: This requires viewport testing which is difficult without browser automation.
Testable: no

3.4 WHEN a customer clicks the cart button THEN the JSU System SHALL navigate to the shopping cart page
Thoughts: This tests navigation behavior which can be verified through route testing.
Testable: yes - example

3.5 WHEN products are added to cart THEN the JSU System SHALL update the cart button badge with item count
Thoughts: This tests that adding items updates the cart count. We can test with random quantities.
Testable: yes - property

4.1 WHEN a customer proceeds to checkout THEN the JSU System SHALL display the QRIS payment option with merchant name
Thoughts: This tests that specific payment information is displayed at checkout.
Testable: yes - example

4.2 WHEN QRIS payment is selected THEN the JSU System SHALL display the QR code image with NMID and merchant code
Thoughts: This tests that QRIS details are shown when payment method is selected.
Testable: yes - example

4.3 WHEN a customer completes QRIS payment THEN the JSU System SHALL save the transaction record to the database
Thoughts: This tests that completing payment creates a database record. We can test with random order data.
Testable: yes - property

4.4 WHEN transaction is saved THEN the JSU System SHALL store customer information, product details, total amount, payment method, and transaction timestamp
Thoughts: This tests that all required fields are saved in the transaction. We can verify field presence for any transaction.
Testable: yes - property

4.5 WHEN payment confirmation is received THEN the JSU System SHALL update the order status to paid
Thoughts: This tests state transition from pending to paid. We can test with random orders.
Testable: yes - property

5.1 WHEN an administrator accesses the login page THEN the JSU System SHALL display authentication form
Thoughts: This tests that the login page contains required form elements.
Testable: yes - example

5.2 WHEN valid credentials are submitted THEN the JSU System SHALL authenticate the administrator
Thoughts: This tests authentication logic with valid credentials.
Testable: yes - property

5.3 WHEN an administrator accesses product management THEN the JSU System SHALL provide CRUD operations
Thoughts: This tests that all CRUD endpoints exist and function correctly.
Testable: yes - property

5.4 WHEN an administrator manages stock THEN the JSU System SHALL allow stock quantity updates with dates
Thoughts: This tests stock update functionality with entry and expiry date tracking.
Testable: yes - property

5.5 WHEN an administrator views transactions THEN the JSU System SHALL display all customer orders
Thoughts: This tests that transaction list retrieves all orders.
Testable: yes - property

5.6 WHEN an administrator updates prices THEN the JSU System SHALL save new prices and apply them
Thoughts: This tests price update functionality. We can verify with random price values.
Testable: yes - property

5.7 WHEN an administrator manages categories THEN the JSU System SHALL allow creation and modification
Thoughts: This tests category management CRUD operations.
Testable: yes - property

6.1 WHEN an administrator accesses sales analytics THEN the JSU System SHALL display daily and monthly sales charts
Thoughts: This tests that analytics page renders charts with sales data.
Testable: yes - example

6.2 WHEN sales data is visualized THEN the JSU System SHALL show best-selling products ranked by quantity
Thoughts: This tests that products are correctly ranked by sales quantity. We can verify sorting logic.
Testable: yes - property

6.3 WHEN sales analytics loads THEN the JSU System SHALL calculate and display total revenue
Thoughts: This tests revenue calculation accuracy. We can verify with random transaction data.
Testable: yes - property

6.4 WHEN the administrator selects a date range THEN the JSU System SHALL filter sales data accordingly
Thoughts: This tests date range filtering returns only transactions within range.
Testable: yes - property

6.5 WHEN sales charts are rendered THEN the JSU System SHALL use responsive chart layouts
Thoughts: This is about responsive design which is difficult to test programmatically.
Testable: no

7.1 WHEN an administrator accesses stock analytics THEN the JSU System SHALL display products with low stock
Thoughts: This tests that low stock detection correctly identifies products below threshold.
Testable: yes - property

7.2 WHEN low stock is detected THEN the JSU System SHALL provide restock recommendations
Thoughts: This tests that restock recommendations are generated based on sales velocity.
Testable: yes - property

7.3 WHEN stock analytics loads THEN the JSU System SHALL show stock trends over time
Thoughts: This tests that stock trend calculation works correctly.
Testable: yes - property

7.4 WHEN stock data is displayed THEN the JSU System SHALL indicate current quantity, minimum threshold, and reorder point
Thoughts: This tests that stock display includes all required fields.
Testable: yes - property

7.5 WHEN stock movements occur THEN the JSU System SHALL update analytics in real-time
Thoughts: "Real-time" is vague and depends on implementation. We can test that analytics reflect recent changes.
Testable: yes - property

8.1 WHEN stock is added to inventory THEN the JSU System SHALL record the entry date for FIFO tracking
Thoughts: This tests that adding stock saves entry date. We can verify with random stock additions.
Testable: yes - property

8.2 WHEN stock is added to inventory THEN the JSU System SHALL record the expiry date for FEFO tracking
Thoughts: This tests that adding stock saves expiry date when provided.
Testable: yes - property

8.3 WHEN a sale occurs THEN the JSU System SHALL deduct stock using FIFO logic
Thoughts: This tests that stock deduction follows FIFO order (earliest entry first). We can test with multiple batches.
Testable: yes - property

8.4 WHEN products have expiry dates THEN the JSU System SHALL prioritize FEFO logic
Thoughts: This tests that when expiry dates exist, nearest expiry is consumed first.
Testable: yes - property

8.5 WHEN an administrator views FIFO/FEFO analytics THEN the JSU System SHALL display products sorted by dates
Thoughts: This tests that the analytics page correctly sorts batches.
Testable: yes - property

8.6 WHEN products are approaching expiry THEN the JSU System SHALL highlight them in the expiry warning list
Thoughts: This tests that products expiring soon are identified and flagged.
Testable: yes - property

8.7 WHEN stock rotation is displayed THEN the JSU System SHALL show which batches will be consumed next
Thoughts: This tests that the system correctly predicts next batch consumption order.
Testable: yes - property

9.1 WHEN the backend is implemented THEN the JSU System SHALL use Laravel PHP framework
Thoughts: This is about technology choice, not functional behavior.
Testable: no

9.2 WHEN the frontend is implemented THEN the JSU System SHALL use HTML with Tailwind CSS or Bootstrap
Thoughts: This is about technology choice, not functional behavior.
Testable: no

9.3 WHEN data persistence is required THEN the JSU System SHALL use MySQL database
Thoughts: This is about technology choice, not functional behavior.
Testable: no

9.4 WHEN charts are rendered THEN the JSU System SHALL use Chart.js library
Thoughts: This is about technology choice, not functional behavior.
Testable: no

9.5 WHEN the database is initialized THEN the JSU System SHALL contain all 17 products
Thoughts: This tests that database seeding creates all required products.
Testable: yes - example

### Property Reflection

After reviewing all testable properties, I identify the following consolidations:

-   Properties 5.3 and 5.7 (CRUD operations for products and categories) can be combined into a general CRUD property
-   Properties 8.3 and 8.4 (FIFO and FEFO logic) are complementary and should remain separate as they test different algorithms
-   Properties 6.2 and 6.3 (best-selling products and revenue calculation) test different aspects and should remain separate
-   Properties 7.1, 7.2, 7.3, 7.4, 7.5 all test different aspects of stock analytics and should remain separate

### Correctness Properties

**Property 1: Featured products display**
_For any_ homepage request, the system should return and display at least one featured product from the active product catalog
**Validates: Requirements 1.2**

**Property 2: Complete product specifications**
_For any_ product in the catalog, when displayed, all required specification fields (name, feed type, crude protein, target livestock, form, price) should be present and non-empty
**Validates: Requirements 2.1**

**Property 3: Fermented feed weight indication**
_For any_ product with category "konsentrat_fermentasi", the product display should include weight reduction information of 0.2-0.8 kg
**Validates: Requirements 2.3**

**Property 4: Category filtering accuracy**
_For any_ selected category filter, all returned products should belong to that category and no products from other categories should be included
**Validates: Requirements 2.5**

**Property 5: Cart count accuracy**
_For any_ cart state, the cart button badge count should equal the sum of quantities of all items in the cart
**Validates: Requirements 3.5**

**Property 6: Transaction persistence**
_For any_ completed checkout, a transaction record should be created in the database with a unique order number
**Validates: Requirements 4.3**

**Property 7: Transaction completeness**
_For any_ saved transaction, all required fields (customer_name, customer_phone, customer_address, total_amount, payment_method, created_at) should be non-null
**Validates: Requirements 4.4**

**Property 8: Payment status transition**
_For any_ order with payment confirmation, the order status should transition from "pending" to "paid" and paid_at timestamp should be recorded
**Validates: Requirements 4.5**

**Property 9: Authentication success**
_For any_ valid administrator credentials, authentication should succeed and grant access to admin panel routes
**Validates: Requirements 5.2**

**Property 10: Product CRUD completeness**
_For any_ product, the admin panel should support create, read, update, and delete operations that persist changes to the database
**Validates: Requirements 5.3**

**Property 11: Stock update with dates**
_For any_ stock addition, the system should record both entry_date and expiry_date (when provided) in the stock_batches table
**Validates: Requirements 5.4**

**Property 12: Transaction list completeness**
_For any_ admin request to view transactions, all orders in the database should be included in the returned list
**Validates: Requirements 5.5**

**Property 13: Price update propagation**
_For any_ product price update by admin, the new price should be immediately reflected in the product catalog and future orders
**Validates: Requirements 5.6**

**Property 14: Best-selling ranking accuracy**
_For any_ sales analytics request, products should be ranked by total quantity sold in descending order
**Validates: Requirements 6.2**

**Property 15: Revenue calculation accuracy**
_For any_ date range, total revenue should equal the sum of all order total_amounts where order status is "paid" within that range
**Validates: Requirements 6.3**

**Property 16: Date range filtering**
_For any_ selected date range, sales analytics should include only transactions with created_at timestamps within that range
**Validates: Requirements 6.4**

**Property 17: Low stock detection**
_For any_ product, if total available stock quantity falls below the defined threshold, it should appear in the low stock list
**Validates: Requirements 7.1**

**Property 18: Restock recommendation calculation**
_For any_ product with low stock, restock recommendation should be calculated based on average daily sales velocity multiplied by lead time
**Validates: Requirements 7.2**

**Property 19: Stock trend accuracy**
_For any_ time period, stock trend should reflect the net change in stock quantity (additions minus sales) over that period
**Validates: Requirements 7.3**

**Property 20: Stock display completeness**
_For any_ product in stock analytics, the display should include current_quantity, minimum_threshold, and reorder_point values
**Validates: Requirements 7.4**

**Property 21: Analytics update after stock movement**
_For any_ stock addition or sale, subsequent analytics queries should reflect the updated stock quantities
**Validates: Requirements 7.5**

**Property 22: FIFO entry date recording**
_For any_ stock batch addition, the entry_date field should be populated with the current date or specified date
**Validates: Requirements 8.1**

**Property 23: FEFO expiry date recording**
_For any_ stock batch addition with expiry information, the expiry_date field should be populated and stored
**Validates: Requirements 8.2**

**Property 24: FIFO deduction order**
_For any_ sale of a product with multiple stock batches, the batch with the earliest entry_date should be deducted first
**Validates: Requirements 8.3**

**Property 25: FEFO deduction priority**
_For any_ sale of a product with expiry dates, the batch with the nearest expiry_date should be deducted first, overriding FIFO
**Validates: Requirements 8.4**

**Property 26: FIFO/FEFO sorting accuracy**
_For any_ FIFO/FEFO analytics view, stock batches should be sorted by entry_date (FIFO) or expiry_date (FEFO) in ascending order
**Validates: Requirements 8.5**

**Property 27: Expiry warning detection**
_For any_ product batch, if expiry_date is within the warning threshold (e.g., 30 days), it should appear in the expiry warning list
**Validates: Requirements 8.6**

**Property 28: Next batch prediction**
_For any_ product, the system should correctly identify which stock batch will be consumed next based on FIFO or FEFO logic
**Validates: Requirements 8.7**

**Property 29: Yearly sales aggregation accuracy**
_For any_ set of orders across multiple years, the yearly sales report should correctly sum total_amount for each year and calculate accurate year-over-year growth rates
**Validates: Requirements 10.2**

**Property 30: Monthly sales aggregation accuracy**
_For any_ selected year, the monthly sales report should include all 12 months with correct total_amount sums for each month
**Validates: Requirements 10.3**

**Property 31: Weekly sales aggregation accuracy**
_For any_ selected month and year, the weekly sales report should correctly group sales by week and sum total_amount for each week
**Validates: Requirements 10.4**

**Property 32: Daily sales aggregation accuracy**
_For any_ date range, the daily sales report should include all dates in range with correct total_amount sums for each day
**Validates: Requirements 10.5**

**Property 33: Manual sales validation completeness**
_For any_ manual sales submission with missing required fields (date, customer_name, customer_phone, items), the system should reject the submission with appropriate validation errors
**Validates: Requirements 11.2**

**Property 34: Manual entry flag persistence**
_For any_ manual sales entry created through the admin interface, the order record should have is_manual_entry set to true
**Validates: Requirements 11.3**

**Property 35: Manual entry stock deduction**
_For any_ manual sales entry with order items, stock should be deducted using FIFO/FEFO logic identically to online orders
**Validates: Requirements 11.4**

**Property 36: Manual entry report inclusion**
_For any_ sales report query, manual entries should be included in the results alongside online orders
**Validates: Requirements 11.5**

**Property 37: Manual entry audit trail completeness**
_For any_ manual sales entry that is created, updated, or deleted, an audit log record should be created with action type, old values, new values, and user information
**Validates: Requirements 11.7**

**Property 38: Payment status transition accuracy**
_For any_ order with payment_status of pending, when admin confirms payment, the payment_status should change to paid
**Validates: Requirements 12.2**

**Property 39: Payment timestamp recording**
_For any_ order where payment_status changes from pending to paid, the paid_at field should be populated with current timestamp
**Validates: Requirements 12.3**

**Property 40: Payment status change audit logging**
_For any_ payment status change, an audit log entry should be created with action 'status_changed', old payment_status, and new payment_status
**Validates: Requirements 12.4**

## Error Handling

### Validation Errors

-   Invalid product data (missing required fields, negative prices)
-   Invalid stock quantities (negative values, exceeding limits)
-   Invalid dates (expiry before entry, past dates for future stock)
-   Invalid order data (empty cart, invalid customer information)

### Business Logic Errors

-   Insufficient stock for order
-   Duplicate product codes
-   Invalid category selection
-   Unauthorized access to admin routes

### System Errors

-   Database connection failures
-   File upload errors (product images, QRIS image)
-   Session timeout
-   Payment processing errors

### Error Response Format

```json
{
    "success": false,
    "message": "Error description",
    "errors": {
        "field_name": ["Validation error message"]
    }
}
```

## Testing Strategy

### Unit Testing

-   Model validation rules
-   Service class methods (CartService, StockService, AnalyticsService)
-   FIFO/FEFO logic algorithms
-   Revenue and analytics calculations
-   Authentication and authorization

### Property-Based Testing

We will use **Pest PHP** with **Pest Property Testing Plugin** for property-based tests.

Configuration:

-   Minimum 100 iterations per property test
-   Each property test will be tagged with: `// Feature: jsu-website, Property X: [property description]`
-   Property tests will verify universal behaviors across randomly generated inputs

Property tests will cover:

-   Cart operations with random product quantities
-   Stock deduction with random batch configurations
-   FIFO/FEFO ordering with random entry and expiry dates
-   Revenue calculations with random transaction amounts
-   Category filtering with random product sets
-   Date range filtering with random date ranges

### Integration Testing

-   Complete checkout flow (add to cart → checkout → payment → order creation)
-   Admin product management flow (create → update → delete)
-   Stock management flow (add stock → make sale → verify FIFO/FEFO)
-   Analytics data flow (create transactions → verify analytics accuracy)

### Browser Testing

-   Responsive design across device sizes
-   Floating cart button behavior
-   Navigation menu functionality
-   Form submissions and validations

## Implementation Notes

### FIFO/FEFO Algorithm

```php
// FIFO: First In First Out
function deductStockFIFO($productId, $quantity) {
    $batches = StockBatch::where('product_id', $productId)
        ->where('quantity', '>', 0)
        ->orderBy('entry_date', 'asc')
        ->get();

    $remaining = $quantity;
    foreach ($batches as $batch) {
        if ($remaining <= 0) break;

        $deduct = min($batch->quantity, $remaining);
        $batch->quantity -= $deduct;
        $batch->save();

        $remaining -= $deduct;
    }

    return $remaining == 0;
}

// FEFO: First Expired First Out
function deductStockFEFO($productId, $quantity) {
    $batches = StockBatch::where('product_id', $productId)
        ->where('quantity', '>', 0)
        ->whereNotNull('expiry_date')
        ->orderBy('expiry_date', 'asc')
        ->get();

    $remaining = $quantity;
    foreach ($batches as $batch) {
        if ($remaining <= 0) break;

        $deduct = min($batch->quantity, $remaining);
        $batch->quantity -= $deduct;
        $batch->save();

        $remaining -= $deduct;
    }

    // If still remaining, use FIFO for batches without expiry
    if ($remaining > 0) {
        return deductStockFIFO($productId, $remaining);
    }

    return true;
}
```

### Cart Session Structure

```php
session()->put('cart', [
    'product_id_1' => [
        'product_id' => 1,
        'name' => 'SIL-B – Silase',
        'code' => 'SIL-B',
        'price' => 2000,
        'quantity' => 2,
        'package_size' => '20kg',
        'subtotal' => 4000
    ],
    // ... more items
]);
```

### QRIS Integration

Static QRIS QR code will be stored in `public/images/qris.png` and displayed at checkout with merchant information:

-   Merchant Name: Warung JSU, Kec Cicurug Desa Tenjolaya
-   NMID: ID1024316036473
-   Merchant Code: A01

Manual payment confirmation by admin after customer reports payment.

### Responsive Breakpoints

-   Mobile: < 640px
-   Tablet: 640px - 1024px
-   Desktop: > 1024px

Tailwind CSS classes will handle responsive behavior:

-   `sm:` for tablet
-   `md:` and `lg:` for desktop
-   Mobile-first approach

### Sales Reporting Features

#### Time Period Filters

```javascript
// Filter structure
{
    period: 'year' | 'month' | 'week' | 'day',
    year: number,
    month: number (1-12, optional),
    week: number (1-5, optional),
    startDate: date (optional),
    endDate: date (optional)
}
```

#### Report Data Structure

```javascript
// Yearly report
{
    year: 2024,
    totalSales: 150000000,
    totalOrders: 450,
    averageOrderValue: 333333,
    growthRate: 15.5, // percentage
    monthlyBreakdown: [...]
}

// Monthly report
{
    month: 'January',
    year: 2024,
    totalSales: 12500000,
    totalOrders: 38,
    topProducts: [...],
    dailyData: [...]
}

// Weekly report
{
    week: 1,
    month: 'January',
    year: 2024,
    startDate: '2024-01-01',
    endDate: '2024-01-07',
    totalSales: 3200000,
    totalOrders: 10
}

// Daily report
{
    date: '2024-01-15',
    totalSales: 450000,
    totalOrders: 3,
    products: [...]
}
```

#### Chart Configurations

-   **Yearly View**: Bar chart showing total sales per year
-   **Monthly View**: Line chart showing sales trend across months
-   **Weekly View**: Bar chart showing sales per week
-   **Daily View**: Line chart showing daily sales pattern

### Manual Sales Entry

#### Form Fields

```php
[
    'sale_date' => 'required|date|before_or_equal:today',
    'customer_name' => 'required|string|max:255',
    'customer_phone' => 'required|string|max:20',
    'customer_address' => 'required|string',
    'payment_method' => 'required|in:cash,transfer,other',
    'payment_status' => 'required|in:pending,paid',
    'items' => 'required|array|min:1',
    'items.*.product_id' => 'required|exists:products,id',
    'items.*.quantity' => 'required|integer|min:1',
    'items.*.package_size' => 'required|in:7kg,20kg,40kg,50kg',
    'items.*.unit_price' => 'required|numeric|min:0',
    'manual_entry_notes' => 'nullable|string|max:1000'
]
```

#### Manual Entry Workflow

1. Admin fills form with sale details
2. System validates all fields
3. System checks stock availability
4. System creates Order with `is_manual_entry = true`
5. System creates OrderItems
6. System deducts stock using FIFO/FEFO
7. System creates audit log entry
8. System updates analytics immediately
9. Success message displayed

#### Stock Adjustment Logic

```php
function processManualSale($orderData) {
    DB::transaction(function() use ($orderData) {
        // Create order
        $order = Order::create([
            'is_manual_entry' => true,
            'created_by' => auth()->id(),
            // ... other fields
        ]);

        // Process each item
        foreach ($orderData['items'] as $item) {
            // Create order item
            OrderItem::create([...]);

            // Deduct stock using FIFO/FEFO
            StockService::deductStockFEFO(
                $item['product_id'],
                $item['quantity']
            );
        }

        // Create audit log
        SalesAuditLog::create([
            'order_id' => $order->id,
            'action' => 'created',
            'new_values' => $order->toArray()
        ]);
    });
}
```

### Audit Trail Implementation

All manual sales operations (create, update, delete) will be logged:

```php
// Log structure
{
    'order_id': 123,
    'user_id': 1,
    'action': 'updated',
    'old_values': {
        'total_amount': 500000,
        'customer_name': 'Old Name'
    },
    'new_values': {
        'total_amount': 550000,
        'customer_name': 'New Name'
    },
    'ip_address': '192.168.1.1',
    'user_agent': 'Mozilla/5.0...',
    'created_at': '2024-01-15 10:30:00'
}
```

### Payment Confirmation Implementation

Admin can confirm payment for pending orders:

```php
function confirmPayment($orderId) {
    DB::transaction(function() use ($orderId) {
        $order = Order::findOrFail($orderId);

        // Store old values for audit
        $oldValues = [
            'payment_status' => $order->payment_status,
            'paid_at' => $order->paid_at
        ];

        // Update payment status
        $order->update([
            'payment_status' => 'paid',
            'paid_at' => now()
        ]);

        // Create audit log
        SalesAuditLog::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'action' => 'status_changed',
            'old_values' => $oldValues,
            'new_values' => [
                'payment_status' => 'paid',
                'paid_at' => $order->paid_at
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    });
}
```
