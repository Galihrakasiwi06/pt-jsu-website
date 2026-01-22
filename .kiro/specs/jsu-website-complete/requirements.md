# Requirements Document - PT Jaya Satwa Unggul E-Commerce Website

## Introduction

PT Jaya Satwa Unggul E-Commerce Website adalah platform penjualan online untuk produk pakan ternak berkualitas tinggi. Sistem ini menyediakan katalog produk, sistem pemesanan, pembayaran QRIS, manajemen stok dengan metode FIFO/FEFO, dan dashboard admin/staff untuk operasional bisnis.

## Glossary

-   **System**: PT Jaya Satwa Unggul E-Commerce Website
-   **Customer**: Pelanggan yang menggunakan website untuk berbelanja
-   **Admin**: Administrator yang mengelola seluruh sistem
-   **Staff**: Karyawan yang memiliki akses terbatas untuk laporan stok
-   **Product**: Produk pakan ternak yang dijual
-   **Stock_Batch**: Batch stok dengan tanggal masuk dan kadaluarsa
-   **Order**: Pesanan pelanggan
-   **FIFO**: First In First Out - metode rotasi stok berdasarkan tanggal masuk
-   **FEFO**: First Expired First Out - metode rotasi stok berdasarkan tanggal kadaluarsa
-   **QRIS**: Quick Response Code Indonesian Standard untuk pembayaran
-   **Cart**: Keranjang belanja pelanggan
-   **Stock_Report**: Laporan stok dari staff ke admin
-   **Notification**: Notifikasi sistem untuk admin/staff

## Requirements

### Requirement 1: Public Product Catalog

**User Story:** As a customer, I want to browse and search products, so that I can find the right animal feed for my livestock.

#### Acceptance Criteria

1. THE System SHALL display all active products with name, code, price, and primary photo
2. WHEN a customer searches for products, THE System SHALL return relevant results based on name, code, or category
3. WHEN a customer filters by category, THE System SHALL show only products from that category
4. WHEN a customer views product details, THE System SHALL display complete product information including specifications and photos
5. THE System SHALL display product availability status (ready, low stock, out of stock)
6. THE System SHALL support 6 product categories: silase, konsentrat, fermentasi, suplemen, probiotik, molases

### Requirement 2: Shopping Cart Management

**User Story:** As a customer, I want to manage items in my cart, so that I can prepare my order before checkout.

#### Acceptance Criteria

1. WHEN a customer adds a product to cart, THE System SHALL store the item with selected package size and quantity
2. WHEN a customer updates cart item quantity, THE System SHALL recalculate the subtotal and total
3. WHEN a customer removes an item from cart, THE System SHALL update the cart total
4. THE System SHALL validate stock availability before allowing items to be added to cart
5. THE System SHALL persist cart data across browser sessions
6. THE System SHALL display floating cart button with item count

### Requirement 3: Order Processing and Checkout

**User Story:** As a customer, I want to place orders and make payments, so that I can purchase animal feed products.

#### Acceptance Criteria

1. WHEN a customer proceeds to checkout, THE System SHALL validate all cart items have sufficient stock
2. WHEN a customer submits order information, THE System SHALL create an order with unique order number
3. WHEN an order is created, THE System SHALL reserve stock for 24 hours
4. THE System SHALL support multiple payment methods: QRIS, cash, transfer, other
5. WHEN payment method is QRIS, THE System SHALL integrate with Midtrans payment gateway
6. WHEN payment is confirmed, THE System SHALL deduct stock using FEFO method and mark order as paid

### Requirement 4: Stock Management with FIFO/FEFO

**User Story:** As an admin, I want to manage product stock with FIFO/FEFO methods, so that product quality is maintained and waste is minimized.

#### Acceptance Criteria

1. WHEN adding new stock, THE System SHALL create stock batches with entry date and expiry date
2. WHEN deducting stock for orders, THE System SHALL use FEFO method (First Expired First Out)
3. WHEN products have no expiry date, THE System SHALL use FIFO method (First In First Out)
4. THE System SHALL support multiple package sizes: 7kg, 20kg, 40kg, 50kg
5. THE System SHALL track stock movements with audit logs
6. THE System SHALL prevent negative stock quantities

### Requirement 5: Stock Monitoring and Alerts

**User Story:** As an admin, I want to monitor stock levels and receive alerts, so that I can maintain adequate inventory.

#### Acceptance Criteria

1. THE System SHALL categorize stock status as: ready, kritis (low), habis (out of stock)
2. WHEN stock falls below threshold, THE System SHALL create low stock notifications
3. WHEN stock reaches zero, THE System SHALL create out of stock notifications
4. WHEN products are expiring within 30 days, THE System SHALL show expiring products alerts
5. THE System SHALL allow custom stock thresholds per product
6. THE System SHALL provide real-time stock monitoring dashboard

### Requirement 6: Admin Dashboard and Analytics

**User Story:** As an admin, I want to view business analytics and manage operations, so that I can make informed decisions.

#### Acceptance Criteria

1. THE System SHALL display key metrics: total orders, revenue, product count, stock status
2. THE System SHALL show recent orders with payment status
3. THE System SHALL display pending stock reports from staff
4. THE System SHALL show products expiring within 30 days
5. THE System SHALL provide real-time updates for dashboard statistics
6. THE System SHALL cache dashboard data with configurable TTL for performance

### Requirement 7: Staff Stock Reporting

**User Story:** As a staff member, I want to report stock issues, so that admin can take corrective actions.

#### Acceptance Criteria

1. WHEN staff identifies stock issues, THE System SHALL allow creating stock reports
2. THE System SHALL support report types: out_of_stock, low_stock, damaged, expired
3. WHEN staff creates a report, THE System SHALL notify admin users
4. THE System SHALL track report status: pending, acknowledged, resolved
5. THE System SHALL allow admin to acknowledge and resolve reports
6. THE System SHALL maintain audit trail of all stock report activities

### Requirement 8: User Authentication and Authorization

**User Story:** As a system administrator, I want to control access to different parts of the system, so that security is maintained.

#### Acceptance Criteria

1. THE System SHALL support three user roles: admin, staff, customer (guest)
2. WHEN admin logs in, THE System SHALL provide access to all management features
3. WHEN staff logs in, THE System SHALL provide limited access to stock reporting and order viewing
4. THE System SHALL use secure password hashing (bcrypt)
5. THE System SHALL implement CSRF protection for all forms
6. THE System SHALL maintain user sessions with configurable timeout

### Requirement 9: Product Photo Management

**User Story:** As an admin, I want to manage product photos, so that customers can see product images.

#### Acceptance Criteria

1. WHEN admin uploads product photos, THE System SHALL create multiple sizes: thumbnail, medium, original
2. THE System SHALL support image formats: JPEG, JPG, PNG, WebP
3. THE System SHALL allow setting one photo as primary for each product
4. THE System SHALL support multiple photos per product with sorting
5. THE System SHALL validate image file size (max 2MB)
6. THE System SHALL serve images through optimized storage routes

### Requirement 10: Payment Integration and Webhooks

**User Story:** As a customer, I want secure payment processing, so that I can complete purchases safely.

#### Acceptance Criteria

1. WHEN customer chooses QRIS payment, THE System SHALL generate Midtrans snap token
2. WHEN payment is completed, THE System SHALL receive webhook notifications
3. WHEN webhook is received, THE System SHALL update order status with optimistic locking
4. THE System SHALL prevent duplicate webhook processing
5. THE System SHALL log all payment activities for audit trail
6. THE System SHALL handle payment expiration (24 hours)

### Requirement 11: Manual Sales Entry

**User Story:** As an admin, I want to record offline sales, so that all transactions are tracked in the system.

#### Acceptance Criteria

1. WHEN admin creates manual sales entry, THE System SHALL validate stock availability
2. THE System SHALL support all payment methods for manual entries
3. WHEN manual sale is created, THE System SHALL deduct stock immediately
4. THE System SHALL mark manual entries with is_manual_entry flag
5. THE System SHALL track who created the manual entry
6. THE System SHALL include manual sales in all reports and analytics

### Requirement 12: Notification System

**User Story:** As an admin/staff, I want to receive notifications about important events, so that I can respond promptly.

#### Acceptance Criteria

1. WHEN stock falls below threshold, THE System SHALL create notifications for admin
2. WHEN staff creates stock report, THE System SHALL notify admin users
3. WHEN payment is received, THE System SHALL create notification
4. THE System SHALL support marking notifications as read
5. THE System SHALL auto-hide old notifications after configurable time
6. THE System SHALL provide real-time notification updates

### Requirement 13: Sales Reporting and Analytics

**User Story:** As an admin, I want to view sales reports, so that I can analyze business performance.

#### Acceptance Criteria

1. THE System SHALL provide sales reports by period: daily, weekly, monthly, yearly
2. THE System SHALL calculate total revenue from paid orders only
3. THE System SHALL support date range filtering for reports
4. THE System SHALL separate online orders from manual entries in reports
5. THE System SHALL provide export functionality for reports
6. THE System SHALL cache report data for performance

### Requirement 14: Real-time Payment Monitoring

**User Story:** As an admin, I want to monitor payments in real-time, so that I can track order status immediately.

#### Acceptance Criteria

1. THE System SHALL provide real-time payment status updates
2. THE System SHALL support instant payment status checking
3. THE System SHALL stream payment updates to admin dashboard
4. THE System SHALL handle concurrent payment updates safely
5. THE System SHALL provide payment audit logs
6. THE System SHALL support manual payment confirmation

### Requirement 15: Company Profile Management

**User Story:** As an admin, I want to manage company information, so that customers see accurate business details.

#### Acceptance Criteria

1. THE System SHALL store company profile information: name, address, phone, email
2. THE System SHALL display company information on public pages
3. THE System SHALL allow admin to update company profile
4. THE System SHALL use company information in order confirmations
5. THE System SHALL support WhatsApp contact integration
6. THE System SHALL maintain single company profile record
