@echo off
echo Starting Laravel Queue Worker for PT Jaya Satwa Unggul...
echo This will process stock notifications and other background jobs.
echo Press Ctrl+C to stop.
echo.

php artisan queue:work --verbose --tries=3 --timeout=90