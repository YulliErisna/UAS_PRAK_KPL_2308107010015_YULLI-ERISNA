@echo off
echo Reset database dan seed ulang...
call php artisan migrate:fresh --seed --force
echo Selesai! Database sudah direset dengan data dummy baru.
pause
