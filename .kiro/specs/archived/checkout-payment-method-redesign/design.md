# Design Document

## Overview

Redesign halaman checkout untuk meningkatkan user experience dengan menampilkan detail produk yang lebih prominent dan menyederhanakan proses pemilihan metode pembayaran. Perubahan utama meliputi:

1. Menampilkan gambar produk dan detail lengkap di area utama checkout
2. Menambahkan pilihan metode pembayaran (QRIS, Transfer Bank, COD)
3. Mengubah tombol "Proses Pesanan" menjadi "Bayar Sekarang"
4. Memindahkan informasi QRIS ke halaman konfirmasi pembayaran
5. Meningkatkan responsivitas layout

## Architecture

Aplikasi menggunakan arsitektur MVC Laravel dengan komponen berikut:

```
┌─────────────────┐
│  Blade Views    │
│  - checkout/    │
│    index.blade  │
│  - checkout/    │
│    confirmation │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  Controllers    │
│  - Checkout     │
│    Controller   │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│   Services      │
│  - CartService  │
│  - StockService │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│    Models       │
│  - Order        │
│  - OrderItem    │
│  - Product      │
│  - ProductPhoto │
└─────────────────┘
```

## Components and Interfaces

### 1. View Layer (Blade Templates)

#### checkout/index.blade.php

Halaman utama checkout dengan struktur:

-   Customer Information Form (nama, telepon, alamat)
-   Product Details Section (gambar, nama, ukuran, jumlah, harga)
-   Payment Method Selection (radio buttons untuk QRIS, Transfer, COD)
-   Order Summary (subtotal per item, total pembayaran)
-   "Bayar Sekarang" Button

#### checkout/confirmation.blade.php

Halaman konfirmasi pembayaran yang menampilkan:

-   Order details
-   Customer information
-   Payment method specific information (QRIS QR code jika QRIS dipilih)
-   Payment instructions

### 2. Controller Layer

#### CheckoutController

Methods yang akan dimodifikasi:

-   `index()`: Menampilkan halaman checkout dengan cart items
-   `process(Request $request)`: Memproses order dengan payment method yang dipilih
-   `confirmation(Order $order)`: Menampilkan halaman konfirmasi dengan informasi pembayaran

### 3. Service Layer

#### CartService

Existing methods yang akan digunakan:

-   `getCartItems()`: Mengambil semua item di cart
-   `calculateTotal()`: Menghitung total pembayaran
-   `clearCart()`: Mengosongkan cart setelah order berhasil

#### StockService

Existing methods yang akan digunakan:

-   `getTotalStock($productId)`: Cek ketersediaan stok
-   `deductStockFEFO($productId, $quantity)`: Mengurangi stok dengan metode FEFO

### 4. Model Layer

#### Product

Relationships:

-   `primaryPhoto()`: Mendapatkan foto utama produk
-   `photos()`: Mendapatkan semua foto produk

#### ProductPhoto

Attributes:

-   `thumbnail_url`: URL untuk gambar thumbnail
-   `medium_url`: URL untuk gambar medium
-   `original_url`: URL untuk gambar original

#### Order

Attributes yang akan digunakan:

-   `payment_method`: Metode pembayaran yang dipilih (qris, bank_transfer, cod)
-   `payment_status`: Status pembayaran (pending, paid, failed)
-   `qris_merchant_name`: Nama merchant QRIS (jika QRIS dipilih)
-   `qris_nmid`: NMID QRIS (jika QRIS dipilih)

## Data Models

### Payment Method Options

```php
[
    'qris' => [
        'label' => 'QRIS',
        'icon' => 'qris-icon.svg',
        'description' => 'Bayar dengan scan QR Code',
    ],
    'bank_transfer' => [
        'label' => 'Transfer Bank',
        'icon' => 'bank-icon.svg',
        'description' => 'Transfer ke rekening bank',
    ],
    'cod' => [
        'label' => 'Cash on Delivery',
        'icon' => 'cod-icon.svg',
        'description' => 'Bayar saat barang diterima',
    ],
]
```

### Cart Item Structure

```php
[
    'product_id' => int,
    'name' => string,
    'code' => string,
    'price' => float,
    'quantity' => int,
    'package_size' => string,
    'subtotal' => float,
    'product' => Product, // Eager loaded untuk akses foto
]
```

### Order Data Structure

```php
[
    'order_number' => string,
    'customer_name' => string,
    'customer_phone' => string,
    'customer_address' => string,
    'total_amount' => float,
    'payment_method' => string, // 'qris', 'bank_transfer', 'cod'
    'payment_status' => string, // 'pending', 'paid', 'failed'
    'order_status' => string, // 'pending', 'processing', 'completed'
    'qris_merchant_name' => string|null,
    'qris_nmid' => string|null,
]
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Product display completeness

_For any_ cart item with a primary photo, the checkout page should display the product thumbnail image with correct dimensions and alt text
**Validates: Requirements 1.2, 1.3**

### Property 2: Product placeholder consistency

_For any_ cart item without photos, the checkout page should display a placeholder with the product code
**Validates: Requirements 1.4**

### Property 3: Payment method validation

_For any_ checkout form submission without a selected payment method, the system should prevent submission and display a validation error
**Validates: Requirements 2.4**

### Property 4: Payment method persistence

_For any_ selected payment method, when the order is created, the payment_method field should match the selected value
**Validates: Requirements 2.5**

### Property 5: Form validation completeness

_For any_ checkout form submission with missing required fields (customer_name, customer_phone, customer_address, payment_method), the system should prevent submission and display field-specific error messages
**Validates: Requirements 3.2, 3.3**

### Property 6: Order creation atomicity

_For any_ successful checkout, either all operations (order creation, order items creation, stock deduction, cart clearing) succeed together, or all fail together
**Validates: Requirements 3.4**

### Property 7: QRIS information conditional display

_For any_ order with payment_method = 'qris', the confirmation page should display QRIS QR code and merchant information; for non-QRIS orders, QRIS information should not be displayed
**Validates: Requirements 4.1, 4.2**

### Property 8: Responsive layout adaptation

_For any_ viewport width less than 1024px, the checkout page should display a single-column layout; for viewport width >= 1024px, it should display a two-column layout
**Validates: Requirements 5.1, 5.2**

### Property 9: Image aspect ratio preservation

_For any_ product image displayed, the aspect ratio should be maintained without distortion
**Validates: Requirements 5.3**

### Property 10: Total calculation accuracy

_For any_ set of cart items, the displayed total should equal the sum of all item subtotals
**Validates: Requirements 1.5**

## Error Handling

### Validation Errors

-   Missing required fields: Display inline error messages
-   Invalid payment method: Display error message and prevent submission
-   Empty cart: Redirect to cart page with error message
-   Insufficient stock: Redirect to cart page with specific error message

### Database Errors

-   Order creation failure: Rollback transaction and display error message
-   Stock deduction failure: Rollback transaction and display error message
-   Use DB::beginTransaction() and DB::rollBack() for atomicity

### Image Loading Errors

-   Missing product photo: Display placeholder with product code
-   QRIS QR code not found: Display SVG placeholder
-   Use onerror attribute on img tags for graceful degradation

### Session Errors

-   Cart session expired: Redirect to products page
-   Invalid cart data: Clear cart and redirect with error message

## Testing Strategy

### Unit Tests

-   Test payment method validation logic
-   Test order creation with different payment methods
-   Test cart total calculation
-   Test product photo retrieval (with and without photos)

### Property-Based Tests

-   Property 1: Test product display with randomly generated cart items (with/without photos)
-   Property 3: Test payment method validation with various form submission scenarios
-   Property 6: Test order creation atomicity by simulating failures at different stages
-   Property 10: Test total calculation accuracy with randomly generated cart items

### Integration Tests

-   Test complete checkout flow from cart to confirmation
-   Test checkout with different payment methods
-   Test checkout with products that have/don't have photos
-   Test responsive layout at different viewport sizes

### Manual Testing

-   Visual verification of layout on desktop and mobile
-   Test image loading and placeholder display
-   Test form validation and error messages
-   Test payment method selection and highlighting

### Testing Framework

-   PHPUnit for unit and integration tests
-   Laravel's built-in testing features for HTTP tests
-   Browser testing with Laravel Dusk for UI tests (optional)

## Implementation Notes

### Frontend Changes

1. Restructure checkout page layout:

    - Move product details to main content area
    - Add payment method selection with radio buttons
    - Update button text to "Bayar Sekarang"
    - Remove QRIS QR code from checkout page

2. Add payment method icons and styling:

    - Create icon assets for each payment method
    - Style selected payment method with highlight
    - Add hover effects for better UX

3. Improve product display:
    - Increase thumbnail size to 80x80px
    - Add product image with proper aspect ratio
    - Style product list for better readability

### Backend Changes

1. Update CheckoutController:

    - Add payment_method validation
    - Pass payment method to order creation
    - Update confirmation page logic

2. Update Order model:

    - Ensure payment_method field accepts all valid values
    - Add accessor for payment method label

3. Update validation rules:
    - Add payment_method as required field
    - Add validation for allowed payment methods

### Database Changes

-   No schema changes required (payment_method field already exists in orders table)

### Asset Requirements

-   Payment method icons (QRIS, Bank Transfer, COD)
-   Placeholder image for products without photos
-   QRIS QR code image (moved to confirmation page)
