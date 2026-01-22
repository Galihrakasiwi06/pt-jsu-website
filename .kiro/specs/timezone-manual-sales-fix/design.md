# Design Document

## Overview

Perbaikan timezone pada form penjualan manual bertujuan untuk memastikan semua input tanggal dan waktu menggunakan zona waktu Asia/Jakarta secara konsisten. Saat ini, form menggunakan nilai default dari browser yang mungkin tidak sesuai dengan zona waktu server, menyebabkan ketidaksesuaian data.

Solusi akan melibatkan:

1. Modifikasi controller untuk mengirim tanggal dalam timezone Asia/Jakarta ke view
2. Update view untuk menampilkan tanggal dengan format yang benar
3. Memastikan service layer memproses tanggal dengan timezone yang konsisten
4. Menampilkan timestamp dengan timezone Asia/Jakarta di list dan detail

## Architecture

### Current Flow

```
Browser (UTC/Local TZ) → Form Input → Controller → Service → Database
                                                              ↓
                                                    Display (UTC/Local TZ)
```

### Proposed Flow

```
Browser → Form Input (Asia/Jakarta) → Controller → Service (Asia/Jakarta) → Database
                                                                              ↓
                                                                    Display (Asia/Jakarta)
```

## Components and Interfaces

### 1. ManualSalesController

**Responsibilities:**

-   Menyiapkan data tanggal default dalam timezone Asia/Jakarta untuk form create
-   Mengkonversi tanggal dari database ke timezone Asia/Jakarta untuk form edit
-   Memastikan input tanggal diproses dengan timezone yang benar

**Methods to Modify:**

-   `create()`: Mengirim tanggal hari ini dalam timezone Asia/Jakarta
-   `edit()`: Mengkonversi tanggal order ke timezone Asia/Jakarta

### 2. ManualSalesService

**Responsibilities:**

-   Memproses input tanggal dengan timezone Asia/Jakarta
-   Menyimpan tanggal ke database dengan timezone yang konsisten
-   Mengkonversi tanggal saat membaca dari database

**Methods to Modify:**

-   `determineSaleDate()`: Memastikan parsing tanggal menggunakan timezone Asia/Jakarta
-   `createManualSale()`: Menyimpan tanggal dengan timezone Asia/Jakarta
-   `updateManualSale()`: Update tanggal dengan timezone Asia/Jakarta

### 3. Blade Views

**Files to Modify:**

-   `resources/views/admin/manual-sales/create.blade.php`
-   `resources/views/admin/manual-sales/edit.blade.php`
-   `resources/views/admin/manual-sales/index.blade.php`

**Changes:**

-   Menggunakan helper Carbon untuk format tanggal dengan timezone
-   Menampilkan tanggal dalam format yang sesuai dengan timezone Asia/Jakarta

## Data Models

### Order Model

**Existing Fields:**

-   `created_at`: timestamp (akan diset dengan timezone Asia/Jakarta)
-   `updated_at`: timestamp (otomatis diset oleh Laravel)
-   `paid_at`: timestamp nullable

**Casts:**

```php
protected $casts = [
    'created_at' => 'datetime:Asia/Jakarta',
    'updated_at' => 'datetime:Asia/Jakarta',
    'paid_at' => 'datetime:Asia/Jakarta',
];
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Date storage consistency

_For any_ manual sales data being saved (create or update), the stored created_at timestamp should be in Asia/Jakarta timezone
**Validates: Requirements 3.1, 3.2**

### Property 2: Date input conversion

_For any_ date input from the form (daily, weekly, monthly, yearly), the system should convert it to Asia/Jakarta timezone before storage
**Validates: Requirements 3.3**

### Property 3: List display timezone

_For any_ sales entry displayed in the list view, the created_at and updated_at timestamps should be formatted in Asia/Jakarta timezone
**Validates: Requirements 3.4, 4.1**

### Property 4: Detail display timezone

_For any_ sales entry viewed in detail, all timestamps (created_at, updated_at, paid_at) should be displayed in Asia/Jakarta timezone
**Validates: Requirements 4.2**

### Property 5: Audit log timezone

_For any_ audit log entry created, the timestamp should be recorded in Asia/Jakarta timezone
**Validates: Requirements 4.3**

## Error Handling

### Timezone Conversion Errors

-   Jika parsing tanggal gagal, sistem akan menggunakan tanggal saat ini dalam timezone Asia/Jakarta
-   Log error akan dicatat untuk debugging
-   User akan menerima pesan error yang jelas

### Invalid Date Input

-   Validasi input tanggal sebelum processing
-   Pesan error yang informatif untuk user
-   Fallback ke tanggal default jika input tidak valid

## Testing Strategy

### Unit Testing

Unit tests akan mencakup:

-   Parsing tanggal dengan berbagai format input
-   Konversi timezone dari berbagai zona waktu ke Asia/Jakarta
-   Format display tanggal dalam timezone yang benar
-   Edge cases seperti tanggal di akhir bulan, tahun kabisat, dll

### Property-Based Testing

Property-based tests akan menggunakan PHPUnit dengan library Eris untuk PHP. Setiap property test akan:

-   Dijalankan minimal 100 iterasi untuk coverage yang baik
-   Menggunakan generator untuk membuat data random
-   Memverifikasi property yang harus selalu benar

Setiap property-based test HARUS:

-   Ditag dengan comment yang mereferensi property di design document
-   Format tag: `// Feature: timezone-manual-sales-fix, Property {number}: {property_text}`
-   Mengimplementasikan SATU property saja per test

## Implementation Notes

### Carbon Timezone Handling

Laravel menggunakan Carbon untuk date handling. Kita akan:

```php
// Set timezone untuk Carbon instance
$date = Carbon::parse($input)->timezone('Asia/Jakarta');

// Atau gunakan helper
$date = Carbon::parse($input, 'Asia/Jakarta');
```

### Blade View Formatting

Di Blade views, gunakan:

```blade
{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
```

### Controller Data Preparation

```php
// Untuk form create
$currentDate = Carbon::now('Asia/Jakarta')->format('Y-m-d');

// Untuk form edit
$orderDate = $order->created_at->timezone('Asia/Jakarta')->format('Y-m-d');
```
