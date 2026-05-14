# JAY ERP cPanel Deployment Guide

Complete checklist for deploying JAY ERP to shared cPanel hosting.

## Prerequisites
- PHP 8.2+ with required extensions
- MySQL 8.0+
- mod_rewrite enabled
- cPanel Terminal access

## Step-by-Step Deployment
1. **Upload Files**
   - Upload all project files to `public_html` via FTP or cPanel File Manager
   - Ensure hidden files (`.env`, `.htaccess`) are uploaded

2. **Configure Document Root**
   - Update `.htaccess` in `public_html` to point to `/public` folder:
     ```apache
     RewriteEngine On
     RewriteCond %{REQUEST_URI} !^/public/
     RewriteRule ^(.*)$ /public/$1 [L,QSA]
     ```
   - Alternatively, use cPanel's "Addon Domains" to set document root to `public_html/public`

3. **Create MySQL Database**
   - Via cPanel > MySQL Databases: Create database, user, assign privileges
   - Import local database SQL dump via phpMyAdmin

4. **Configure .env**
   - Set `APP_URL` to your domain (e.g., `https://erp.yourdomain.com`)
   - Set `APP_KEY` (generate via step 9)
   - Configure database credentials:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=localhost
     DB_PORT=3306
     DB_DATABASE=your_cpanel_db_name
     DB_USERNAME=your_cpanel_db_user
     DB_PASSWORD=your_cpanel_db_password
     ```
   - Configure SMTP for emails:
     ```env
     MAIL_MAILER=smtp
     MAIL_HOST=smtp.yourdomain.com
     MAIL_PORT=587
     MAIL_USERNAME=info@yourdomain.com
     MAIL_PASSWORD=your_smtp_password
     MAIL_ENCRYPTION=tls
     MAIL_FROM_ADDRESS=info@yourdomain.com
     MAIL_FROM_NAME="JAY ERP"
     ```

5. **Run Migrations**
   - Open cPanel Terminal, navigate to project root: `cd public_html`
   - Run: `php artisan migrate --seed`

6. **Create Storage Link**
   - In Terminal: `php artisan storage:link`

7. **Set Folder Permissions**
   - Set permissions to 755 for:
     - `storage/`
     - `bootstrap/cache/`
   - Via cPanel File Manager: Right-click folder > Change Permissions > Check all read/write/execute for owner, read/execute for group/others

8. **Add Cron Job for Scheduler**
   - cPanel > Cron Jobs: Add job:
     ```bash
     * * * * * cd /home/your_cpanel_user/public_html && php artisan schedule:run >> /dev/null 2>&1
     ```
   - Replace `/home/your_cpanel_user/public_html` with your actual project path

9. **Generate App Key**
   - In Terminal: `php artisan key:generate`

## Post-Deployment Verification
- Visit your domain, confirm login page loads
- Test user login (default admin: `admin@example.com` / `password`)
- Check email sending (send test invoice)
- Verify storage link works (upload a test file)

## Troubleshooting
- **500 Internal Server Error**: Check `.env` configuration, folder permissions
- **Images not loading**: Verify storage link, folder permissions
- **Emails not sending**: Check SMTP settings, test with `php artisan mail:test`
- **Migrations fail**: Check database credentials, MySQL version

## Performance Optimization (Shared Hosting)
- Cache config: `php artisan config:cache`
- Cache routes: `php artisan route:cache`
- Cache views: `php artisan view:cache`
- Disable debug mode: `APP_DEBUG=false` in `.env`

## Backup Procedures
- Database: cPanel > phpMyAdmin > Export database regularly
- Files: Download `public_html` via FTP or cPanel File Manager regularly
- Use cPanel's "Backup Wizard" for full account backups
