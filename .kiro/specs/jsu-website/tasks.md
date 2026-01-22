# Implementation Plan - PT Jaya Satwa Unggul Website

-   [x] 1. Setup database schema and migrations

    -   Create products table migration with all fields (code, name, feed_type, crude_protein, target_livestock, form, price, category, is_active)
    -   Create stock_batches table migration with product relationship, quantity, entry_date, expiry_date, package_size
    -   Create orders table migration with customer info, payment details, QRIS fields, status fields
    -   Create order_items table migration with order and product relationships
    -   Create company_profiles table migration for company information
    -   _Requirements: 9.5, 2.1, 8.1, 8.2, 4.4_

-   [x] 2. Create models with relationships and validation

    -   Implement Product model with validation rules, category enum, and relationships to StockBatch and OrderItem

    -   Implement StockBatch model with date validation and product relationship
    -   Implement Order model with status enums and order items relationship
    -   Implement OrderItem model with order and product relationships

    -   Implement CompanyProfile model for company data

    -   _Requirements: 2.1, 4.4, 5.3, 8.1, 8.2_

-   [x] 3. Seed database with initial data

    -   Create seeder for all 17 products with complete specifications from catalog (SIL-B, KOM, KOM-C1, KOM-C2, KSO, KST, KSM-C1, ATF-C1, ATF-C2, ATF-C3, SN-05, SN-03, SN-01, SN-02, SN-04, PRO-R, MOL)

    -   Create seeder for company profile (PT Jaya Satwa Unggul with vision, mission, history)
    -   Create seeder for admin user account

    -   Create seeder for sample stock batches with entry and expiry dates
    -   _Requirements: 9.5, 2.1, 1.1_

-   [ ] 4. Implement core service classes

    -   [x] 4.1 Create CartService with methods: addToCart, getCartItems, calculateTotal, clearCart



        -   Implement session-based cart storage
        -   Handle product quantity and package size selection
        -   Calculate subtotals and cart total
        -   _Requirements: 3.5, 4.3_



    -   [ ] 4.2 Create StockService with FIFO/FEFO logic

        -   Implement deductStockFIFO method that deducts from earliest entry_date batches first

        -   Implement deductStockFEFO method that deducts from nearest expiry_date batches first
        -   Implement addStock method with entry and expiry date recording
        -   Implement getNextBatch method to predict next batch consumption

        -   Implement checkLowStock method to identify products below threshold
        -   _Requirements: 8.3, 8.4, 8.1, 8.2, 8.7, 7.1_

    -   [ ]\* 4.3 Write property test for FIFO logic

        -   **Property 24: FIFO deduction order**
        -   **Validates: Requirements 8.3**

    -   [ ]\* 4.4 Write property test for FEFO logic



        -   **Property 25: FEFO deduction priority**
        -   **Validates: Requirements 8.4**

    -   [ ] 4.5 Create AnalyticsService for sales and stock analytics

        -   Implement getDailySales and getMonthlySales methods
        -   Implement getBestSellingProducts with quantity ranking
        -   Implement getTotalRevenue calculation
        -   Implement getStockTrends for stock movement analysis
        -   Implement getExpiringProducts to find products expiring within threshold

        -   _Requirements: 6.1, 6.2, 6.3, 7.3, 8.6_

    -   [ ]\* 4.6 Write property test for revenue calculation

        -   **Property 15: Revenue calculation accuracy**
        -   **Validates: Requirements 6.3**

    -   [ ]\* 4.7 Write property test for best-selling ranking
        -   **Property 14: Best-selling ranking accuracy**
        -   **Validates: Requirements 6.2**

-   [x] 5. Build public website frontend

    -   [ ] 5.1 Create main layout with responsive navigation

        -   Create Blade layout with Tailwind CSS
        -   Implement navigation menu (Home, Produk, Tentang Kami, Kontak, Login Admin)
        -   Add responsive mobile menu with hamburger toggle

        -   _Requirements: 1.4, 1.3_

    -   [ ] 5.2 Implement floating cart button

        -   Create floating cart button component with yellow color (#FFD400)
        -   Add rounded corners and modern styling
        -   Implement cart item count badge
        -   Make button fixed position on mobile
        -   _Requirements: 3.1, 3.2, 3.3, 3.5_

    -   [ ]\* 5.3 Write property test for cart count badge

        -   **Property 5: Cart count accuracy**
        -   **Validates: Requirements 3.5**

    -   [ ] 5.4 Create homepage with company profile

        -   Display company profile, vision, mission, history
        -   Add banner image section
        -   Show company advantages/keunggulan
        -   Display featured products grid
        -   _Requirements: 1.1, 1.2_

    -   [ ] 5.5 Create about us and contact pages
        -   Build about us page with detailed company information
        -   Build contact page with address, phone, email, WhatsApp
        -   _Requirements: 1.1_

-   [x] 6. Implement product catalog

    -   [x] 6.1 Create ProductController with index and show methods

        -   Implement product listing with pagination
        -   Implement single product detail view

        -   Add category filtering functionality
        -   Add search functionality
        -   _Requirements: 2.1, 2.5_

    -   [x] 6.2 Create product catalog view

        -   Display all products in grid layout

        -   Show product specifications (feed type, protein, livestock, form, price)
        -   Add category filter sidebar/dropdown
        -   Display packaging options (7kg, 20kg, 40kg, 50kg)
        -   Show fermented feed weight reduction note
        -   Show custom concentrate minimum order note
        -   _Requirements: 2.1, 2.2, 2.3, 2.4_

    -   [ ]\* 6.3 Write property test for category filtering

        -   **Property 4: Category filtering accuracy**
        -   **Validates: Requirements 2.5**

    -   [x]\* 6.4 Write property test for product specifications completeness

        -   **Property 2: Complete product specifications**
        -   **Validates: Requirements 2.1**

    -   [x] 6.3 Create product detail view

        -   Display full product information
        -   Add quantity selector and package size selector



        -   Add "Add to Cart" button
        -   _Requirements: 2.1_

-   [ ] 7. Implement shopping cart functionality

    -   [ ] 7.1 Create CartController with CRUD methods



        -   Implement add to cart with product_id, quantity, package_size
        -   Implement cart index view
        -   Implement update cart item quantity
        -   Implement remove cart item
        -   Implement clear cart
        -   _Requirements: 3.4, 3.5_

    -   [ ] 7.2 Create cart view page

        -   Display cart items with product details
        -   Show quantity controls (increase/decrease)

        -   Show package size for each item
        -   Display subtotals and grand total
        -   Add "Proceed to Checkout" button
        -   Add "Continue Shopping" link
        -   _Requirements: 3.4_

    -   [ ]\* 7.3 Write property test for cart operations
        -   **Property 6: Transaction persistence**
        -   **Validates: Requirements 4.3**

-   [ ] 8. Implement checkout and QRIS payment

    -   [ ] 8.1 Create CheckoutController with process and confirm methods

        -   Implement checkout form for customer information (name, phone, address)
        -   Validate customer input

        -   Calculate order total from cart
        -   Create order and order items records
        -   Clear cart after order creation
        -   _Requirements: 4.3, 4.4_

    -   [ ] 8.2 Create checkout view with QRIS payment

        -   Display customer information form
        -   Show order summary with products and total
        -   Display QRIS QR code image
        -   Show merchant information (Warung JSU, Kec Cicurug Desa Tenjolaya)
        -   Show NMID (ID1024316036473) and merchant code (A01)

        -   Add payment confirmation button
        -   _Requirements: 4.1, 4.2_

    -   [ ]\* 8.3 Write property test for order creation

        -   **Property 7: Transaction completeness**
        -   **Validates: Requirements 4.4**

    -   [ ]\* 8.4 Write property test for payment status transition

        -   **Property 8: Payment status transition**
        -   **Validates: Requirements 4.5**

    -   [ ] 8.5 Implement order confirmation page
        -   Display order number and status
        -   Show order details
        -   Provide instructions for payment confirmation
        -   _Requirements: 4.3_

-   [ ] 9. Setup admin authentication

    -   [ ] 9.1 Install and configure Laravel Breeze for admin authentication

        -   Install Laravel Breeze
        -   Configure authentication routes with /admin prefix
        -   Customize login view for admin
        -   _Requirements: 5.1, 5.2_

    -   [ ]\* 9.2 Write property test for admin authentication

        -   **Property 9: Authentication success**
        -   **Validates: Requirements 5.2**

    -   [ ] 9.3 Create admin middleware and route protection
        -   Create admin middleware to check user role
        -   Apply middleware to all admin routes
        -   Redirect unauthorized users to login
        -   _Requirements: 5.2_

-   [ ] 10. Build admin dashboard

    -   [ ] 10.1 Create admin layout with sidebar navigation

        -   Create admin Blade layout with Tailwind CSS
        -   Add sidebar with menu items (Dashboard, Products, Stock, Transactions, Analytics)
        -   Make layout responsive for mobile
        -   _Requirements: 5.1_

    -   [ ] 10.2 Create dashboard controller and view
        -   Display key metrics (total products, total orders, total revenue, low stock count)
        -   Show recent orders list
        -   Show low stock alerts
        -   _Requirements: 5.5, 7.1_

-   [ ] 11. Implement admin product management

    -   [ ] 11.1 Create Admin\ProductController with full CRUD

        -   Implement index method to list all products
        -   Implement create method with form
        -   Implement store method with validation
        -   Implement edit method with form
        -   Implement update method with validation
        -   Implement destroy method with soft delete or hard delete
        -   _Requirements: 5.3_

    -   [ ]\* 11.2 Write property test for product CRUD operations

        -   **Property 10: Product CRUD completeness**
        -   **Validates: Requirements 5.3**

    -   [ ] 11.3 Create product management views

        -   Create product list view with search and filter
        -   Create product create/edit form with all fields
        -   Add validation error display
        -   Add success/error notifications
        -   _Requirements: 5.3, 5.6_

    -   [ ]\* 11.4 Write property test for price updates
        -   **Property 13: Price update propagation**
        -   **Validates: Requirements 5.6**

-   [ ] 12. Implement admin stock management

    -   [x] 12.1 Create Admin\StockController

        -   Implement index method to display stock overview
        -   Implement addStock method to add new stock batches
        -   Implement adjustStock method to manually adjust quantities
        -   Implement lowStock method to show products below threshold
        -   _Requirements: 5.4, 7.1_

    -   [ ]\* 12.2 Write property test for stock updates with dates

        -   **Property 11: Stock update with dates**
        -   **Validates: Requirements 5.4**

    -   [ ]\* 12.3 Write property test for low stock detection

        -   **Property 17: Low stock detection**
        -   **Validates: Requirements 7.1**

    -   [ ] 12.4 Create stock management views

        -   Create stock overview with product list and current quantities
        -   Create add stock form with entry date and expiry date fields
        -   Create low stock alert page
        -   Display stock batches for each product
        -   _Requirements: 5.4, 7.1, 7.4_

    -   [ ]\* 12.5 Write property test for stock display completeness
        -   **Property 20: Stock display completeness**
        -   **Validates: Requirements 7.4**

-   [ ] 13. Implement admin transaction management

    -   [ ] 13.1 Create Admin\TransactionController

        -   Implement index method to list all orders
        -   Implement show method for order details
        -   Implement updateStatus method to change order status
        -   Add filtering by status and date range
        -   _Requirements: 5.5_

    -   [ ]\* 13.2 Write property test for transaction list completeness

        -   **Property 12: Transaction list completeness**
        -   **Validates: Requirements 5.5**

    -   [ ] 13.3 Create transaction management views
        -   Create order list view with filters
        -   Create order detail view with customer info and items
        -   Add status update buttons (pending, processing, completed, cancelled)
        -   Add payment confirmation button
        -   _Requirements: 5.5, 4.5_

-   [ ] 14. Implement sales analytics module

    -   [ ] 14.1 Create Admin\AnalyticsController for sales

        -   Implement sales method to display sales analytics
        -   Integrate AnalyticsService methods
        -   Prepare data for Chart.js
        -   _Requirements: 6.1, 6.2, 6.3, 6.4_

    -   [ ] 14.2 Create sales analytics view with Chart.js

        -   Display daily sales chart (line chart)
        -   Display monthly sales chart (bar chart)
        -   Show best-selling products table with ranking
        -   Display total revenue card
        -   Add date range filter
        -   _Requirements: 6.1, 6.2, 6.3, 6.4_

    -   [ ]\* 14.3 Write property test for date range filtering
        -   **Property 16: Date range filtering**
        -   **Validates: Requirements 6.4**

-   [ ] 15. Implement stock analytics module

    -   [ ] 15.1 Create stock analytics view

        -   Display low stock products list
        -   Show restock recommendations with calculated quantities
        -   Display stock trend chart over time
        -   Show stock level indicators (current, minimum, reorder point)
        -   _Requirements: 7.1, 7.2, 7.3, 7.4_

    -   [ ]\* 15.2 Write property test for restock recommendations

        -   **Property 18: Restock recommendation calculation**
        -   **Validates: Requirements 7.2**

    -   [ ]\* 15.3 Write property test for stock trends

        -   **Property 19: Stock trend accuracy**
        -   **Validates: Requirements 7.3**

    -   [ ]\* 15.4 Write property test for analytics updates
        -   **Property 21: Analytics update after stock movement**
        -   **Validates: Requirements 7.5**

-   [ ] 16. Implement FIFO/FEFO analytics module

    -   [ ] 16.1 Create FIFO/FEFO analytics view

        -   Display stock batches sorted by entry date (FIFO view)
        -   Display stock batches sorted by expiry date (FEFO view)
        -   Show expiring products warning list (within 30 days)
        -   Display next batch to be consumed for each product
        -   Add color coding for expiry urgency (red for <7 days, yellow for <30 days)
        -   _Requirements: 8.5, 8.6, 8.7_

    -   [ ]\* 16.2 Write property test for FIFO/FEFO sorting

        -   **Property 26: FIFO/FEFO sorting accuracy**
        -   **Validates: Requirements 8.5**

    -   [ ]\* 16.3 Write property test for expiry warnings

        -   **Property 27: Expiry warning detection**
        -   **Validates: Requirements 8.6**

    -   [ ]\* 16.4 Write property test for next batch prediction
        -   **Property 28: Next batch prediction**
        -   **Validates: Requirements 8.7**

-   [ ] 17. Integrate stock deduction with order processing

    -   [ ] 17.1 Update CheckoutController to deduct stock on order creation

        -   Call StockService deductStockFEFO for each order item
        -   Handle insufficient stock errors
        -   Rollback order if stock deduction fails
        -   _Requirements: 8.3, 8.4_

    -   [ ] 17.2 Add stock availability check before checkout
        -   Validate cart items against available stock
        -   Display error if insufficient stock
        -   Suggest available quantity
        -   _Requirements: 8.3_

-   [ ] 18. Add QRIS image and company assets

    -   [x] 18.1 Create public/images directory structure

        -   Create images/qris directory
        -   Create images/banners directory
        -   Create images/products directory
        -   _Requirements: 4.2, 1.1_

    -   [ ] 18.2 Add placeholder images
        -   Add QRIS QR code image to public/images/qris/qris.png
        -   Add company banner placeholder images
        -   Add product placeholder images
        -   _Requirements: 4.2, 1.1_

-   [x] 19. Implement responsive design refinements

    -   [ ] 19.1 Optimize mobile layout

        -   Ensure navigation menu collapses on mobile
        -   Make product grid responsive (1 column on mobile, 2 on tablet, 3-4 on desktop)
        -   Optimize cart button position on mobile
        -   Make tables responsive with horizontal scroll
        -   _Requirements: 1.3, 3.3_

    -   [ ] 19.2 Test responsive breakpoints
        -   Test on mobile viewport (< 640px)
        -   Test on tablet viewport (640px - 1024px)
        -   Test on desktop viewport (> 1024px)
        -   _Requirements: 1.3_

-   [ ] 20. Add form validations and error handling

    -   [ ] 20.1 Implement frontend validation

        -   Add JavaScript validation for forms
        -   Display inline error messages
        -   Prevent form submission with invalid data
        -   _Requirements: 4.3, 5.3, 5.4_

    -   [ ] 20.2 Implement backend validation
        -   Add validation rules to all controllers
        -   Return validation errors to views
        -   Display flash messages for success/error
        -   _Requirements: 4.3, 5.3, 5.4_

-   [ ] 21. Create documentation

    -   [ ] 21.1 Write installation guide

        -   Document system requirements (PHP 8.2+, MySQL 8.0+, Composer, Node.js)
        -   Document installation steps (clone, composer install, npm install, env setup)
        -   Document database setup (create database, run migrations, run seeders)
        -   Document how to start development server
        -   _Requirements: 9.1, 9.2, 9.3, 9.4_

    -   [ ] 21.2 Write user guide

        -   Document how to use public website (browse products, add to cart, checkout)
        -   Document admin panel features (login, manage products, manage stock, view analytics)
        -   Document QRIS payment process
        -   _Requirements: 1.1, 2.1, 4.1, 5.1_

    -   [ ] 21.3 Create README.md
        -   Add project description
        -   Add features list
        -   Add technology stack
        -   Add installation and running instructions
        -   Add screenshots (optional)
        -   _Requirements: 9.1, 9.2, 9.3, 9.4_

-   [ ] 22. Final testing and quality assurance

    -   Ensure all tests pass
    -   Test complete user flows (browse → cart → checkout → payment)
    -   Test complete admin flows (login → manage products → manage stock → view analytics)
    -   Verify FIFO/FEFO logic with sample data
    -   Verify all 17 products are seeded correctly
    -   Test responsive design on multiple devices
    -   Verify QRIS payment display
    -   Check for console errors and warnings

-   [ ] 23. Implement Sales Audit Log system

    -   [x] 23.1 Create sales_audit_logs migration

        -   Create migration with fields: order_id, user_id, action, old_values (json), new_values (json), ip_address, user_agent, created_at
        -   Add foreign keys to orders and users tables
        -   Add indexes on order_id and created_at for query performance
        -   _Requirements: 11.7, 12.4_

    -   [x] 23.2 Create SalesAuditLog model

        -   Implement model with relationships to Order and User
        -   Add casts for old_values and new_values as array
        -   Add accessor methods for formatted display
        -   _Requirements: 11.7, 12.4_

    -   [x] 23.3 Create AuditLogService

        -   Implement logOrderCreated method
        -   Implement logOrderUpdated method
        -   Implement logOrderDeleted method
        -   Implement logStatusChanged method
        -   Implement getOrderHistory method
        -   _Requirements: 11.7, 12.4_

    -   [ ]\* 23.4 Write property test for audit trail completeness
        -   **Property 37: Manual entry audit trail completeness**
        -   **Validates: Requirements 11.7**

-   [ ] 24. Update Order model and migration for new features

    -   [x] 24.1 Add new fields to orders table

        -   Add is_manual_entry boolean field (default false)
        -   Add manual_entry_notes text field (nullable)
        -   Add created_by foreign key to users table (nullable)
        -   Update payment_method enum to include 'cash', 'transfer', 'other'
        -   Make qris_merchant_name and qris_nmid nullable
        -   _Requirements: 11.3, 12.2_

    -   [x] 24.2 Update Order model

        -   Add fillable fields for new columns
        -   Add relationship to User (created_by)
        -   Add relationship to SalesAuditLog
        -   Add scope for manual entries (scopeManualEntries)
        -   Add scope for online orders (scopeOnlineOrders)
        -   _Requirements: 11.3, 11.6_

-   [ ] 25. Implement Interactive Sales Reporting module

    -   [x] 25.1 Create SalesReportService

        -   Implement getYearlySalesData method with year-over-year comparison
        -   Implement getMonthlySalesData method for specific year
        -   Implement getWeeklySalesData method for specific month
        -   Implement getDailySalesData method for date range
        -   Implement calculateGrowthRate helper method
        -   Implement formatChartData helper method
        -   _Requirements: 10.2, 10.3, 10.4, 10.5_

    -   [ ]\* 25.2 Write property test for yearly sales aggregation

        -   **Property 29: Yearly sales aggregation accuracy**
        -   **Validates: Requirements 10.2**

    -   [ ]\* 25.3 Write property test for monthly sales aggregation

        -   **Property 30: Monthly sales aggregation accuracy**
        -   **Validates: Requirements 10.3**

    -   [ ]\* 25.4 Write property test for weekly sales aggregation

        -   **Property 31: Weekly sales aggregation accuracy**
        -   **Validates: Requirements 10.4**

    -   [ ]\* 25.5 Write property test for daily sales aggregation

        -   **Property 32: Daily sales aggregation accuracy**
        -   **Validates: Requirements 10.5**

    -   [x] 25.6 Create Admin\SalesReportController

        -   Implement index method to display reporting dashboard
        -   Implement getYearlySales API endpoint
        -   Implement getMonthlySales API endpoint
        -   Implement getWeeklySales API endpoint
        -   Implement getDailySales API endpoint
        -   Add request validation for date parameters
        -   _Requirements: 10.1, 10.2, 10.3, 10.4, 10.5_



    -   [x] 25.7 Create sales reporting view with interactive filters

        -   Create main reporting page with period filter (year/month/week/day)
        -   Add year selector dropdown
        -   Add month selector (when monthly/weekly view selected)
        -   Add date range picker (when daily view selected)
        -   Implement AJAX calls to fetch data without page reload
        -   _Requirements: 10.1, 10.7_



    -   [ ] 25.8 Implement Chart.js visualizations for reports

        -   Create yearly sales bar chart
        -   Create monthly sales line chart
        -   Create weekly sales bar chart
        -   Create daily sales line chart
        -   Add chart legends and tooltips
        -   Make charts responsive
        -   _Requirements: 10.6_

    -   [ ] 25.9 Create summary tables for each report view

        -   Create yearly summary table with growth rates
        -   Create monthly summary table with totals
        -   Create weekly summary table
        -   Create daily summary table with product breakdown
        -   Add export to CSV functionality
        -   _Requirements: 10.6_

-   [ ] 26. Implement Manual Sales Entry module

    -   [x] 26.1 Create ManualSalesService

        -   Implement createManualSale method with validation
        -   Implement updateManualSale method
        -   Implement deleteManualSale method with stock restoration
        -   Implement validateManualSaleData method
        -   Implement adjustStockForManualSale method (integrate with StockService)
        -   Implement restoreStockForManualSale method
        -   _Requirements: 11.2, 11.3, 11.4, 11.7_

    -   [ ]\* 26.2 Write property test for manual sales validation

        -   **Property 33: Manual sales validation completeness**
        -   **Validates: Requirements 11.2**

    -   [ ]\* 26.3 Write property test for manual entry flag

        -   **Property 34: Manual entry flag persistence**
        -   **Validates: Requirements 11.3**

    -   [ ]\* 26.4 Write property test for manual entry stock deduction

        -   **Property 35: Manual entry stock deduction**
        -   **Validates: Requirements 11.4**

    -   [ ]\* 26.5 Write property test for manual entry report inclusion

        -   **Property 36: Manual entry report inclusion**
        -   **Validates: Requirements 11.5**

    -   [x] 26.6 Create Admin\ManualSalesController

        -   Implement index method to list manual entries
        -   Implement create method to show entry form
        -   Implement store method with validation and stock adjustment
        -   Implement edit method to show edit form
        -   Implement update method with stock re-adjustment
        -   Implement destroy method with stock restoration
        -   _Requirements: 11.1, 11.3, 11.7_

    -   [ ] 26.7 Create manual sales entry form view

        -   Create form with date picker
        -   Add customer information fields (name, phone, address)
        -   Add payment method selector (cash, transfer, other)
        -   Add payment status selector (pending, paid)
        -   Create dynamic product selection with quantity and package size
        -   Add "Add Product" button for multiple items
        -   Calculate and display total amount automatically
        -   Add notes field for manual_entry_notes
        -   _Requirements: 11.1_

    -   [ ] 26.8 Implement product selection component with stock validation

        -   Create product dropdown with search
        -   Show available stock for selected product
        -   Add quantity input with validation against available stock
        -   Add package size selector
        -   Display unit price and calculate subtotal
        -   Show warning if quantity exceeds available stock
        -   _Requirements: 11.2_

    -   [ ] 26.9 Create manual sales list view

        -   Display table of all manual entries
        -   Show order number, date, customer, total, status
        -   Add visual indicator badge for manual entries
        -   Add filter by date range
        -   Add filter by payment status
        -   Add edit and delete buttons
        -   Add pagination
        -   _Requirements: 11.6_

    -   [ ] 26.10 Integrate manual sales with existing reports

        -   Update AnalyticsService to include manual entries
        -   Update sales charts to include manual entries
        -   Update best-selling products to include manual entries
        -   Ensure manual entries appear in transaction list
        -   _Requirements: 11.5_

-   [ ] 27. Implement Payment Confirmation feature

    -   [ ] 27.1 Add confirmPayment method to TransactionController

        -   Implement payment confirmation logic
        -   Update payment_status from pending to paid
        -   Set paid_at timestamp
        -   Create audit log entry
        -   Add authorization check (admin only)
        -   _Requirements: 12.2, 12.3, 12.4_

    -   [ ]\* 27.2 Write property test for payment status transition

        -   **Property 38: Payment status transition accuracy**
        -   **Validates: Requirements 12.2**

    -   [ ]\* 27.3 Write property test for payment timestamp

        -   **Property 39: Payment timestamp recording**
        -   **Validates: Requirements 12.3**

    -   [ ]\* 27.4 Write property test for payment audit logging

        -   **Property 40: Payment status change audit logging**
        -   **Validates: Requirements 12.4**

    -   [ ] 27.5 Add payment confirmation button to transaction detail view

        -   Add "Confirm Payment" button for pending orders
        -   Show button only for orders with payment_status = pending
        -   Add confirmation modal before status change
        -   Display success message after confirmation
        -   Refresh order details to show updated status
        -   _Requirements: 12.1_

    -   [ ] 27.6 Implement payment history display

        -   Add payment history section to order detail page
        -   Display audit logs related to payment status changes
        -   Show timestamp, admin user, old status, new status
        -   Format display in timeline view
        -   _Requirements: 12.5_

    -   [ ] 27.7 Add payment status indicators

        -   Create badge component for payment status
        -   Use color coding (yellow for pending, green for paid, red for failed)
        -   Display payment status in order list
        -   Display payment status in order detail
        -   Show paid_at date when status is paid
        -   _Requirements: 12.1_

-   [ ] 28. Add routes for new features

    -   [x] 28.1 Add sales reporting routes

        -   Add route for sales report dashboard
        -   Add API routes for yearly/monthly/weekly/daily data
        -   Group routes under admin middleware
        -   _Requirements: 10.1_

    -   [x] 28.2 Add manual sales routes

        -   Add resource routes for manual sales CRUD
        -   Add route for stock availability check
        -   Group routes under admin middleware
        -   _Requirements: 11.1_

    -   [ ] 28.3 Add payment confirmation routes
        -   Add POST route for confirm payment
        -   Add GET route for payment history
        -   Group routes under admin middleware
        -   _Requirements: 12.1_

-   [ ] 29. Update admin navigation menu

    -   [ ] 29.1 Add menu items for new features

        -   Add "Sales Reports" menu item with icon
        -   Add "Manual Sales Entry" menu item with icon
        -   Update "Transactions" menu to show payment confirmation feature
        -   Organize menu items logically
        -   _Requirements: 10.1, 11.1_

    -   [ ] 29.2 Add dashboard widgets for new features
        -   Add quick stats for manual entries count
        -   Add quick stats for pending payments count
        -   Add link to sales reports from dashboard
        -   Add recent manual entries widget
        -   _Requirements: 10.1, 11.1, 12.1_

-   [ ] 30. Testing and integration of new features

    -   [ ] 30.1 Test sales reporting module

        -   Test yearly view with multiple years of data
        -   Test monthly view for each month
        -   Test weekly view for different months
        -   Test daily view with various date ranges
        -   Test filter changes and AJAX updates
        -   Verify chart rendering
        -   Verify summary tables accuracy
        -   _Requirements: 10.1-10.6_

    -   [ ] 30.2 Test manual sales entry module

        -   Test form validation with invalid data
        -   Test successful manual entry creation
        -   Test stock deduction after manual entry
        -   Test manual entry appears in reports
        -   Test editing manual entry
        -   Test deleting manual entry with stock restoration
        -   Test visual indicators for manual entries
        -   _Requirements: 11.1-11.7_

    -   [ ] 30.3 Test payment confirmation feature

        -   Test confirming payment for pending order
        -   Test payment status update
        -   Test paid_at timestamp recording
        -   Test audit log creation
        -   Test payment history display
        -   Test authorization (only admin can confirm)
        -   _Requirements: 12.1-12.5_

    -   [ ] 30.4 Integration testing

        -   Create manual sale → verify in reports → confirm payment
        -   Create online order → confirm payment → verify in reports
        -   Test that manual and online sales aggregate correctly
        -   Test audit trail for all operations
        -   Verify stock levels after various operations
        -   _Requirements: 10.5, 11.5, 12.4_

-   [ ] 31. Final testing and quality assurance for new features
    -   Ensure all new property tests pass
    -   Test complete admin flows with new features
    -   Verify audit trail completeness
    -   Test sales reports with large datasets
    -   Verify manual entry workflow end-to-end
    -   Test payment confirmation workflow
    -   Check for console errors
    -   Verify responsive design for new pages
