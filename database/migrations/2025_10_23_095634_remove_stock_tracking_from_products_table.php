<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * Remove stock tracking fields from products table.
     * Stock quantities and units belong at inventory/consignment level, not product level.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex('idx_stock_unit');
            $table->dropIndex('idx_inventory_stock');

            // Drop stock tracking columns
            $table->dropColumn([
                'track_inventory',          // Tracking should be per inventory item
                'total_stock_quantity',     // Quantity is per consignment/inventory
                'sold_quantity',            // Tracked at inventory level
                'reserved_quantity',        // Tracked at inventory level
                'stock_unit_id',           // Unit is per inventory item
                'low_stock_threshold',     // Alert threshold is per inventory
                'auto_disable_on_zero',    // Behavior is per inventory
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Restore stock tracking columns
            $table->boolean('track_inventory')->default(false)->after('video_url');
            $table->decimal('total_stock_quantity', 12, 2)->default(0)->after('track_inventory');
            $table->decimal('sold_quantity', 12, 2)->default(0)->after('total_stock_quantity');
            $table->decimal('reserved_quantity', 12, 2)->default(0)->after('sold_quantity');
            $table->unsignedBigInteger('stock_unit_id')->nullable()->after('reserved_quantity');
            $table->decimal('low_stock_threshold', 12, 2)->nullable()->after('stock_unit_id');
            $table->boolean('auto_disable_on_zero')->default(false)->after('low_stock_threshold');

            // Restore indexes
            $table->index('stock_unit_id', 'idx_stock_unit');
            $table->index(['track_inventory', 'total_stock_quantity'], 'idx_inventory_stock');
        });
    }
};
