# Design Document - PT JSU Sequence Diagrams

## Overview

Sistem ini akan menghasilkan 6 sequence diagram yang mendetail untuk menggambarkan interaksi antar komponen dalam website PT Jaya Satwa Unggul. Setiap diagram akan menunjukkan alur komunikasi yang presisi, lengkap dengan message flows, return values, error handling, dan integrasi antar sistem.

## Architecture

### System Components

```
PT JSU System Architecture
├── Frontend Layer
│   ├── Admin Dashboard (Laravel Blade)
│   ├── Customer Interface (Laravel Blade)
│   └── Staff Interface (Laravel Blade)
├── Application Layer
│   ├── AuthController
│   ├── CheckoutController
│   ├── StockController
│   └── NotificationController
├── Service Layer
│   ├── StockService (FIFO/FEFO Logic)
│   ├── NotificationService (Real-time)
│   ├── MidtransService (Payment Gateway)
│   └── AuditLogService
├── Infrastructure Layer
│   ├── Database (MySQL)
│   ├── WebSocket Server (Real-time notifications)
│   └── Midtrans API (External payment gateway)
└── Event System
    ├── StockUpdateEvent
    └── NotificationEvent
```

### Integration Points

- **Authentication Flow**: Admin/Staff login through AuthController with session management
- **Purchase Flow**: Customer checkout through CheckoutController with payment integration
- **Stock Management**: FIFO/FEFO algorithms through StockService with real-time updates
- **Notification System**: Real-time alerts through WebSocket and NotificationService
- **Reporting System**: Staff reports through database aggregation and caching

## Components and Interfaces

### 1. Admin Login Sequence

**Participants (dalam bahasa Indonesia):**

- Pengguna Admin
- Dashboard Admin
- AuthController
- Database
- Session Manager

**Key Interactions (pesan dalam bahasa Indonesia tidak baku):**

- "Cek email & password"
- "Login berhasil, buat session"
- "Redirect ke dashboard admin/staff"
- "Login gagal, coba lagi"
- "Akun dikunci karena terlalu banyak percobaan"

### 2. Customer Purchase Sequence

**Participants (dalam bahasa Indonesia):**

- Customer/Pelanggan
- Interface Pelanggan
- CheckoutController
- CartService
- StockService
- MidtransService
- Database
- Payment Gateway (Midtrans)

**Key Interactions (pesan dalam bahasa Indonesia tidak baku):**

- "Ambil data produk dari database"
- "Cek stok masih ada ga?"
- "Buat token pembayaran via Midtrans"
- "Pembayaran berhasil, kurangi stok"
- "Kirim notifikasi pesanan selesai"

### 3. Stock Management with FIFO/FEFO Sequence

**Participants (dalam bahasa Indonesia):**

- Admin/Staff User
- Interface Stok
- StockService
- Database
- StockBatch Entity
- AuditLogService

**Key Interactions (pesan dalam bahasa Indonesia tidak baku):**

- "Tambah stok baru dengan tanggal masuk & expired"
- "Pilih algoritma FIFO atau FEFO"
- "Urutkan batch sesuai algoritma"
- "Kurangi stok dari batch pertama"
- "Catat pergerakan stok ke log audit"

### 4. Real-time Stock Notification Sequence

**Participants (dalam bahasa Indonesia):**

- Sistem Stok
- StockService
- NotificationService
- WebSocket Server
- Dashboard Admin
- Interface Staff
- Database

**Key Interactions (pesan dalam bahasa Indonesia tidak baku):**

- "Cek apakah stok sudah di bawah batas minimum"
- "Buat pesan alert stok menipis"
- "Kirim notifikasi real-time via WebSocket"
- "Tampilkan alert di dashboard admin"
- "Kirim juga ke interface staff yang online"

### 5. Staff Report Sequence

**Participants (dalam bahasa Indonesia):**

- User Staff
- Interface Staff
- ReportController
- Database
- CacheManager
- File Export Service

**Key Interactions (pesan dalam bahasa Indonesia tidak baku):**

- "Cek dulu permission staff boleh akses laporan ga"
- "Ambil data dari database sesuai filter"
- "Hitung total penjualan & format laporan"
- "Tampilkan hasil dengan opsi filter"
- "Export ke CSV/PDF kalau diminta"

### 6. FIFO/FEFO Algorithm Detail Sequence

**Participants (dalam bahasa Indonesia):**

- System Trigger
- StockService
- Database
- Koleksi StockBatch
- Algorithm Engine

**Key Interactions (pesan dalam bahasa Indonesia tidak baku):**

- "Ambil semua batch yang tersedia"
- "Urutkan sesuai algoritma (FIFO/FEFO)"
- "Kurangi dari batch pertama"
- "Update sisa quantity"
- "Lanjut ke batch berikutnya kalau masih kurang"

## Data Models

### Core Entities

```php
// User Authentication
User {
  id, email, password, role, session_id
  roles: ['admin', 'super_admin', 'staff']
}

// Order Management
Order {
  id, order_number, customer_info, total_amount
  payment_status, order_status, snap_token
  payment_method, created_at, paid_at
}

OrderItem {
  id, order_id, product_id, quantity
  unit_price, subtotal
}

// Stock Management
Product {
  id, code, name, price, is_active
  stock_threshold_value
}

StockBatch {
  id, product_id, quantity, entry_date
  expiry_date, package_size
}

// Notification System
Notification {
  id, user_id, type, title, message
  data, is_read, read_at, created_at
}
```

### Message Flow Patterns

```
Request-Response Pattern:
Client -> Controller -> Service -> Database -> Service -> Controller -> Client

Event-Driven Pattern:
Service -> Event -> Listener -> Notification -> WebSocket -> Client

Async Processing Pattern:
Controller -> Queue -> Job -> Service -> Database -> Event
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

Property 1: Complete diagram set representation
_For any_ generated sequence diagram set, all 6 major workflow diagrams (Admin Login, Customer Purchase, Stock Management FIFO/FEFO, Real-time Notifications, Staff Reports, Algorithm Detail) should be present
**Validates: Requirements 1.1**

Property 2: Message flow completeness
_For any_ sequence diagram, all interactions between participants should have clear message flows with proper arrows and labels
**Validates: Requirements 1.2**

Property 3: Bidirectional communication representation
_For any_ service call in the diagrams, proper return messages and acknowledgments should be shown
**Validates: Requirements 1.3**

Property 4: Error handling flow representation
_For any_ sequence diagram, alternative flows and error handling scenarios should be depicted
**Validates: Requirements 1.4**

Property 5: Interaction connectivity
_For any_ sequence diagram, all interactions should be properly connected without orphaned or disconnected elements
**Validates: Requirements 1.5**

Property 6: Authentication credential validation flow
_For any_ admin login sequence, credential validation against database should be represented
**Validates: Requirements 2.1**

Property 7: Successful authentication session creation
_For any_ valid credential scenario, session creation and success response should be shown
**Validates: Requirements 2.2**

Property 8: Authentication error handling
_For any_ invalid credential scenario, error message and logging attempt should be represented
**Validates: Requirements 2.3**

Property 9: Post-authentication authorization flow
_For any_ successful session creation, dashboard redirection with proper authorization should be shown
**Validates: Requirements 2.4**

Property 10: Authentication security measures
_For any_ multiple login failure scenario, rate limiting and account lockout mechanisms should be represented
**Validates: Requirements 2.5**

Property 11: Product browsing data retrieval
_For any_ customer product browsing interaction, database retrieval for product data should be shown
**Validates: Requirements 3.1**

Property 12: Cart stock validation interaction
_For any_ add to cart action, stock availability validation through Stock_Service should be represented
**Validates: Requirements 3.2**

Property 13: Payment token creation flow
_For any_ checkout process, payment token creation via Midtrans should be shown
**Validates: Requirements 3.3**

Property 14: Payment completion processing
_For any_ completed payment, transaction confirmation and order status update should be represented
**Validates: Requirements 3.4**

Property 15: Order confirmation post-processing
_For any_ confirmed order, stock deduction and confirmation notification should be shown
**Validates: Requirements 3.5**

Property 16: Stock batch recording workflow
_For any_ stock addition, batch recording with entry date and expiry date in database should be represented
**Validates: Requirements 4.1**

Property 17: Algorithm selection logic
_For any_ stock consumption, FIFO or FEFO algorithm application based on configuration should be shown
**Validates: Requirements 4.2**

Property 18: FIFO algorithm batch selection
_For any_ FIFO application, oldest entry date batch selection should be represented
**Validates: Requirements 4.3**

Property 19: FEFO algorithm batch selection
_For any_ FEFO application, earliest expiry date batch selection should be represented
**Validates: Requirements 4.4**

Property 20: Stock movement logging
_For any_ stock update, movement logging and quantity updates in database should be shown
**Validates: Requirements 4.5**

Property 21: Stock threshold evaluation
_For any_ stock level change, threshold condition evaluation should be represented
**Validates: Requirements 5.1**

Property 22: Alert message creation
_For any_ threshold breach, alert message creation by Notification_Service should be shown
**Validates: Requirements 5.2**

Property 23: Real-time notification delivery
_For any_ created alert, real-time notification sending via WebSocket should be represented
**Validates: Requirements 5.3**

Property 24: Dashboard alert display
_For any_ sent notification, alert display in Admin_System dashboard should be shown
**Validates: Requirements 5.4**

Property 25: Multi-user notification distribution
_For any_ online staff member, notification delivery to staff interface should be represented
**Validates: Requirements 5.5**

Property 26: Staff permission validation
_For any_ staff report request, permission validation by Admin_System should be shown
**Validates: Requirements 6.1**

Property 27: Report data aggregation
_For any_ valid permission scenario, database data aggregation based on report parameters should be represented
**Validates: Requirements 6.2**

Property 28: Report formatting and calculation
_For any_ aggregated data, report formatting and metric calculation should be shown
**Validates: Requirements 6.3**

Property 29: Report result display
_For any_ ready report, result display with filtering options should be represented
**Validates: Requirements 6.4**

Property 30: Report export functionality
_For any_ export request, file generation and download link provision should be shown
**Validates: Requirements 6.5**

Property 31: Algorithm batch retrieval
_For any_ triggered algorithm, retrieval of all available batches for product should be represented
**Validates: Requirements 7.1**

Property 32: Algorithm-based batch sorting
_For any_ retrieved batches, sorting based on algorithm type (FIFO/FEFO) should be shown
**Validates: Requirements 7.2**

Property 33: FIFO sorting by entry date
_For any_ FIFO sorting operation, ordering by entry_date ascending should be represented
**Validates: Requirements 7.3**

Property 34: FEFO sorting by expiry date
_For any_ FEFO sorting operation, ordering by expiry_date ascending should be represented
**Validates: Requirements 7.4**

Property 35: Stock consumption execution
_For any_ consumption occurrence, deduction from first batch and remaining quantity update should be shown
**Validates: Requirements 7.5**

Property 36: General error response handling
_For any_ service call failure, error response and recovery actions should be represented across all diagrams
**Validates: Requirements 8.1**

Property 37: Database error handling mechanisms
_For any_ database connection failure, retry mechanism and fallback options should be shown
**Validates: Requirements 8.2**

Property 38: External service error handling
_For any_ external service unavailability, timeout handling and user notification should be represented
**Validates: Requirements 8.3**

Property 39: Validation error handling
_For any_ validation failure, error message and input correction flow should be shown
**Validates: Requirements 8.4**

Property 40: System overload handling
_For any_ system overload occurrence, rate limiting and queue management should be represented
**Validates: Requirements 8.5**

Property 41: Service call parameter completeness
_For any_ service call representation, request parameters and response data should be included
**Validates: Requirements 9.1**

Property 42: Asynchronous operation representation
_For any_ async operation display, callback mechanisms and event handling should be shown
**Validates: Requirements 9.2**

Property 43: Database operation detail representation
_For any_ database operation depiction, query execution and result processing should be shown
**Validates: Requirements 9.3**

Property 44: External integration detail completeness
_For any_ external integration display, API endpoints and data formats should be included
**Validates: Requirements 9.4**

Property 45: Real-time communication detail representation
_For any_ real-time communication illustration, WebSocket connections and message types should be shown
**Validates: Requirements 9.5**

Property 46: Visual consistency across diagrams
_For any_ diagram creation, consistent participant naming and styling should be used
**Validates: Requirements 10.1**

Property 47: Message flow visual clarity
_For any_ message flow display, clear arrow types and message labels should be used
**Validates: Requirements 10.2**

Property 48: Chronological sequence ordering
_For any_ time sequence depiction, proper chronological ordering should be maintained
**Validates: Requirements 10.3**

Property 49: Alternative flow notation consistency
_For any_ alternative flow display, proper conditional notation and grouping should be used
**Validates: Requirements 10.4**

Property 50: System boundary clarity
_For any_ system boundary display, clear separation between internal and external components should be shown
**Validates: Requirements 10.5**

## Error Handling

### Validation Errors

- Invalid diagram syntax should trigger clear error messages
- Missing required participants should prevent diagram generation
- Incomplete message flows should display validation warnings

### System Errors

- Diagram rendering failures should show retry mechanisms
- File export errors should provide fallback options
- Network timeouts should trigger automatic retry logic

### User Errors

- Unauthorized access attempts should redirect to login
- Insufficient permissions should display appropriate messages
- Invalid diagram parameters should show correction guidance

## Testing Strategy

### Dual Testing Approach

The system will use both unit testing and property-based testing approaches:

**Unit Testing:**

- Specific diagram examples and edge cases
- Integration points between diagram components
- Error condition handling for each sequence

**Property-Based Testing:**

- Universal properties across all sequence diagrams
- Completeness validation for all required elements
- Consistency checks across related sequences

**Property-Based Testing Requirements:**

- Use a property-based testing library for the target language (JavaScript/TypeScript with fast-check)
- Configure each property-based test to run a minimum of 100 iterations
- Tag each property-based test with format: '**Feature: sequence-diagrams-pt-jsu, Property {number}: {property_text}**'
- Each correctness property must be implemented by a single property-based test

### Testing Framework

- **Unit Tests:** Jest for specific examples and integration testing
- **Property Tests:** fast-check for universal property validation
- **Visual Tests:** Automated diagram validation for completeness and accuracy
- **Integration Tests:** End-to-end sequence validation across all 6 diagrams
