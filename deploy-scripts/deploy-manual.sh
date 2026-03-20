#!/bin/bash
# Manual deployment script - Run this on production server after git push

echo "🚀 Starting deployment..."

# Navigate to your production directory
# cd /path/to/your/production/directory

# Pull latest code (if using git pull instead of push)
# git pull origin main

# Install dependencies
echo "📚 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "📦 Installing NPM dependencies..."
npm ci

# Build frontend assets
echo "🏗️  Building assets..."
npm run build

# Run migrations (if needed)
# php artisan migrate --force

# Clear all caches
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
echo "📝 Optimizing..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
echo "🔐 Setting permissions..."
chmod -R 775 storage bootstrap/cache
# chown -R www-data:www-data storage bootstrap/cache  # Run with sudo if needed

echo "✅ Deployment completed!"
echo ""
echo "📋 Checklist:"
echo "   - Assets built in public/build/"
echo "   - Caches cleared and regenerated"
echo "   - Permissions set"
echo ""
echo "🌐 Your site should now show the header correctly!"
