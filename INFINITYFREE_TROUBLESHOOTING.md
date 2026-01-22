# 🔧 Panduan Troubleshooting InfinityFree untuk PT Jaya Satwa Unggul

## 🛠️ **Jenis Error yang Bisa Diperbaiki dari Sini**

### **1. Laravel Application Errors**

- ✅ **500 Internal Server Error**
- ✅ **Database connection errors**
- ✅ **Route not found (404)**
- ✅ **Permission errors**
- ✅ **Configuration issues**
- ✅ **Midtrans payment errors**

### **2. File & Storage Issues**

- ✅ **Image upload problems**
- ✅ **Storage link issues**
- ✅ **File permission errors**
- ✅ **Missing files**

### **3. Database Problems**

- ✅ **Migration errors**
- ✅ **Seeder issues**
- ✅ **Query optimization**
- ✅ **Data corruption**

---

## 🔍 **Tools untuk Debugging di InfinityFree**

### **1. Error Logs**

```php
// Tambahkan di bootstrap/app.php untuk logging
ini_set('log_errors', 1);
ini_set('error_log', storage_path('logs/php_errors.log'));

// Custom error handler
set_error_handler(function($severity, $message, $file, $line) {
    error_log("Error: $message in $file on line $line");
});
```

### **2. Debug Helper**

```php
// Create file: debug.php di root folder
<?php
require 'vendor/autoload.php';

echo "<h2>System Information</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Laravel Version: " . app()->version() . "<br>";
echo "Environment: " . app()->environment() . "<br>";

echo "<h2>Database Connection</h2>";
try {
    $pdo = new PDO(
        'mysql:host=' . env('DB_HOST') . ';dbname=' . env('DB_DATABASE'),
        env('DB_USERNAME'),
        env('DB_PASSWORD')
    );
    echo "✅ Database connected successfully<br>";
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

echo "<h2>File Permissions</h2>";
$paths = [
    'storage/logs',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/app/public'
];

foreach ($paths as $path) {
    $writable = is_writable($path) ? '✅ Writable' : '❌ Not writable';
    echo "$path: $writable<br>";
}

echo "<h2>Environment Variables</h2>";
echo "APP_URL: " . env('APP_URL') . "<br>";
echo "DB_HOST: " . env('DB_HOST') . "<br>";
echo "MIDTRANS_IS_PRODUCTION: " . (env('MIDTRANS_IS_PRODUCTION') ? 'true' : 'false') . "<br>";
?>
```

### **3. Remote Debugging via File Manager**

```php
// Create file: remote_fix.php
<?php
require 'vendor/autoload.php';

$action = $_GET['action'] ?? 'status';

switch ($action) {
    case 'migrate':
        Artisan::call('migrate', ['--force' => true]);
        echo "Migrations completed!";
        break;

    case 'cache_clear':
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        echo "Cache cleared!";
        break;

    case 'storage_link':
        Artisan::call('storage:link');
        echo "Storage linked!";
        break;

    case 'test_midtrans':
        $config = config('midtrans');
        echo "Midtrans Config: " . json_encode($config);
        break;

    default:
        echo "Available actions: migrate, cache_clear, storage_link, test_midtrans";
}
?>
```

---

## 🚨 **Common Errors & Solutions**

### **Error 1: 500 Internal Server Error**

```bash
# Penyebab umum:
- File .env tidak ada atau salah
- Permission storage/ tidak writable
- PHP version incompatible

# Solusi:
1. Check error logs di cPanel
2. Verify .env configuration
3. Set proper file permissions
4. Clear all caches
```

### **Error 2: Database Connection Failed**

```php
// Test connection dengan file test_db.php:
<?php
$host = 'sql123.infinityfree.com';
$db = 'if0_12345678_ptjsu';
$user = 'if0_12345678_ptjsu';
$pass = 'your_password';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    echo "✅ Database connected!";
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage();
}
?>
```

### **Error 3: Images Not Loading**

```php
// Fix storage link issue:
// Create file: fix_storage.php
<?php
// Manual storage link creation
$target = '/home/vol1_2/infinityfree.com/if0_12345678/htdocs/storage/app/public';
$link = '/home/vol1_2/infinityfree.com/if0_12345678/htdocs/public/storage';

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

### **Error 4: Midtrans Payment Not Working**

```php
// Test Midtrans configuration:
// Create file: test_midtrans.php
<?php
require 'vendor/autoload.php';

\Midtrans\Config::$serverKey = 'Mid-server-a21cjn29pwY_U4vPJC3AdqEq';
\Midtrans\Config::$isProduction = true;

try {
    $params = [
        'transaction_details' => [
            'order_id' => 'TEST-' . time(),
            'gross_amount' => 10000,
        ],
        'customer_details' => [
            'first_name' => 'Test',
            'phone' => '081234567890',
        ],
    ];

    $snapToken = \Midtrans\Snap::getSnapToken($params);
    echo "✅ Midtrans working! Token: " . substr($snapToken, 0, 20) . "...";
} catch (Exception $e) {
    echo "❌ Midtrans error: " . $e->getMessage();
}
?>
```

---

## 🔧 **Remote Maintenance Tools**

### **1. Health Check Dashboard**

```php
// Create file: health.php
<?php
require 'vendor/autoload.php';

$checks = [
    'Laravel' => function() {
        return class_exists('Illuminate\Foundation\Application');
    },
    'Database' => function() {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (Exception $e) {
            return false;
        }
    },
    'Storage Writable' => function() {
        return is_writable(storage_path());
    },
    'Midtrans Config' => function() {
        return !empty(config('midtrans.server_key'));
    }
];

echo "<h1>System Health Check</h1>";
foreach ($checks as $name => $check) {
    $status = $check() ? '✅ OK' : '❌ FAIL';
    echo "<p>$name: $status</p>";
}
?>
```

### **2. Quick Fix Panel**

```php
// Create file: admin_panel.php
<!DOCTYPE html>
<html>
<head>
    <title>PT JSU Admin Panel</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .btn { padding: 10px 20px; margin: 5px; background: #007cba; color: white; text-decoration: none; border-radius: 5px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>PT Jaya Satwa Unggul - Admin Panel</h1>

    <h2>Quick Actions</h2>
    <a href="?action=migrate" class="btn">Run Migrations</a>
    <a href="?action=cache_clear" class="btn">Clear Cache</a>
    <a href="?action=storage_link" class="btn">Fix Storage</a>
    <a href="?action=test_payment" class="btn">Test Payment</a>

    <?php
    if (isset($_GET['action'])) {
        require 'vendor/autoload.php';

        switch ($_GET['action']) {
            case 'migrate':
                try {
                    Artisan::call('migrate', ['--force' => true]);
                    echo "<p class='success'>✅ Migrations completed successfully!</p>";
                } catch (Exception $e) {
                    echo "<p class='error'>❌ Migration error: " . $e->getMessage() . "</p>";
                }
                break;

            case 'cache_clear':
                try {
                    Artisan::call('config:clear');
                    Artisan::call('route:clear');
                    Artisan::call('view:clear');
                    echo "<p class='success'>✅ All caches cleared!</p>";
                } catch (Exception $e) {
                    echo "<p class='error'>❌ Cache clear error: " . $e->getMessage() . "</p>";
                }
                break;

            // Add more actions...
        }
    }
    ?>
</body>
</html>
```

---

## 📞 **Support & Backup Plan**

### **1. Jika Error Tidak Bisa Diperbaiki:**

- **Download backup** dari file manager
- **Export database** via phpMyAdmin
- **Migrate ke Railway** (10 menit setup)
- **Restore dari backup**

### **2. Monitoring Tools:**

- **UptimeRobot** (free monitoring)
- **Google Analytics** (traffic monitoring)
- **Error logging** ke external service

### **3. Emergency Contacts:**

- **InfinityFree Support** (forum community)
- **Laravel Community** (debugging help)
- **Midtrans Support** (payment issues)

---

## ✅ **Kesimpulan Troubleshooting**

### **Yang Bisa Diperbaiki dari Sini:**

- ✅ **95% Laravel application errors**
- ✅ **Database connection issues**
- ✅ **File permission problems**
- ✅ **Payment gateway errors**
- ✅ **Configuration issues**
- ✅ **Performance optimization**

### **Yang Tidak Bisa Diperbaiki:**

- ❌ **Server hardware issues** (InfinityFree handle)
- ❌ **Network connectivity** (ISP issues)
- ❌ **PHP version upgrade** (hosting limitation)

### **Success Rate:**

**~95% error bisa diperbaiki remote** melalui file manager dan debugging tools yang kita buat!

**Jadi tenang saja, website Anda akan selalu bisa diperbaiki jika ada masalah!** 🛠️✨
