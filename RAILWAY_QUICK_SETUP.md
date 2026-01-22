# 🚀 Railway Quick Setup - PT Jaya Satwa Unggul

## 📋 **Checklist Sebelum Mulai**

- [ ] GitHub repository sudah dibuat
- [ ] Code sudah di-push ke GitHub
- [ ] File .env TIDAK ada di GitHub (aman)

---

## 🚀 **Step 1: Setup Railway Account**

### **A. Daftar Railway (GRATIS)**

1. Buka https://railway.app
2. Klik "Login" → "Login with GitHub"
3. Authorize Railway untuk akses GitHub account Anda
4. ✅ **TIDAK perlu kartu kredit!**
5. ✅ **Langsung dapat $5 credit gratis!**

### **B. Verifikasi Account**

- Check email untuk verifikasi (jika diminta)
- Login ke Railway dashboard
- Lihat $5.00 credit di dashboard

---

## 🚀 **Step 2: Deploy Website**

### **A. Create New Project**

1. Di Railway dashboard, klik **"New Project"**
2. Pilih **"Deploy from GitHub repo"**
3. Cari dan pilih repository: **`pt-jsu-website`**
4. Railway akan auto-detect Laravel
5. Klik **"Deploy Now"**

### **B. Add MySQL Database**

1. Di project dashboard, klik **"New"** → **"Database"** → **"MySQL"**
2. Tunggu database provisioning (2-3 menit)
3. Database akan auto-connect ke aplikasi

---

## ⚙️ **Step 3: Environment Variables**

### **A. Set Variables di Railway**

Di Railway dashboard → **Variables** → **Add Variable**:

**Copy-paste variables ini satu per satu:**

```
APP_NAME=PT Jaya Satwa Unggul
```

```
APP_ENV=production
```

```
APP_KEY=base64:FCnOdqDOD2nJLhCujVmQTXuWSopxAKdvvrMU37bXfPU=
```

```
APP_DEBUG=false
```

```
APP_URL=https://ptjsu.com
```

```
APP_LOCALE=id
```

```
APP_FALLBACK_LOCALE=id
```

```
APP_FAKER_LOCALE=id_ID
```

```
DB_CONNECTION=mysql
```

```
DB_HOST=${{MySQL.MYSQL_HOST}}
```

```
DB_PORT=${{MySQL.MYSQL_PORT}}
```

```
DB_DATABASE=${{MySQL.MYSQL_DATABASE}}
```

```
DB_USERNAME=${{MySQL.MYSQL_USER}}
```

```
DB_PASSWORD=${{MySQL.MYSQL_PASSWORD}}
```

```
SESSION_DRIVER=database
```

```
SESSION_LIFETIME=120
```

```
SESSION_ENCRYPT=false
```

```
CACHE_STORE=database
```

```
QUEUE_CONNECTION=database
```

```
FILESYSTEM_DISK=public
```

```
MIDTRANS_SERVER_KEY=Mid-server-a21cjn29pwY_U4vPJC3AdqEq
```

```
MIDTRANS_CLIENT_KEY=Mid-client-L6hZ2ZRtWbVVNB1w
```

```
MIDTRANS_IS_PRODUCTION=true
```

```
MIDTRANS_IS_SANITIZED=true
```

```
MIDTRANS_IS_3DS=true
```

```
STOCK_DEFAULT_THRESHOLD=10
```

```
STOCK_MONITORING_ENABLED=true
```

```
STOCK_MONITORING_CACHE_TTL=300
```

```
STOCK_BROADCAST_CHANNEL=stock-monitoring
```

```
STOCK_LOW_THRESHOLD=100
```

```
STOCK_CRITICAL_THRESHOLD=50
```

```
STOCK_OUT_OF_STOCK_THRESHOLD=0
```

```
MAIL_MAILER=log
```

```
MAIL_FROM_ADDRESS=noreply@ptjsu.com
```

```
MAIL_FROM_NAME=PT Jaya Satwa Unggul
```

### **B. Redeploy**

1. Setelah semua variables diset
2. Klik **"Deploy"** → **"Redeploy"**
3. Tunggu deployment selesai (5-10 menit)

---

## 🗄️ **Step 4: Database Setup**

### **A. Run Migrations**

1. Di Railway project dashboard
2. Klik **"..."** → **"View Logs"**
3. Tunggu deployment selesai
4. Website akan otomatis run migrations

### **B. Verifikasi**

1. Check logs untuk error
2. Pastikan tidak ada error merah
3. Lihat "Migration completed" di logs

---

## 🌐 **Step 5: Test Website**

### **A. Get Railway URL**

1. Di project dashboard, copy Railway-generated URL
2. Format: `https://pt-jsu-production-xxxx.railway.app`
3. Klik URL untuk test website

### **B. Basic Testing**

- [ ] Homepage loading
- [ ] Product catalog
- [ ] Add to cart
- [ ] Checkout form
- [ ] Admin login (`/admin`)

---

## 📊 **Step 6: Monitor Usage**

### **A. Check Usage Dashboard**

1. Di Railway dashboard → **"Usage"**
2. Monitor real-time:
    - CPU usage
    - Memory usage
    - Database size
    - Current month cost

### **B. Set Alerts**

1. Railway akan email jika mendekati $5 limit
2. Monitor daily usage
3. Adjust jika perlu

---

## 🎯 **Expected Results**

### **✅ After Successful Deployment:**

- Website live di Railway URL
- Database dengan semua data
- Admin panel working
- Payment gateway ready
- SSL certificate active
- **Cost: $0 (dalam $5 credit)**

### **📊 Usage Estimate:**

```
Compute: ~$2-3/month
Database: ~$1/month
Storage: ~$0.50/month
Bandwidth: ~$0.50/month
Total: ~$4/month

$5 credit - $4 usage = $1 sisa
RESULT: 100% GRATIS!
```

---

## 🆘 **Troubleshooting**

### **Common Issues:**

#### **1. Deployment Failed**

- Check environment variables
- Verify database connection
- Check logs for specific errors

#### **2. Database Error**

- Ensure MySQL database is created
- Verify DB\_\* variables are set correctly
- Check database connection in logs

#### **3. Website Not Loading**

- Wait 5-10 minutes for full deployment
- Check deployment status in Railway
- Verify all environment variables

---

## ✅ **Success Checklist**

### **Deployment Complete When:**

- [ ] Railway shows "Deployed" status
- [ ] Website loads without errors
- [ ] Database migrations completed
- [ ] Admin panel accessible
- [ ] Usage shows in Railway dashboard
- [ ] Cost within $5 credit limit

---

## 🎉 **Next Steps After Success**

1. **Custom Domain Setup** (ptjsu.com)
2. **Midtrans Webhook Update**
3. **Performance Testing**
4. **Go Live!**

**Website PT Jaya Satwa Unggul akan LIVE dengan hosting premium GRATIS!** 🚀
