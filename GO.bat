@echo off
echo ================================
echo   JAY ERP - Starting Both Services
echo ================================
echo.

echo [1/2] Starting Laravel in new window...
start "Laravel Server" cmd /k "cd /d D:\jay erp && php artisan serve --host=127.0.0.1 --port=8000"
timeout /t 3 /nobreak > nul

echo [2/2] Starting Cloudflare Tunnel in new window...
echo COPY THE URL FROM THE TUNNEL WINDOW!
echo ================================
start "Cloudflare Tunnel" cmd /k "cd /d C:\tmp && cloudflared.exe tunnel --url http://127.0.0.1:8000"
