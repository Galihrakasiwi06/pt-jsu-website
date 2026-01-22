# 📋 SPESIFIKASI LENGKAP WEBSITE PT JAYA SATWA UNGGUL

## 🏢 PROFIL PERUSAHAAN

**PT Jaya Satwa Unggul** adalah perusahaan yang bergerak di bidang penjualan pakan ternak berkualitas tinggi. Website ini merupakan platform e-commerce yang dirancang khusus untuk memenuhi kebutuhan peternak dengan sistem manajemen stok yang canggih.

## 🎯 TUJUAN SISTEM

-   Menyediakan platform penjualan online pakan ternak
-   Mengoptimalkan manajemen stok dengan metode FIFO/FEFO
-   Memfasilitasi pembayaran digital melalui QRIS
-   Memberikan laporan dan analisis bisnis real-time
-   Meningkatkan efisiensi operasional perusahaan

## 🛠️ TEKNOLOGI YANG DIGUNAKAN

### Backend Framework

-   **Laravel 12.x** - PHP Framework utama
-   **PHP 8.2+** - Bahasa pemrograman server-side
-   **MySQL 8.0** - Database management system

### Frontend Technologies

-   **Blade Templates** - Template engine Laravel
-   **Tailwind CSS** - CSS framework untuk styling
-   **Alpine.js** - JavaScript framework untuk interaktivitas
-   **Vite** - Build tool untuk asset management

### Payment Integration

-   **Midtrans** - Payment gateway untuk QRIS
-   **QRIS** - Quick Response Code Indonesian Standard

### Additional Tools

-   **Laravel Octane** - High-performance application server
-   **Pest PHP** - Testing framework
-   **Laravel Pail** - Log viewer
-   **Composer** - PHP dependency manager
-   **NPM** - Node.js package manager

## 📊 STRUKTUR DATABASE

### Tabel Utama

1. **products** - Data produk pakan ternak
2. **stock_batches** - Batch stok dengan sistem FIFO/FEFO
3. **orders** - Data pesanan pelanggan
4. **order_items** - Detail item dalam pesanan
5. **users** - Data admin dan staff
6. **company_profiles** - Profil perusahaan
7. **product_photos** - Foto produk
8. **stock_reports** - Laporan stok dari staff
9. **notifications** - Sistem notifikasi
10. **sales_audit_logs** - Log audit penjualan
11. **payment_audit_logs** - Log audit pembayaran
12. **stock_movement_logs** - Log pergerakan stok

## 🛍️ FITUR WEBSITE PUBLIK

### 1. Halaman Beranda

-   **Hero Section** dengan informasi perusahaan
-   **Featured Products** - 6 produk unggulan
-   **Company Profile** terintegrasi
-   **Responsive Design** untuk semua perangkat

### 2. Katalog Produk

-   **17 Jenis Pakan Ternak** dengan kategori:
    -   Silase (SIL-B)
    -   Konsentrat (KOM, KOM-C1, KOM-C2, KSM-C1, ATF-C1, ATF-C2, ATF-C3, SN-01 s/d SN-05)
    -   Pakan Fermentasi (KSO, KST)
    -   Probiotik (PRO-R)
    -   Molases (MOL)
-   **Search & Filter** berdasarkan kategori dan nama
-   **Pagination** untuk navigasi produk
-   **Detail Produk** dengan spesifikasi lengkap

### 3. Sistem Keranjang Belanja

-   **Floating Cart Button** untuk akses cepat
-   **Add to Cart** dengan validasi stok
-   **Update Quantity** dengan real-time calculation
-   **Remove Items** individual atau clear all
-   **Session-based Cart** tanpa perlu login

### 4. Proses Checkout

-   **Customer Information Form** (nama, telepon, alamat)
-   **Order Summary** dengan detail produk
-   **Payment Method Selection** (QRIS)
-   **Order Confirmation** dengan nomor pesanan
-   **Payment Status Tracking** real-time

### 5. Sistem Pembayaran

-   **QRIS Integration** melalui Midtrans
-   **Real-time Payment Status** update
-   **Webhook Handling** untuk konfirmasi otomatis
-   **Payment Confirmation Page**
-   **Order Number Generation** otomatis

### 6. Halaman Informasi

-   **About Us** - Profil perusahaan lengkap
-   **Contact** - Informasi kontak dan lokasi
-   **Product Specifications** - Detail teknis produk

## 🔧 FITUR ADMIN PANEL

### 1. Dashboard Admin

-   **Real-time Statistics**:
    -   Total produk aktif
    -   Total pesanan
    -   Jumlah stok menipis
    -   Revenue hari ini
-   **Recent Orders** - 3 pesanan terbaru
-   **Expiring Products** - Produk mendekati kadaluarsa
-   **Stock Reports** - Laporan dari staff
-   **Notifications** - Alert sistem

### 2. Manajemen Produk

-   **CRUD Operations** (Create, Read, Update, Delete)
-   **Product Categories** - 6 kategori pakan
-   **Multiple Photos** per produk dengan drag & drop
-   **Primary Photo Selection**
-   **Product Specifications**:
    -   Kode produk unik
    -   Nama produk
    -   Jenis pakan
    -   Kadar protein kasar
    -   Target ternak
    -   Bentuk pakan
    -   Harga
    -   Deskripsi
    -   Status aktif/non-aktif
-   **Stock Threshold** setting per produk

### 3. Sistem Manajemen Stok FIFO/FEFO

-   **Stock Batches** - Pengelolaan stok per batch
-   **FIFO (First In First Out)**:
    -   Stok masuk pertama keluar pertama
    -   Berdasarkan tanggal entry
-   **FEFO (First Expired First Out)**:
    -   Prioritas produk dengan tanggal kadaluarsa terdekat
    -   Mencegah produk kadaluarsa
-   **Package Sizes**: 7kg, 20kg, 40kg, 50kg
-   **Expiry Date Tracking**
-   **Stock Movement Logs** - Riwayat pergerakan stok
-   **Low Stock Alerts** - Notifikasi stok menipis
-   **Stock Adjustment** - Penyesuaian stok manual

### 4. Manajemen Transaksi

-   **Order Tracking** - Pelacakan status pesanan
-   **Payment Status Management**:
    -   Pending - Menunggu pembayaran
    -   Paid - Sudah dibayar
    -   Failed - Pembayaran gagal
-   **Order Status Management**:
    -   Pending - Pesanan baru
    -   Processing - Sedang diproses
    -   Completed - Selesai
    -   Cancelled - Dibatalkan
-   **Order Details** - Informasi lengkap pesanan
-   **Customer Information** - Data pelanggan
-   **Payment Method Tracking** - QRIS, Cash, Transfer

### 5. Analytics & Reporting

-   **Sales Analytics**:
    -   Revenue harian, mingguan, bulanan, tahunan
    -   Grafik penjualan
    -   Top selling products
-   **Stock Analytics**:
    -   Stock levels per produk
    -   Expiring products report
    -   FIFO/FEFO analysis
-   **Export Reports** - Download laporan dalam format Excel/PDF
-   **Real-time Dashboard** - Update otomatis setiap 30 detik

### 6. Manual Sales Entry

-   **Offline Sales Recording** - Input penjualan manual
-   **Stock Validation** - Cek ketersediaan stok
-   **Period Selection** - Harian, mingguan, bulanan
-   **Sales Notes** - Catatan tambahan
-   **Audit Trail** - Riwayat perubahan

### 7. Staff Management

-   **Role-based Access Control**:
    -   Admin - Full access
    -   Staff - Limited access
-   **Staff Dashboard** - Dashboard khusus staff
-   **Stock Reporting** - Staff dapat melaporkan stok
-   **Profile Management** - Update profil dan password
-   **Avatar Upload** - Foto profil

### 8. Notification System

-   **Real-time Notifications** - Update langsung
-   **Stock Alerts** - Notifikasi stok menipis/habis
-   **Payment Notifications** - Update status pembayaran
-   **Staff Reports** - Notifikasi laporan staff
-   **Auto-hide Notifications** - Hilang otomatis setelah resolved
-   **Notification Count** - Counter notifikasi belum dibaca

## 🔐 SISTEM KEAMANAN

### Authentication & Authorization

-   **Admin Login** - Email dan password
-   **Session Management** - Laravel session handling
-   **Role-based Access** - Admin dan Staff roles
-   **CSRF Protection** - Cross-Site Request Forgery protection
-   **Password Hashing** - Bcrypt encryption

### Data Security

-   **SQL Injection Prevention** - Eloquent ORM protection
-   **XSS Protection** - Input sanitization
-   **File Upload Security** - Image validation dan size limits
-   **Database Encryption** - Sensitive data protection
-   **Secure Headers** - HTTP security headers

## 📱 FITUR RESPONSIF & UX

### Mobile Optimization

-   **Responsive Design** - Optimal di semua ukuran layar
-   **Touch-friendly Interface** - Tombol dan navigasi mobile-friendly
-   **Fast Loading** - Optimized assets dan caching
-   **Mobile Cart** - Floating cart button untuk mobile

### User Experience

-   **Intuitive Navigation** - Menu yang mudah dipahami
-   **Search Functionality** - Pencarian produk yang cepat
-   **Loading States** - Indicator loading untuk feedback
-   **Error Handling** - Pesan error yang informatif
-   **Success Messages** - Konfirmasi aksi berhasil

## 🚀 FITUR ADVANCED

### Real-time Features

-   **Live Payment Status** - Update status pembayaran real-time
-   **Stock Monitoring** - Monitoring stok otomatis
-   **Dashboard Updates** - Refresh data setiap 30 detik
-   **Notification Streaming** - Notifikasi real-time

### Automation

-   **Automatic Stock Alerts** - Alert otomatis saat stok menipis
-   **Payment Webhook** - Konfirmasi pembayaran otomatis
-   **Order Number Generation** - Generate nomor pesanan unik
-   **Stock Calculation** - Kalkulasi stok otomatis dengan FIFO/FEFO

### Performance Optimization

-   **Database Indexing** - Optimized database queries
-   **Caching Strategy** - Redis/File caching untuk performa
-   **Asset Optimization** - Minified CSS/JS
-   **Image Optimization** - Compressed images dengan multiple sizes

## 📊 BUSINESS LOGIC

### Stock Management Logic

```
FIFO Implementation:
- Stok yang masuk pertama (berdasarkan entry_date) akan keluar pertama
- Saat ada penjualan, sistem otomatis mengambil dari batch terlama

FEFO Implementation:
- Untuk produk dengan expiry_date, prioritas pada yang akan kadaluarsa
- Sistem otomatis memilih batch dengan expiry_date terdekat
- Mencegah produk kadaluarsa dengan alert 30 hari sebelumnya
```

### Order Processing Flow

```
1. Customer adds products to cart
2. Checkout process with customer information
3. Payment method selection (QRIS)
4. Order creation with unique order number
5. Midtrans payment processing
6. Webhook confirmation
7. Stock deduction using FIFO/FEFO
8. Order status update
9. Customer notification
```

### Payment Integration Flow

```
1. Order creation generates Midtrans snap token
2. Customer scans QRIS code
3. Payment processed by Midtrans
4. Webhook notification to system
5. Payment status update in database
6. Stock adjustment
7. Order completion
```

## 🎨 DESIGN SYSTEM

### Color Scheme

-   **Primary Colors** - Professional green theme
-   **Secondary Colors** - Complementary earth tones
-   **Status Colors** - Red (danger), Yellow (warning), Green (success)

### Typography

-   **Headings** - Clean, readable fonts
-   **Body Text** - Optimized for readability
-   **Code/Numbers** - Monospace fonts untuk data

### Components

-   **Cards** - Product cards, dashboard widgets
-   **Buttons** - Primary, secondary, danger variants
-   **Forms** - Consistent form styling
-   **Tables** - Data tables dengan sorting
-   **Modals** - Popup dialogs
-   **Alerts** - Notification messages

## 📈 ANALYTICS & METRICS

### Sales Metrics

-   **Daily Revenue** - Pendapatan harian
-   **Monthly Sales** - Penjualan bulanan
-   **Product Performance** - Produk terlaris
-   **Customer Analytics** - Data pelanggan
-   **Payment Method Analysis** - Analisis metode pembayaran

### Stock Metrics

-   **Stock Levels** - Level stok per produk
-   **Turnover Rate** - Tingkat perputaran stok
-   **Expiry Tracking** - Tracking produk mendekati kadaluarsa
-   **FIFO/FEFO Efficiency** - Efisiensi sistem rotasi stok

### System Metrics

-   **Order Processing Time** - Waktu proses pesanan
-   **Payment Success Rate** - Tingkat keberhasilan pembayaran
-   **User Activity** - Aktivitas admin dan staff
-   **System Performance** - Performa aplikasi

## 🔄 WORKFLOW SISTEM

### Customer Journey

```
1. Browse Products → 2. Add to Cart → 3. Checkout → 4. Payment → 5. Confirmation
```

### Admin Workflow

```
1. Login → 2. Dashboard Overview → 3. Manage Products/Orders → 4. Monitor Stock → 5. Generate Reports
```

### Staff Workflow

```
1. Login → 2. Staff Dashboard → 3. Report Stock Issues → 4. View Notifications → 5. Update Profile
```

### Stock Management Workflow

```
1. Add Stock Batch → 2. Set Expiry Date → 3. Monitor Levels → 4. FIFO/FEFO Processing → 5. Generate Alerts
```

## 🛡️ ERROR HANDLING & VALIDATION

### Input Validation

-   **Product Data** - Validasi kode unik, harga, kategori
-   **Order Data** - Validasi customer info, stock availability
-   **File Uploads** - Validasi tipe file, ukuran maksimal
-   **Payment Data** - Validasi amount, method

### Error Handling

-   **Database Errors** - Graceful error handling
-   **Payment Failures** - Retry mechanism
-   **File Upload Errors** - Clear error messages
-   **Network Errors** - Timeout handling

## 📋 TESTING STRATEGY

### Automated Testing

-   **Feature Tests** - Testing fitur utama (Checkout, Payment)
-   **Unit Tests** - Testing business logic
-   **Integration Tests** - Testing API integration
-   **Database Tests** - Testing database operations

### Manual Testing

-   **User Acceptance Testing** - Testing dari perspektif user
-   **Cross-browser Testing** - Kompatibilitas browser
-   **Mobile Testing** - Testing di berbagai device
-   **Performance Testing** - Load testing

## 🚀 DEPLOYMENT & MAINTENANCE

### Server Requirements

-   **PHP 8.2+** dengan extensions yang diperlukan
-   **MySQL 8.0+** atau MariaDB
-   **Nginx/Apache** web server
-   **SSL Certificate** untuk HTTPS
-   **Composer** untuk dependency management

### Maintenance Tasks

-   **Database Backup** - Backup rutin database
-   **Log Monitoring** - Monitor error logs
-   **Performance Monitoring** - Monitor server performance
-   **Security Updates** - Update framework dan dependencies
-   **Stock Monitoring** - Monitor stock levels dan expiry dates

## 📞 SUPPORT & DOCUMENTATION

### User Documentation

-   **Admin Manual** - Panduan lengkap untuk admin
-   **Staff Guide** - Panduan untuk staff
-   **API Documentation** - Dokumentasi API internal
-   **Troubleshooting Guide** - Panduan mengatasi masalah

### Technical Support

-   **Error Logging** - Comprehensive error logging
-   **Debug Mode** - Development debugging
-   **Performance Profiling** - Performance analysis tools
-   **Database Monitoring** - Query performance monitoring

---

**Developed with ❤️ for PT Jaya Satwa Unggul**
_Sistem E-Commerce Pakan Ternak dengan Teknologi Modern_
