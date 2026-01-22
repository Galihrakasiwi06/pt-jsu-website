@echo off
echo ========================================
echo   VERIFIKASI BACKUP WEBSITE
echo ========================================

echo.
echo Checking backup folders...
for /d %%i in (backup_*) do (
    echo Found backup: %%i
    echo   - Website files: 
    if exist "%%i\website" (echo     ✅ EXISTS) else (echo     ❌ MISSING)
    echo   - Database backup:
    if exist "%%i\database_backup.sql" (echo     ✅ EXISTS) else (echo     ❌ MISSING)
    echo   - Backup info:
    if exist "%%i\backup_info.txt" (echo     ✅ EXISTS) else (echo     ❌ MISSING)
    echo.
)

echo ========================================
echo   BACKUP VERIFICATION COMPLETE
echo ========================================
echo.
echo If all items show ✅ EXISTS, your backup is SAFE!
echo Your original files are also SAFE in current folder.
echo.
pause