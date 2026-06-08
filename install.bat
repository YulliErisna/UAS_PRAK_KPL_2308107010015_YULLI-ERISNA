@echo off
echo ============================================
echo   INVENTORY API - AUTO INSTALLER
echo   UAS Kualitas Perangkat Lunak
echo ============================================
echo.

echo [1/5] Menginstall dependencies Composer...
call composer install --no-interaction --prefer-dist
if %errorlevel% neq 0 (
    echo ERROR: composer install gagal. Pastikan Composer terinstall.
    pause
    exit /b 1
)

echo.
echo [2/5] Generate Application Key...
call php artisan key:generate --force
if %errorlevel% neq 0 (
    echo ERROR: key:generate gagal.
    pause
    exit /b 1
)

echo.
echo [3/5] Menjalankan Migrasi Database...
echo PASTIKAN database 'inventory_db' sudah dibuat di phpMyAdmin!
timeout /t 3 /nobreak > nul
call php artisan migrate --force
if %errorlevel% neq 0 (
    echo ERROR: migrate gagal. Cek konfigurasi database di .env
    pause
    exit /b 1
)

echo.
echo [4/5] Menjalankan Seeder (data dummy)...
call php artisan db:seed --force
if %errorlevel% neq 0 (
    echo ERROR: db:seed gagal.
    pause
    exit /b 1
)

echo.
echo [5/5] Menjalankan Server...
echo.
echo ============================================
echo   SERVER BERHASIL DIJALANKAN!
echo   Akses API di: http://127.0.0.1:8000
echo   Health Check: http://127.0.0.1:8000/api/health
echo   Inventories:  http://127.0.0.1:8000/api/inventories
echo ============================================
echo.
call php artisan serve
