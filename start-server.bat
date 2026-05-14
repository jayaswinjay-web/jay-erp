@echo off
echo Starting JAY ERP...
start "Laravel" /B cmd /c "cd /d D:\jay erp && php artisan serve --host=127.0.0.1 --port=8000"
timeout /t 3 /nobreak > nul
echo Laravel started!
echo.
echo Starting Cloudflare Tunnel...
cd /d C:\tmp
cloudflared.exe tunnel --url http://127.0.0.1:8000
