# 📥 Panduan Download Website dari Hosting ke Localhost

## 🎯 **Skenario: Website Online → Localhost**

### **Situasi:**

- Website PT Jaya Satwa Unggul sudah online di InfinityFree
- Ada data produk, pesanan, foto yang sudah terakumulasi
- Ingin copy ke localhost untuk development/backup

---

## 📁 **Step 1: Download Files Website**

### **Via InfinityFree File Manager:**

#### **Method 1: Download Folder by Folder**

```
1. Login InfinityFree cPanel
2. Buka File Manager
3. Navigate ke htdocs/
4. Select folder:
   - app/ → Download as ZIP
   - resources/ → Download as ZIP
   - public/ → Download as ZIP
   - config/ → Download as ZIP
   - routes/ → Download as ZIP
   - storage/ → Download as ZIP (penting: foto produk)
   - vendor/ → Skip (akan di-install ulang)
```

#### **Method 2: Create Full Backup**

```
1. Di File Manager, select ALL files di htdocs/
2. Right-click → "Compress" → Create ZIP
3. Download ZIP file (pt-jsu-backup.zip)
4. Extract di localhost folder
```

#### **Method 3: Via FTP (Lebih Cepat)**

```
1. Download FTP client (FileZilla)
2. Connect ke InfinityFree FTP:
   - Host: ftpupload.net
   - Username: if0_12345678
   - Password: [your_ftp_password]
3. Download semua files dari /htdocs/
```

---

## 🗄️ **Step 2: Export Database MySQL**

### **Via phpMyAdmin InfinityFree:**

#### **Export Database:**

```
1. Login InfinityFree cPanel
2. Klik "phpMyAdmin"
3. Select database: if0_12345678_ptjsu_db
4. Klik tab "Export"
5. Choose:
   - Format: SQL
   - Tables: Select All
   - Structure: ✅ Include
   - Data: ✅ Include
6. Click "Export" → Download .sql file
```

#### **Important: Export dengan Data Lengkap**

```sql
-- File export akan berisi:
CREATE TABLE products (...);
INSERT INTO products VALUES (...); -- Semua produk

CREATE TABLE orders (...);
INSERT INTO orders VALUES (...); -- Semua pesanan

CREATE TABLE order_items (...);
INSERT INTO orders_items VALUES (...); -- Detail pesanan

-- Dan semua tabel lainnya dengan data lengkap
```

---

## 💻 **Step 3: Setup di Localhost**

### **Restore Files:**

#### **A. Extract Website Files**

```bash
# Extract di folder XAMPP
C:\xampp\htdocs\pt-jsu-local\

# Atau folder development Anda
D:\Development\pt-jsu-local\
```

#### **B. Install Dependencies**

```bash
cd pt-jsu-local
composer install
npm install
```

#### **C. Setup Environment**

```bash
# Copy .env.example ke .env
cp .env.example .env

# Generate new APP_KEY
php artisan key:generate
```

### **Configure .env untuk Localhost:**

```env
APP_NAME="PT Jaya Satwa Unggul (Local)"
APP_ENV=local
APP_KEY=base64:your_new_generated_key
APP_DEBUG=true
APP_URL=http://localhost/pt-jsu-local

# Database Localhost
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pt_jsu_local
DB_USERNAME=root
DB_PASSWORD=

# Midtrans Sandbox (untuk testing)
MIDTRANS_SERVER_KEY=SB-Mid-server-your_sandbox_key
MIDTRANS_CLIENT_KEY=SB-Mid-client-your_sandbox_key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true

# File Storage
FILESYSTEM_DISK=public
```

---

## 🗄️ **Step 4: Import Database ke Localhost**

### **Create Database Lokal:**

```sql
-- Via phpMyAdmin localhost atau MySQL command
CREATE DATABASE pt_jsu_local;
```

### **Import Data:**

#### **Method 1: Via phpMyAdmin**

```
1. Buka http://localhost/phpmyadmin
2. Select database: pt_jsu_local
3. Klik tab "Import"
4. Choose file: pt-jsu-backup.sql
5. Click "Import"
6. Wait... Done! ✅
```

#### **Method 2: Via Command Line**

```bash
mysql -u root -p pt_jsu_local < pt-jsu-backup.sql
```

---

## 📸 **Step 5: Restore Storage Files**

### **Copy Foto Produk:**

```bash
# Dari backup hosting
storage/app/public/products/

# Copy ke localhost
C:\xampp\htdocs\pt-jsu-local\storage\app\public\products\

# Atau via File Manager:
# Copy folder products/ dari backup ke localhost
```

### **Create Storage Link:**

```bash
php artisan storage:link
```

---

## 🚀 **Step 6: Test Localhost**

### **Start Development Server:**

```bash
# Method 1: Laravel Artisan
php artisan serve
# Akses: http://127.0.0.1:8000

# Method 2: XAMPP
# Akses: http://localhost/pt-jsu-local
```

### **Test Checklist:**

```
✅ Homepage loading
✅ Produk tampil dengan foto
✅ Database connection OK
✅ Admin login works
✅ Pesanan history tampil
✅ Midtrans sandbox works
✅ File upload works
```

---

## 🔄 **Dual Mode: Online + Localhost**

### **Keuntungan Dual Setup:**

#### **🌐 Website Online (Production):**

```
- URL: https://ptjayasatwaunggul.infinityfreeapp.com
- Database: MySQL production dengan data real
- Midtrans: Production keys (payment real)
- Purpose: Melayani customer real
```

#### **💻 Website Localhost (Development):**

```
- URL: http://localhost/pt-jsu-local
- Database: MySQL local dengan copy data
- Midtrans: Sandbox keys (payment testing)
- Purpose: Development & testing
```

### **Workflow Development:**

```
1. 🛠️ Develop fitur baru di localhost
2. 🧪 Test dengan data real (copy dari online)
3. 🔧 Debug dan fix di environment aman
4. ✅ Setelah OK, upload ke hosting
5. 🚀 Website online dapat update baru
```

---

## 📊 **Sync Data Online ↔ Localhost**

### **Download Data Terbaru:**

#### **Script Auto-Download Database:**

```php
// sync_from_online.php
<?php
// Download database terbaru dari hosting
$online_db = [
    'host' => 'sql123.infinityfree.com',
    'database' => 'if0_12345678_ptjsu_db',
    'username' => 'if0_12345678_ptjsu',
    'password' => 'your_password'
];

$local_db = [
    'host' => '127.0.0.1',
    'database' => 'pt_jsu_local',
    'username' => 'root',
    'password' => ''
];

// Export from online
$export_cmd = "mysqldump -h {$online_db['host']} -u {$online_db['username']} -p{$online_db['password']} {$online_db['database']} > online_backup.sql";
exec($export_cmd);

// Import to local
$import_cmd = "mysql -h {$local_db['host']} -u {$local_db['username']} {$local_db['database']} < online_backup.sql";
exec($import_cmd);

echo "✅ Database synced from online to localhost!";
?>
```

### **Upload Changes ke Online:**

```bash
# Setelah development selesai:
1. Test di localhost
2. Create ZIP updated files
3. Upload via InfinityFree File Manager
4. Clear cache online
5. Test di production
```

---

## 🛠️ **Tools untuk Kemudahan**

### **1. Backup Automation Script:**

```php
// auto_backup.php
<?php
$backup_dir = 'C:\Backups\pt-jsu\\' . date('Y-m-d');
mkdir($backup_dir, 0777, true);

// Download files via FTP
$ftp = ftp_connect('ftpupload.net');
ftp_login($ftp, 'if0_12345678', 'your_password');
// Download logic here...

// Export database
$export_cmd = "mysqldump ... > {$backup_dir}/database.sql";
exec($export_cmd);

echo "✅ Backup completed: $backup_dir";
?>
```

### **2. Development Environment Manager:**

```bash
# dev_manager.bat
@echo off
echo PT JSU Development Manager
echo 1. Start localhost server
echo 2. Sync from online
echo 3. Create backup
echo 4. Deploy to online

set /p choice="Choose option: "
if %choice%==1 php artisan serve
if %choice%==2 php sync_from_online.php
if %choice%==3 php auto_backup.php
if %choice%==4 php deploy_to_online.php
```

---

## ✅ **Kesimpulan**

### **🎯 Kembalikan ke Localhost: 100% BISA!**

#### **Yang Bisa Di-restore:**

- ✅ **Semua files** website (PHP, CSS, JS)
- ✅ **Database lengkap** dengan semua data
- ✅ **Foto produk** dan file uploads
- ✅ **Configuration** dan settings
- ✅ **User accounts** dan permissions

#### **Benefits Dual Mode:**

- 🛠️ **Safe development** environment
- 🧪 **Testing** dengan data real
- 📁 **Backup** otomatis
- 🚀 **Faster deployment** cycle
- 🔧 **Risk-free** experimentation

#### **Timeline Restore:**

- 📁 **Download files**: 10-30 menit
- 🗄️ **Export database**: 5-10 menit
- 💻 **Setup localhost**: 15-20 menit
- 🧪 **Testing**: 10-15 menit
- **Total**: ~1 jam untuk full restore

**Website Anda tidak akan "terkunci" di hosting. Anda selalu punya kontrol penuh dan bisa kembalikan ke localhost kapan saja!** 🔄✨
