@echo off
title JAY ERP Complete Startup
color 1f

echo ===============================
echo   JAY ERP - Starting All Services
echo ===============================
echo.

echo [STEP 1/2] Starting Laravel on port 8000...
start "Laravel Server" cmd /k "cd /d D:\jay erp && php artisan serve --host=127.0.0.1 --port=8000"
timeout /t 3 /nobreak > nul
echo Laravel started!
echo.

echo [STEP 2/2] Starting Cloudflare Tunnel...
echo.
echo ===============================
echo   COPY THE URL FROM THE NEW WINDOW:
echo ===============================
echo.
start "Cloudflare Tunnel" cmd /k "C:\tmp\cloudflared.exe tunnel --url http://127.0.0.1:8000"
