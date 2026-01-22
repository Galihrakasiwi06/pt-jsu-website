# SPESIFIKASI LENGKAP WEBSITE E-COMMERCE

# PT JAYA SATWA UNGGUL

---

**Dokumen Spesifikasi Teknis**  
**Website E-Commerce Pakan Ternak**  
**Versi 1.0**  
**Tanggal: Desember 2024**

---

## DAFTAR ISI

1. [RINGKASAN EKSEKUTIF](#ringkasan-eksekutif)
2. [GAMBARAN UMUM SISTEM](#gambaran-umum-sistem)
3. [KEBUTUHAN FUNGSIONAL](#kebutuhan-fungsional)
4. [ARSITEKTUR SISTEM](#arsitektur-sistem)
5. [DESAIN DATABASE](#desain-database)
6. [SPESIFIKASI TEKNIS](#spesifikasi-teknis)
7. [RENCANA IMPLEMENTASI](#rencana-implementasi)
8. [PENGUJIAN SISTEM](#pengujian-sistem)
9. [KEAMANAN SISTEM](#keamanan-sistem)
10. [LAMPIRAN](#lampiran)

---

## 1. RINGKASAN EKSEKUTIF

### 1.1 Tujuan Dokumen

Dokumen ini berisi spesifikasi lengkap untuk pengembangan website e-commerce PT Jaya Satwa Unggul yang menyediakan platform penjualan online untuk produk pakan ternak berkualitas tinggi.

### 1.2 Ruang Lingkup Proyek

Website ini akan menyediakan:

-   Platform e-commerce lengkap untuk penjualan pakan ternak
-   Sistem manajemen stok canggih dengan metode FIFO/FEFO
-   Integrasi pembayaran QRIS melalui Midtrans
-   Dashboard admin dan staff untuk operasional bisnis
-   Sistem notifikasi real-time
-   Laporan penjualan dan analitik bisnis

### 1.3 Stakeholder

-   **Pelanggan**: Peternak dan distributor pakan ternak
-   **Admin**: Pengelola sistem dengan akses penuh
-   **Staff**: Karyawan dengan akses terbatas untuk laporan stok
-   **Manajemen**: Pemilik bisnis untuk monitoring performa

---

## 2. GAMBARAN UMUM SISTEM

### 2.1 Deskripsi Sistem

PT Jaya Satwa Unggul E-Commerce Website adalah aplikasi web berbasis Laravel yang menyediakan platform penjualan online untuk 17 jenis produk pakan ternak berkualitas. Sistem ini dilengkapi dengan manajemen stok canggih menggunakan metode FIFO (First In First Out) dan FEFO (First Expired First Out) untuk memastikan kualitas produk tetap terjaga.

### 2.2 Fitur Utama

#### 2.2.1 Website Publik

-   **Katalog Produk**: 17 jenis pakan ternak dengan spesifikasi lengkap
-   **Pencarian & Filter**: Pencarian berdasarkan nama, kode, atau kategori
-   **Keranjang Belanja**: Sistem keranjang dengan floating button
-   **Pembayaran QRIS**: Integrasi dengan Midtrans untuk pembayaran digital
-   **Desain Responsif**: Tampilan optimal di semua perangkat
-   **Pilihan Kemasan**: Tersedia kemasan 7kg, 20kg, 40kg, 50kg

#### 2.2.2 Panel Admin

-   **Dashboard Real-time**: Statistik penjualan dan stok terkini
-   **Manajemen Produk**: CRUD produk dengan validasi lengkap
-   **Manajemen Stok**: Sistem FIFO/FEFO untuk rotasi stok
-   **Manajemen Transaksi**: Tracking pesanan dan update status
-   **Analitik Bisnis**: Laporan penjualan dan analisis stok
-   **Notifikasi Stok**: Alert untuk stok menipis dan kadaluarsa
-   **Monitoring Kadaluarsa**: Tracking produk mendekati tanggal kadaluarsa

#### 2.2.3 Panel Staff

-   **Dashboard Terbatas**: Akses ke informasi stok dan pesanan
-   **Laporan Stok**: Kemampuan membuat laporan kondisi stok
-   **Notifikasi**: Menerima dan mengelola notifikasi sistem

### 2.3 Kategori Produk

1. **Silase** - SIL-B
2. **Konsentrat** - KOM, KOM-C1, KOM-C2, KSM-C1, ATF-C1, ATF-C2, ATF-C3, SN-01 s/d SN-05
3. **Pakan Fermentasi** - KSO, KST
4. **Probiotik** - PRO-R
5. **Molases** - MOL
6. **Suplemen** - Berbagai jenis suplemen ternak

---

## 3. KEBUTUHAN FUNGSIONAL

### 3.1 Katalog Produk Publik

**Cerita Pengguna**: Sebagai pelanggan, saya ingin menjelajahi dan mencari produk, sehingga saya dapat menemukan pakan ternak yang tepat untuk ternak saya.

**Kriteria Penerimaan**:

1. Sistem HARUS menampilkan semua produk aktif dengan nama, kode, harga, dan foto utama
2. KETIKA pelanggan mencari produk, Sistem HARUS mengembalikan hasil yang relevan berdasarkan nama, kode, atau kategori
3. KETIKA pelanggan memfilter berdasarkan kategori, Sistem HARUS menampilkan hanya produk dari kategori tersebut
4. KETIKA pelanggan melihat detail produk, Sistem HARUS menampilkan informasi produk lengkap termasuk spesifikasi dan foto
5. Sistem HARUS menampilkan status ketersediaan produk (ready, stok rendah, habis)
6. Sistem HARUS mendukung 6 kategori produk: silase, konsentrat, fermentasi, suplemen, probiotik, molases

### 3.2 Manajemen Keranjang Belanja

**Cerita Pengguna**: Sebagai pelanggan, saya ingin mengelola item di keranjang saya, sehingga saya dapat mempersiapkan pesanan sebelum checkout.

**Kriteria Penerimaan**:

1. KETIKA pelanggan menambahkan produk ke keranjang, Sistem HARUS menyimpan item dengan ukuran kemasan dan jumlah yang dipilih
2. KETIKA pelanggan mengupdate jumlah item keranjang, Sistem HARUS menghitung ulang subtotal dan total
3. KETIKA pelanggan menghapus item dari keranjang, Sistem HARUS mengupdate total keranjang
4. Sistem HARUS memvalidasi ketersediaan stok sebelum mengizinkan item ditambahkan ke keranjang
5. Sistem HARUS mempertahankan data keranjang di seluruh sesi browser
6. Sistem HARUS menampilkan tombol keranjang mengambang dengan jumlah item

### 3.3 Pemrosesan Pesanan dan Checkout

**Cerita Pengguna**: Sebagai pelanggan, saya ingin melakukan pesanan dan pembayaran, sehingga saya dapat membeli produk pakan ternak.

**Kriteria Penerimaan**:

1. KETIKA pelanggan melanjutkan ke checkout, Sistem HARUS memvalidasi semua item keranjang memiliki stok yang cukup
2. KETIKA pelanggan mengirimkan informasi pesanan, Sistem HARUS membuat pesanan dengan nomor pesanan unik
3. KETIKA pesanan dibuat, Sistem HARUS mereservasi stok selama 24 jam
4. Sistem HARUS mendukung multiple metode pembayaran: QRIS, cash, transfer, lainnya
5. KETIKA metode pembayaran adalah QRIS, Sistem HARUS terintegrasi dengan gateway pembayaran Midtrans
6. KETIKA pembayaran dikonfirmasi, Sistem HARUS mengurangi stok menggunakan metode FEFO dan menandai pesanan sebagai dibayar

### 3.4 Manajemen Stok dengan FIFO/FEFO

**Cerita Pengguna**: Sebagai admin, saya ingin mengelola stok produk dengan metode FIFO/FEFO, sehingga kualitas produk terjaga dan pemborosan diminimalkan.

**Kriteria Penerimaan**:

1. KETIKA menambahkan stok baru, Sistem HARUS membuat batch stok dengan tanggal masuk dan tanggal kadaluarsa
2. KETIKA mengurangi stok untuk pesanan, Sistem HARUS menggunakan metode FEFO (First Expired First Out)
3. KETIKA produk tidak memiliki tanggal kadaluarsa, Sistem HARUS menggunakan metode FIFO (First In First Out)
4. Sistem HARUS mendukung multiple ukuran kemasan: 7kg, 20kg, 40kg, 50kg
5. Sistem HARUS melacak pergerakan stok dengan audit log
6. Sistem HARUS mencegah kuantitas stok negatif

### 3.5 Monitoring Stok dan Alert

**Cerita Pengguna**: Sebagai admin, saya ingin memantau level stok dan menerima alert, sehingga saya dapat mempertahankan inventori yang memadai.

**Kriteria Penerimaan**:

1. Sistem HARUS mengkategorikan status stok sebagai: ready, kritis (rendah), habis (out of stock)
2. KETIKA stok turun di bawah threshold, Sistem HARUS membuat notifikasi stok rendah
3. KETIKA stok mencapai nol, Sistem HARUS membuat notifikasi stok habis
4. KETIKA produk akan kadaluarsa dalam 30 hari, Sistem HARUS menampilkan alert produk kadaluarsa
5. Sistem HARUS mengizinkan threshold stok kustom per produk
6. Sistem HARUS menyediakan dashboard monitoring stok real-time

---

### 3.6 Dashboard Admin dan Analitik

**Cerita Pengguna**: Sebagai admin, saya ingin melihat analitik bisnis dan mengelola operasi, sehingga saya dapat membuat keputusan yang tepat.

**Kriteria Penerimaan**:

1. Sistem HARUS menampilkan metrik kunci: total pesanan, revenue, jumlah produk, status stok
2. Sistem HARUS menampilkan pesanan terbaru dengan status pembayaran
3. Sistem HARUS menampilkan laporan stok pending dari staff
4. Sistem HARUS menampilkan produk yang akan kadaluarsa dalam 30 hari
5. Sistem HARUS menyediakan update real-time untuk statistik dashboard
6. Sistem HARUS meng-cache data dashboard dengan TTL yang dapat dikonfigurasi untuk performa

### 3.7 Sistem Laporan Stok Staff

**Cerita Pengguna**: Sebagai staff, saya ingin melaporkan masalah stok, sehingga admin dapat mengambil tindakan korektif.

**Kriteria Penerimaan**:

1. KETIKA staff mengidentifikasi masalah stok, Sistem HARUS mengizinkan pembuatan laporan stok
2. Sistem HARUS mendukung tipe laporan: out_of_stock, low_stock, damaged, expired
3. KETIKA staff membuat laporan, Sistem HARUS memberitahu pengguna admin
4. Sistem HARUS melacak status laporan: pending, acknowledged, resolved
5. Sistem HARUS mengizinkan admin untuk acknowledge dan resolve laporan
6. Sistem HARUS mempertahankan audit trail dari semua aktivitas laporan stok

### 3.8 Autentikasi dan Otorisasi Pengguna

**Cerita Pengguna**: Sebagai administrator sistem, saya ingin mengontrol akses ke berbagai bagian sistem, sehingga keamanan terjaga.

**Kriteria Penerimaan**:

1. Sistem HARUS mendukung tiga peran pengguna: admin, staff, customer (guest)
2. KETIKA admin login, Sistem HARUS menyediakan akses ke semua fitur manajemen
3. KETIKA staff login, Sistem HARUS menyediakan akses terbatas ke laporan stok dan melihat pesanan
4. Sistem HARUS menggunakan hashing password yang aman (bcrypt)
5. Sistem HARUS mengimplementasikan proteksi CSRF untuk semua form
6. Sistem HARUS mempertahankan sesi pengguna dengan timeout yang dapat dikonfigurasi

---

## 4. ARSITEKTUR SISTEM

### 4.1 Arsitektur High-Level

Sistem menggunakan arsitektur MVC (Model-View-Controller) berbasis Laravel dengan service layer untuk business logic:

```
┌─────────────────────────────────────────────────────────────┐
│                    FRONTEND LAYER                           │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐          │
│  │ Blade       │ │ Tailwind    │ │ Alpine.js   │          │
│  │ Templates   │ │ CSS         │ │ JavaScript  │          │
│  └─────────────┘ └─────────────┘ └─────────────┘          │
└─────────────────────────────────────────────────────────────┘
                              │
┌─────────────────────────────────────────────────────────────┐
│                  APPLICATION LAYER                          │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐          │
│  │ Controllers │ │ Middleware  │ │ Services    │          │
│  └─────────────┘ └─────────────┘ └─────────────┘          │
│                              │                              │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐          │
│  │ Models      │ │ Validation  │ │ Events      │          │
│  └─────────────┘ └─────────────┘ └─────────────┘          │
└─────────────────────────────────────────────────────────────┘
                              │
┌─────────────────────────────────────────────────────────────┐
│                     DATA LAYER                              │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐          │
│  │ MySQL       │ │ File        │ │ Session     │          │
│  │ Database    │ │ Storage     │ │ Storage     │          │
│  └─────────────┘ └─────────────┘ └─────────────┘          │
└─────────────────────────────────────────────────────────────┘
                              │
┌─────────────────────────────────────────────────────────────┐
│                  EXTERNAL SERVICES                          │
│  ┌─────────────┐ ┌─────────────┐                          │
│  │ Midtrans    │ │ QRIS        │                          │
│  │ Gateway     │ │ Provider    │                          │
│  └─────────────┘ └─────────────┘                          │
└─────────────────────────────────────────────────────────────┘
```

### 4.2 Service Layer Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    CORE SERVICES                            │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐          │
│  │ StockService│ │ CartService │ │ Midtrans    │          │
│  │             │ │             │ │ Service     │          │
│  └─────────────┘ └─────────────┘ └─────────────┘          │
│                              │                              │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐          │
│  │ Payment     │ │ Notification│ │ Analytics   │          │
│  │ AuditService│ │ Service     │ │ Service     │          │
│  └─────────────┘ └─────────────┘ └─────────────┘          │
└─────────────────────────────────────────────────────────────┘
```

### 4.3 Komponen Utama

#### 4.3.1 Komponen Manajemen Produk

-   **ProductController**: Menangani tampilan katalog produk publik
-   **AdminProductController**: Operasi CRUD untuk produk
-   **ProductPhotoController**: Manajemen foto produk multiple

#### 4.3.2 Komponen Keranjang Belanja

-   **CartService**: Penyimpanan keranjang berbasis sesi
-   **CartController**: Operasi RESTful keranjang dengan dukungan AJAX

#### 4.3.3 Komponen Pemrosesan Pesanan

-   **CheckoutController**: Proses checkout multi-step
-   **OrderModel**: Manajemen lifecycle pesanan dengan optimistic locking

#### 4.3.4 Komponen Manajemen Stok

-   **StockService**: Algoritma rotasi stok FIFO/FEFO
-   **StockController**: Interface manajemen stok admin
-   **StockBatch Model**: Tracking batch stok individual

#### 4.3.5 Komponen Pemrosesan Pembayaran

-   **MidtransService**: Generasi snap token dan pemrosesan webhook
-   **PaymentAuditService**: Logging aktivitas pembayaran

---

## 5. DESAIN DATABASE

### 5.1 Entitas Utama

#### 5.1.1 Tabel Products

```sql
CREATE TABLE products (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    feed_type VARCHAR(100),
    crude_protein VARCHAR(50),
    target_livestock VARCHAR(255),
    form VARCHAR(100),
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    category ENUM('silase','konsentrat','fermentasi','suplemen','probiotik','molases') NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    stock_threshold INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### 5.1.2 Tabel Stock_Batches

```sql
CREATE TABLE stock_batches (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    product_id BIGINT NOT NULL,
    quantity INT NOT NULL,
    entry_date DATE NOT NULL,
    expiry_date DATE,
    package_size ENUM('7kg','20kg','40kg','50kg') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```

#### 5.1.3 Tabel Orders

```sql
CREATE TABLE orders (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_address TEXT NOT NULL,
    total_amount DECIMAL(12,2) NOT NULL,
    payment_method ENUM('qris','cash','transfer','other') NOT NULL,
    payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
    order_status ENUM('pending','processing','completed','cancelled') DEFAULT 'pending',
    snap_token VARCHAR(255),
    is_manual_entry BOOLEAN DEFAULT FALSE,
    created_by BIGINT,
    paid_at TIMESTAMP NULL,
    payment_expired_at TIMESTAMP NULL,
    version INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);
```

### 5.2 Relasi Database

```
Products (1) ──── (N) Stock_Batches
Products (1) ──── (N) Order_Items
Products (1) ──── (N) Product_Photos
Orders (1) ──── (N) Order_Items
Users (1) ──── (N) Orders
Users (1) ──── (N) Stock_Reports
Products (1) ──── (N) Stock_Reports
```

---

## 6. SPESIFIKASI TEKNIS

### 6.1 Teknologi yang Digunakan

#### 6.1.1 Backend

-   **Framework**: Laravel 12.x
-   **Bahasa**: PHP 8.2+
-   **Database**: MySQL 8.0
-   **Server Web**: Apache/Nginx
-   **Caching**: Redis/Database Cache

#### 6.1.2 Frontend

-   **Template Engine**: Blade Templates
-   **CSS Framework**: Tailwind CSS
-   **JavaScript**: Alpine.js
-   **Build Tool**: Vite
-   **Icons**: Heroicons

#### 6.1.3 Integrasi Eksternal

-   **Payment Gateway**: Midtrans
-   **QRIS Provider**: Terintegrasi melalui Midtrans
-   **File Storage**: Laravel File Storage
-   **Email**: Laravel Mail

### 6.2 Algoritma FIFO/FEFO

#### 6.2.1 FEFO (First Expired First Out)

```php
public function deductStockFEFO(int $productId, int $quantity): bool
{
    // Prioritas batch dengan tanggal kadaluarsa terdekat
    $batchesWithExpiry = StockBatch::where('product_id', $productId)
        ->where('quantity', '>', 0)
        ->whereNotNull('expiry_date')
        ->orderBy('expiry_date', 'asc')
        ->get();

    $remaining = $quantity;
    foreach ($batchesWithExpiry as $batch) {
        if ($remaining <= 0) break;

        $deduct = min($batch->quantity, $remaining);
        $batch->quantity -= $deduct;
        $batch->save();

        $remaining -= $deduct;
    }

    // Jika masih ada sisa, gunakan FIFO untuk batch tanpa expiry
    if ($remaining > 0) {
        return $this->deductStockFIFO($productId, $remaining);
    }

    return true;
}
```

#### 6.2.2 FIFO (First In First Out)

```php
public function deductStockFIFO(int $productId, int $quantity): bool
{
    // Prioritas batch dengan tanggal masuk terlama
    $batches = StockBatch::where('product_id', $productId)
        ->where('quantity', '>', 0)
        ->orderBy('entry_date', 'asc')
        ->get();

    $remaining = $quantity;
    foreach ($batches as $batch) {
        if ($remaining <= 0) break;

        $deduct = min($batch->quantity, $remaining);
        $batch->quantity -= $deduct;
        $batch->save();

        $remaining -= $deduct;
    }

    return $remaining == 0;
}
```

### 6.3 Sistem Notifikasi

#### 6.3.1 Jenis Notifikasi

1. **Stok Rendah**: Ketika stok di bawah threshold
2. **Stok Habis**: Ketika stok mencapai nol
3. **Produk Kadaluarsa**: Produk akan kadaluarsa dalam 30 hari
4. **Pembayaran Diterima**: Konfirmasi pembayaran
5. **Laporan Staff**: Laporan baru dari staff

#### 6.3.2 Mekanisme Delivery

-   **Real-time**: Melalui AJAX polling
-   **Database**: Penyimpanan notifikasi persisten
-   **Auto-cleanup**: Pembersihan otomatis notifikasi lama

### 6.4 Sistem Caching

#### 6.4.1 Strategi Caching

-   **Dashboard Stats**: TTL 60 detik
-   **Product Catalog**: TTL 300 detik
-   **Stock Reports**: TTL 30 detik
-   **Sales Reports**: TTL 1800 detik

#### 6.4.2 Cache Invalidation

-   **Manual**: Melalui admin interface
-   **Automatic**: Berdasarkan event tertentu
-   **Selective**: Invalidasi cache spesifik

---

## 7. RENCANA IMPLEMENTASI

### 7.1 Fase Implementasi

#### 7.1.1 Fase 1: Fondasi Sistem (Minggu 1-2)

**Tujuan**: Membangun struktur dasar aplikasi

-   Setup project Laravel dan konfigurasi database
-   Implementasi model dasar: Product, Order, User, StockBatch
-   Setup autentikasi dan otorisasi
-   Implementasi katalog produk dasar

**Deliverables**:

-   Struktur project yang lengkap
-   Model dan relasi database
-   Sistem autentikasi admin/staff
-   Katalog produk dengan pencarian dan filter

#### 7.1.2 Fase 2: E-commerce Core (Minggu 3-4)

**Tujuan**: Implementasi fitur e-commerce utama

-   Sistem keranjang belanja
-   Proses checkout dan pembuatan pesanan
-   Integrasi pembayaran Midtrans
-   Sistem reservasi stok dasar

**Deliverables**:

-   Keranjang belanja fungsional
-   Proses checkout lengkap
-   Integrasi pembayaran QRIS
-   Sistem reservasi stok 24 jam

#### 7.1.3 Fase 3: Manajemen Stok Lanjutan (Minggu 5-6)

**Tujuan**: Implementasi algoritma FIFO/FEFO

-   StockService dengan algoritma FIFO/FEFO
-   Manajemen batch stok
-   Audit logging pergerakan stok
-   Sistem monitoring stok

**Deliverables**:

-   Algoritma FIFO/FEFO yang berfungsi
-   Tracking batch stok lengkap
-   Audit trail pergerakan stok
-   Dashboard monitoring stok

#### 7.1.4 Fase 4: Dashboard dan Analitik (Minggu 7-8)

**Tujuan**: Dashboard admin dan sistem laporan

-   Dashboard admin dengan metrik real-time
-   Sistem laporan stok untuk staff
-   Analitik penjualan dan performa
-   Sistem notifikasi

**Deliverables**:

-   Dashboard admin lengkap
-   Sistem laporan staff
-   Laporan penjualan dan analitik
-   Sistem notifikasi real-time

#### 7.1.5 Fase 5: Fitur Lanjutan (Minggu 9-10)

**Tujuan**: Fitur tambahan dan optimasi

-   Manajemen foto produk
-   Entry penjualan manual
-   Optimasi performa dan caching
-   Testing komprehensif

**Deliverables**:

-   Sistem foto produk multi-size
-   Entry penjualan manual
-   Sistem caching yang optimal
-   Test suite lengkap

### 7.2 Metodologi Pengembangan

#### 7.2.1 Pendekatan Incremental

-   Setiap fase menghasilkan fitur yang dapat digunakan
-   Testing dilakukan di setiap tahap
-   Feedback user diintegrasikan secara berkelanjutan

#### 7.2.2 Quality Assurance

-   **Unit Testing**: Untuk setiap komponen
-   **Property-Based Testing**: Untuk validasi algoritma
-   **Integration Testing**: Untuk workflow end-to-end
-   **Performance Testing**: Untuk optimasi sistem

### 7.3 Milestone dan Deliverables

| Minggu | Milestone            | Deliverables                            |
| ------ | -------------------- | --------------------------------------- |
| 1-2    | Fondasi Sistem       | Project setup, Models, Auth, Katalog    |
| 3-4    | E-commerce Core      | Cart, Checkout, Payment, Reservasi      |
| 5-6    | Manajemen Stok       | FIFO/FEFO, Batch, Audit, Monitoring     |
| 7-8    | Dashboard & Analitik | Admin dashboard, Reports, Notifications |
| 9-10   | Fitur Lanjutan       | Photos, Manual sales, Optimization      |

---

## 8. PENGUJIAN SISTEM

### 8.1 Strategi Pengujian Dual

#### 8.1.1 Unit Testing

-   **Tujuan**: Memverifikasi contoh spesifik dan edge cases
-   **Fokus**: Titik integrasi antar komponen, kondisi error
-   **Framework**: PHPUnit
-   **Coverage**: Minimum 80% code coverage

#### 8.1.2 Property-Based Testing

-   **Tujuan**: Memverifikasi properti universal di semua input
-   **Fokus**: Algoritma FIFO/FEFO, kalkulasi keranjang, validasi data
-   **Framework**: PHPUnit dengan Eris library
-   **Iterasi**: Minimum 100 iterasi per test

### 8.2 Kategori Pengujian

#### 8.2.1 Pengujian Manajemen Stok

-   Kebenaran algoritma FIFO/FEFO di semua skenario stok
-   Konsistensi reservasi dan pelepasan stok
-   Akurasi kalkulasi status stok
-   Kelengkapan audit trail untuk semua pergerakan stok

#### 8.2.2 Pengujian Keranjang dan Pesanan

-   Akurasi kalkulasi keranjang di semua operasi
-   Validasi pembuatan pesanan dan keunikan
-   Validasi metode pembayaran dan pemrosesan
-   Validasi ketersediaan stok selama checkout

#### 8.2.3 Pengujian Autentikasi Pengguna

-   Validasi kontrol akses berbasis peran
-   Hashing password dan manajemen sesi
-   Proteksi CSRF di semua form
-   Enforcement permission untuk semua tipe user

### 8.3 Pengujian Performa

#### 8.3.1 Skenario Load Testing

-   Proses checkout pengguna concurrent
-   Update stok dan kalkulasi volume tinggi
-   Update real-time dashboard under load
-   Performa upload dan pemrosesan file

#### 8.3.2 Validasi Caching

-   Rasio cache hit/miss untuk data dashboard
-   Kebenaran invalidasi cache
-   Performa penyimpanan sesi
-   Validasi optimasi query database

---

## 9. KEAMANAN SISTEM

### 9.1 Keamanan Aplikasi

#### 9.1.1 Autentikasi dan Otorisasi

-   **Password Hashing**: Menggunakan bcrypt dengan salt
-   **Session Management**: Timeout yang dapat dikonfigurasi
-   **Role-Based Access Control**: Admin, Staff, Customer
-   **CSRF Protection**: Token CSRF untuk semua form

#### 9.1.2 Validasi Input

-   **Server-side Validation**: Validasi semua input di backend
-   **SQL Injection Prevention**: Menggunakan Eloquent ORM
-   **XSS Protection**: Escape output dan sanitasi input
-   **File Upload Security**: Validasi tipe dan ukuran file

#### 9.1.3 Keamanan Data

-   **Encryption**: Data sensitif dienkripsi
-   **Audit Logging**: Log semua aktivitas penting
-   **Data Backup**: Backup otomatis database
-   **Access Logging**: Log akses dan aktivitas user

### 9.2 Keamanan Infrastruktur

#### 9.2.1 Server Security

-   **HTTPS**: SSL/TLS untuk semua komunikasi
-   **Firewall**: Konfigurasi firewall yang ketat
-   **Regular Updates**: Update sistem dan dependencies
-   **Monitoring**: Monitoring keamanan real-time

#### 9.2.2 Database Security

-   **Connection Encryption**: Koneksi database terenkripsi
-   **User Privileges**: Minimal privilege principle
-   **Regular Backups**: Backup terenkripsi dan terjadwal
-   **Access Control**: Kontrol akses database yang ketat

### 9.3 Keamanan Pembayaran

#### 9.3.1 PCI DSS Compliance

-   **No Card Storage**: Tidak menyimpan data kartu
-   **Secure Transmission**: Transmisi data terenkripsi
-   **Midtrans Integration**: Menggunakan gateway terpercaya
-   **Audit Trail**: Log semua transaksi pembayaran

#### 9.3.2 Fraud Prevention

-   **Transaction Monitoring**: Monitoring transaksi mencurigakan
-   **Rate Limiting**: Pembatasan request per IP
-   **Duplicate Prevention**: Pencegahan transaksi duplikat
-   **Webhook Validation**: Validasi signature webhook

---

## 10. LAMPIRAN

### 10.1 Glossary Teknis

| Istilah                    | Definisi                                                                    |
| -------------------------- | --------------------------------------------------------------------------- |
| **FIFO**                   | First In First Out - Metode rotasi stok berdasarkan tanggal masuk           |
| **FEFO**                   | First Expired First Out - Metode rotasi stok berdasarkan tanggal kadaluarsa |
| **QRIS**                   | Quick Response Code Indonesian Standard untuk pembayaran                    |
| **Snap Token**             | Token pembayaran yang dihasilkan Midtrans                                   |
| **Webhook**                | HTTP callback untuk notifikasi real-time                                    |
| **Optimistic Locking**     | Teknik concurrency control untuk mencegah konflik data                      |
| **Property-Based Testing** | Metode testing dengan input random untuk validasi properti universal        |

### 10.2 Konfigurasi Environment

#### 10.2.1 Development Environment

```env
APP_ENV=local
APP_DEBUG=true
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pt_jsu_dev
MIDTRANS_IS_PRODUCTION=false
CACHE_DRIVER=database
```

#### 10.2.2 Production Environment

```env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=production_host
DB_PORT=3306
DB_DATABASE=pt_jsu_prod
MIDTRANS_IS_PRODUCTION=true
CACHE_DRIVER=redis
```

### 10.3 API Endpoints

#### 10.3.1 Public API

-   `GET /api/products` - Daftar produk
-   `GET /api/products/{id}` - Detail produk
-   `POST /api/cart/add` - Tambah ke keranjang
-   `POST /api/orders` - Buat pesanan

#### 10.3.2 Admin API

-   `GET /api/admin/dashboard` - Data dashboard
-   `POST /api/admin/stock/add` - Tambah stok
-   `GET /api/admin/reports` - Laporan penjualan
-   `POST /api/admin/notifications/read` - Tandai notifikasi dibaca

### 10.4 Database Schema Lengkap

#### 10.4.1 Tabel Utama

1. **products** - Data produk pakan ternak
2. **stock_batches** - Batch stok dengan FIFO/FEFO
3. **orders** - Data pesanan pelanggan
4. **order_items** - Detail item pesanan
5. **users** - Data admin dan staff
6. **notifications** - Sistem notifikasi
7. **stock_reports** - Laporan stok dari staff
8. **payment_audit_logs** - Audit log pembayaran
9. **stock_movement_logs** - Log pergerakan stok
10. **company_profiles** - Profil perusahaan

#### 10.4.2 Indeks Database

```sql
-- Indeks untuk performa query
CREATE INDEX idx_products_category ON products(category);
CREATE INDEX idx_products_active ON products(is_active);
CREATE INDEX idx_stock_batches_product ON stock_batches(product_id);
CREATE INDEX idx_stock_batches_expiry ON stock_batches(expiry_date);
CREATE INDEX idx_orders_status ON orders(payment_status, order_status);
CREATE INDEX idx_orders_date ON orders(created_at);
```

### 10.5 Monitoring dan Maintenance

#### 10.5.1 Key Performance Indicators (KPI)

-   **Response Time**: < 2 detik untuk halaman utama
-   **Uptime**: > 99.5% availability
-   **Database Performance**: Query time < 100ms
-   **Cache Hit Ratio**: > 80% untuk data yang di-cache

#### 10.5.2 Maintenance Schedule

-   **Daily**: Backup database otomatis
-   **Weekly**: Update sistem dan security patches
-   **Monthly**: Performance review dan optimasi
-   **Quarterly**: Security audit dan penetration testing

### 10.6 Kontak dan Support

#### 10.6.1 Tim Pengembangan

-   **Project Manager**: [Nama PM]
-   **Lead Developer**: [Nama Lead Dev]
-   **Backend Developer**: [Nama Backend Dev]
-   **Frontend Developer**: [Nama Frontend Dev]
-   **QA Engineer**: [Nama QA]

#### 10.6.2 Informasi Perusahaan

**PT Jaya Satwa Unggul**

-   **Alamat**: Kec Cicurug Desa Tenjolaya, Sukabumi, Jawa Barat
-   **Telepon**: 0812-3456-7890
-   **Email**: info@jayasatwaunggul.com
-   **WhatsApp**: +6281234567890
-   **Website**: www.jayasatwaunggul.com

---

## PENUTUP

Dokumen spesifikasi ini merupakan panduan lengkap untuk pengembangan website e-commerce PT Jaya Satwa Unggul. Implementasi harus mengikuti spesifikasi ini dengan ketat untuk memastikan kualitas dan keamanan sistem yang optimal.

Setiap perubahan pada spesifikasi harus melalui proses review dan approval yang sesuai. Dokumentasi ini akan diupdate secara berkala sesuai dengan perkembangan proyek.

**Versi Dokumen**: 1.0  
**Tanggal Terakhir Diupdate**: Desember 2024  
**Status**: Final untuk Implementasi

---

_Dokumen ini bersifat rahasia dan hanya untuk keperluan internal PT Jaya Satwa Unggul dan tim pengembangan yang berwenang._
