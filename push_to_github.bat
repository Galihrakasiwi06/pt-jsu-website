@echo off
echo ========================================
echo   PUSH PT JSU WEBSITE TO GITHUB
echo ========================================

echo.
echo IMPORTANT: Ganti YOUR_USERNAME dengan GitHub username Anda!
echo.

set /p username="Masukkan GitHub username Anda: "

echo.
echo Adding GitHub remote...
git remote add origin https://github.com/%username%/pt-jsu-website.git

echo.
echo Setting main branch...
git branch -M main

echo.
echo Pushing to GitHub...
git push -u origin main

echo.
echo ========================================
echo   PUSH COMPLETED!
echo ========================================
echo.
echo Next steps:
echo 1. Verify files uploaded to GitHub
echo 2. Check that .env file is NOT uploaded
echo 3. Ready for Railway deployment!
echo.
pause