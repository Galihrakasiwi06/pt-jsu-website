# Requirements Document

## Introduction

Perubahan pada halaman checkout untuk meningkatkan user experience dengan menampilkan detail produk yang lebih jelas dan menyederhanakan proses pemilihan metode pembayaran. Perubahan ini akan memindahkan gambar QRIS dari sidebar ke halaman konfirmasi pembayaran, dan menampilkan detail produk dengan gambar di area utama checkout.

## Glossary

-   **Checkout System**: Sistem yang mengelola proses pemesanan dan pembayaran produk
-   **Payment Method**: Metode pembayaran yang tersedia untuk pelanggan (QRIS, Transfer Bank, COD, dll)
-   **Product Details**: Informasi lengkap produk termasuk gambar, nama, ukuran kemasan, dan harga
-   **QRIS**: Quick Response Code Indonesian Standard, metode pembayaran digital
-   **Cart Items**: Daftar produk yang akan dibeli oleh pelanggan

## Requirements

### Requirement 1

**User Story:** Sebagai pelanggan, saya ingin melihat detail produk dengan gambar yang jelas di halaman checkout, sehingga saya dapat memverifikasi pesanan saya sebelum melakukan pembayaran.

#### Acceptance Criteria

1. WHEN pelanggan membuka halaman checkout THEN the Checkout System SHALL display product images, names, package sizes, quantities, and prices for all cart items
2. WHEN displaying product information THEN the Checkout System SHALL show product thumbnail images with minimum size 80x80 pixels
3. WHEN a product has multiple photos THEN the Checkout System SHALL display the primary photo as the product thumbnail
4. WHEN a product has no photos THEN the Checkout System SHALL display a placeholder with the product code
5. WHEN displaying cart items THEN the Checkout System SHALL show subtotal for each item and total payment amount

### Requirement 2

**User Story:** Sebagai pelanggan, saya ingin memilih metode pembayaran sebelum menyelesaikan pesanan, sehingga saya dapat menggunakan metode pembayaran yang paling sesuai untuk saya.

#### Acceptance Criteria

1. WHEN pelanggan berada di halaman checkout THEN the Checkout System SHALL display available payment method options (QRIS, Transfer Bank, Cash on Delivery)
2. WHEN displaying payment methods THEN the Checkout System SHALL show each method as a selectable radio button with clear labels and icons
3. WHEN a payment method is selected THEN the Checkout System SHALL highlight the selected method visually
4. WHEN pelanggan has not selected a payment method THEN the Checkout System SHALL prevent order submission and display a validation message
5. WHERE QRIS is selected THEN the Checkout System SHALL set the payment method to "qris" in the order data

### Requirement 3

**User Story:** Sebagai pelanggan, saya ingin tombol checkout yang jelas dengan label "Bayar Sekarang", sehingga saya tahu bahwa saya akan melanjutkan ke proses pembayaran.

#### Acceptance Criteria

1. WHEN pelanggan telah mengisi informasi pelanggan dan memilih metode pembayaran THEN the Checkout System SHALL enable the "Bayar Sekarang" button
2. WHEN pelanggan clicks the "Bayar Sekarang" button THEN the Checkout System SHALL validate all required fields before submission
3. WHEN validation fails THEN the Checkout System SHALL display error messages for invalid fields and prevent form submission
4. WHEN validation succeeds THEN the Checkout System SHALL submit the order with customer information and selected payment method
5. WHEN the order is submitted successfully THEN the Checkout System SHALL redirect to the payment confirmation page

### Requirement 4

**User Story:** Sebagai pelanggan, saya ingin melihat informasi QRIS hanya setelah saya memilih metode pembayaran QRIS, sehingga halaman checkout tidak terlalu penuh dengan informasi yang tidak relevan.

#### Acceptance Criteria

1. WHEN pelanggan selects QRIS as payment method THEN the Checkout System SHALL display QRIS QR code and merchant information on the payment confirmation page
2. WHEN pelanggan selects non-QRIS payment method THEN the Checkout System SHALL not display QRIS information on checkout page
3. WHEN displaying QRIS information THEN the Checkout System SHALL show merchant name, NMID, and merchant code
4. WHEN QRIS QR code image is unavailable THEN the Checkout System SHALL display a placeholder image
5. WHEN on payment confirmation page THEN the Checkout System SHALL display payment instructions specific to the selected payment method

### Requirement 5

**User Story:** Sebagai pelanggan, saya ingin layout checkout yang responsif dan mudah dibaca, sehingga saya dapat melakukan checkout dengan nyaman dari perangkat apapun.

#### Acceptance Criteria

1. WHEN pelanggan accesses checkout page from desktop THEN the Checkout System SHALL display a two-column layout with product details on the left and payment selection on the right
2. WHEN pelanggan accesses checkout page from mobile THEN the Checkout System SHALL display a single-column layout with product details above payment selection
3. WHEN displaying product images THEN the Checkout System SHALL maintain aspect ratio and prevent image distortion
4. WHEN the page is scrolled THEN the Checkout System SHALL keep the payment summary visible on desktop viewports
5. WHEN form validation errors occur THEN the Checkout System SHALL display error messages inline with the relevant form fields
