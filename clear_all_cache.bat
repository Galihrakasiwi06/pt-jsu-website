@echo off
echo Clearing all Laravel caches...

php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo.
echo Laravel caches cleared!
echo.
echo IMPORTANT: Also clear your browser data:
echo 1. Press Ctrl+Shift+Delete
echo 2. Select "All time" 
echo 3. Check all boxes (cookies, cache, local storage, etc.)
echo 4. Click "Clear data"
echo.
echo OR use Incognito/Private browsing mode
echo.
pause