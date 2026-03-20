<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_inventory', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('consignment_id'); // Package type (Box, Bag, Crate)
            $table->unsignedBigInteger('consignment_quantity_id'); // Specific quantity (5kg, 10kg, etc.)

            // Inventory Tracking
            $table->integer('available_quantity')->default(1); // Default inventory = 1
            $table->integer('reserved_quantity')->default(0); // Items in carts/pending orders
            $table->integer('sold_quantity')->default(0); // Completed sales
            $table->integer('min_stock_alert')->default(5); // Alert threshold

            // Weight & Unit
            $table->decimal('net_weight', 10, 2); // From consignment_quantity
            $table->string('uom', 20); // Unit of measure (kg, g, piece)

            // Regular Format Fields (when product.format_type = 'regular')
            $table->decimal('sub_total', 12, 2)->nullable(); // Base amount before all charges
            $table->decimal('gross_value', 12, 2)->nullable(); // sub_total + applicable charges before tax
            $table->decimal('gst_amount', 12, 2)->nullable(); // Calculated GST
            $table->decimal('freight', 12, 2)->nullable(); // Shipping/transport charges
            $table->decimal('insurance', 12, 2)->nullable(); // Insurance charges
            $table->decimal('misc_charges', 12, 2)->nullable(); // Other charges
            $table->decimal('total', 12, 2)->nullable(); // Sum before discount
            $table->decimal('discount', 12, 2)->nullable(); // Discount amount
            $table->decimal('net_amount', 12, 2)->nullable(); // Final price

            // Mandi Format Fields (when product.format_type = 'mandi')
            $table->decimal('sorting_charges', 10, 2)->nullable(); // Sorting fees
            $table->decimal('packing_charges', 10, 2)->nullable(); // Packing fees
            $table->decimal('handling_charges', 10, 2)->nullable(); // Handling fees
            $table->decimal('loading_charges', 10, 2)->nullable(); // Loading fees
            $table->decimal('mandi_tax', 10, 2)->nullable(); // Market tax
            $table->decimal('primary_commission', 10, 2)->nullable(); // Primary agent commission
            $table->decimal('secondary_commission', 10, 2)->nullable(); // Secondary agent commission

            // Cost Tracking
            $table->decimal('cost_per_uom', 12, 2); // Cost per unit (e.g., per kg)
            $table->decimal('final_price', 12, 2); // Calculated final selling price

            // Stock Management
            $table->boolean('is_in_stock')->default(true);
            $table->date('restocked_at')->nullable();
            $table->text('stock_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Foreign Keys - Commented out to avoid constraint errors
            // $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            // $table->foreign('consignment_id')->references('id')->on('consignments')->onDelete('restrict');
            // $table->foreign('consignment_quantity_id')->references('id')->on('consignment_quantities')->onDelete('restrict');

            // Unique constraint: Each product can have only one inventory entry per consignment+quantity combo
            $table->unique(['product_id', 'consignment_id', 'consignment_quantity_id'], 'product_consignment_unique');

            // Indexes
            $table->index(['product_id', 'is_in_stock', 'deleted_at']);
            $table->index(['available_quantity', 'min_stock_alert']);
            $table->index('consignment_id');
            $table->index('consignment_quantity_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_inventory');
    }
};
