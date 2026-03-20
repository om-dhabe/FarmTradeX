# Deployment Scripts

This directory contains scripts to help with production deployment.

## Quick Fix for Missing Header Issue

The header is not showing because **compiled assets are not on the production server**. The `public/build/` directory is gitignored (correctly), so assets must be built on the server after deployment.

### Immediate Solution (Run on Production Server)

```bash
ssh mahamandi@70.32.23.9 -p 7822
cd /path/to/your/production/directory

# Build the assets
npm ci
npm run build

# Clear and cache configs
php artisan config:clear
php artisan view:clear
php artisan config:cache
php artisan view:cache

# Restart web server (if using PHP-FPM)
sudo systemctl restart php-fpm  # or php8.x-fpm
```

## Available Scripts

### 1. `diagnose.sh` - Diagnostic Tool

Run this on production to check what's missing:

```bash
cd /path/to/production
bash diagnose.sh
```

### 2. `deploy-manual.sh` - Manual Deployment

Complete deployment script to run after `git push live main`:

```bash
cd /path/to/production
bash deploy-manual.sh
```

### 3. `post-receive` - Automatic Deployment Hook

**Setup (One-time):**

1. Copy to server:
   ```bash
   scp post-receive mahamandi@70.32.23.9:/home/mahamandi/repos/mahamandi.git/hooks/
   ```

2. Make executable:
   ```bash
   ssh mahamandi@70.32.23.9 -p 7822
   chmod +x /home/mahamandi/repos/mahamandi.git/hooks/post-receive
   ```

3. Update the TARGET path in the script to your production directory

**After setup:** Assets will build automatically on every `git push live main`

## Production Deployment Workflow

### Current Workflow (Manual)
```bash
# On local machine
git add .
git commit -m "Your changes"
git push origin main
git push live main

# On production server
ssh mahamandi@70.32.23.9 -p 7822
cd /path/to/production
bash deploy-manual.sh
```

### Recommended Workflow (Automated with post-receive hook)
```bash
# On local machine
git add .
git commit -m "Your changes"
git push origin main
git push live main

# That's it! The post-receive hook handles everything
```

## Common Issues

### 1. Header/CSS Not Loading
**Cause:** Assets not built on server
**Fix:** Run `npm run build` on production

### 2. 500 Error After Deployment
**Cause:** Cached config with wrong environment
**Fix:**
```bash
php artisan config:clear
php artisan config:cache
```

### 3. Permission Errors
**Cause:** storage/bootstrap/cache not writable
**Fix:**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 4. Routes Not Found
**Cause:** Route cache out of sync
**Fix:**
```bash
php artisan route:clear
php artisan route:cache
```

## Environment Configuration

Make sure your production `.env` has:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Asset compilation
ASSET_URL=https://yourdomain.com
```

## Troubleshooting

If issues persist after running deployment scripts:

1. Check web server error logs:
   ```bash
   tail -f /var/log/nginx/error.log  # or apache2
   ```

2. Check Laravel logs:
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. Verify web server is serving from the correct directory:
   - Nginx: `/path/to/project/public`
   - Apache: DocumentRoot should be `/path/to/project/public`

4. Check if symbolic links are working:
   ```bash
   ls -la public/storage
   ```
   If missing: `php artisan storage:link`

## Notes

- Always test in staging before pushing to production
- Keep backups before major deployments
- Monitor error logs after deployment
- Consider using Laravel Forge, Envoyer, or Deployer for automated deployments
