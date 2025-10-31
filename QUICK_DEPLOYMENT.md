# 🚀 Quick Deployment Guide

Follow these steps to upload your Laravel site to a live server.

## Pre-Upload Checklist

✅ Complete all local testing
✅ Database migrations tested
✅ Contact form working
✅ Admin dashboard working
✅ All content reviewed

## Step-by-Step Upload Process

### 1. Prepare Files Locally

```bash
cd suboxone

# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Don't run optimize yet (do that on server)
```

### 2. Files to Upload via FTP/SSH

**Upload these folders and files:**
- `app/`
- `bootstrap/`
- `config/`
- `database/`
- `public/`
- `resources/`
- `routes/`
- `storage/` (make sure it's empty of logs)
- `vendor/` (or install on server)
- `.env` ⚠️ IMPORTANT - Update with production settings
- `artisan`
- `composer.json`
- `composer.lock`

**DO NOT upload:**
- `node_modules/`
- `.git/`
- `tests/`
- `.env.example` (you don't need this)
- `.DS_Store` files

### 3. Server Setup

#### A. Database Setup

Create a MySQL database on your hosting:

```sql
CREATE DATABASE suboxone_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### B. Update .env File on Server

```env
APP_NAME="Suboxone Doctor Florida"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_GENERATE_ON_SERVER
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=suboxone_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

SESSION_DRIVER=file
SESSION_LIFETIME=120
```

### 4. Run Commands on Server (via SSH or cPanel Terminal)

```bash
cd /path/to/your/website

# If vendor not uploaded, install dependencies
composer install --no-dev --optimize-autoloader

# Generate app key (if not set)
php artisan key:generate

# Run migrations
php artisan migrate --force

# Create admin user (run once)
php artisan tinker
```

In tinker:
```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Admin',
    'email' => 'admin@yourdomain.com',
    'password' => Hash::make('YourSecurePassword123!'),
]);
exit
```

```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Set proper permissions (Linux)
chmod -R 775 storage bootstrap/cache
chmod -R 755 storage/logs
```

### 5. Point Domain to Public Folder

**Important:** Your domain should point to the `public` folder, not the root folder.

**cPanel Example:**
- Go to File Manager
- Find your site's root folder
- Create `.htaccess` in root with:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

OR change domain's document root to: `/public_html/public`

### 6. Verify Installation

1. Visit your domain: `https://yourdomain.com`
2. Test contact form submission
3. Login at: `https://yourdomain.com/login`
4. Check admin dashboard functionality
5. Test all settings pages

### 7. First Login Credentials

- Email: `admin@yourdomain.com` (or what you set)
- Password: What you set in tinker

**⚠️ CHANGE THIS PASSWORD IMMEDIATELY AFTER FIRST LOGIN**

## Post-Deployment Checklist

- [ ] SSL Certificate installed (HTTPS working)
- [ ] All pages loading correctly
- [ ] Contact form working
- [ ] Admin login working
- [ ] Dashboard accessible
- [ ] All settings pages working
- [ ] Forms submission saved to database
- [ ] Changed default admin password
- [ ] Cleared all caches
- [ ] Disabled debug mode (APP_DEBUG=false)

## Troubleshooting

### "500 Internal Server Error"
- Check file permissions: `chmod -R 775 storage bootstrap/cache`
- Verify `.env` file exists and is configured correctly
- Check `storage/logs/laravel.log` for errors

### "Database Connection Failed"
- Verify database credentials in `.env`
- Ensure database exists
- Check if database user has proper permissions

### "Cache Issues"
Run these commands:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### "Permission Denied"
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chmod -R 755 storage/logs
```

## Security Reminders

1. ✅ Keep `APP_DEBUG=false` in production
2. ✅ Use strong database passwords
3. ✅ Change admin password immediately
4. ✅ Enable SSL/HTTPS
5. ✅ Regular backups
6. ✅ Keep Laravel updated

## Support

For issues, check:
1. `storage/logs/laravel.log` - error logs
2. `.env` configuration
3. File permissions
4. Database connection
5. PHP version (need 8.2+)

---

**Your site should now be live! 🎉**

Visit: https://yourdomain.com

