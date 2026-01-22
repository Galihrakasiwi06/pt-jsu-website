<?php
/**
 * Test Security .env File
 * Jalankan di browser untuk test keamanan
 */

echo "<h1>🔒 Test Keamanan File .env</h1>";

echo "<h2>1. Test Akses File .env</h2>";
$envPath = __DIR__ . '/.env';

if (file_exists($envPath)) {
    echo "✅ File .env exists<br>";
    
    // Test if .env is readable via web
    $webEnvUrl = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/.env';
    
    echo "<h3>Testing web access to .env:</h3>";
    echo "URL: <a href='$webEnvUrl' target='_blank'>$webEnvUrl</a><br>";
    
    $headers = @get_headers($webEnvUrl);
    if ($headers && strpos($headers[0], '200') !== false) {
        echo "❌ <strong>BAHAYA!</strong> File .env dapat diakses via web!<br>";
        echo "⚠️ <strong>SEGERA PROTECT dengan .htaccess!</strong><br>";
    } else {
        echo "✅ File .env AMAN - tidak dapat diakses via web<br>";
    }
} else {
    echo "❌ File .env not found<br>";
}

echo "<h2>2. Test .htaccess Protection</h2>";
$htaccessPath = __DIR__ . '/.htaccess';

if (file_exists($htaccessPath)) {
    $htaccessContent = file_get_contents($htaccessPath);
    
    if (strpos($htaccessContent, '.env') !== false) {
        echo "✅ .htaccess contains .env protection<br>";
    } else {
        echo "⚠️ .htaccess does NOT protect .env file<br>";
        echo "📝 Add this to .htaccess:<br>";
        echo "<pre>";
        echo "# Protect .env file\n";
        echo "&lt;Files \".env\"&gt;\n";
        echo "    Order allow,deny\n";
        echo "    Deny from all\n";
        echo "&lt;/Files&gt;\n";
        echo "</pre>";
    }
} else {
    echo "⚠️ .htaccess file not found<br>";
}

echo "<h2>3. Environment Variables Check</h2>";
$sensitiveKeys = [
    'MIDTRANS_SERVER_KEY',
    'MIDTRANS_CLIENT_KEY',
    'APP_KEY',
    'DB_PASSWORD'
];

foreach ($sensitiveKeys as $key) {
    $value = env($key);
    if ($value) {
        $maskedValue = substr($value, 0, 10) . '***HIDDEN***';
        echo "⚠️ $key: $maskedValue (KEEP SECRET!)<br>";
    } else {
        echo "ℹ️ $key: Not set<br>";
    }
}

echo "<h2>4. Security Recommendations</h2>";
echo "<ul>";
echo "<li>✅ NEVER upload .env to GitHub</li>";
echo "<li>✅ Use .env.example for templates</li>";
echo "<li>✅ Set proper .htaccess protection</li>";
echo "<li>✅ Use different passwords for production</li>";
echo "<li>✅ Regular security audits</li>";
echo "</ul>";

echo "<h2>5. File Permissions</h2>";
if (file_exists($envPath)) {
    $perms = fileperms($envPath);
    $octal = substr(sprintf('%o', $perms), -4);
    echo "File .env permissions: $octal<br>";
    
    if ($octal === '0644' || $octal === '0600') {
        echo "✅ File permissions are secure<br>";
    } else {
        echo "⚠️ Consider setting permissions to 644 or 600<br>";
    }
}

echo "<hr>";
echo "<p><strong>🔒 Remember: File .env contains your most sensitive data!</strong></p>";
echo "<p><strong>🛡️ Always keep it secure and never share publicly!</strong></p>";
?>