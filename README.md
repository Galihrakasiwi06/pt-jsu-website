# 🐄 PT Jaya Satwa Unggul - E-Commerce Pakan Ternak

Website e-commerce untuk penjualan pakan ternak berkualitas tinggi dengan sistem manajemen stok FIFO/FEFO dan pembayaran QRIS.

## 📋 Deskripsi

PT Jaya Satwa Unggul adalah platform e-commerce yang menyediakan berbagai jenis pakan ternak berkualitas untuk meningkatkan produktivitas ternak. Website ini dilengkapi dengan sistem manajemen stok yang canggih menggunakan metode FIFO (First In First Out) dan FEFO (First Expired First Out) untuk memastikan kualitas produk tetap terjaga.

## ✨ Fitur Utama

### Website Publik

-   🛍️ **Katalog Produk** - 17 jenis pakan ternak dengan spesifikasi lengkap
-   🔍 **Search & Filter** - Pencarian dan filter berdasarkan kategori
-   🛒 **Shopping Cart** - Keranjang belanja dengan floating button
-   💳 **QRIS Payment** - Pembayaran menggunakan QRIS
-   📱 **Responsive Design** - Tampilan optimal di semua perangkat
-   📦 **Multiple Package Sizes** - Pilihan kemasan 7kg, 20kg, 40kg, 50kg

### Admin Panel

-   📊 **Dashboard** - Statistik penjualan dan stok real-time
-   📦 **Manajemen Produk** - CRUD produk dengan validasi lengkap
-   📈 **Manajemen Stok** - Sistem FIFO/FEFO untuk rotasi stok
-   💰 **Manajemen Transaksi** - Tracking order dan update status
-   📉 **Analytics** - Laporan penjualan dan analisis stok
-   ⚠️ **Low Stock Alert** - Notifikasi stok menipis
-   📅 **Expiry Tracking** - Monitoring produk mendekati kadaluarsa

## 🛠️ Teknologi

-   **Backend**: Laravel 12.x
-   **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
-   **Database**: MySQL 8.0
-   **Payment**: QRIS Integration
-   **Assets**: Vite

## 📦 Produk yang Tersedia

### Kategori Produk:

1. **Silase** - SIL-B
2. **Konsentrat** - KOM, KOM-C1, KOM-C2, KSM-C1, ATF-C1, ATF-C2, ATF-C3, SN-01 s/d SN-05
3. **Pakan Fermentasi** - KSO, KST
4. **Probiotik** - PRO-R
5. **Molases** - MOL

## 🚀 Instalasi & Cara Menjalankan

Lihat file [CARA_MENJALANKAN.md](CARA_MENJALANKAN.md) untuk panduan lengkap instalasi dan menjalankan aplikasi.

### Quick Start:

```bash
# 1. Pastikan XAMPP (MySQL) sudah running

# 2. Jalankan server
php artisan serve

# 3. Akses aplikasi
# Website: http://localhost:8000
# Admin: http://localhost:8000/admin/login
```

### Kredensial Admin:

-   **Email**: admin@jayasatwaunggul.com
-   **Password**: password

## 📁 Struktur Project

```
pt-jsu/
├── app/
│   ├── Http/Controllers/     # Controllers
│   ├── Models/               # Eloquent Models
│   └── Services/             # Business Logic Services
├── database/
│   ├── migrations/           # Database Migrations
│   └── seeders/              # Database Seeders
├── resources/
│   └── views/                # Blade Templates
├── routes/
│   └── web.php               # Web Routes
└── public/                   # Public Assets
```

## 🔐 Keamanan

-   ✅ CSRF Protection
-   ✅ SQL Injection Prevention
-   ✅ XSS Protection
-   ✅ Password Hashing (Bcrypt)
-   ✅ Admin Authentication & Authorization
-   ✅ Input Validation

## 📊 Database Schema

### Tables:

-   `products` - Data produk pakan ternak
-   `stock_batches` - Batch stok dengan FIFO/FEFO
-   `orders` - Data pesanan pelanggan
-   `order_items` - Detail item pesanan
-   `company_profiles` - Profil perusahaan
-   `users` - Data admin users
-   `sessions` - Session management

## 🎯 Fitur FIFO/FEFO

Sistem manajemen stok menggunakan dua metode:

**FIFO (First In First Out)**

-   Stok yang masuk pertama akan keluar pertama
-   Berdasarkan tanggal entry

**FEFO (First Expired First Out)**

-   Stok dengan tanggal kadaluarsa terdekat keluar pertama
-   Mencegah produk kadaluarsa
-   Prioritas untuk produk dengan expiry date

## 📞 Kontak

**PT Jaya Satwa Unggul**

-   📍 Alamat: Kec Cicurug Desa Tenjolaya, Sukabumi, Jawa Barat
-   📱 Phone: 0812-3456-7890
-   📧 Email: info@jayasatwaunggul.com
-   💬 WhatsApp: 6281234567890

## 📄 License

This project is proprietary software owned by PT Jaya Satwa Unggul.

---

**Developed with ❤️ for PT Jaya Satwa Unggul**
