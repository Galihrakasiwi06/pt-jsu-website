# Requirements Document

## Introduction

Fitur ini bertujuan untuk menyederhanakan form input penjualan manual dengan menghilangkan bagian "Informasi Pelanggan". Form akan difokuskan hanya pada input data penjualan produk, periode penjualan, dan informasi pembayaran. Perubahan ini akan membuat proses input data penjualan lebih cepat dan efisien, terutama untuk penjualan agregat atau rekap penjualan.

## Glossary

-   **Form Penjualan Manual**: Halaman web untuk menginput data penjualan secara manual oleh admin
-   **Informasi Pelanggan**: Bagian form yang berisi field nama pelanggan, nomor telepon, email, dan alamat
-   **Data Penjualan Produk**: Informasi tentang produk yang dijual, jumlah, dan harga
-   **Periode Penjualan**: Tipe periode (harian, mingguan, bulanan, tahunan) dan tanggal/waktu penjualan
-   **Order**: Record penjualan yang tersimpan di database
-   **Backend Validation**: Validasi data di sisi server menggunakan Laravel

## Requirements

### Requirement 1

**User Story:** Sebagai admin, saya ingin form penjualan manual yang lebih sederhana tanpa informasi pelanggan, sehingga saya dapat menginput data penjualan lebih cepat.

#### Acceptance Criteria

1. WHEN admin mengakses halaman tambah penjualan manual THEN sistem SHALL menampilkan form tanpa bagian "Informasi Pelanggan"
2. WHEN admin mengisi form penjualan THEN sistem SHALL hanya meminta input periode penjualan, produk, dan informasi pembayaran
3. WHEN admin submit form THEN sistem SHALL menyimpan data penjualan tanpa memerlukan data pelanggan
4. WHEN sistem menyimpan order THEN sistem SHALL mengisi field customer_name, customer_phone, customer_email, dan customer_address dengan nilai default
5. WHEN admin melihat halaman edit penjualan manual THEN sistem SHALL menampilkan form tanpa bagian "Informasi Pelanggan"

### Requirement 2

**User Story:** Sebagai sistem, saya perlu memastikan kompatibilitas dengan struktur database yang ada, sehingga data penjualan tetap dapat tersimpan dengan benar.

#### Acceptance Criteria

1. WHEN sistem menyimpan order baru THEN sistem SHALL mengisi customer_name dengan nilai "Penjualan Manual"
2. WHEN sistem menyimpan order baru THEN sistem SHALL mengisi customer_phone dengan nilai "-"
3. WHEN sistem menyimpan order baru THEN sistem SHALL mengisi customer_email dengan nilai null atau string kosong
4. WHEN sistem menyimpan order baru THEN sistem SHALL mengisi customer_address dengan nilai "-"
5. WHEN sistem melakukan validasi backend THEN sistem SHALL tidak memerlukan field customer_name, customer_phone, dan customer_address sebagai required

### Requirement 3

**User Story:** Sebagai admin, saya ingin halaman detail dan daftar penjualan tetap berfungsi normal, sehingga saya dapat melihat data penjualan yang sudah tersimpan.

#### Acceptance Criteria

1. WHEN admin melihat halaman detail penjualan THEN sistem SHALL menampilkan informasi pelanggan dengan nilai default jika tidak ada data pelanggan
2. WHEN admin melihat daftar penjualan THEN sistem SHALL menampilkan semua penjualan termasuk yang memiliki data pelanggan default
3. WHEN sistem menampilkan data pelanggan default THEN sistem SHALL menampilkan "Penjualan Manual" sebagai nama pelanggan
4. WHEN admin melakukan filter atau pencarian THEN sistem SHALL tetap dapat memproses penjualan dengan data pelanggan default
