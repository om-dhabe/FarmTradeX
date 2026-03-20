#!/bin/bash
# Run production build locally for testing

echo "🏗️  Building Production Environment Locally"
echo "==========================================="
echo ""

# Navigate to project directory
cd "$(dirname "$0")/.." || exit

# Build assets
echo "📦 Building production assets..."
npm run build

# Clear all caches
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Optimize for production
echo "⚡ Optimizing application..."
php artisan optimize

# Show build summary
echo ""
echo "✅ Production build completed!"
echo ""
echo "📋 Build Summary:"
echo "   - Assets compiled in public/build/"
if [ -f "public/build/manifest.json" ]; then
    echo "   - Manifest file: ✅"
else
    echo "   - Manifest file: ❌ Missing!"
fi

echo "   - Config cached: ✅"
echo "   - Routes cached: ✅"
echo "   - Views cached: ✅"
echo ""
echo "🌐 Starting local server..."
echo "   URL: http://127.0.0.1:8000"
echo ""
echo "Press Ctrl+C to stop the server"
echo ""

# Start server
php artisan serve --host=127.0.0.1 --port=8000
