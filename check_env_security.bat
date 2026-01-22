@echo off
echo ========================================
echo   SECURITY CHECK - FILE .env
echo ========================================

echo.
echo 1. Checking .gitignore protection...
findstr /C:".env" .gitignore >nul
if %errorlevel%==0 (
    echo ✅ .env is PROTECTED in .gitignore
) else (
    echo ❌ WARNING: .env NOT protected in .gitignore
)

echo.
echo 2. Checking if .env exists...
if exist ".env" (
    echo ✅ .env file exists locally
) else (
    echo ❌ .env file not found
)

echo.
echo 3. Checking sensitive data in .env...
if exist ".env" (
    echo Checking for sensitive keys...
    findstr /C:"MIDTRANS_SERVER_KEY" .env >nul
    if %errorlevel%==0 (echo ⚠️  MIDTRANS_SERVER_KEY found - KEEP SECRET!)
    
    findstr /C:"APP_KEY" .env >nul
    if %errorlevel%==0 (echo ⚠️  APP_KEY found - KEEP SECRET!)
    
    findstr /C:"DB_PASSWORD" .env >nul
    if %errorlevel%==0 (echo ⚠️  DB_PASSWORD found - KEEP SECRET!)
)

echo.
echo 4. Security recommendations...
echo ✅ NEVER upload .env to GitHub
echo ✅ NEVER share .env file publicly
echo ✅ Use .env.example for templates
echo ✅ Set different passwords for production

echo.
echo ========================================
echo   SECURITY CHECK COMPLETE
echo ========================================
pause