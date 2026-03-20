<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * Add fields that were removed from products table as they belong at inventory level:
     * - Tax rate (from base_price removal)
     * - Order quantity constraints (min/max)
     * - Low stock threshold (from stock tracking removal)
     * - Stock tracking flag
     * - Auto-disable behavior
     */
    public function up(): void
    {
        Schema::table('product_inventory', function (Blueprint $table) {
            // Tax Management (moved from products.tax_rate, products.applicable_tax)
            $table->decimal('tax_rate', 5, 2)->default(0)->after('price_per_uom')
                ->comment('GST/Tax percentage applicable (e.g., 5.00, 12.00, 18.00)');
            $table->decimal('applicable_tax', 12, 2)->nullable()->after('tax_rate')
                ->comment('Calculated tax amount based on tax_rate');

            // Order Quantity Constraints (moved from products table)
            $table->decimal('min_order_quantity', 10, 2)->default(1)->after('net_weight')
                ->comment('Minimum quantity that can be ordered');
            $table->decimal('max_order_quantity', 10, 2)->nullable()->after('min_order_quantity')
                ->comment('Maximum quantity that can be ordered (null = unlimited)');

            // Stock Tracking Controls (moved from products table)
            $table->boolean('track_inventory')->default(true)->after('min_stock_alert')
                ->comment('Whether to track stock for this inventory item');
            $table->boolean('auto_disable_on_zero')->default(false)->after('track_inventory')
                ->comment('Automatically mark as out of stock when available_quantity reaches 0');

            // Note: low_stock_threshold already exists as min_stock_alert
            // Note: sold_quantity, reserved_quantity already exist in table
            // Note: stock_unit_id not needed - uom field already stores unit

            // Add index for commonly queried fields
            $table->index(['track_inventory', 'is_in_stock']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_inventory', function (Blueprint $table) {
            $table->dropIndex(['track_inventory', 'is_in_stock']);

            $table->dropColumn([
                'tax_rate',
                'applicable_tax',
                'min_order_quantity',
                'max_order_quantity',
                'track_inventory',
                'auto_disable_on_zero',
            ]);
        });
    }
};
