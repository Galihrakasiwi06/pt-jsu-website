@echo off
echo ========================================
echo   MANUAL BACKUP SEBELUM DEPLOY RAILWAY
echo ========================================

set backup_folder=backup_railway_%date:~-4,4%%date:~-10,2%%date:~-7,2%_%time:~0,2%%time:~3,2%
set backup_folder=%backup_folder: =0%

echo Creating backup folder: %backup_folder%
mkdir "%backup_folder%"

echo.
echo 1. Copying important files...
copy ".env" "%backup_folder%\.env_backup" >nul
copy "composer.json" "%backup_folder%\composer.json" >nul
copy "package.json" "%backup_folder%\package.json" >nul

echo 2. Copying app folder...
xcopy /E /I /Q "app" "%backup_folder%\app" >nul

echo 3. Copying database migrations...
xcopy /E /I /Q "database" "%backup_folder%\database" >nul

echo 4. Copying resources...
xcopy /E /I /Q "resources" "%backup_folder%\resources" >nul

echo 5. Copying routes...
xcopy /E /I /Q "routes" "%backup_folder%\routes" >nul

echo 6. Copying config...
xcopy /E /I /Q "config" "%backup_folder%\config" >nul

echo 7. Creating backup info...
echo Backup created: %date% %time% > "%backup_folder%\backup_info.txt"
echo Website: PT Jaya Satwa Unggul >> "%backup_folder%\backup_info.txt"
echo Purpose: Before Railway deployment >> "%backup_folder%\backup_info.txt"
echo Domain: https://ptjsu.com >> "%backup_folder%\backup_info.txt"

echo.
echo ✅ BACKUP COMPLETED!
echo Location: %backup_folder%
echo.
echo Your files are SAFE! Ready for Railway deployment.
pause