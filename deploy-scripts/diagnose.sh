#!/bin/bash
# Deployment diagnostics - Run this on production server

echo "🔍 DEPLOYMENT DIAGNOSTICS"
echo "=========================="
echo ""

# Check current directory
echo "📁 Current directory:"
pwd
echo ""

# Check if public/build exists
echo "🏗️  Checking for built assets:"
if [ -d "public/build" ]; then
    echo "✅ public/build directory exists"
    ls -lh public/build/
    echo ""
    echo "📄 Manifest contents:"
    cat public/build/manifest.json 2>/dev/null || echo "❌ No manifest.json found"
else
    echo "❌ public/build directory NOT FOUND"
    echo "   ⚠️  This is the problem! Assets need to be built."
    echo "   Run: npm run build"
fi
echo ""

# Check .env configuration
echo "⚙️  Environment configuration:"
if [ -f ".env" ]; then
    echo "✅ .env file exists"
    echo "   APP_ENV: $(grep APP_ENV .env | cut -d '=' -f2)"
    echo "   APP_DEBUG: $(grep APP_DEBUG .env | cut -d '=' -f2)"
    echo "   APP_URL: $(grep APP_URL .env | cut -d '=' -f2)"
else
    echo "❌ .env file NOT FOUND"
fi
echo ""

# Check permissions
echo "🔐 Checking permissions:"
echo "   storage: $(stat -c '%a' storage 2>/dev/null || stat -f '%A' storage)"
echo "   bootstrap/cache: $(stat -c '%a' bootstrap/cache 2>/dev/null || stat -f '%A' bootstrap/cache)"
echo ""

# Check if node_modules exists
echo "📦 Node modules:"
if [ -d "node_modules" ]; then
    echo "✅ node_modules directory exists"
else
    echo "❌ node_modules NOT FOUND"
    echo "   Run: npm install or npm ci"
fi
echo ""

# Check if vendor exists
echo "📚 Composer vendor:"
if [ -d "vendor" ]; then
    echo "✅ vendor directory exists"
else
    echo "❌ vendor NOT FOUND"
    echo "   Run: composer install"
fi
echo ""

# Check Laravel version
echo "🔧 Laravel info:"
php artisan --version 2>/dev/null || echo "❌ Cannot run artisan commands"
echo ""

# Check cache status
echo "💾 Cache status:"
php artisan config:show app.name 2>/dev/null && echo "✅ Config cached" || echo "⚠️  Config not cached"
echo ""

echo "=========================="
echo "🎯 RECOMMENDED ACTIONS:"
echo "=========================="
echo ""
if [ ! -d "public/build" ]; then
    echo "1. ⚠️  BUILD ASSETS (CRITICAL):"
    echo "   npm ci"
    echo "   npm run build"
    echo ""
fi
echo "2. 🧹 Clear and rebuild caches:"
echo "   php artisan config:clear"
echo "   php artisan cache:clear"
echo "   php artisan view:clear"
echo "   php artisan config:cache"
echo "   php artisan view:cache"
echo ""
echo "3. 🔐 Fix permissions:"
echo "   chmod -R 775 storage bootstrap/cache"
echo "   chown -R www-data:www-data storage bootstrap/cache"
echo ""
