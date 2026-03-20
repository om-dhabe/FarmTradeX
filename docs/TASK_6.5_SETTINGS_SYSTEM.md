# Settings Management System - Documentation

## Overview

Task 6.5 implements a comprehensive database-backed settings management system that replaces hardcoded configuration values from `.env` and `config/products.php`. This allows administrators to modify application settings through a web interface without requiring server access or code deployments.

## Architecture

### Database Schema

-   **Table**: `settings`
-   **Key Features**:
    -   Key-value storage with dot notation (e.g., `products.expiry.enabled`)
    -   Type-aware (boolean, number, decimal, string, json, array)
    -   Grouped organization (products_expiry, inventory, transport, insurance, etc.)
    -   Validation rules support
    -   Input type metadata for automatic form generation
    -   Public/private access control
    -   Edit restrictions
    -   Cache invalidation flags
    -   Audit trail (updated_by)

### Components Created

1. **Migration**: `database/migrations/2025_10_15_122225_create_settings_table.php`
2. **Model**: `app/Models/Setting.php`
3. **Seeder**: `database/seeders/SettingsSeeder.php`
4. **Helper**: `app/Helpers/SettingsHelper.php`
5. **Controller**: `app/Http/Controllers/Admin/SettingsController.php`
6. **View**: `resources/views/admin/settings/index.blade.php`
7. **Routes**: Settings routes in `routes/web.php`

## Usage

### Accessing Settings in Code

```php
// Get a setting value with default fallback
$value = setting('products.expiry.enabled', false);

// Get transport charges type
$transportType = setting('transport.charges_type', 'negotiable');

// Get inventory enabled status
$inventoryEnabled = setting('inventory.enabled', false);

// Get all settings for a group
$expirySettings = settings_group('products_expiry');

// Get all public settings (for frontend)
$publicSettings = public_settings();
```

### Setting Types & Automatic Casting

The Setting model automatically casts values based on their type:

-   **boolean**: Returns true/false
-   **number**: Returns integer
-   **decimal**: Returns float
-   **json**: Returns array
-   **array**: Returns array
-   **string**: Returns string (default)

### Admin Interface

Administrators can access the settings page at:

```
/admin/settings
```

Features:

-   Tabbed interface organized by setting groups
-   Toggle switches for boolean settings
-   Number inputs for numeric settings
-   Select dropdowns for enum settings
-   Validation on input
-   Cache clearing functionality
-   Warning indicators for settings requiring cache clear

### Settings Groups

1. **products_expiry**: Product expiry and lifecycle management
2. **products_approval**: Product approval workflow
3. **inventory**: Stock tracking and management
4. **products_media**: Image and video requirements
5. **products_pricing**: Pricing constraints and defaults
6. **quotation**: Quotation validity and spot pricing
7. **transport**: Transport charges and delivery terms
8. **insurance**: Insurance options and calculations
9. **products_display**: Display and pagination settings

## Available Settings

### Product Expiry (6 settings)

-   `products.expiry.enabled`: Enable automatic expiry
-   `products.expiry.default_days`: Default days before expiry
-   `products.expiry.allow_custom`: Allow traders to set custom expiry
-   `products.expiry.min_days`: Minimum expiry period
-   `products.expiry.max_days`: Maximum expiry period

### Product Approval (4 settings)

-   `products.approval.require_approval_for_traders`: Require admin approval for trader products
-   `products.approval.auto_approve_admin_products`: Auto-approve admin-created products
-   `products.approval.allow_edit_pending`: Allow editing pending products
-   `products.approval.send_approval_emails`: Send approval/rejection emails

### Inventory (8 settings)

-   `inventory.enabled`: Enable inventory tracking system
-   `inventory.reserve_on_checkout`: Reserve stock on checkout
-   `inventory.deduct_on_po_confirm`: Deduct stock on PO confirmation
-   `inventory.restore_on_cancel`: Restore stock on cancellation
-   `inventory.auto_disable_on_zero`: Auto-disable products at zero stock
-   `inventory.low_stock_alerts`: Enable low stock alerts
-   `inventory.default_low_stock_threshold`: Default low stock threshold
-   `inventory.show_stock_to_buyers`: Show stock quantities to buyers

### Product Media (4 settings)

-   `products.media.require_primary_image`: Make primary image mandatory
-   `products.media.max_gallery_images`: Maximum gallery images
-   `products.media.max_image_size`: Maximum image file size (KB)
-   `products.media.allow_video`: Allow video uploads/URLs

### Product Pricing (2 settings)

-   `products.pricing.min_price`: Minimum allowed price
-   `products.pricing.default_currency`: Default currency code

### Quotation (2 settings)

-   `products.quotation.default_validity_days`: Default quotation validity
-   `products.quotation.allow_spot_price`: Allow spot pricing

### Transport (6 settings)

-   `transport.charges_type`: Default transport charges type
-   `transport.show_calculator`: Show transport calculator
-   `transport.allow_custom_rates`: Allow custom transport rates
-   `transport.packaging_included`: Include packaging charges
-   `transport.loading_unloading_included`: Include loading/unloading
-   `transport.default_delivery_terms`: Default Incoterms

### Insurance (4 settings)

-   `insurance.type`: Default insurance availability
-   `insurance.default_rate`: Default insurance rate (%)
-   `insurance.charges_type`: Insurance calculation method
-   `insurance.show_details`: Show insurance details to buyers

### Product Display (2 settings)

-   `products.display.per_page`: Products per page
-   `products.display.show_out_of_stock`: Show out-of-stock products

## Product Model Integration

The Product model's `boot()` method now uses settings instead of config:

```php
// Auto-approval based on settings
if (setting('products.approval.auto_approve_admin_products', true)) {
    // Auto-approve admin products
}

// Default expiry if enabled
if (setting('products.expiry.enabled', false)) {
    $defaultDays = setting('products.expiry.default_days');
    $product->expires_at = now()->addDays($defaultDays);
}

// Inventory tracking defaults
if (setting('inventory.enabled', false)) {
    $product->track_inventory = true;
    $product->low_stock_threshold = setting('inventory.default_low_stock_threshold', 10);
}

// Transport defaults
$product->transport_charges_type = setting('transport.charges_type', 'negotiable');
$product->packaging_charges_included = setting('transport.packaging_included', true);

// Insurance defaults
$product->insurance_type = setting('insurance.type', 'optional');
```

## Caching

Settings are cached for 3600 seconds (1 hour) for performance:

-   Cache key: `setting:{key}` for individual settings
-   Cache key: `settings:grouped` for all grouped settings
-   Cache key: `public_settings` for public settings
-   Cache is automatically cleared when settings are updated
-   Manual cache clearing available via admin interface

## Adding New Settings

### Option 1: Via Seeder (Development)

Add to `database/seeders/SettingsSeeder.php`:

```php
[
    'key' => 'products.new_feature.enabled',
    'value' => '1',
    'type' => 'boolean',
    'group' => 'products_new_feature',
    'label' => 'Enable New Feature',
    'description' => 'Enable the new feature for all products',
    'input_type' => 'toggle',
    'display_order' => 1,
    'is_public' => false,
    'is_editable' => true,
]
```

Then run: `php artisan db:seed --class=SettingsSeeder`

### Option 2: Via Migration (Production)

Create a migration to insert new settings:

```php
use App\Models\Setting;

public function up()
{
    Setting::create([
        'key' => 'products.new_feature.enabled',
        'value' => '1',
        'type' => 'boolean',
        // ... other fields
    ]);
}
```

### Option 3: Via Tinker (Quick Testing)

```bash
php artisan tinker
Setting::create([...]);
```

## API Endpoints

### Admin Routes

-   `GET /admin/settings` - Display settings page
-   `PUT /admin/settings` - Update multiple settings
-   `POST /admin/settings/reset` - Reset a setting to default
-   `POST /admin/settings/clear.cache` - Clear settings cache

## Security

-   All admin routes protected by `admin.auth` middleware
-   Only editable settings can be modified via UI
-   Non-editable settings are read-only
-   Validation rules applied before saving
-   Audit trail via `updated_by` field

## Performance Considerations

-   Settings are cached for 1 hour
-   Cache cleared automatically on update
-   Use `public_settings()` for frontend to avoid per-setting queries
-   Group queries using `settings_group()` for related settings
-   Settings with `requires_cache_clear` flag will flush entire cache

## Migration from config/products.php

All previous config values have been migrated:

**Before:**

```php
config('products.expiry.enabled')
config('products.approval.auto_approve_admin')
```

**After:**

```php
setting('products.expiry.enabled')
setting('products.approval.auto_approve_admin_products')
```

## Testing

Verify settings are working:

```bash
php artisan tinker
>>> setting('products.expiry.enabled')
=> false
>>> setting('inventory.enabled')
=> false
>>> Setting::count()
=> 37
```

## Future Enhancements

Potential improvements for future iterations:

1. Setting validation rules enforcement
2. Setting groups with permissions
3. Setting history/versioning
4. Import/export settings
5. Environment-specific defaults
6. Setting dependencies (if X enabled, require Y)
7. UI for adding settings without code
8. Setting search and filtering
9. Bulk operations on settings
10. Setting templates for common configurations

## Troubleshooting

### Settings not loading

-   Check cache: `php artisan cache:clear`
-   Verify settings exist: `SELECT * FROM settings;`
-   Check helper autoload: `composer dump-autoload`

### Settings not updating

-   Check `is_editable` flag
-   Verify admin authentication
-   Check validation rules
-   Clear browser cache

### Performance issues

-   Increase cache duration if needed
-   Use grouped queries instead of individual setting calls
-   Monitor cache hit rate
-   Consider Redis for production

## Summary

Task 6.5 successfully implemented a robust settings management system with:
✅ 37 settings seeded across 9 groups
✅ Type-aware storage and retrieval
✅ Admin interface with tabbed groups
✅ Automatic caching with invalidation
✅ Product model integration
✅ Helper functions for easy access
✅ Public/private access control
✅ Validation support
✅ Audit trail

This foundation allows all future configuration to be managed via the admin interface, improving maintainability and reducing deployment friction.
