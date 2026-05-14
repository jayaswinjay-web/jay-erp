@echo off
echo ================================
echo   JAY ERP - Startup Script
echo ================================
echo.

echo Step 1: Starting Laravel server...
start "Laravel Server" cmd /k "cd /d D:\jay erp && php artisan serve --host=127.0.0.1 --port=8000"
timeout /t 3 /nobreak > nul

echo.
echo Step 2: Starting Cloudflare Tunnel...
echo.
echo COPY THE URL SHOWN BELOW (it changes every restart):
echo ==========================================
cd /d C:\tmp
cloudflared.exe tunnel --url http://127.0.0.1:8000
