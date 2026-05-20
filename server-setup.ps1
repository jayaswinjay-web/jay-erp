# ============================================================
# JAY ERP - Home Server Setup Script
# Run as Administrator in PowerShell
# ============================================================

Write-Host "=== STEP 1: Installing MariaDB ===" -ForegroundColor Cyan
winget install --id MariaDB.Server --accept-source-agreements --accept-package-agreements
if ($?) { Write-Host "MariaDB installed!" -ForegroundColor Green }

Write-Host "=== STEP 2: Installing PHP 8.5 ===" -ForegroundColor Cyan
winget install --id PHP.PHP.8.5 --accept-source-agreements --accept-package-agreements
if ($?) { Write-Host "PHP installed!" -ForegroundColor Green }

Write-Host "=== STEP 3: Installing Composer ===" -ForegroundColor Cyan
winget install --id Composer.Composer --accept-source-agreements --accept-package-agreements
if ($?) { Write-Host "Composer installed!" -ForegroundColor Green }

# Refresh PATH so new tools are available
$env:Path = [Environment]::GetEnvironmentVariable("Path", "Machine") + ";" + [Environment]::GetEnvironmentVariable("Path", "User")

Write-Host "=== STEP 4: Starting MariaDB ===" -ForegroundColor Cyan
Start-Service MySQL
Set-Service MySQL -StartupType Automatic
Write-Host "MariaDB service started!" -ForegroundColor Green

Write-Host "=== STEP 5: Creating database ===" -ForegroundColor Cyan
mysql -u root -e "CREATE DATABASE IF NOT EXISTS jay_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -e "ALTER USER 'root'@'localhost' IDENTIFIED BY ''; FLUSH PRIVILEGES;"
Write-Host "Database created!" -ForegroundColor Green

Write-Host "=== STEP 6: Setting up project ===" -ForegroundColor Cyan
$projectPath = Read-Host -Prompt "Enter the full path where you copied the project (e.g. C:\jay-erp)"
Set-Location $projectPath

# Copy .env
Copy-Item -Path ".env.example" -Destination ".env" -ErrorAction SilentlyContinue

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Generate app key
php artisan key:generate

# Run migrations and seed
php artisan migrate --force
php artisan db:seed --force

# Cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

Write-Host "Project setup complete!" -ForegroundColor Green

Write-Host "=== STEP 7: Testing the server ===" -ForegroundColor Cyan
php artisan serve --host=0.0.0.0 --port=80 &
Start-Sleep -Seconds 3

Write-Host ""
Write-Host "============================================" -ForegroundColor Yellow
Write-Host "  SERVER IS RUNNING!" -ForegroundColor Green
Write-Host "  Local access: http://localhost" -ForegroundColor White
Write-Host "  Network access: http://$((Get-NetIPAddress -AddressFamily IPv4 | Where-Object {$_.InterfaceAlias -notlike "*Loopback*" -and $_.PrefixOrigin -eq "Dhcp"} | Select-Object -First 1).IPAddress)" -ForegroundColor White
Write-Host "============================================" -ForegroundColor Yellow
Write-Host ""
Write-Host "=== STEP 8: Installing ngrok for tunnel ===" -ForegroundColor Cyan
winget install --id ngrok.ngrok --accept-source-agreements --accept-package-agreements
Write-Host ""
Write-Host "To get a public URL, run in a NEW terminal:" -ForegroundColor Yellow
Write-Host "  ngrok http 80" -ForegroundColor White
Write-Host ""
Write-Host "Then share the https://xxxx.ngrok-free.app URL with your team." -ForegroundColor Green
