# Requirements Document

## Introduction

Website PT Jaya Satwa Unggul adalah platform e-commerce responsif untuk penjualan pakan ternak konsentrat. Website ini menyediakan katalog produk online, sistem pembayaran QRIS, panel admin untuk manajemen produk dan transaksi, modul analitik untuk penjualan dan stok dengan sistem FIFO/FEFO, serta fitur pelaporan interaktif dan input penjualan manual untuk meningkatkan kemampuan manajemen data penjualan.

## Glossary

-   **JSU System**: Sistem website PT Jaya Satwa Unggul
-   **Admin Panel**: Dashboard administrasi untuk mengelola produk, stok, dan transaksi
-   **QRIS**: Quick Response Code Indonesian Standard untuk pembayaran digital
-   **FIFO**: First In First Out - metode pengelolaan stok berdasarkan urutan masuk
-   **FEFO**: First Expired First Out - metode pengelolaan stok berdasarkan tanggal kadaluarsa
-   **Floating Cart Button**: Tombol keranjang belanja yang mengambang di layar
-   **Product Catalog**: Katalog produk pakan ternak dengan 17 jenis produk
-   **Responsive Design**: Desain yang dapat menyesuaikan tampilan di desktop, laptop, tablet, dan handphone
-   **Sales Reporting Module**: Modul pelaporan penjualan interaktif dengan filter periode waktu
-   **Manual Sales Entry**: Fitur input data penjualan manual untuk transaksi offline
-   **Time Period Filter**: Filter untuk menampilkan data berdasarkan tahun, bulan, minggu, atau hari
-   **Audit Trail**: Catatan riwayat perubahan data untuk keperluan tracking

## Requirements

### Requirement 1

**User Story:** As a visitor, I want to view the company homepage with complete information, so that I can understand PT Jaya Satwa Unggul's profile and offerings.

#### Acceptance Criteria

1. WHEN a visitor accesses the homepage THEN the JSU System SHALL display company profile, vision, mission, history, banner photos, and company advantages
2. WHEN the homepage loads THEN the JSU System SHALL display featured products from the catalog
3. WHEN the homepage is accessed from any device THEN the JSU System SHALL render a responsive layout that adapts to desktop, laptop, tablet, and mobile screen sizes
4. WHEN the homepage loads THEN the JSU System SHALL display a navigation menu containing Home, Produk, Tentang Kami, Kontak, and Login Admin links
5. WHEN the navigation menu is displayed THEN the JSU System SHALL present a clean and professional design

### Requirement 2

**User Story:** As a customer, I want to browse the product catalog online, so that I can view all available animal feed products with their specifications and prices.

#### Acceptance Criteria

1. WHEN a customer accesses the product catalog THEN the JSU System SHALL display all 17 products with their complete specifications including name, feed type, crude protein percentage, target livestock, form, and price
2. WHEN displaying product information THEN the JSU System SHALL show packaging options of 7 kg, 20 kg, 40 kg, and 50 kg
3. WHEN displaying fermented feed products THEN the JSU System SHALL indicate weight reduction of 0.2-0.8 kg
4. WHEN displaying custom concentrate information THEN the JSU System SHALL show minimum order of 500 kg
5. WHEN a customer filters products THEN the JSU System SHALL organize products by category (Silase, Complete Feed, Konsentrat Fermentasi, Konsentrat Serbuk, Suplemen)

### Requirement 3

**User Story:** As a customer, I want to add products to a shopping cart using a prominent yellow button, so that I can easily manage my purchases.

#### Acceptance Criteria

1. WHEN the website is displayed THEN the JSU System SHALL show a floating cart button with yellow color (#FFD400)
2. WHEN the cart button is rendered THEN the JSU System SHALL apply rounded corners and modern styling
3. WHEN the website is accessed on mobile devices THEN the JSU System SHALL display the cart button as a floating element
4. WHEN a customer clicks the cart button THEN the JSU System SHALL navigate to the shopping cart page
5. WHEN products are added to cart THEN the JSU System SHALL update the cart button badge with item count

### Requirement 4

**User Story:** As a customer, I want to pay using QRIS, so that I can complete my purchase with digital payment.

#### Acceptance Criteria

1. WHEN a customer proceeds to checkout THEN the JSU System SHALL display the QRIS payment option with merchant name "Warung JSU, Kec Cicurug Desa Tenjolaya"
2. WHEN QRIS payment is selected THEN the JSU System SHALL display the QR code image with NMID "ID1024316036473" and merchant code "A01"
3. WHEN a customer completes QRIS payment THEN the JSU System SHALL save the transaction record to the database
4. WHEN transaction is saved THEN the JSU System SHALL store customer information, product details, total amount, payment method, and transaction timestamp
5. WHEN payment confirmation is received THEN the JSU System SHALL update the order status to paid

### Requirement 5

**User Story:** As an administrator, I want to access an admin panel, so that I can manage products, stock, transactions, and settings.

#### Acceptance Criteria

1. WHEN an administrator accesses the login page THEN the JSU System SHALL display authentication form with username and password fields
2. WHEN valid credentials are submitted THEN the JSU System SHALL authenticate the administrator and grant access to the admin panel
3. WHEN an administrator accesses product management THEN the JSU System SHALL provide create, read, update, and delete operations for all 17 products
4. WHEN an administrator manages stock THEN the JSU System SHALL allow stock quantity updates with entry date and expiry date tracking
5. WHEN an administrator views transactions THEN the JSU System SHALL display all customer orders with details and status
6. WHEN an administrator updates prices THEN the JSU System SHALL save new prices and apply them to the product catalog
7. WHEN an administrator manages categories THEN the JSU System SHALL allow creation and modification of feed categories

### Requirement 6

**User Story:** As an administrator, I want to view sales analytics, so that I can understand sales performance and trends.

#### Acceptance Criteria

1. WHEN an administrator accesses sales analytics THEN the JSU System SHALL display daily and monthly sales charts using Chart.js
2. WHEN sales data is visualized THEN the JSU System SHALL show the best-selling products ranked by quantity sold
3. WHEN sales analytics loads THEN the JSU System SHALL calculate and display total revenue
4. WHEN the administrator selects a date range THEN the JSU System SHALL filter sales data accordingly
5. WHEN sales charts are rendered THEN the JSU System SHALL use responsive chart layouts for all device sizes

### Requirement 7

**User Story:** As an administrator, I want to monitor stock levels, so that I can prevent stockouts and manage inventory efficiently.

#### Acceptance Criteria

1. WHEN an administrator accesses stock analytics THEN the JSU System SHALL display products with low stock levels below threshold
2. WHEN low stock is detected THEN the JSU System SHALL provide restock recommendations based on sales velocity
3. WHEN stock analytics loads THEN the JSU System SHALL show stock trends over time with graphical representation
4. WHEN stock data is displayed THEN the JSU System SHALL indicate current quantity, minimum threshold, and reorder point
5. WHEN stock movements occur THEN the JSU System SHALL update analytics in real-time

### Requirement 8

**User Story:** As an administrator, I want to track inventory using FIFO and FEFO methods, so that I can ensure proper stock rotation and minimize waste.

#### Acceptance Criteria

1. WHEN stock is added to inventory THEN the JSU System SHALL record the entry date for FIFO tracking
2. WHEN stock is added to inventory THEN the JSU System SHALL record the expiry date for FEFO tracking
3. WHEN a sale occurs THEN the JSU System SHALL deduct stock using FIFO logic where earliest entry date is consumed first
4. WHEN products have expiry dates THEN the JSU System SHALL prioritize FEFO logic where nearest expiry date is consumed first
5. WHEN an administrator views FIFO/FEFO analytics THEN the JSU System SHALL display a list of products sorted by entry date and expiry date
6. WHEN products are approaching expiry THEN the JSU System SHALL highlight them in the expiry warning list
7. WHEN stock rotation is displayed THEN the JSU System SHALL show which batches will be consumed next

### Requirement 9

**User Story:** As a developer, I want the system built with specified technologies, so that it meets technical requirements and is maintainable.

#### Acceptance Criteria

1. WHEN the backend is implemented THEN the JSU System SHALL use Laravel PHP framework
2. WHEN the frontend is implemented THEN the JSU System SHALL use HTML with Tailwind CSS or Bootstrap
3. WHEN data persistence is required THEN the JSU System SHALL use MySQL database
4. WHEN charts are rendered THEN the JSU System SHALL use Chart.js library
5. WHEN the database is initialized THEN the JSU System SHALL contain all 17 products with complete specifications from the catalog

### Requirement 10

**User Story:** As an administrator, I want to view interactive sales reports by different time periods, so that I can analyze sales performance and make data-driven decisions.

#### Acceptance Criteria

1. WHEN an administrator accesses the sales reporting module THEN the JSU System SHALL display filtering options for year, month, week, and day
2. WHEN an administrator selects yearly view THEN the JSU System SHALL display total sales for each year with year-over-year comparison
3. WHEN an administrator selects monthly view THEN the JSU System SHALL display total sales for each month within the selected year with graphical representation
4. WHEN an administrator selects weekly view THEN the JSU System SHALL display total sales for each week within the selected month
5. WHEN an administrator selects daily view THEN the JSU System SHALL display total sales for each day within the selected period
6. WHEN sales data is displayed THEN the JSU System SHALL present data in both chart format and summary table format
7. WHEN an administrator changes the time period filter THEN the JSU System SHALL update the display without page reload

### Requirement 11

**User Story:** As an administrator, I want to manually input sales data through the admin interface, so that I can record offline sales or correct missing data without technical intervention.

#### Acceptance Criteria

1. WHEN an administrator accesses the manual sales entry page THEN the JSU System SHALL display a form with fields for date, products, quantities, package sizes, customer information, and total amount
2. WHEN an administrator enters sales data THEN the JSU System SHALL validate all required fields before submission
3. WHEN an administrator submits valid sales data THEN the JSU System SHALL create an order record with status marked as manual entry
4. WHEN a manual sales entry is created THEN the JSU System SHALL automatically deduct stock using FIFO/FEFO logic
5. WHEN a manual sales entry is saved THEN the JSU System SHALL immediately reflect in sales reports and analytics
6. WHEN an administrator views manual entries THEN the JSU System SHALL clearly distinguish them from online orders with a visual indicator
7. WHEN an administrator edits a manual entry THEN the JSU System SHALL update stock levels accordingly and maintain audit trail

### Requirement 12

**User Story:** As an administrator, I want to update payment status of orders, so that I can confirm payments that have been received offline or through manual verification.

#### Acceptance Criteria

1. WHEN an administrator views an order with pending payment status THEN the JSU System SHALL display an option to mark payment as received
2. WHEN an administrator confirms payment THEN the JSU System SHALL update payment_status from pending to paid
3. WHEN payment status is updated to paid THEN the JSU System SHALL record the paid_at timestamp
4. WHEN payment status is changed THEN the JSU System SHALL create an audit log entry with the status change
5. WHEN an administrator views order details THEN the JSU System SHALL display payment status history from audit logs
