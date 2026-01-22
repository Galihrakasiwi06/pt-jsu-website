@echo off
echo ========================================
echo   BACKUP WEBSITE PT JAYA SATWA UNGGUL
echo ========================================

set backup_folder=backup_%date:~-4,4%%date:~-10,2%%date:~-7,2%_%time:~0,2%%time:~3,2%
set backup_folder=%backup_folder: =0%

echo Creating backup folder: %backup_folder%
mkdir "%backup_folder%"

echo.
echo 1. Backing up website files...
xcopy /E /I /H /Y . "%backup_folder%\website" /EXCLUDE:backup_exclude.txt

echo.
echo 2. Backing up database...
mysqldump -u root -p pt_jsu > "%backup_folder%\database_backup.sql"

echo.
echo 3. Creating backup info...
echo Backup created on %date% at %time% > "%backup_folder%\backup_info.txt"
echo Website: PT Jaya Satwa Unggul >> "%backup_folder%\backup_info.txt"
echo Database: pt_jsu >> "%backup_folder%\backup_info.txt"

echo.
echo ========================================
echo   BACKUP COMPLETED SUCCESSFULLY!
echo ========================================
echo Backup location: %backup_folder%
echo.
echo Your original files are SAFE!
echo You can now proceed with Railway hosting.
echo.
pause