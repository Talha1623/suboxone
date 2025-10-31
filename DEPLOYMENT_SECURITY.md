# Deployment & Security Guide

## 🔐 Production Security Checklist

### 1. Environment Configuration (.env file)

Create a `.env` file in the root directory with these settings:

```env
APP_NAME="Suboxone Doctor Florida"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_strong_database_password

SESSION_DRIVER=file
SESSION_LIFETIME=120

QUEUE_CONNECTION=database
```

### 2. Critical Steps Before Uploading

#### Step 1: Generate Application Key
```bash
php artisan key:generate
```

#### Step 2: Run Optimizations
```bash
# Clear all cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

#### Step 3: Set Proper Permissions (Linux/Mac)
```bash
# Storage permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Make sure vendor directory is not writable
chmod -R 755 vendor
```

#### Step 4: Disable Debug Mode
Make sure `APP_DEBUG=false` in `.env` file

### 3. Server Requirements

- PHP 8.2 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite OR Nginx
- Composer installed on server
- OpenSSL PHP Extension
- PDO PHP Extension
- Mbstring PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- Ctype PHP Extension
- JSON PHP Extension
- BCMath PHP Extension
- Fileinfo PHP Extension

### 4. Database Setup on Server

```sql
-- Create database
CREATE DATABASE your_database_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user and grant permissions
CREATE USER 'your_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON your_database_name.* TO 'your_user'@'localhost';
FLUSH PRIVILEGES;
```

### 5. File Upload Structure

Upload these files/folders to your server:

```
✅ app/
✅ bootstrap/
✅ config/
✅ database/
✅ public/
✅ resources/
✅ routes/
✅ storage/
✅ vendor/
✅ .env (IMPORTANT: Don't forget this!)
✅ artisan
✅ composer.json
✅ composer.lock
```

**DO NOT upload these:**
```
❌ .env.example (keep as reference)
❌ node_modules/
❌ .git/
❌ tests/
❌ .idea/
❌ .vscode/
```

### 6. Public Folder Setup

Point your domain's document root to the `public` folder:

**If using Apache (.htaccess should be in public folder):**
```
DocumentRoot /path/to/suboxone/public
```

**If using Nginx:**
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/suboxone/public;
    
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    
    index index.php;
    
    charset utf-8;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }
    
    error_page 404 /index.php;
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 7. After Uploading - Run on Server

SSH into your server and run:

```bash
cd /path/to/your/project

# Install dependencies (if not uploaded with vendor folder)
composer install --no-dev --optimize-autoloader

# Run migrations
php artisan migrate --force

# Clear and cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Set permissions
chmod -R 775 storage bootstrap/cache
```

### 8. Security Headers (.htaccess in public folder)

Create or update `.htaccess` in public folder:

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Security Headers
<IfModule mod_headers.c>
    # Prevent clickjacking
    Header always set X-Frame-Options "SAMEORIGIN"
    
    # Prevent MIME sniffing
    Header always set X-Content-Type-Options "nosniff"
    
    # Enable XSS Protection
    Header always set X-XSS-Protection "1; mode=block"
    
    # Content Security Policy
    Header always set Content-Security-Policy "default-src 'self'"
</IfModule>

# Deny access to sensitive files
<FilesMatch "^(\.env|\.env\.backup|\.log)">
    Order allow,deny
    Deny from all
</FilesMatch>

# Disable directory browsing
Options -Indexes

# Protect storage and bootstrap folders
RewriteRule ^storage/ - [F,L]
RewriteRule ^bootstrap/ - [F,L]
```

### 9. File Permissions Summary

```bash
# Folders that need write permission
storage/ → 775
storage/framework/ → 775
storage/logs/ → 775
bootstrap/cache/ → 775

# Rest of the folders
All other folders → 755
All PHP files → 644
```

### 10. Create Admin User

On your production server, run:

```bash
php artisan tinker
```

Then:
```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Admin',
    'email' => 'admin@yourdomain.com',
    'password' => Hash::make('your_strong_password'),
]);
```

### 11. SSL Certificate

**IMPORTANT:** Enable HTTPS with SSL certificate

You can get free SSL from:
- Let's Encrypt (Certbot)
- Cloudflare
- Your hosting provider

### 12. Regular Backups

Set up automated backups for:
- Database (daily)
- Storage folder (daily)
- .env file (as needed)

### 13. Disable Registration (if needed)

If you don't want public registration, in `routes/web.php` comment out or remove:
```php
// Auth::routes();
```

### 14. Change Default Admin Password

After first login, immediately change the admin password from the default.

### 15. Monitor Logs

Regularly check `storage/logs/laravel.log` for errors:
```bash
tail -f storage/logs/laravel.log
```

### 🔒 Additional Security Measures

1. **Regular Updates**: Keep Laravel and dependencies updated
2. **Rate Limiting**: Already enabled in your routes
3. **CSRF Protection**: Already enabled by default
4. **SQL Injection Protection**: Using Eloquent ORM (already protected)
5. **XSS Protection**: Already using Blade escaping
6. **Password Hashing**: Using bcrypt (already configured)

### 🚨 Important Reminders

- ✅ Never commit `.env` file to version control
- ✅ Always use `APP_DEBUG=false` in production
- ✅ Use strong passwords everywhere
- ✅ Enable HTTPS/SSL
- ✅ Regular backups
- ✅ Keep dependencies updated
- ✅ Monitor error logs

### 📞 Support

If you encounter issues:
1. Check `storage/logs/laravel.log`
2. Verify `.env` configuration
3. Check file permissions
4. Verify database connection
5. Clear all caches

---

**Your site is now ready for production!** 🚀

