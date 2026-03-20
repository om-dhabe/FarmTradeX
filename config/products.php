<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Product Listing Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains all configuration options for product listing,
    | expiry, inventory tracking, and related settings.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Product Expiry Settings
    |--------------------------------------------------------------------------
    |
    | Configure default expiry behavior for product listings. Individual
    | products can override these settings.
    |
    */
    'expiry' => [
        // Enable/disable expiry feature globally
        'enabled' => env('PRODUCT_EXPIRY_ENABLED', false),

        // Default expiry period in days (null = no expiry)
        'default_days' => env('PRODUCT_DEFAULT_EXPIRY_DAYS', null),

        // Allow traders to set custom expiry dates
        'allow_custom_expiry' => env('PRODUCT_ALLOW_CUSTOM_EXPIRY', true),

        // Minimum expiry days (if custom expiry allowed)
        'min_expiry_days' => env('PRODUCT_MIN_EXPIRY_DAYS', 7),

        // Maximum expiry days (if custom expiry allowed)
        'max_expiry_days' => env('PRODUCT_MAX_EXPIRY_DAYS', 365),

        // Auto-hide expired products from catalog
        'auto_hide_expired' => env('PRODUCT_AUTO_HIDE_EXPIRED', true),

        // Send expiry reminders
        'send_reminders' => env('PRODUCT_EXPIRY_REMINDERS', true),

        // Reminder intervals (days before expiry)
        'reminder_days' => [
            7,  // 7 days before
            3,  // 3 days before
            1,  // 1 day before
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Product Approval Settings
    |--------------------------------------------------------------------------
    |
    | Configure approval workflow for product submissions.
    |
    */
    'approval' => [
        // Require admin approval for trader-submitted products
        'require_approval_for_traders' => env('PRODUCT_REQUIRE_TRADER_APPROVAL', true),

        // Auto-approve products created by admin
        'auto_approve_admin_products' => env('PRODUCT_AUTO_APPROVE_ADMIN', true),

        // Allow traders to edit pending/rejected products
        'allow_edit_pending' => env('PRODUCT_ALLOW_EDIT_PENDING', true),

        // Allow traders to edit approved products (creates new version)
        'allow_edit_approved' => env('PRODUCT_ALLOW_EDIT_APPROVED', false),

        // Email notifications on approval/rejection
        'send_approval_emails' => env('PRODUCT_SEND_APPROVAL_EMAILS', true),

        // Admin users with approval permission (comma-separated IDs)
        'approval_admins' => env('PRODUCT_APPROVAL_ADMINS', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Inventory Tracking Settings
    |--------------------------------------------------------------------------
    |
    | Optional stock tracking system configuration.
    |
    */
    'inventory' => [
        // Enable inventory tracking feature
        'enabled' => env('INVENTORY_TRACKING_ENABLED', false),

        // Reserve stock when added to cart
        'reserve_on_cart' => env('INVENTORY_RESERVE_ON_CART', false),

        // Reserve stock on checkout
        'reserve_on_checkout' => env('INVENTORY_RESERVE_ON_CHECKOUT', true),

        // Deduct stock on PO confirmation
        'deduct_on_po_confirm' => env('INVENTORY_DEDUCT_ON_PO', true),

        // Restore stock on order cancellation
        'restore_on_cancel' => env('INVENTORY_RESTORE_ON_CANCEL', true),

        // Auto-disable product when out of stock
        'auto_disable_on_zero' => env('INVENTORY_AUTO_DISABLE', true),

        // Send low stock alerts
        'low_stock_alerts' => env('INVENTORY_LOW_STOCK_ALERTS', true),

        // Default low stock threshold
        'default_low_stock_threshold' => env('INVENTORY_DEFAULT_THRESHOLD', 10),

        // Show stock quantity to buyers
        'show_stock_to_buyers' => env('INVENTORY_SHOW_TO_BUYERS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Media & File Upload Settings
    |--------------------------------------------------------------------------
    |
    | Configure image, video, and document upload restrictions.
    |
    */
    'media' => [
        // Primary image required
        'require_primary_image' => env('PRODUCT_REQUIRE_PRIMARY_IMAGE', true),

        // Maximum gallery images
        'max_gallery_images' => env('PRODUCT_MAX_GALLERY_IMAGES', 5),

        // Max image file size (KB)
        'max_image_size' => env('PRODUCT_MAX_IMAGE_SIZE', 2048), // 2MB

        // Allowed image formats
        'allowed_image_formats' => ['jpg', 'jpeg', 'png', 'webp'],

        // Allow video uploads
        'allow_videos' => env('PRODUCT_ALLOW_VIDEOS', true),

        // Max video file size (KB)
        'max_video_size' => env('PRODUCT_MAX_VIDEO_SIZE', 51200), // 50MB

        // Allow YouTube video links
        'allow_youtube_links' => env('PRODUCT_ALLOW_YOUTUBE', true),

        // Image compression quality (0-100)
        'image_compression_quality' => env('PRODUCT_IMAGE_QUALITY', 80),

        // Generate thumbnails
        'generate_thumbnails' => env('PRODUCT_GENERATE_THUMBNAILS', true),

        // Thumbnail sizes (width x height)
        'thumbnail_sizes' => [
            'small' => [150, 150],
            'medium' => [300, 300],
            'large' => [600, 600],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pricing Configuration
    |--------------------------------------------------------------------------
    |
    | Configure pricing formats and validation rules.
    |
    */
    'pricing' => [
        // Available pricing formats
        'formats' => ['regular', 'mandi'],

        // Default format
        'default_format' => env('PRODUCT_DEFAULT_FORMAT', 'regular'),

        // Minimum base price
        'min_base_price' => env('PRODUCT_MIN_PRICE', 1),

        // Maximum base price (null = no limit)
        'max_base_price' => env('PRODUCT_MAX_PRICE', null),

        // Default tax rate (%)
        'default_tax_rate' => env('PRODUCT_DEFAULT_TAX_RATE', 0),

        // Allow zero pricing (for free items)
        'allow_zero_price' => env('PRODUCT_ALLOW_ZERO_PRICE', false),

        // Currency
        'currency' => env('PRODUCT_CURRENCY', 'INR'),

        // Decimal places for prices
        'price_decimals' => env('PRODUCT_PRICE_DECIMALS', 2),

        // Show inclusive/exclusive tax toggle
        'show_tax_toggle' => env('PRODUCT_SHOW_TAX_TOGGLE', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Product Listing Restrictions
    |--------------------------------------------------------------------------
    |
    | Set limits and restrictions for product listings.
    |
    */
    'restrictions' => [
        // Maximum products per trader (null = unlimited)
        'max_products_per_trader' => env('PRODUCT_MAX_PER_TRADER', null),

        // Require at least one inventory item before submission
        'require_inventory' => env('PRODUCT_REQUIRE_INVENTORY', true),

        // Minimum inventory items per product
        'min_inventory_items' => env('PRODUCT_MIN_INVENTORY', 1),

        // Maximum inventory items per product
        'max_inventory_items' => env('PRODUCT_MAX_INVENTORY', 50),

        // Allow draft products
        'allow_drafts' => env('PRODUCT_ALLOW_DRAFTS', true),

        // Auto-delete old drafts after days
        'delete_old_drafts_after_days' => env('PRODUCT_DELETE_OLD_DRAFTS', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Quality Standards Configuration
    |--------------------------------------------------------------------------
    |
    | Configure quality certifications and standards.
    |
    */
    'quality_standards' => [
        // Available certifications
        'certifications' => [
            'fssai' => 'FSSAI License',
            'bis' => 'Bureau of Indian Standards (BIS)',
            'agmark' => 'Agmark Certification',
            'laboratory' => 'Laboratory Certified',
            'iso_9001' => 'ISO 9001',
            'iso_22000' => 'ISO 22000',
            'haccp' => 'HACCP',
            'organic' => 'Organic Certified',
        ],

        // Require at least one certification
        'require_certification' => env('PRODUCT_REQUIRE_CERTIFICATION', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Quotation & Validity Settings
    |--------------------------------------------------------------------------
    |
    | Configure quotation validity periods and spot price settings.
    |
    */
    'quotation' => [
        // Default quotation validity (days)
        'default_validity_days' => env('PRODUCT_QUOTATION_VALIDITY', 30),

        // Allow spot price subject to market adjustment
        'allow_spot_price' => env('PRODUCT_ALLOW_SPOT_PRICE', true),

        // Show "Price subject to change" notice
        'show_price_disclaimer' => env('PRODUCT_SHOW_PRICE_DISCLAIMER', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO & Meta Configuration
    |--------------------------------------------------------------------------
    |
    | Configure SEO and meta tag settings for products.
    |
    */
    'seo' => [
        // Auto-generate meta tags if not provided
        'auto_generate_meta' => env('PRODUCT_AUTO_GENERATE_META', true),

        // Auto-generate slug from product name
        'auto_generate_slug' => env('PRODUCT_AUTO_GENERATE_SLUG', true),

        // Max meta description length
        'max_meta_description_length' => 160,

        // Max meta keywords count
        'max_meta_keywords' => 10,
    ],

    /*
    |--------------------------------------------------------------------------
    | Feature Flags
    |--------------------------------------------------------------------------
    |
    | Enable/disable specific product features.
    |
    */
    'features' => [
        // Allow product comparison
        'enable_comparison' => env('PRODUCT_ENABLE_COMPARISON', true),

        // Allow product reviews/ratings
        'enable_reviews' => env('PRODUCT_ENABLE_REVIEWS', true),

        // Allow product wishlist/favorites
        'enable_wishlist' => env('PRODUCT_ENABLE_WISHLIST', true),

        // Allow product sharing
        'enable_sharing' => env('PRODUCT_ENABLE_SHARING', true),

        // Show similar products
        'show_similar_products' => env('PRODUCT_SHOW_SIMILAR', true),

        // Show related products
        'show_related_products' => env('PRODUCT_SHOW_RELATED', true),

        // Allow bulk product import
        'enable_bulk_import' => env('PRODUCT_ENABLE_BULK_IMPORT', false),

        // Allow product duplication
        'enable_duplication' => env('PRODUCT_ENABLE_DUPLICATION', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Display Settings
    |--------------------------------------------------------------------------
    |
    | Configure how products are displayed in listings and details.
    |
    */
    'display' => [
        // Products per page in listing
        'per_page' => env('PRODUCT_PER_PAGE', 15),

        // Default sort order
        'default_sort' => env('PRODUCT_DEFAULT_SORT', 'latest'), // latest, price_low, price_high, popular

        // Show out of stock products
        'show_out_of_stock' => env('PRODUCT_SHOW_OUT_OF_STOCK', false),

        // Show featured badge
        'show_featured_badge' => env('PRODUCT_SHOW_FEATURED_BADGE', true),

        // Show new badge (products created within X days)
        'new_badge_days' => env('PRODUCT_NEW_BADGE_DAYS', 7),

        // Show sale badge
        'show_sale_badge' => env('PRODUCT_SHOW_SALE_BADGE', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Settings
    |--------------------------------------------------------------------------
    |
    | Configure caching for product data.
    |
    */
    'cache' => [
        // Enable product caching
        'enabled' => env('PRODUCT_CACHE_ENABLED', true),

        // Cache TTL (minutes)
        'ttl' => env('PRODUCT_CACHE_TTL', 60),

        // Cache tags
        'tags' => ['products', 'catalog'],
    ],

];
