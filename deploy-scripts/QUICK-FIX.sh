#!/bin/bash
# Quick fix - Run this ONE command on production to fix the header issue

echo "🚀 Quick Fix for Missing Header"
echo "================================"
echo ""
echo "Run this command on your production server:"
echo ""
echo "ssh mahamandi@70.32.23.9 -p 7822 'cd /home/mahamandi/public_html/mahamandi && npm ci && npm run build && php artisan config:cache && php artisan view:cache && echo \"✅ Fixed! Header should now appear.\"'"
echo ""
echo "Or if you need to enter the directory path interactively:"
echo ""
echo "ssh mahamandi@70.32.23.9 -p 7822"
echo "cd /path/to/your/production/directory  # Update this path"
echo "npm ci && npm run build && php artisan config:cache && php artisan view:cache"
echo ""
