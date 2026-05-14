@echo off
title JAY ERP Server
echo ================================
echo   JAY ERP - Starting Servers
echo ================================
echo.

echo [1/2] Starting Laravel on port 8000...
start "Laravel" cmd /k "cd /d D:\jay erp && php artisan serve --host=127.0.0.1 --port=8000"
timeout /t 3 /nobreak > nul

echo [2/2] Starting Cloudflare Tunnel...
echo.
echo ================================
echo  COPY THE URL BELOW:
echo ================================
cd /d C:\tmp
cloudflared.exe tunnel --url http://127.0.0.1:8000
