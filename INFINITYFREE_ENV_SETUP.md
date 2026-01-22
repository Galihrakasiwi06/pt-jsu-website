# 🔒 Setup Environment Variables di InfinityFree (AMAN)

## ⚠️ PENTING: JANGAN Upload File .env!

### ✅ Cara AMAN Setup di InfinityFree:

#### **Step 1: Upload Code TANPA .env**

```
1. Buat ZIP tanpa .env:
   - Exclude .env dari ZIP
   - Upload ke InfinityFree
   - Extract di htdocs/

2. JANGAN upload file .env!
```

#### **Step 2: Buat .env Baru di Server**

Via File Manager InfinityFree:

1. Navigate ke root folder
2. Create New File: `.env`
3. Copy template di bawah:

```env
# === PRODUCTION ENVIRONMENT ===
APP_NAME="PT Jaya Satwa Unggul"
APP_ENV=production
APP_KEY=base64:FCnOdqDOD2nJLhCujVmQTXuWSopxAKdvvrMU37bXfPU=
APP_DEBUG=false
APP_URL=https://ptjayasatwaunggul.infinityfreeapp.com

# === DATABASE (Ganti dengan info InfinityFree) ===
DB_CONNECTION=mysql
DB_HOST=sql123.infinityfree.com
DB_PORT=3306
DB_DATABASE=if0_12345678_ptjsu_db
DB_USERNAME=if0_12345678_ptjsu
DB_PASSWORD=your_database_password_here

# === MIDTRANS PRODUCTION ===
MIDTRANS_SERVER_KEY=Mid-server-a21cjn29pwY_U4vPJC3AdqEq
MIDTRANS_CLIENT_KEY=Mid-client-L6hZ2ZRtWbVVNB1w
MIDTRANS_IS_PRODUCTION=true

# === SESSION & CACHE ===
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# === STOCK MONITORING ===
STOCK_DEFAULT_THRESHOLD=10
STOCK_MONITORING_ENABLED=true
```

#### **Step 3: Protect .env File**

Tambahkan ke `.htaccess`:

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

#### **Step 4: Set File Permissions**

```
.env → 644 (read-only)
storage/ → 755
public/ → 755
```

### 🔒 **Keamanan InfinityFree:**

- ✅ .env file tidak accessible via web
- ✅ .htaccess protection
- ✅ File permissions correct
- ✅ Database credentials aman
