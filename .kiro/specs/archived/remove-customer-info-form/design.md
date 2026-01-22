# Design Document

## Overview

Perubahan ini akan menyederhanakan form penjualan manual dengan menghilangkan bagian "Informasi Pelanggan" dari UI. Form akan fokus pada input data penjualan produk, periode penjualan, dan informasi pembayaran. Backend akan secara otomatis mengisi field customer dengan nilai default untuk menjaga kompatibilitas dengan struktur database yang ada.

## Architecture

Perubahan ini melibatkan:

1. **View Layer**: Menghapus section "Informasi Pelanggan" dari Blade template
2. **JavaScript Layer**: Menghapus logika yang mengatur field customer berdasarkan periode
3. **Service Layer**: Menyesuaikan validasi dan default values untuk field customer
4. **Backward Compatibility**: Memastikan data penjualan yang sudah ada tetap dapat ditampilkan

## Components and Interfaces

### 1. View Components (Blade Templates)

**File yang dimodifikasi:**

-   `resources/views/admin/manual-sales/create.blade.php`
-   `resources/views/admin/manual-sales/edit.blade.php`

**Perubahan:**

-   Menghapus entire section dengan id `customerInfoSection`
-   Menghapus JavaScript functions: `handleCustomerInfoRequirements()`
-   Menyederhanakan function `handlePeriodChange()` untuk hanya menangani periode input

### 2. Service Layer

**File yang dimodifikasi:**

-   `app/Services/ManualSalesService.php`

**Perubahan pada method `validateManualSaleData()`:**

-   Mengubah semua customer field rules menjadi `nullable`
-   Menambahkan logic untuk set default values untuk semua periode (tidak hanya non-daily)
-   Default values:
    -   `customer_name`: "Penjualan Manual"
    -   `customer_phone`: "-"
    -   `customer_email`: null atau ""
    -   `customer_address`: "-"

### 3. Controller Layer

**File yang dimodifikasi:**

-   `app/Http/Controllers/Admin/ManualSalesController.php`

**Perubahan:**

-   Tidak ada perubahan signifikan, controller tetap memanggil service layer
-   Validasi dan default values ditangani di service layer

## Data Models

### Order Model

Field yang terpengaruh:

```php
- customer_name (string, nullable in validation, filled with default)
- customer_phone (string, nullable in validation, filled with default)
- customer_email (string, nullable)
- customer_address (text, nullable in validation, filled with default)
```

Tidak ada perubahan pada database schema, hanya perubahan pada validation rules dan default values.

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Default customer values are always set

_For any_ manual sales order created through the form, the system should automatically populate customer_name with "Penjualan Manual", customer_phone with "-", and customer_address with "-" when these fields are not provided.
**Validates: Requirements 2.1, 2.2, 2.4**

### Property 2: Form submission without customer data succeeds

_For any_ valid product and payment data submitted through the manual sales form, the order should be created successfully even when no customer information is provided.
**Validates: Requirements 1.3**

### Property 3: Existing orders remain accessible

_For any_ existing order in the database (whether it has real customer data or default values), the system should be able to display it in the list and detail views without errors.
**Validates: Requirements 3.1, 3.2**

### Property 4: Backend validation accepts null customer fields

_For any_ manual sales submission, the backend validation should accept null or empty values for customer_name, customer_phone, and customer_address fields.
**Validates: Requirements 2.5**

## Error Handling

### Validation Errors

1. **Missing Product Data**: Jika tidak ada produk yang dipilih, tampilkan error "Minimal 1 produk harus dipilih"
2. **Invalid Payment Data**: Jika payment_status atau payment_method tidak valid, tampilkan error sesuai validation message
3. **Stock Insufficient**: Jika stok tidak mencukupi (dan tidak skip stock deduction), tampilkan error dengan detail produk

### Database Errors

1. **Transaction Failure**: Jika terjadi error saat menyimpan order, rollback semua perubahan dan tampilkan error message
2. **Product Not Found**: Jika product_id tidak ditemukan, tampilkan error "Produk tidak ditemukan"

### Display Errors

1. **Missing Customer Data**: Jika order lama tidak memiliki customer data, tampilkan default values
2. **Null Values**: Handle null values dengan graceful fallback ke default values

## Testing Strategy

### Unit Testing

Unit tests akan fokus pada:

1. **Service Layer Validation**: Test bahwa `validateManualSaleData()` menerima data tanpa customer info
2. **Default Values**: Test bahwa default values di-set dengan benar
3. **Order Creation**: Test bahwa order dapat dibuat tanpa customer info
4. **Backward Compatibility**: Test bahwa order lama tetap dapat diakses

Test files:

-   `tests/Unit/ManualSalesServiceTest.php` (new)

### Property-Based Testing

Property-based testing akan menggunakan **Pest PHP** dengan plugin **Pest Property Testing**.

Konfigurasi:

-   Minimum 100 iterations per property test
-   Random data generation untuk products, quantities, prices
-   Edge cases: empty strings, null values, boundary values

Property tests akan mencakup:

1. **Property 1**: Generate random valid product data, submit tanpa customer info, verify order created dengan default customer values
2. **Property 2**: Generate random order data dengan berbagai kombinasi customer info (null, empty, filled), verify semua berhasil disimpan
3. **Property 3**: Generate random existing orders, verify semua dapat ditampilkan tanpa error
4. **Property 4**: Generate random submission data dengan customer fields null/empty, verify backend validation passes

Test files:

-   `tests/Feature/ManualSalesFormTest.php` (property tests)

### Integration Testing

Integration tests akan mencakup:

1. **Form Submission Flow**: Test complete flow dari form submission hingga order tersimpan
2. **Edit Flow**: Test bahwa edit form tetap berfungsi tanpa customer section
3. **Display Flow**: Test bahwa list dan detail view menampilkan data dengan benar

Test files:

-   `tests/Feature/ManualSalesIntegrationTest.php` (new)

### Manual Testing Checklist

1. Buka halaman tambah penjualan manual, verify tidak ada section "Informasi Pelanggan"
2. Submit form dengan data produk valid, verify order tersimpan dengan customer default values
3. Buka halaman edit penjualan manual, verify tidak ada section "Informasi Pelanggan"
4. Edit order existing, verify perubahan tersimpan dengan benar
5. Buka halaman detail penjualan, verify customer info ditampilkan (dengan default values)
6. Buka halaman daftar penjualan, verify semua order ditampilkan dengan benar
7. Test dengan berbagai tipe periode (daily, weekly, monthly, yearly)
8. Test dengan skip stock deduction checked dan unchecked

## Implementation Notes

### Phase 1: Backend Changes

1. Update `ManualSalesService::validateManualSaleData()` untuk set default values
2. Update validation rules untuk customer fields menjadi nullable
3. Test service layer changes

### Phase 2: Frontend Changes

1. Remove customer info section dari `create.blade.php`
2. Remove customer info section dari `edit.blade.php`
3. Simplify JavaScript untuk remove customer-related logic
4. Test form submission

### Phase 3: Testing & Verification

1. Run unit tests
2. Run property-based tests
3. Run integration tests
4. Manual testing
5. Verify backward compatibility dengan data existing

### Rollback Plan

Jika terjadi masalah:

1. Revert view changes (restore customer info section)
2. Revert service layer changes (restore original validation rules)
3. Clear cache: `php artisan view:clear`
4. Verify rollback dengan manual testing
