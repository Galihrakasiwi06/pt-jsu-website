# 🔒 Panduan Deploy Aman ke InfinityFree (Tanpa Upload .env)

## ⚠️ **PENTING: Jangan Upload File .env!**

File `.env` berisi data rahasia yang tidak boleh diupload ke hosting publik.

---

## 🛡️ **Langkah Deploy Aman**

### **Step 1: Prepare Files untuk Upload**

#### **A. Exclude .env dari Upload:**

```bash
# Buat zip tanpa file rahasia:
zip -r pt-jsu-website.zip . -x \
  ".env" \
  "node_modules/*" \
  ".git/*" \
  "tests/*" \
  "storage/logs/*" \
  ".env.local" \
  ".env.production"
```

#### **B. Files yang TIDAK boleh diupload:**

```
❌ .env
❌ .env.local
❌ .env.production
❌ node_modules/
❌ .git/
❌ storage/logs/
❌ database/database.sqlite
```

### **Step 2: Upload ke InfinityFree**

1. Upload file `pt-jsu-website.zip`
2. Extract di folder `htdocs/`
3. **JANGAN upload .env**

### **Step 3: Buat .env Baru di Server**

#### **A. Via File Manager InfinityFree:**

1. Buka File Manager di cPanel
2. Navigate ke root folder website
3. Create New File: `.env`
4. Copy content dari template di bawah

#### **B. Template .env untuk InfinityFree:**

```env
# === PRODUCTION ENVIRONMENT ===
APP_NAME="PT Jaya Satwa Unggul"
APP_ENV=production
APP_KEY=base64:FCnOdqDOD2nJLhCujVmQTXuWSopxAKdvvrMU37bXfPU=
APP_DEBUG=false
APP_URL=https://ptjayasatwaunggul.infinityfreeapp.com

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

# === DATABASE CONFIGURATION ===
# Ganti dengan info database InfinityFree Anda
DB_CONNECTION=mysql
DB_HOST=sql123.infinityfree.com
DB_PORT=3306
DB_DATABASE=if0_12345678_ptjsu_db
DB_USERNAME=if0_12345678_ptjsu
DB_PASSWORD=your_database_password_here

# === SESSION & CACHE ===
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

CACHE_STORE=database
QUEUE_CONNECTION=database

# === MIDTRANS PRODUCTION ===
MIDTRANS_SERVER_KEY=Mid-server-a21cjn29pwY_U4vPJC3AdqEq
MIDTRANS_CLIENT_KEY=Mid-client-L6hZ2ZRtWbVVNB1w
MIDTRANS_IS_PRODUCTION=true
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true

# === FILE STORAGE ===
FILESYSTEM_DISK=public

# === STOCK MONITORING ===
STOCK_DEFAULT_THRESHOLD=10
STOCK_MONITORING_ENABLED=true
STOCK_MONITORING_CACHE_TTL=300
STOCK_BROADCAST_CHANNEL=stock-monitoring
STOCK_LOW_THRESHOLD=100
STOCK_CRITICAL_THRESHOLD=50
STOCK_OUT_OF_STOCK_THRESHOLD=0

# === MAIL (Optional) ===
MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="noreply@ptjayasatwaunggul.com"
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 🔧 **Setup Database di InfinityFree**

### **Step 1: Create MySQL Database**

1. Login ke InfinityFree cPanel
2. Klik "MySQL Databases"
3. Create database: `ptjsu_db`
4. Create user: `ptjsu_user`
5. Assign user to database dengan ALL PRIVILEGES

### **Step 2: Catat Info Database**

```
Host: sql123.infinityfree.com (contoh)
Database: if0_12345678_ptjsu_db
Username: if0_12345678_ptjsu
Password: [password yang Anda buat]
Port: 3306
```

### **Step 3: Update .env dengan Info Database**

Ganti bagian database di file `.env` yang baru dibuat:

```env
DB_HOST=sql123.infinityfree.com
DB_DATABASE=if0_12345678_ptjsu_db
DB_USERNAME=if0_12345678_ptjsu
DB_PASSWORD=your_actual_password
```

---

## 🚀 **Setup Laravel di InfinityFree**

### **Step 1: Set File Permissions**

Via File Manager, set permissions:

```
storage/ → 755 (recursive)
storage/logs/ → 755
storage/framework/ → 755
storage/app/ → 755
bootstrap/cache/ → 755
```

### **Step 2: Create Storage Link**

Buat file `create_storage_link.php` di root:

```php
<?php
// Manual storage link creation
$target = __DIR__ . '/storage/app/public';
$link = __DIR__ . '/public/storage';

if (file_exists($link)) {
    unlink($link);
}

if (symlink($target, $link)) {
    echo "✅ Storage link created successfully!";
} else {
    echo "❌ Failed to create storage link";
}
?>
```

Akses: `https://yoursite.com/create_storage_link.php`

### **Step 3: Run Migrations**

Buat file `migrate.php` di root:

```php
<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Clear config cache
    Artisan::call('config:clear');
    echo "✅ Config cleared<br>";

    // Run migrations
    Artisan::call('migrate', ['--force' => true]);
    echo "✅ Migrations completed<br>";

    // Run seeders
    Artisan::call('db:seed', ['--force' => true]);
    echo "✅ Seeders completed<br>";

    echo "<h2>🎉 Setup completed successfully!</h2>";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
```

Akses: `https://yoursite.com/migrate.php`

---

## 🔒 **Security Best Practices**

### **1. Protect .env File**

Tambahkan ke `.htaccess` di root:

```apache
# Protect .env file
<Files ".env">
    Order allow,deny
    Deny from all
</Files>

# Protect sensitive files
<FilesMatch "\.(env|log|sql)$">
    Order allow,deny
    Deny from all
</FilesMatch>
```

### **2. Remove Setup Files**

Setelah setup selesai, hapus:

```
❌ migrate.php
❌ create_storage_link.php
❌ debug.php
❌ test_*.php
```

### **3. Secure File Permissions**

```
.env → 644 (read-only)
storage/ → 755
public/ → 755
app/ → 644
```

---

## 🧪 **Testing Deployment**

### **Step 1: Basic Test**

Buat file `test_deployment.php`:

```php
<?php
require 'vendor/autoload.php';

echo "<h1>Deployment Test</h1>";

// Test Laravel
try {
    $app = require_once 'bootstrap/app.php';
    echo "✅ Laravel loaded<br>";
} catch (Exception $e) {
    echo "❌ Laravel error: " . $e->getMessage() . "<br>";
}

// Test Database
try {
    $pdo = new PDO(
        'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_DATABASE'],
        $_ENV['DB_USERNAME'],
        $_ENV['DB_PASSWORD']
    );
    echo "✅ Database connected<br>";
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Test Midtrans
echo "Midtrans Production: " . ($_ENV['MIDTRANS_IS_PRODUCTION'] ? 'YES' : 'NO') . "<br>";

echo "<h2>🎯 If all green, website is ready!</h2>";
?>
```

### **Step 2: Full Website Test**

1. Akses homepage
2. Browse produk
3. Test add to cart
4. Test checkout
5. Test admin login
6. Test payment gateway

---

## 📋 **Checklist Deploy Aman**

### **Before Upload:**

- [ ] Remove .env from zip file
- [ ] Remove node_modules/
- [ ] Remove .git/
- [ ] Remove test files
- [ ] Remove logs

### **After Upload:**

- [ ] Create new .env file di server
- [ ] Setup database credentials
- [ ] Set file permissions
- [ ] Create storage link
- [ ] Run migrations
- [ ] Test all functionality
- [ ] Remove setup files
- [ ] Secure .htaccess

### **Security Check:**

- [ ] .env tidak bisa diakses dari browser
- [ ] Database credentials aman
- [ ] Midtrans keys tidak exposed
- [ ] File permissions correct
- [ ] No debug info in production

---

## 🎯 **Kesimpulan**

**JANGAN upload .env ke hosting!**

**Cara aman:**

1. ✅ Upload files tanpa .env
2. ✅ Buat .env baru di server
3. ✅ Input database credentials manual
4. ✅ Set proper permissions
5. ✅ Test semua functionality

**Dengan cara ini, data rahasia Anda tetap aman dan website berfungsi normal!** 🔒✨
