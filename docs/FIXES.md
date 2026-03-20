# Bug Fixes

## Fixed Column Name Issues in TraderProductController (15 Oct 2025)

### Problem

`SQLSTATE[42S22]: Column not found: 1054 Unknown column 'name' in 'order clause'`

### Root Cause

The controller was using generic `'name'` column for ordering queries, but the actual models use specific column names:

-   **Category**: `category_name` (not `name`)
-   **Country**: `country_name` (not `name`)
-   **UnitOfMeasure**: `unit_name` (not `name`)
-   **SubCategory**: `sub_category_name` (not `name`)

### Files Changed

#### 1. `/app/Http/Controllers/Trader/TraderProductController.php`

-   Changed `use App\Models\Uom` to `use App\Models\UnitOfMeasure`
-   Updated `create()` method:
    -   `Category::active()->orderBy('name')` → `orderBy('category_name')`
    -   `Country::active()->orderBy('name')` → `orderBy('country_name')`
    -   `Uom::active()->orderBy('name')` → `UnitOfMeasure::active()->orderBy('unit_name')`
-   Updated `edit()` method with same column name corrections

#### 2. `/resources/views/trader/products/index.blade.php`

-   Changed `$product->category->name` → `$product->category->category_name`
-   Changed `$product->subCategory->name` → `$product->subCategory->sub_category_name`

### Column Reference Table

| Model         | Correct Column Name |
| ------------- | ------------------- |
| Category      | `category_name`     |
| SubCategory   | `sub_category_name` |
| Country       | `country_name`      |
| State         | `state_name`        |
| City          | `city_name`         |
| UnitOfMeasure | `unit_name`         |

### Testing

After fix, the trader products index page should load without SQL errors:

```bash
php artisan route:list --name=trader.products
```

Navigate to `/trader/products` to verify the page renders correctly.

### Prevention

-   Always check model migration files for actual column names
-   Use model `$fillable` array as reference for column names
-   Consider adding accessor methods (e.g., `getNameAttribute()`) to models for consistency
