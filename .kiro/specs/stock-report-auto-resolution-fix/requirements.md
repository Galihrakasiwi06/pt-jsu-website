# Requirements Document

## Introduction

Sistem laporan stok saat ini mengalami masalah dimana admin tidak dapat menyelesaikan laporan stok karena error 404, dan laporan stok tidak otomatis berubah status menjadi "resolved" ketika admin memperbarui stok produk. Sistem juga tidak otomatis menghapus notifikasi yang sudah tidak relevan.

## Glossary

-   **Stock Report**: Laporan stok yang dibuat oleh staff ketika menemukan masalah stok
-   **Admin**: Pengguna dengan role admin yang dapat mengelola laporan stok
-   **Staff**: Pengguna dengan role staff yang dapat membuat laporan stok
-   **Auto-Resolution**: Proses otomatis mengubah status laporan menjadi resolved ketika masalah stok sudah teratasi
-   **Notification Cleanup**: Proses menghapus notifikasi yang sudah tidak relevan

## Requirements

### Requirement 1

**User Story:** Sebagai admin, saya ingin dapat menyelesaikan laporan stok tanpa error, sehingga saya dapat mengelola laporan dengan efektif.

#### Acceptance Criteria

1. WHEN admin mengklik tombol "Selesai" pada laporan stok THEN sistem SHALL memproses request tanpa error 404
2. WHEN admin menggunakan bulk action untuk menyelesaikan laporan THEN sistem SHALL memproses semua laporan yang dipilih
3. WHEN admin menyelesaikan laporan THEN sistem SHALL mengupdate status laporan menjadi "resolved"
4. WHEN laporan berhasil diselesaikan THEN sistem SHALL menampilkan pesan sukses
5. WHEN terjadi error saat menyelesaikan laporan THEN sistem SHALL menampilkan pesan error yang jelas

### Requirement 2

**User Story:** Sebagai admin, saya ingin laporan stok otomatis berubah status menjadi resolved ketika saya memperbarui stok, sehingga saya tidak perlu manual menyelesaikan laporan satu per satu.

#### Acceptance Criteria

1. WHEN admin menambah stok untuk produk yang memiliki laporan "out_of_stock" THEN sistem SHALL otomatis mengubah status laporan menjadi "resolved"
2. WHEN admin menambah stok untuk produk yang memiliki laporan "low_stock" hingga di atas threshold THEN sistem SHALL otomatis mengubah status laporan menjadi "resolved"
3. WHEN admin mengupdate stok untuk produk yang memiliki laporan "expired_stock" THEN sistem SHALL otomatis mengubah status laporan menjadi "resolved"
4. WHEN laporan otomatis resolved THEN sistem SHALL menambahkan catatan admin yang menjelaskan auto-resolution
5. WHEN laporan otomatis resolved THEN sistem SHALL mencatat admin yang melakukan update stok

### Requirement 3

**User Story:** Sebagai staff, saya ingin melihat status laporan saya berubah menjadi resolved ketika admin sudah mengatasi masalah stok, sehingga saya tahu masalah sudah teratasi.

#### Acceptance Criteria

1. WHEN admin menyelesaikan laporan stok THEN status laporan di dashboard staff SHALL berubah menjadi "resolved"
2. WHEN laporan otomatis resolved karena stock update THEN status laporan di dashboard staff SHALL berubah menjadi "resolved"
3. WHEN laporan berubah status menjadi resolved THEN notifikasi terkait laporan tersebut SHALL dihapus dari dashboard staff
4. WHEN laporan resolved THEN staff SHALL dapat melihat catatan admin di detail laporan
5. WHEN laporan resolved THEN staff SHALL dapat melihat timestamp kapan laporan diselesaikan

### Requirement 4

**User Story:** Sebagai sistem, saya ingin otomatis menghapus notifikasi yang sudah tidak relevan ketika laporan stok diselesaikan, sehingga pengguna tidak melihat notifikasi yang sudah usang.

#### Acceptance Criteria

1. WHEN laporan stok diselesaikan secara manual THEN sistem SHALL menghapus semua notifikasi terkait produk tersebut jika stok sudah memadai
2. WHEN laporan stok otomatis resolved karena stock update THEN sistem SHALL menghapus semua notifikasi terkait produk tersebut
3. WHEN stok produk diupdate menjadi di atas threshold THEN sistem SHALL menghapus notifikasi stock alert untuk produk tersebut
4. WHEN notifikasi dihapus THEN sistem SHALL mencatat log untuk audit trail
5. WHEN notifikasi dihapus THEN dashboard admin dan staff SHALL menampilkan jumlah notifikasi yang sudah diupdate
