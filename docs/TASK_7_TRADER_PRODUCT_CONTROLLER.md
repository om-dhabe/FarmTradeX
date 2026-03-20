# Task 7: Trader Product Management Controller - Documentation

## Overview

Task 7 implements a comprehensive controller that allows traders to create and manage their own product listings. The controller includes full CRUD operations with approval workflow, permission checks, and integration with the settings system.

## Controller Created

**File**: `app/Http/Controllers/Trader/TraderProductController.php`

## Features Implemented

### 1. **Product Listing (index)**

-   Displays all products belonging to the authenticated trader
-   **Filters Available**:
    -   Status: pending, approved, rejected, active, inactive
    -   Search: product name, product code, HSN code
    -   Sorting: any field with asc/desc order
-   **Pagination**: Configurable via settings (`products.display.per_page`)
-   **Statistics Dashboard**: Total, Pending, Approved, Rejected, Active counts
-   **Relationships**: Loads category and subcategory eagerly

### 2. **Product Creation (create/store)**

-   **Form Data Preparation**: Categories, countries, UOMs preloaded
-   **Comprehensive Validation**: 50+ fields validated including:

    -   Basic info (name, category, HSN, description)
    -   Pricing (base price, tax, format type)
    -   Quantities (min/max order quantity)
    -   Commodity specifications (origin, brand, quality standards)
    -   Dispatch location (country, state, city, port, pincode)
    -   Transport & insurance details
    -   Stock tracking (if enabled)
    -   Expiry & validity periods
    -   Media (images, video)
    -   SEO fields (meta tags)

-   **Automatic Field Population**:

    -   `trader_id` → Current authenticated trader
    -   `created_by` → Trader ID
    -   `created_by_type` → 'trader'
    -   `approval_status` → 0 (pending) or 1 (auto-approved based on settings)
    -   `is_approved` → Based on settings
    -   `is_active` → true by default

-   **Image Upload Handling**:

    -   Primary image: `products/primary/`
    -   Gallery images: `products/gallery/` (max configurable via settings)
    -   Gallery stored as JSON array

-   **Settings Integration**:

    -   Respects `products.approval.require_approval_for_traders` setting
    -   Enforces `products.pricing.min_price` validation
    -   Limits gallery to `products.media.max_gallery_images`
    -   Validates image size against `products.media.max_image_size`

-   **Database Transaction**: All operations wrapped in transaction for data integrity

### 3. **Product Display (show)**

-   Shows detailed product information
-   **Authorization**: Trader can only view their own products
-   **Eager Loading**: category, subCategory, dispatchState, dispatchCity, stockUnit
-   **403 Error**: If unauthorized access attempt

### 4. **Product Editing (edit/update)**

-   **Authorization Checks**:

    -   Trader must own the product
    -   Product must be editable (via `canEditProduct()` method)

-   **Editable States**:

    -   ✅ Pending approval (status = 0)
    -   ✅ Rejected (status = 2)
    -   ✅ Approved products (but require re-approval)
    -   ❌ Pending products if setting disallows (`products.approval.allow_edit_pending`)

-   **Re-approval Logic**:

    -   If editing an approved product:
        -   Reset `approval_status` to 0 (pending)
        -   Set `is_approved` to false
        -   Clear `approved_by`, `approved_at`, `approval_remarks`

-   **Image Management**:

    -   Deletes old images before uploading new ones
    -   Handles both primary and gallery images
    -   Uses Storage facade for file operations

-   **Form Data**: Loads categories, subcategories, countries, states, cities, UOMs
-   **Dynamic Dropdowns**: Filters subcategories, states, cities based on parent selections

### 5. **Product Deletion (destroy)**

-   **Soft Delete**: Uses Eloquent soft deletes
-   **Authorization**: Trader must own the product
-   **Restriction**: Cannot delete active approved products
    -   Must deactivate first before deletion
-   **Error Handling**: Wrapped in try-catch

### 6. **Toggle Status (toggleStatus)**

-   Activates/deactivates products
-   **Restriction**: Only approved products can be toggled
-   **Use Case**: Temporary removal from listings without deletion

### 7. **Permission Helper (canEditProduct)**

Private method that determines if product can be edited:

-   ✅ Pending approval (0)
-   ✅ Rejected (2)
-   ✅ Approved (1) - but requires re-approval
-   Respects `products.approval.allow_edit_pending` setting

## Routes Registered

All routes protected by `auth:trader` middleware and prefixed with `/trader/products`:

| Method    | URI                                      | Name                          | Action               |
| --------- | ---------------------------------------- | ----------------------------- | -------------------- |
| GET       | /trader/products                         | trader.products.index         | List all products    |
| GET       | /trader/products/create                  | trader.products.create        | Show create form     |
| POST      | /trader/products                         | trader.products.store         | Store new product    |
| GET       | /trader/products/{product}               | trader.products.show          | Show product details |
| GET       | /trader/products/{product}/edit          | trader.products.edit          | Show edit form       |
| PUT/PATCH | /trader/products/{product}               | trader.products.update        | Update product       |
| DELETE    | /trader/products/{product}               | trader.products.destroy       | Delete product       |
| POST      | /trader/products/{product}/toggle-status | trader.products.toggle-status | Activate/deactivate  |

## Validation Rules

### Required Fields

-   `category_id`: Must exist in categories table
-   `product_name`: String, max 255 characters
-   `description`: String, required
-   `base_price`: Numeric, min value from settings
-   `format_type`: Must be 'regular' or 'mandi'
-   `min_order_quantity`: Numeric, min 0.01

### Optional Fields with Validation

-   `sub_category_id`: Must exist if provided
-   `hsn_code`: String, max 50 characters
-   `tax_rate`: 0-100%
-   `expires_at`: Date, must be after today
-   `quotation_validity_period`: 1-365 days
-   `image_primary`: Image, max size from settings (default 2048KB)
-   `image_gallery.*`: Array of images, each max size from settings
-   `video_url`: Valid URL format

### Field Groups

1. **Basic Information**: Name, category, HSN, descriptions
2. **Pricing**: Base price, tax rate, format type
3. **Quantities**: Min/max order quantities
4. **Specifications**: Origin, brand, quality standards, etc.
5. **Location**: Dispatch country, state, city, port, pincode
6. **Transport**: Charges type, amount, notes, delivery terms
7. **Insurance**: Type, charges, calculation method, details
8. **Stock**: Tracking flag, quantities, unit, threshold
9. **Expiry**: Expiration date, validity period, spot pricing flag
10. **Media**: Images, video URL
11. **SEO**: Meta title, description, keywords

## Business Logic

### Approval Workflow

1. **Trader Creates Product**:

    - If `products.approval.require_approval_for_traders` = true:
        - Product created with `approval_status` = 0 (pending)
        - Not visible to buyers until approved
        - Admin notified (TODO: implement notification)
    - If setting = false:
        - Product auto-approved (`approval_status` = 1)
        - Immediately visible to buyers

2. **Trader Edits Approved Product**:

    - Product returns to pending status (0)
    - Requires re-approval from admin
    - Removed from buyer listings until re-approved

3. **Trader Edits Pending/Rejected Product**:
    - Remains in same status
    - Can make changes freely (if setting allows)

### Authorization Matrix

| Action        | Product Owner | Approved Product     | Pending Product | Rejected Product |
| ------------- | ------------- | -------------------- | --------------- | ---------------- |
| View          | ✅            | ✅                   | ✅              | ✅               |
| Edit          | ✅            | ✅ (re-approval)     | ✅ (if allowed) | ✅               |
| Delete        | ✅            | ❌ (must deactivate) | ✅              | ✅               |
| Toggle Status | ✅            | ✅                   | ❌              | ❌               |

### Image Handling

-   **Storage Disk**: `public`
-   **Primary Image Path**: `storage/products/primary/`
-   **Gallery Path**: `storage/products/gallery/`
-   **Gallery Format**: JSON array of paths
-   **Deletion**: Old images deleted before new upload
-   **Validation**: Size limit from settings (default 2MB)
-   **Max Gallery**: Configurable via settings (default 5 images)

## Settings Integration

The controller integrates with the following settings:

| Setting Key                                      | Usage                          | Default |
| ------------------------------------------------ | ------------------------------ | ------- |
| `products.approval.require_approval_for_traders` | Require admin approval         | true    |
| `products.approval.allow_edit_pending`           | Allow editing pending products | true    |
| `products.pricing.min_price`                     | Minimum product price          | 1       |
| `products.display.per_page`                      | Products per page              | 15      |
| `products.media.max_gallery_images`              | Max gallery images             | 5       |
| `products.media.max_image_size`                  | Max image size (KB)            | 2048    |

## Error Handling

### Authorization Errors

-   **403 Forbidden**: Attempting to access another trader's product
-   **403 Forbidden**: Attempting unauthorized action

### Validation Errors

-   Returns back with input and error messages
-   Preserves form data for user correction

### Database Errors

-   Wrapped in try-catch blocks
-   Transaction rollback on failure
-   User-friendly error messages

### File Upload Errors

-   Validation catches invalid files
-   Size limit enforced
-   Type validation (images only)

## Future Enhancements (TODO)

1. **Notifications**:

    ```php
    // Uncommented in store() method
    Notification::send($admins, new ProductSubmittedForApproval($product));
    ```

2. **Bulk Operations**:

    - Bulk status toggle
    - Bulk delete
    - Bulk export

3. **Advanced Filters**:

    - Date range filters
    - Price range filters
    - Category filters
    - Expiry status filters

4. **Product Duplication**:

    - Clone existing product
    - Quick copy with modifications

5. **Draft System**:

    - Save products as drafts
    - Continue editing later
    - Auto-save functionality

6. **Version History**:

    - Track product changes
    - Rollback to previous versions
    - Audit trail

7. **Inventory Management**:
    - Link to ProductInventoryController
    - Stock level adjustments
    - Movement tracking

## Testing

### Manual Testing Steps

1. **Create Product**:

    ```bash
    # Login as trader
    # Navigate to /trader/products/create
    # Fill form and submit
    # Verify approval_status based on settings
    ```

2. **List Products**:

    ```bash
    # Navigate to /trader/products
    # Test filters (status, search)
    # Verify pagination
    # Check statistics
    ```

3. **Edit Product**:

    ```bash
    # Click edit on pending product
    # Modify fields
    # Submit
    # Verify re-approval logic for approved products
    ```

4. **Delete Product**:

    ```bash
    # Try deleting active approved product → should fail
    # Deactivate first
    # Then delete → should succeed
    ```

5. **Toggle Status**:
    ```bash
    # Toggle approved product → should work
    # Try toggle pending product → should fail
    ```

### Route Testing

```bash
# Verify all routes registered
php artisan route:list --name=trader.products

# Expected: 8 routes
```

## Database Impact

### Tables Modified

-   `products`: All CRUD operations
-   `categories`: Read for dropdown
-   `sub_categories`: Read for dropdown
-   `countries`, `states`, `cities`: Read for location dropdowns
-   `uoms`: Read for stock unit dropdown

### No Schema Changes

This task only implements controller logic. Database schema was set up in Tasks 2-5.

## Dependencies

### Models Required

-   Product (primary)
-   Category, SubCategory
-   Country, State, City
-   Uom (Unit of Measure)
-   Trader (authentication)

### Services Required

-   Storage facade (image upload)
-   Auth facade (trader authentication)
-   DB facade (transactions)
-   Settings helper (configuration)

### Middleware Required

-   `auth:trader`: Ensures only authenticated traders can access

## Summary

✅ **Task 7 Complete!**

**Created:**

-   TraderProductController with 8 methods + 1 helper
-   8 routes for full CRUD + toggle status
-   Integration with settings system
-   Comprehensive validation (50+ fields)
-   Authorization checks
-   Image upload handling
-   Approval workflow logic
-   Transaction safety

**Key Features:**

-   Traders can create/edit/delete their own products
-   Auto-approval or manual approval based on settings
-   Re-approval required when editing approved products
-   Image upload with gallery support
-   Extensive validation
-   Filter, search, pagination on product list
-   Statistics dashboard
-   Soft deletes
-   Status toggle for approved products

**Next Steps:**

-   Task 8: Admin Product Approval Workflow
-   Task 10: Trader Product Creation Views
-   Task 15: Notification System

The controller is production-ready and follows Laravel best practices with proper authorization, validation, error handling, and database transaction management.
