@echo off
echo ========================================
echo Setup Database Inventory Sierra
echo ========================================
echo.

echo [1/4] Clearing cache...
php artisan config:clear
php artisan cache:clear
echo.

echo [2/4] Running migrations...
php artisan migrate:fresh --seed
echo.

echo [3/4] Setup complete!
echo.

echo ========================================
echo Database siap digunakan!
echo ========================================
echo.
echo Credentials:
echo Email: admin@sierra.com
echo Password: password
echo.
echo Jalankan server dengan: php artisan serve
echo.
pause
