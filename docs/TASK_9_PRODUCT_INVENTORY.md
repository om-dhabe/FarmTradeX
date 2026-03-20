# Task 9: Product Inventory Management

## Goal

Implement product inventory management for traders so they can add, edit, and manage inventory items per product with format-specific pricing (Regular / Mandi) and stock control.

## Deliverables

-   `Trader\ProductInventoryController` (resource controller)
-   Nested trader routes under `/trader/products/{product}/inventory`
-   Views (index/create/edit/show) under `resources/views/trader/products/inventory/` (to be implemented)
-   Documentation and tests

## Controller: ProductInventoryController

**Location**: `app/Http/Controllers/Trader/ProductInventoryController.php`

### Methods

-   `index(Product $product, Request $request)`
    -   Lists inventory items for a product with filters (in_stock, search) and pagination.
-   `create(Product $product)`
    -   Shows form to add a new inventory record (consignment, quantity, pricing fields)
-   `store(Request $request, Product $product)`
    -   Validates and stores an inventory record. Sets `is_in_stock` based on available quantity. Calls `updateFinalPrice()` on the model.
-   `show(Product $product, ProductInventory $inventory)`
    -   Shows detailed inventory item information.
-   `edit(Product $product, ProductInventory $inventory)`
    -   Shows form to edit inventory item.
-   `update(Request $request, Product $product, ProductInventory $inventory)`
    -   Validates and updates inventory item, recalculates final price.
-   `destroy(Product $product, ProductInventory $inventory)`
    -   Soft-deletes the inventory item.

### Validation

-   Requires `consignment_id` and `consignment_quantity_id`
-   `available_quantity` integer >= 0
-   Pricing fields numeric >= 0

### Business Logic

-   Uses `ProductInventory::updateFinalPrice()` which chooses Regular or Mandi calculation depending on product format.
-   Respects `product->isRegularFormat()` / `product->isMandiFormat()` helper methods.
-   Protects actions to ensure the authenticated trader owns the product.

## Routes

Nested routes under `trader.` prefix, example names:

-   `trader.products.inventory.index` -> GET `/trader/products/{product}/inventory`
-   `trader.products.inventory.create` -> GET `/trader/products/{product}/inventory/create`
-   `trader.products.inventory.store` -> POST `/trader/products/{product}/inventory`
-   `trader.products.inventory.show` -> GET `/trader/products/{product}/inventory/{inventory}`
-   `trader.products.inventory.edit` -> GET `/trader/products/{product}/inventory/{inventory}/edit`
-   `trader.products.inventory.update` -> PUT `/trader/products/{product}/inventory/{inventory}`
-   `trader.products.inventory.destroy` -> DELETE `/trader/products/{product}/inventory/{inventory}`

## Views

Create the following Blade views (not implemented in this task):

-   `resources/views/trader/products/inventory/index.blade.php`
-   `resources/views/trader/products/inventory/create.blade.php`
-   `resources/views/trader/products/inventory/edit.blade.php`
-   `resources/views/trader/products/inventory/show.blade.php`

## Testing

1. Ensure authenticated trader can only manage inventory for their own products.
2. Add inventory item (Regular format) and verify `final_price` calculation.
3. Add inventory item (Mandi format) and verify `final_price` calculation.
4. Edit inventory item and verify price recalculation and stock flags.
5. Delete inventory item and ensure soft delete.
6. Validate input errors for required fields.

## Next Steps (UI & Notifications)

-   Implement blade views for inventory CRUD.
-   Add AJAX helpers to populate consignment quantities based on selection.
-   Notify trader when stock falls below `min_stock_alert` (Task 15/17).
-   Add audit log entries to `item_stock_movements` when stock changes.

---

Task 9 status: Controller and routes implemented; views and tests pending.
