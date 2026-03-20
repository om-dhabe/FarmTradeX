<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Stock Tracking Enable Flag
            $table->boolean('track_inventory')
                ->default(false)
                ->after('video_url')
                ->comment('Enable inventory tracking for this product');

            // Stock Quantities
            $table->decimal('total_stock_quantity', 12, 2)
                ->default(0)
                ->after('track_inventory')
                ->comment('Total available stock quantity');

            $table->decimal('sold_quantity', 12, 2)
                ->default(0)
                ->after('total_stock_quantity')
                ->comment('Total quantity sold');

            $table->decimal('reserved_quantity', 12, 2)
                ->default(0)
                ->after('sold_quantity')
                ->comment('Quantity reserved in pending orders/carts');

            // Stock Unit (Foreign Key to parameters table)
            $table->unsignedBigInteger('stock_unit_id')
                ->nullable()
                ->after('reserved_quantity')
                ->comment('Unit of measurement parameter ID (kg, tons, pieces, etc.)');

            // Stock Thresholds
            $table->decimal('low_stock_threshold', 12, 2)
                ->nullable()
                ->after('stock_unit_id')
                ->comment('Alert when stock falls below this quantity');

            // Auto-disable Product on Zero Stock
            $table->boolean('auto_disable_on_zero')
                ->default(false)
                ->after('low_stock_threshold')
                ->comment('Automatically disable product when stock reaches zero');

            // Available Stock (Virtual/Computed)
            // available_quantity = total_stock_quantity - sold_quantity - reserved_quantity
            // This will be computed in the model, not stored in DB

            // Indexes
            $table->index('track_inventory', 'idx_track_inventory');
            $table->index(['track_inventory', 'total_stock_quantity'], 'idx_inventory_stock');
            $table->index('stock_unit_id', 'idx_stock_unit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex('idx_track_inventory');
            $table->dropIndex('idx_inventory_stock');
            $table->dropIndex('idx_stock_unit');

            // Drop columns
            $table->dropColumn([
                'track_inventory',
                'total_stock_quantity',
                'sold_quantity',
                'reserved_quantity',
                'stock_unit_id',
                'low_stock_threshold',
                'auto_disable_on_zero',
            ]);
        });
    }
};
