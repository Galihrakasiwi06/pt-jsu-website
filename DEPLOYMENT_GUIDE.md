# 🚀 Panduan Deploy Website PT Jaya Satwa Unggul (MySQL Support)

## 🎯 **Opsi Hosting Gratis dengan MySQL**

### **Opsi 1: PlanetScale + Vercel (Recommended)**

- ✅ MySQL serverless (10GB gratis)
- ✅ Laravel support penuh
- ✅ File storage untuk foto
- ✅ HTTPS otomatis
- ✅ Global CDN

### **Opsi 2: Railway + MySQL**

- ✅ MySQL dalam free credit
- ✅ Persistent storage
- ✅ Easy deployment

---

# 📋 **OPSI 1: PlanetScale + Vercel Deployment**

## 📋 Persiapan Sebelum Deploy

### 1. **Setup PlanetScale Database (MySQL)**

#### **A. Daftar PlanetScale:**

1. Kunjungi [planetscale.com](https://planetscale.com)
2. Sign up gratis (10GB MySQL gratis)
3. Create new database: `pt-jsu-db`

#### **B. Get Connection String:**

```bash
# Install PlanetScale CLI
npm install -g @planetscale/cli

# Login dan connect
pscale auth login
pscale database create pt-jsu-db
pscale branch create pt-jsu-db main
pscale connect pt-jsu-db main --port 3309
```

#### **C. Update .env untuk PlanetScale:**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3309
DB_DATABASE=pt-jsu-db
DB_USERNAME=root
DB_PASSWORD=
```

### 2. **Buat Repository GitHub**

```bash
# Inisialisasi git (jika belum)
git init
git add .
git commit -m "Initial commit"

# Push ke GitHub
git remote add origin https://github.com/username/pt-jsu-website.git
git branch -M main
git push -u origin main
```

### 3. **Siapkan File Konfigurasi untuk Vercel**

#### **A. Buat file `vercel.json`:**

```json
{
    "version": 2,
    "builds": [
        {
            "src": "public/index.php",
            "use": "@vercel/php"
        }
    ],
    "routes": [
        {
            "src": "/(.*)",
            "dest": "public/index.php"
        }
    ],
    "env": {
        "APP_ENV": "production",
        "APP_DEBUG": "false",
        "APP_URL": "https://your-app.vercel.app"
    }
}
```

#### **B. Buat file `api/index.php`:**

```php
<?php
// Vercel serverless function entry point
require __DIR__ . '/../public/index.php';
```

---

# 📋 **OPSI 2: Railway + MySQL Deployment**

#### **A. Buat file `railway.json`:**

```json
{
    "$schema": "https://railway.app/railway.schema.json",
    "build": {
        "builder": "NIXPACKS"
    },
    "deploy": {
        "startCommand": "php artisan serve --host=0.0.0.0 --port=$PORT",
        "healthcheckPath": "/",
        "healthcheckTimeout": 100,
        "restartPolicyType": "ON_FAILURE",
        "restartPolicyMaxRetries": 10
    }
}
```

#### **B. Update `composer.json` (tambahkan post-install script):**

```json
{
    "scripts": {
        "post-install-cmd": [
            "php artisan clear-compiled",
            "php artisan optimize",
            "php artisan config:cache",
            "php artisan route:cache",
            "php artisan view:cache"
        ],
        "post-update-cmd": [
            "php artisan clear-compiled",
            "php artisan optimize"
        ],
        "post-autoload-dump": [
            "Illuminate\\Foundation\\ComposerScripts::postAutoloadDump",
            "@php artisan package:discover --ansi"
        ]
    }
}
```

#### **C. Buat file `Procfile`:**

```
web: php artisan serve --host=0.0.0.0 --port=$PORT
```

## 🛠️ **Railway + MySQL Setup**

### **Step 1: Deploy ke Railway**

1. Kunjungi [railway.app](https://railway.app)
2. Sign up dengan GitHub
3. New Project > Deploy from GitHub
4. Pilih repository PT JSU

### **Step 2: Tambah MySQL Database**

1. Di Railway dashboard, click "New"
2. Pilih "Database" > "MySQL"
3. Database akan otomatis ter-link

### **Step 3: Environment Variables**

```env
APP_NAME="PT Jaya Satwa Unggul"
APP_ENV=production
APP_KEY=base64:FCnOdqDOD2nJLhCujVmQTXuWSopxAKdvvrMU37bXfPU=
APP_DEBUG=false
APP_URL=https://your-app-name.railway.app

# MySQL Database (Auto-generated oleh Railway)
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQL_HOST}}
DB_PORT=${{MySQL.MYSQL_PORT}}
DB_DATABASE=${{MySQL.MYSQL_DATABASE}}
DB_USERNAME=${{MySQL.MYSQL_USER}}
DB_PASSWORD=${{MySQL.MYSQL_PASSWORD}}

# Midtrans Production
MIDTRANS_SERVER_KEY=Mid-server-a21cjn29pwY_U4vPJC3AdqEq
MIDTRANS_CLIENT_KEY=Mid-client-L6hZ2ZRtWbVVNB1w
MIDTRANS_IS_PRODUCTION=true
```

---

# 📋 **OPSI 3: InfinityFree + FreeSQLDatabase**

### **Step 1: Daftar Railway**

1. Kunjungi [railway.app](https://railway.app)
2. Sign up dengan GitHub account
3. Verifikasi email

### **Step 2: Deploy Project**

1. Click "New Project"
2. Pilih "Deploy from GitHub repo"
3. Pilih repository PT JSU Anda
4. Railway akan otomatis detect Laravel

### **Step 3: Konfigurasi Environment Variables**

Di Railway dashboard, tambahkan environment variables:

```env
APP_NAME="PT Jaya Satwa Unggul"
APP_ENV=production
APP_KEY=base64:FCnOdqDOD2nJLhCujVmQTXuWSopxAKdvvrMU37bXfPU=
APP_DEBUG=false
APP_URL=https://your-app-name.railway.app

DB_CONNECTION=pgsql
DB_HOST=${{Postgres.PGHOST}}
DB_PORT=${{Postgres.PGPORT}}
DB_DATABASE=${{Postgres.PGDATABASE}}
DB_USERNAME=${{Postgres.PGUSER}}
DB_PASSWORD=${{Postgres.PGPASSWORD}}

# Midtrans Production
MIDTRANS_SERVER_KEY=Mid-server-a21cjn29pwY_U4vPJC3AdqEq
MIDTRANS_CLIENT_KEY=Mid-client-L6hZ2ZRtWbVVNB1w
MIDTRANS_IS_PRODUCTION=true
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# File Storage
FILESYSTEM_DISK=public
```

### **Step 4: Tambah PostgreSQL Database**

1. Di Railway dashboard, click "New"
2. Pilih "Database" > "PostgreSQL"
3. Database akan otomatis ter-link ke aplikasi

### **Step 5: Setup Storage untuk Foto**

Railway mendukung persistent storage. Tambahkan volume:

1. Di service settings, tambahkan volume
2. Mount path: `/app/storage/app/public`

## 📸 **Konfigurasi File Storage**

### **Update `config/filesystems.php`:**

```php
'disks' => [
    'public' => [
        'driver' => 'local',
        'root' => storage_path('app/public'),
        'url' => env('APP_URL').'/storage',
        'visibility' => 'public',
        'throw' => false,
    ],
],
```

### **Buat symbolic link untuk storage:**

Tambahkan ke `railway.json`:

```json
{
    "build": {
        "builder": "NIXPACKS"
    },
    "deploy": {
        "startCommand": "php artisan storage:link && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT"
    }
}
```

## 🔧 **Post-Deployment Setup**

### **1. Run Migrations**

Di Railway console:

```bash
php artisan migrate --force
php artisan db:seed --force
```

### **2. Update Midtrans Webhook URL**

Setelah deploy, update webhook URL di Midtrans Dashboard:

```
https://your-app-name.railway.app/midtrans/notification
```

### **3. Test Website**

- Akses website di URL Railway
- Test login admin
- Test checkout dan pembayaran
- Verifikasi foto produk tampil

## 💰 **Biaya dan Limitasi**

### **Railway Free Tier:**

- ✅ **$5 credit per bulan** (cukup untuk website kecil-menengah)
- ✅ **PostgreSQL database gratis**
- ✅ **Custom domain support**
- ✅ **HTTPS otomatis**
- ✅ **Persistent storage**

### **Estimasi Usage:**

- Website e-commerce kecil: ~$2-3/bulan
- Dengan traffic sedang: ~$4-5/bulan
- Jadi masih dalam free tier!

## 🎯 **Keuntungan Railway untuk PT JSU:**

1. **Production-Ready**: HTTPS, database backup, monitoring
2. **Scalable**: Auto-scale berdasarkan traffic
3. **Developer-Friendly**: Easy deployment, logs, metrics
4. **Cost-Effective**: Free tier cukup untuk startup
5. **Reliable**: 99.9% uptime guarantee

## 🚨 **Catatan Penting:**

1. **Backup Data**: Selalu backup database secara berkala
2. **Monitor Usage**: Cek usage di dashboard Railway
3. **Environment Variables**: Jangan commit .env ke GitHub
4. **Domain Custom**: Bisa tambah domain sendiri nanti

## 📞 **Support:**

Jika ada masalah deployment, Railway punya dokumentasi lengkap dan community support yang baik.

---

**Dengan Railway, website PT Jaya Satwa Unggul Anda akan online 24/7 dengan performa production-grade secara GRATIS!** 🎉
