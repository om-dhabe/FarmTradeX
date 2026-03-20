<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * Remove pricing and order quantity fields from products table.
     * For wholesale business, pricing is at consignment/inventory level, not product level.
     * Order quantities are also determined per consignment, not per product.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'base_price',           // Pricing should be at consignment/inventory level
                'tax_rate',             // Tax can vary per transaction
                'applicable_tax',       // Calculated per order, not product
                'min_order_quantity',   // Should be per consignment
                'max_order_quantity',   // Should be per consignment
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Restore columns for rollback
            $table->decimal('base_price', 12, 2)->default(0)->after('format_type');
            $table->decimal('tax_rate', 5, 2)->default(0)->after('base_price');
            $table->decimal('applicable_tax', 12, 2)->default(0)->after('tax_rate');
            $table->decimal('min_order_quantity', 10, 2)->default(1)->after('approval_remarks');
            $table->decimal('max_order_quantity', 10, 2)->nullable()->after('min_order_quantity');
        });
    }
};
