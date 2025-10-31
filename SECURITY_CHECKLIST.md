# ✅ Security Checklist Before Going Live

## Immediate Actions Required

### 1. Environment Configuration ⚠️ CRITICAL

Create `.env` file with these settings:

```env
# Application
APP_NAME="Suboxone Doctor Florida"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:generate-this-on-server
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_production_db
DB_USERNAME=production_user
DB_PASSWORD=StrongPassword123!

# Session
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Logging
LOG_CHANNEL=stack
LOG_LEVEL=error
```

### 2. Generate App Key on Server

```bash
php artisan key:generate
```

### 3. Change Admin Password

**Never use the default password `password` in production!**

After uploading, create a new admin:
```bash
php artisan tinker
```
```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'admin@example.com')->first();
$user->update(['password' => Hash::make('YourVeryStrongPassword2024!')]);
```

### 4. Set Proper File Permissions

```bash
# Only these need write access
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chmod -R 755 storage/logs

# Rest should be read-only
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
```

### 5. Enable HTTPS/SSL

- Install SSL certificate (Let's Encrypt, Cloudflare, etc.)
- Force HTTPS redirects
- Update APP_URL to https://

### 6. Disable Directory Browsing

Already configured in `.htaccess`, but verify:
```apache
Options -Indexes
```

### 7. Hide Sensitive Files

These files should NOT be accessible via web:
- ✅ `.env` (already protected in .htaccess)
- ✅ `composer.json` (already protected)
- ✅ `artisan` (already protected)
- ✅ All files in `storage/` (already protected)

## Security Features Already Implemented ✅

1. **CSRF Protection** - Enabled by default
2. **SQL Injection Protection** - Using Eloquent ORM
3. **XSS Protection** - Blade escaping enabled
4. **Password Hashing** - Using bcrypt
5. **Session Security** - Secure session management
6. **Rate Limiting** - Enabled on routes
7. **Authentication Middleware** - Dashboard protected
8. **Security Headers** - Added in .htaccess
9. **File Upload Validation** - Contact form validated
10. **Environment Variables** - Sensitive data not hardcoded

## Post-Deployment Monitoring

### Check These Regularly:

1. **Error Logs**: `storage/logs/laravel.log`
2. **Failed Login Attempts**: Check database
3. **Database Backups**: Daily recommended
4. **Security Updates**: Keep Laravel updated

### Backup Strategy:

```bash
# Daily database backup
mysqldump -u username -p database_name > backup_$(date +%Y%m%d).sql

# Backup files
tar -czf files_backup_$(date +%Y%m%d).tar.gz storage/ public/images/
```

## Critical Security Rules

❌ **NEVER DO THESE:**
- Commit `.env` file to git
- Use `APP_DEBUG=true` in production
- Share admin passwords
- Use weak passwords
- Allow world-writable permissions
- Skip SSL/HTTPS
- Disable security updates

✅ **ALWAYS DO THESE:**
- Keep `APP_DEBUG=false` in production
- Use strong passwords (12+ characters, mixed case, numbers, symbols)
- Enable HTTPS/SSL
- Regular backups
- Update Laravel and dependencies
- Monitor logs
- Review failed login attempts

## Quick Security Commands

```bash
# Check current environment
php artisan env

# View configuration
php artisan config:show

# Clear all caches
php artisan optimize:clear

# Optimize for production
php artisan optimize

# Check for security vulnerabilities
composer audit
```

## Emergency Contacts

Keep these handy:
- Hosting provider support
- Server SSH credentials
- Database credentials
- cPanel/login access

## Final Pre-Launch Checklist

- [ ] `.env` file created with production settings
- [ ] `APP_DEBUG=false` set
- [ ] Strong database password set
- [ ] Admin password changed from default
- [ ] SSL certificate installed
- [ ] APP_URL updated to production domain
- [ ] All caches cleared
- [ ] Optimizations run
- [ ] File permissions set correctly
- [ ] Database migrations run
- [ ] Admin user created
- [ ] Contact form tested
- [ ] All pages loading correctly
- [ ] Error logging working
- [ ] Backup strategy in place

---

**Your Laravel application is now secure and ready for production! 🎉**

For detailed deployment instructions, see `DEPLOYMENT_SECURITY.md` and `QUICK_DEPLOYMENT.md`

