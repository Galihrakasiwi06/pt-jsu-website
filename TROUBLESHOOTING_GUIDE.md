# Panduan Troubleshooting - PT JSU Website

## Masalah yang Sudah Diperbaiki

### 1. ✅ Upload Foto Produk Tidak Muncul

**Penyebab**: Path storage di `.htaccess` salah mengarah ke `storage_public` instead of `public/storage`

**Solusi yang Sudah Diterapkan**:

-   Diperbaiki `.htaccess` untuk mengarahkan `/storage/` ke `public/storage/`
-   Storage link sudah ada di `public/storage`

**Cara Verifikasi**:

```bash
# Pastikan storage link ada
ls -l public/storage

# Test upload foto produk:
# 1. Login sebagai admin
# 2. Buka halaman edit produk
# 3. Upload foto
# 4. Foto seharusnya muncul di halaman produk
```

**Jika Masih Bermasalah**:

```bash
# Hapus storage link lama dan buat ulang
rm public/storage
php artisan storage:link

# Clear cache
php artisan config:clear
php artisan cache:clear
```

### 2. ✅ Routing dan Testing

**Penyebab**: APP_URL di testing environment masih menggunakan `/pt-jsu`

**Solusi yang Sudah Diterapkan**:

-   Dibuat file `.env.testing` dengan `APP_URL=http://localhost`
-   Semua 110 tests sekarang PASS

### 3. ✅ CSS/JS Assets Tidak Dimuat

**Penyebab**: Assets tidak di-build dan path tidak benar

**Solusi yang Sudah Diterapkan**:

-   Menjalankan `npm run build`
-   Memperbaiki `.htaccess` untuk menangani `/build/` assets

## Cara Men-debug Masalah Baru

### A. Masalah Update Stok

**Langkah Debugging**:

1. **Cek Error di Browser Console**:

    - Buka Developer Tools (F12)
    - Lihat tab Console untuk JavaScript errors
    - Lihat tab Network untuk HTTP errors

2. **Cek Laravel Log**:

```bash
# Lihat 50 baris terakhir log
Get-Content storage/logs/laravel.log -Tail 50

# Atau monitor log secara real-time
Get-Content storage/logs/laravel.log -Wait -Tail 20
```

3. **Test Manual via Tinker**:

```bash
php artisan tinker

# Test update stok
$product = App\Models\Product::first();
$product->stockBatches()->create([
    'quantity' => 100,
    'entry_date' => now(),
    'package_size' => '20kg'
]);

# Cek total stock
$product->fresh()->total_stock;
```

4. **Cek Permission File**:

```bash
# Pastikan storage writable
icacls storage /grant Everyone:F /T
```

### B. Masalah Sales Report

**Langkah Debugging**:

1. **Cek Data di Database**:

```bash
php artisan tinker

# Cek apakah ada orders
App\Models\Order::count();

# Cek orders dengan status paid
App\Models\Order::where('payment_status', 'paid')->count();

# Cek total revenue
App\Models\Order::where('payment_status', 'paid')->sum('total_amount');
```

2. **Test Service Langsung**:

```bash
php artisan tinker

$service = app(App\Services\SalesReportService::class);
$revenue = $service->getTotalRevenue();
print_r($revenue);
```

3. **Cek Error Spesifik**:
    - Akses halaman sales report
    - Buka Developer Tools > Network
    - Lihat response dari API calls
    - Cek status code dan error message

### C. Masalah Upload Foto

**Langkah Debugging**:

1. **Cek GD Extension**:

```bash
php -m | findstr gd
# Atau
php -i | findstr gd
```

2. **Cek Storage Permission**:

```bash
# Pastikan folder storage/app/public writable
icacls storage\app\public /grant Everyone:F /T
```

3. **Test Upload Manual**:

```bash
php artisan tinker

$service = app(App\Services\PhotoService::class);
# Upload test file
```

4. **Cek Symlink**:

```bash
# Cek apakah symlink benar
ls -l public/storage

# Jika tidak ada atau salah, buat ulang
rm public/storage
php artisan storage:link
```

## Perintah Berguna

### Clear All Cache

```bash
php artisan optimize:clear
# Atau satu per satu:
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

### Rebuild Assets

```bash
npm run build
```

### Check Application Status

```bash
# Cek routes
php artisan route:list

# Cek config
php artisan config:show

# Run tests
php artisan test
```

### Database Operations

```bash
# Migrate database
php artisan migrate

# Seed database
php artisan db:seed

# Fresh migration (WARNING: deletes all data)
php artisan migrate:fresh --seed
```

## Akses Website

### Opsi 1: Apache/XAMPP

```
URL: http://localhost/pt-jsu
```

### Opsi 2: Laravel Development Server (Recommended)

```bash
php artisan serve
URL: http://127.0.0.1:8000
```

## Kontak Support

Jika masalah masih berlanjut:

1. Catat error message lengkap
2. Screenshot error di browser
3. Copy log dari `storage/logs/laravel.log`
4. Jelaskan langkah-langkah yang menyebabkan error

## Checklist Sebelum Melaporkan Bug

-   [ ] Sudah clear cache (`php artisan optimize:clear`)
-   [ ] Sudah cek log Laravel (`storage/logs/laravel.log`)
-   [ ] Sudah cek browser console untuk JavaScript errors
-   [ ] Sudah cek Network tab untuk HTTP errors
-   [ ] Sudah coba dengan browser berbeda
-   [ ] Sudah coba logout dan login kembali
-   [ ] Sudah restart Apache/web server
