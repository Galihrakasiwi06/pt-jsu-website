# Design Document

## Overview

Menghapus bagian "Produk Stok Menipis" dari dashboard admin dengan menghilangkan komponen UI, logika controller, dan query database terkait. Perubahan ini akan menyederhanakan dashboard dan meningkatkan performa dengan mengurangi operasi database yang tidak diperlukan.

## Architecture

### Current Architecture

```
AdminDashboardController
├── getStats() - statistik umum
├── getLowStockProducts() - produk stok menipis (AKAN DIHAPUS)
├── getPendingStockReports() - laporan pending
└── getRecentlyResolvedReports() - laporan selesai

Dashboard View
├── Stats Cards (3 kolom)
├── Stock Status Alert
├── Pending Reports + Recently Resolved (2 kolom)
├── Recent Orders + Low Stock Products (2 kolom) - AKAN DIUBAH
└── Expiring Products
```

### Target Architecture

```
AdminDashboardController
├── getStats() - statistik umum
├── getPendingStockReports() - laporan pending
└── getRecentlyResolvedReports() - laporan selesai

Dashboard View
├── Stats Cards (3 kolom)
├── Stock Status Alert
├── Pending Reports + Recently Resolved (2 kolom)
├── Recent Orders (1 kolom penuh atau disesuaikan)
└── Expiring Products
```

## Components and Interfaces

### Controller Changes

-   **AdminDashboardController@index**: Hapus logik untuk mengambil `$lowStockProducts`
-   **StockService**: Hapus method `getLowStockProducts()` jika ada
-   **Database Query**: Hapus query yang mengambil produk dengan stok 51-100kg

### View Changes

-   **resources/views/admin/dashboard.blade.php**:
    -   Hapus section "Low Stock Products"
    -   Sesuaikan grid layout dari 2 kolom menjadi layout yang sesuai
    -   Update responsive classes jika diperlukan

### Data Flow Changes

```
BEFORE:
Controller → Database (4 queries) → View (4 sections)
- Stats
- Pending Reports
- Recent Orders
- Low Stock Products ← DIHAPUS

AFTER:
Controller → Database (3 queries) → View (3 sections)
- Stats
- Pending Reports
- Recent Orders
```

## Data Models

### Removed Data Structures

```php
// Data yang akan dihapus dari controller
$lowStockProducts = [
    [
        'product' => Product,
        'current_stock' => int,
        'threshold' => int
    ]
];
```

### Affected Variables

-   `$lowStockProducts` - dihapus dari controller dan view
-   Grid layout classes - disesuaikan untuk layout baru

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Dashboard loads without low stock section

_For any_ admin dashboard request, the response should not contain any HTML elements with class "low-stock" or references to low stock products
**Validates: Requirements 1.1**

### Property 2: Controller does not query low stock data

_For any_ dashboard controller execution, no database queries should be made to retrieve products with stock between 51-100kg
**Validates: Requirements 1.4, 2.1**

### Property 3: Layout remains responsive

_For any_ screen size, the dashboard layout should remain properly aligned and responsive after removing the low stock section
**Validates: Requirements 3.1, 3.2**

### Property 4: Performance improvement

_For any_ dashboard load, the total number of database queries should be reduced compared to the previous version
**Validates: Requirements 1.5, 2.4**

## Error Handling

### Potential Issues

1. **Layout Breaking**: Grid layout mungkin tidak seimbang setelah penghapusan

    - **Solution**: Sesuaikan CSS classes dan responsive breakpoints

2. **Variable References**: Kemungkinan ada referensi ke `$lowStockProducts` di tempat lain

    - **Solution**: Cari dan hapus semua referensi menggunakan grep search

3. **Test Failures**: Test yang bergantung pada low stock products akan gagal
    - **Solution**: Update atau hapus test cases terkait

## Testing Strategy

### Unit Tests

-   Test controller tidak mengambil data low stock products
-   Test view tidak merender section low stock
-   Test layout responsiveness tetap baik

### Integration Tests

-   Test dashboard loading tanpa error
-   Test performa loading dashboard
-   Test responsive design di berbagai ukuran layar

### Manual Testing

-   Verifikasi tampilan dashboard di desktop dan mobile
-   Pastikan tidak ada broken layout atau spacing issues
-   Konfirmasi bahwa semua fungsi lain tetap bekerja normal
