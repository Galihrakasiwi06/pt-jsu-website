# 🔄 Panduan Update Website PT Jaya Satwa Unggul

## 🎯 **Jenis Perubahan & Cara Update**

### **✅ OTOMATIS (Tidak Perlu Re-upload)**

#### **1. Data Operasional:**

```
🛒 Pesanan baru dari pelanggan
📦 Update stok produk
💰 Transaksi pembayaran
👥 Data pelanggan baru
📊 Laporan penjualan
🔔 Notifikasi sistem
📸 Upload foto produk via admin
📝 Edit deskripsi produk
💵 Update harga produk
```

**Cara Kerja:**

- Data tersimpan di **database MySQL**
- **Real-time update** via admin dashboard
- **Tidak perlu upload ulang** file website

#### **2. Contoh Skenario Otomatis:**

```
✅ Admin login → tambah produk baru → langsung muncul di website
✅ Pelanggan pesan → data masuk database → admin bisa lihat
✅ Update stok via admin → langsung update di halaman produk
✅ Upload foto produk → langsung tampil di katalog
✅ Ubah harga → langsung update di semua halaman
```

---

### **❌ MANUAL (Perlu Re-upload)**

#### **1. Perubahan Kode/Design:**

```
🎨 Ubah warna website
📱 Ubah layout halaman
⚙️ Tambah fitur baru
🔧 Fix bug di kode
🖼️ Ubah logo/banner
📝 Ubah teks statis (footer, about us)
🔌 Install plugin baru
📊 Tambah halaman baru
```

#### **2. Files yang Perlu Diupdate:**

```
📁 app/ (PHP controllers, models)
📁 resources/views/ (HTML templates)
📁 public/ (CSS, JS, images)
📁 config/ (configuration files)
📁 routes/ (URL routing)
```

---

## 🛠️ **Cara Update Manual (Step-by-Step)**

### **Metode 1: Update Specific Files (Recommended)**

#### **Step 1: Identifikasi File yang Berubah**

```bash
# Contoh: Ubah warna header
File yang berubah: resources/css/custom.css

# Contoh: Fix bug checkout
File yang berubah: app/Http/Controllers/CheckoutController.php

# Contoh: Ubah layout homepage
File yang berubah: resources/views/home.blade.php
```

#### **Step 2: Upload File Tertentu**

```
1. Login ke InfinityFree File Manager
2. Navigate ke folder yang sesuai
3. Upload file yang berubah (replace existing)
4. Clear cache jika perlu
```

#### **Step 3: Clear Cache**

Buat file `clear_cache.php`:

```php
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

Artisan::call('config:clear');
Artisan::call('route:clear');
Artisan::call('view:clear');

echo "✅ Cache cleared successfully!";
?>
```

### **Metode 2: Full Re-upload (Untuk Perubahan Besar)**

#### **Step 1: Backup Data**

```
1. Export database via phpMyAdmin
2. Download folder storage/app/public (foto produk)
3. Backup file .env
```

#### **Step 2: Prepare New Files**

```bash
# Update kode di local
# Test perubahan
# Buat zip baru (tanpa .env)
zip -r pt-jsu-updated.zip . -x ".env" "node_modules/*" ".git/*"
```

#### **Step 3: Upload & Restore**

```
1. Upload zip baru
2. Extract (replace files)
3. Restore .env file
4. Restore storage/app/public
5. Test website
```

---

## 🚀 **Update Workflow Berdasarkan Skenario**

### **Skenario 1: Tambah Produk Baru**

```
✅ OTOMATIS
1. Login admin dashboard
2. Klik "Tambah Produk"
3. Isi data + upload foto
4. Save → langsung muncul di website
```

### **Skenario 2: Ubah Warna Website**

```
❌ MANUAL
1. Edit file: resources/css/custom.css
2. Upload file via File Manager
3. Clear cache: akses clear_cache.php
4. Refresh website → warna berubah
```

### **Skenario 3: Fix Bug Checkout**

```
❌ MANUAL
1. Edit file: app/Http/Controllers/CheckoutController.php
2. Upload file ke folder app/Http/Controllers/
3. Clear cache
4. Test checkout → bug fixed
```

### **Skenario 4: Update Harga Produk**

```
✅ OTOMATIS
1. Login admin dashboard
2. Edit produk → ubah harga
3. Save → harga langsung update di semua halaman
```

### **Skenario 5: Tambah Halaman "Tentang Kami"**

```
❌ MANUAL
1. Buat file: resources/views/about.blade.php
2. Edit routes/web.php (tambah route)
3. Upload kedua file
4. Clear cache
5. Halaman baru bisa diakses
```

---

## 🔧 **Tools untuk Update Mudah**

### **1. Quick Update Panel**

Buat file `update_panel.php`:

```php
<!DOCTYPE html>
<html>
<head>
    <title>Update Panel - PT JSU</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .btn { padding: 10px 20px; margin: 5px; background: #007cba; color: white; text-decoration: none; border-radius: 5px; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>Website Update Panel</h1>

    <h2>Cache Management</h2>
    <a href="?action=clear_cache" class="btn">Clear All Cache</a>
    <a href="?action=clear_config" class="btn">Clear Config</a>
    <a href="?action=clear_views" class="btn">Clear Views</a>

    <h2>System Info</h2>
    <a href="?action=check_files" class="btn">Check Files</a>
    <a href="?action=test_db" class="btn">Test Database</a>

    <?php
    if (isset($_GET['action'])) {
        require 'vendor/autoload.php';
        $app = require_once 'bootstrap/app.php';
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->bootstrap();

        switch ($_GET['action']) {
            case 'clear_cache':
                Artisan::call('config:clear');
                Artisan::call('route:clear');
                Artisan::call('view:clear');
                echo "<p class='success'>✅ All cache cleared!</p>";
                break;

            case 'check_files':
                $files = [
                    'app/Http/Controllers/CheckoutController.php',
                    'resources/views/home.blade.php',
                    'public/css/app.css'
                ];

                foreach ($files as $file) {
                    $exists = file_exists($file) ? '✅' : '❌';
                    echo "<p>$exists $file</p>";
                }
                break;
        }
    }
    ?>
</body>
</html>
```

### **2. File Change Monitor**

```php
// monitor_changes.php
<?php
$files = [
    'app/Http/Controllers/CheckoutController.php' => filemtime('app/Http/Controllers/CheckoutController.php'),
    'resources/views/home.blade.php' => filemtime('resources/views/home.blade.php'),
    'resources/css/custom.css' => filemtime('resources/css/custom.css')
];

echo "<h2>File Last Modified</h2>";
foreach ($files as $file => $time) {
    echo "<p>$file: " . date('Y-m-d H:i:s', $time) . "</p>";
}
?>
```

---

## 📊 **Perbandingan Update Methods**

| Jenis Perubahan   | Otomatis | Manual Upload | Effort | Downtime |
| ----------------- | -------- | ------------- | ------ | -------- |
| **Tambah Produk** | ✅       | ❌            | Low    | None     |
| **Update Stok**   | ✅       | ❌            | Low    | None     |
| **Upload Foto**   | ✅       | ❌            | Low    | None     |
| **Ubah Harga**    | ✅       | ❌            | Low    | None     |
| **Fix Bug**       | ❌       | ✅            | Medium | Minimal  |
| **Ubah Design**   | ❌       | ✅            | Medium | Minimal  |
| **Fitur Baru**    | ❌       | ✅            | High   | Short    |
| **Major Update**  | ❌       | ✅            | High   | Medium   |

---

## 🎯 **Best Practices Update**

### **1. Development Workflow:**

```
1. Test perubahan di local (localhost)
2. Backup website & database
3. Upload perubahan ke server
4. Test di production
5. Monitor untuk error
```

### **2. Update Schedule:**

```
🔄 Data updates: Real-time (otomatis)
🛠️ Bug fixes: Segera setelah ditemukan
🎨 Design changes: Weekend (low traffic)
⚙️ Major updates: Maintenance window
```

### **3. Rollback Plan:**

```
📁 Keep backup of previous version
🗄️ Database backup before major changes
⏰ Quick rollback procedure ready
📞 Emergency contact available
```

---

## ✅ **Kesimpulan**

### **OTOMATIS (90% operasional):**

- ✅ Tambah/edit produk
- ✅ Proses pesanan
- ✅ Update stok
- ✅ Upload foto
- ✅ Laporan penjualan
- ✅ Data pelanggan

### **MANUAL (10% development):**

- ❌ Ubah design
- ❌ Fix bugs
- ❌ Fitur baru
- ❌ Layout changes

**Untuk operasional sehari-hari (90% aktivitas), semua OTOMATIS!**
**Hanya perubahan kode/design yang perlu manual update.**

**Website Anda akan sangat mudah dikelola setelah hosting!** 🚀
