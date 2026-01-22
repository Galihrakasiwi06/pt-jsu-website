# Requirements Document - Admin Management Activity Diagram

## Introduction

Sistem ini memerlukan diagram activity yang menjelaskan alur lengkap manajemen admin untuk website PT Jaya Satwa Unggul. Diagram ini akan mencakup semua fitur admin mulai dari product management, stock management, transaction management, manual sales entry, hingga reporting & analytics.

## Glossary

-   **Admin_System**: Sistem panel administrasi untuk mengelola website e-commerce
-   **Product_Management**: Modul untuk mengelola data produk (CRUD, foto, kategori)
-   **Stock_Management**: Modul untuk mengelola inventori dengan FIFO/FEFO logic
-   **Transaction_Management**: Modul untuk mengelola pesanan dan pembayaran
-   **Manual_Sales**: Modul untuk mencatat penjualan offline/manual
-   **Reporting_System**: Modul untuk laporan penjualan dan analytics
-   **Activity_Diagram**: Diagram yang menunjukkan alur proses bisnis secara visual
-   **FIFO**: First In First Out - metode pengeluaran stok berdasarkan tanggal masuk
-   **FEFO**: First Expired First Out - metode pengeluaran stok berdasarkan tanggal kadaluarsa

## Requirements

### Requirement 1

**User Story:** As a system analyst, I want comprehensive activity diagrams for admin management, so that I can understand and document all administrative workflows.

#### Acceptance Criteria

1. WHEN creating admin management diagrams THEN the Admin_System SHALL include all five core management modules
2. WHEN displaying product management flow THEN the Admin_System SHALL show CRUD operations, photo management, and category handling
3. WHEN displaying stock management flow THEN the Admin_System SHALL show FIFO/FEFO logic, stock adjustments, and low stock alerts
4. WHEN displaying transaction management flow THEN the Admin_System SHALL show order processing, status updates, and payment confirmation
5. WHEN displaying manual sales flow THEN the Admin_System SHALL show offline sales entry, stock validation, and audit trail

### Requirement 2

**User Story:** As a business stakeholder, I want detailed product management workflows, so that I can understand how products are maintained in the system.

#### Acceptance Criteria

1. WHEN admin accesses product management THEN the Admin_System SHALL display product listing with search and filter capabilities
2. WHEN admin creates new product THEN the Admin_System SHALL validate all required fields and save product data
3. WHEN admin uploads product photos THEN the Admin_System SHALL handle multiple images and set primary photo
4. WHEN admin updates product information THEN the Admin_System SHALL preserve data integrity and update timestamps
5. WHEN admin deactivates product THEN the Admin_System SHALL prevent new orders while preserving historical data

### Requirement 3

**User Story:** As an inventory manager, I want clear stock management workflows, so that I can maintain accurate inventory levels.

#### Acceptance Criteria

1. WHEN admin adds new stock THEN the Admin_System SHALL record entry date, expiry date, and quantity
2. WHEN stock is consumed THEN the Admin_System SHALL apply FIFO or FEFO logic based on configuration
3. WHEN stock levels are low THEN the Admin_System SHALL generate alerts and restock recommendations
4. WHEN admin adjusts stock manually THEN the Admin_System SHALL create audit trail and update quantities
5. WHEN viewing stock analytics THEN the Admin_System SHALL display current levels, trends, and expiring products

### Requirement 4

**User Story:** As a sales manager, I want comprehensive transaction management workflows, so that I can track and manage all customer orders.

#### Acceptance Criteria

1. WHEN admin views transaction list THEN the Admin_System SHALL display orders with filtering and pagination
2. WHEN admin updates order status THEN the Admin_System SHALL validate status transitions and notify stakeholders
3. WHEN admin confirms payment THEN the Admin_System SHALL update payment status and record timestamp
4. WHEN viewing order details THEN the Admin_System SHALL show complete customer and product information
5. WHEN processing refunds THEN the Admin_System SHALL restore stock and update financial records

### Requirement 5

**User Story:** As a sales representative, I want manual sales entry workflows, so that I can record offline transactions accurately.

#### Acceptance Criteria

1. WHEN admin creates manual sale THEN the Admin_System SHALL validate customer information and product availability
2. WHEN selecting products for manual sale THEN the Admin_System SHALL check stock levels and prevent overselling
3. WHEN completing manual sale THEN the Admin_System SHALL deduct stock using FEFO logic and create order record
4. WHEN editing manual sale THEN the Admin_System SHALL adjust stock levels and maintain audit trail
5. WHEN deleting manual sale THEN the Admin_System SHALL restore stock and log the deletion action

### Requirement 6

**User Story:** As a business owner, I want comprehensive reporting workflows, so that I can analyze business performance and make informed decisions.

#### Acceptance Criteria

1. WHEN admin accesses sales reports THEN the Admin_System SHALL provide multiple time period options (daily, weekly, monthly, yearly)
2. WHEN generating sales analytics THEN the Admin_System SHALL include both online and manual sales data
3. WHEN viewing product performance THEN the Admin_System SHALL show best-selling products with ranking and trends
4. WHEN analyzing stock reports THEN the Admin_System SHALL display inventory levels, turnover rates, and expiry warnings
5. WHEN exporting reports THEN the Admin_System SHALL generate downloadable files in standard formats (CSV, PDF)

### Requirement 7

**User Story:** As a system administrator, I want audit trail workflows, so that I can track all administrative actions for compliance and security.

#### Acceptance Criteria

1. WHEN admin performs any CRUD operation THEN the Admin_System SHALL log the action with user, timestamp, and changes
2. WHEN viewing audit logs THEN the Admin_System SHALL display chronological history with filtering capabilities
3. WHEN stock levels change THEN the Admin_System SHALL record the reason, quantity, and responsible user
4. WHEN payment status changes THEN the Admin_System SHALL log the transition with authorization details
5. WHEN generating audit reports THEN the Admin_System SHALL provide comprehensive activity summaries
