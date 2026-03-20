# Task 8: Admin Product Approval Workflow

## Overview

This task implements a comprehensive admin interface for managing all products (trader-submitted and admin-created) with approval/rejection workflow, bulk actions, and status management.

## Controller: AdminProductController

**Location**: `app/Http/Controllers/Admin/AdminProductController.php`

### Key Features

#### 1. **Product Listing & Management** (`index()`)

-   View all products with comprehensive filters
-   Search by product name, code, or HSN
-   Sort by any field
-   Pagination support
-   Statistics dashboard

**Filters Available**:

-   Approval Status (pending/approved/rejected)
-   Trader (dropdown)
-   Category (dropdown)
-   Format Type (regular/mandi)
-   Active Status (active/inactive)
-   Created By Type (admin/trader)

**Statistics Displayed**:

-   Total products
-   Pending approval
-   Approved products
-   Rejected products
-   Active products
-   Trader-created products
-   Admin-created products

#### 2. **Admin Product Creation** (`create()`, `store()`)

-   Admin can create products directly
-   **Auto-approved**: Admin products skip approval workflow
-   Auto-activated upon creation
-   Generates unique product code: `PROD-XXXXXXXX`
-   Supports image uploads (primary + gallery)
-   Transaction-wrapped for data safety

**Key Logic**:

```php
'created_by_type' => 'admin',
'approval_status' => 1,  // Auto-approved
'is_active' => true,      // Auto-activated
'approved_by' => $admin->id,
'approved_at' => now(),
```

#### 3. **Product Details** (`show()`)

-   View complete product information
-   Shows all relationships (trader, category, location, etc.)
-   Approval history
-   Images and specifications

#### 4. **Product Editing** (`edit()`, `update()`)

-   Edit any product (trader or admin created)
-   Admin edits don't require re-approval
-   Dynamic dropdowns for location data
-   Image replacement support

#### 5. **Product Deletion** (`destroy()`)

-   Soft delete only
-   Prevents deletion of active products
-   Must deactivate before deletion

#### 6. **Approval Queue** (`approvalQueue()`)

-   **Dedicated view for pending products**
-   Shows only trader-submitted products pending approval
-   Filters by trader and category
-   Sorted by submission date (oldest first)
-   Statistics: pending count, today's submissions

#### 7. **Approve Product** (`approve()`)

-   Approve single trader product
-   Optional approval remarks
-   Auto-activates approved products
-   Records admin who approved and timestamp
-   **TODO**: Send email notification to trader

**Validation**:

-   Only pending products can be approved
-   Returns error if already processed

**Response**:

```php
[
    'approval_status' => 1,
    'approved_by' => $admin->id,
    'approved_at' => now(),
    'approval_remarks' => 'Product approved by admin.',
    'is_active' => true,
]
```

#### 8. **Reject Product** (`reject()`)

-   Reject single trader product
-   **Required**: Rejection remarks (mandatory feedback)
-   Deactivates rejected products
-   Records admin and timestamp
-   **TODO**: Send email notification with rejection reason

**Validation**:

-   Only pending products can be rejected
-   Remarks are required (max 500 chars)

#### 9. **Bulk Approve** (`bulkApprove()`)

-   Approve multiple products at once
-   Optional bulk approval remarks
-   Auto-activates all approved products
-   Returns count of successfully approved products
-   **TODO**: Send email notifications to all affected traders

**Request Payload**:

```php
[
    'product_ids' => [1, 2, 3, 4],
    'approval_remarks' => 'Bulk approved - all requirements met'
]
```

#### 10. **Bulk Reject** (`bulkReject()`)

-   Reject multiple products at once
-   **Required**: Rejection remarks for all
-   Deactivates all rejected products
-   Returns count of successfully rejected products
-   **TODO**: Send email notifications to all affected traders

#### 11. **Toggle Status** (`toggleStatus()`)

-   Activate/deactivate approved products
-   Only works on approved products
-   Quick enable/disable without full edit

**Validation**:

-   Product must be approved (status = 1)
-   Returns error if pending or rejected

#### 12. **Product Code Generator** (`generateProductCode()`)

-   Generates unique product codes
-   Format: `PROD-XXXXXXXX` (8 random uppercase chars)
-   Checks uniqueness before returning

## Routes

All routes prefixed with `/admin/products` and named `admin.products.*`

| Method | URI                                       | Name           | Action                         |
| ------ | ----------------------------------------- | -------------- | ------------------------------ |
| GET    | `/admin/products`                         | index          | List all products with filters |
| GET    | `/admin/products/create`                  | create         | Show product creation form     |
| POST   | `/admin/products`                         | store          | Store new admin product        |
| GET    | `/admin/products/{product}`               | show           | View product details           |
| GET    | `/admin/products/{product}/edit`          | edit           | Edit product form              |
| PUT    | `/admin/products/{product}`               | update         | Update product                 |
| DELETE | `/admin/products/{product}`               | delete         | Delete product (soft)          |
| GET    | `/admin/products/approval/queue`          | approval.queue | View pending products          |
| POST   | `/admin/products/{product}/approve`       | approve        | Approve single product         |
| POST   | `/admin/products/{product}/reject`        | reject         | Reject single product          |
| POST   | `/admin/products/bulk-approve`            | bulk-approve   | Approve multiple products      |
| POST   | `/admin/products/bulk-reject`             | bulk-reject    | Reject multiple products       |
| POST   | `/admin/products/{product}/toggle-status` | toggle-status  | Activate/deactivate product    |

**Total Routes**: 13

## Business Logic

### Approval Workflow

#### For Trader-Created Products:

1. **Submission**: Trader creates product → `approval_status = 0` (pending)
2. **Review**: Admin reviews in approval queue
3. **Decision**:
    - **Approve**: `approval_status = 1`, `is_active = true`, trader notified
    - **Reject**: `approval_status = 2`, `is_active = false`, trader notified with reason
4. **Post-Approval**: Trader can edit → resets to pending → re-approval required

#### For Admin-Created Products:

1. **Creation**: Admin creates product → `approval_status = 1` (auto-approved)
2. **Activation**: `is_active = true` immediately
3. **No Approval**: Skips entire approval workflow
4. **Direct Edit**: Admin can edit anytime without re-approval

### Status Matrix

| Approval Status | Value | Is Active  | Visible to Buyers | Can Edit (Trader)      | Can Edit (Admin) |
| --------------- | ----- | ---------- | ----------------- | ---------------------- | ---------------- |
| Pending         | 0     | false      | No                | Yes                    | Yes              |
| Approved        | 1     | true/false | Only if active    | No (resets to pending) | Yes              |
| Rejected        | 2     | false      | No                | Yes                    | Yes              |

### Validation Rules

#### Product Creation/Update:

```php
'category_id' => 'required|exists:categories,id',
'sub_category_id' => 'nullable|exists:sub_categories,id',
'product_name' => 'required|string|max:255',
'hsn_code' => 'nullable|string|max:50',
'description' => 'nullable|string',
'format_type' => 'required|in:regular,mandi',
'base_price' => 'required|numeric|min:{setting}',
'image_primary' => 'nullable|image|max:{setting KB}',
'images_gallery.*' => 'nullable|image|max:{setting KB}',
```

#### Approval Actions:

```php
// Approve
'approval_remarks' => 'nullable|string|max:500',

// Reject
'approval_remarks' => 'required|string|max:500',  // Required!

// Bulk Actions
'product_ids' => 'required|array',
'product_ids.*' => 'exists:products,id',
'approval_remarks' => 'required_if:action,reject|string|max:500',
```

## Database Changes

No schema changes required. Uses existing `products` table fields:

-   `approval_status` (0=pending, 1=approved, 2=rejected)
-   `created_by_type` (admin/trader)
-   `approved_by` (admin_users.id)
-   `approved_at` (timestamp)
-   `approval_remarks` (text)
-   `is_active` (boolean)

## Settings Integration

Reads from settings system:

-   `products.display.per_page` (default: 20)
-   `products.pricing.min_price` (default: 0)
-   `products.media.max_image_size` (default: 5120 KB)
-   `products.media.max_gallery_images` (default: 5)

## Email Notifications (TODO)

### Pending Implementation:

1. **Product Approved**

    - To: Trader email
    - Subject: "Your Product Has Been Approved"
    - Content: Product details, approval remarks, link to view

2. **Product Rejected**

    - To: Trader email
    - Subject: "Product Submission Rejected"
    - Content: Product name, rejection reason, suggestions, edit link

3. **Bulk Actions**
    - Send individual emails to each affected trader
    - Include product-specific details in each email

## Authorization

### Middleware Required:

-   `admin.auth` - Ensures user is authenticated admin
-   Optional: `admin.auth:products` - Permission-based access control

### Access Control:

-   All methods require admin authentication
-   Approval queue typically restricted to approvers
-   Bulk actions may require supervisor role

## Error Handling

### Common Errors:

1. **Unauthorized Access**: 403 if not admin
2. **Product Not Found**: 404 if invalid product ID
3. **Invalid Status Transition**: Error if trying to approve/reject non-pending product
4. **Active Product Deletion**: Error with message to deactivate first
5. **Image Upload Failures**: Rollback transaction, show error

### Transaction Safety:

All create/update/delete operations wrapped in `DB::transaction()` with rollback on exception.

## Testing Checklist

### Manual Testing:

-   [ ] Admin can view all products with filters
-   [ ] Admin can create product (auto-approved)
-   [ ] Admin can edit any product without re-approval
-   [ ] Admin can view approval queue (only pending trader products)
-   [ ] Admin can approve single product
-   [ ] Admin can reject single product with remarks
-   [ ] Admin can bulk approve products
-   [ ] Admin can bulk reject products (remarks required)
-   [ ] Admin can toggle product status (approved only)
-   [ ] Admin cannot delete active products
-   [ ] Search and filters work correctly
-   [ ] Pagination works
-   [ ] Statistics display correctly
-   [ ] Product code generation is unique

### Edge Cases:

-   [ ] Approving already approved product shows error
-   [ ] Rejecting without remarks shows validation error
-   [ ] Deleting active product shows error
-   [ ] Toggling status on pending/rejected shows error
-   [ ] Bulk actions with empty array show validation error
-   [ ] Image upload size validation works
-   [ ] Transaction rollback on failure

## Integration with Trader Flow

### Trader Submission → Admin Approval:

1. Trader creates product via `TraderProductController@store`
2. Product appears in admin approval queue
3. Admin reviews and approves/rejects
4. Trader receives notification (email)
5. If approved: Product visible to buyers
6. If rejected: Trader can edit and resubmit

### Admin Direct Creation:

1. Admin creates via `AdminProductController@store`
2. Bypasses approval queue entirely
3. Immediately visible to buyers
4. No notification needed

## Future Enhancements

1. **Email Notifications**: Implement queued notification system
2. **Activity Log**: Track all approval actions with admin details
3. **Approval Comments**: Allow admins to discuss products before decision
4. **Auto-Approval Rules**: Configure rules for automatic approval
5. **Rejection Templates**: Pre-defined rejection reasons
6. **Product Versioning**: Track product changes over time
7. **Approval Workflow**: Multi-level approval (reviewer → approver)
8. **Approval Analytics**: Track approval rates, time-to-approval metrics
9. **Batch Import**: Admin bulk import products from CSV/Excel
10. **Product Cloning**: Duplicate existing products

## Performance Considerations

### Optimizations:

-   Eager load relationships in index (`with(['trader', 'category'])`)
-   Paginate results (configurable per_page)
-   Index on `approval_status` column for fast filtering
-   Cache statistics for dashboard widgets

### Potential Bottlenecks:

-   Bulk approve/reject with large arrays
-   Image processing on upload
-   Email sending in bulk actions

### Recommendations:

-   Queue email notifications for bulk actions
-   Process large bulk operations in background jobs
-   Implement image optimization/resizing
-   Add Redis caching for frequently accessed data

## Documentation References

-   **Trader Product Controller**: `docs/TASK_7_TRADER_PRODUCT_CONTROLLER.md`
-   **Product Model**: `app/Models/Product.php`
-   **Settings System**: `docs/TASK_6.5_SETTINGS_SYSTEM.md`
-   **Bug Fixes**: `docs/FIXES.md`
