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
        Schema::create('item_stock_movements', function (Blueprint $table) {
            $table->id();

            // Product Reference
            $table->unsignedBigInteger('product_id')
                ->comment('Product whose stock is being updated');

            // Movement Type
            $table->enum('movement_type', [
                'initial_stock',      // Initial stock entry
                'purchase',           // Stock added via purchase
                'sale',              // Stock reduced via sale
                'reserved',          // Stock reserved (cart/checkout)
                'unreserved',        // Stock unreserved (cart abandoned/order cancelled)
                'adjustment',        // Manual adjustment by admin
                'return',            // Stock added back via return/refund
                'damaged',           // Stock marked as damaged/lost
                'transfer',          // Stock transfer between warehouses
            ])->comment('Type of stock movement');

            // Quantity Change
            $table->decimal('quantity', 12, 2)
                ->comment('Quantity of stock movement (positive = added, negative = reduced)');

            // Stock Snapshots (before and after)
            $table->decimal('stock_before', 12, 2)
                ->comment('Total stock quantity before this movement');

            $table->decimal('stock_after', 12, 2)
                ->comment('Total stock quantity after this movement');

            // Reference Information
            $table->string('reference_type', 100)
                ->nullable()
                ->comment('Related entity type (Order, Cart, Purchase, etc.)');

            $table->unsignedBigInteger('reference_id')
                ->nullable()
                ->comment('Related entity ID');

            // User who performed the action
            $table->unsignedBigInteger('performed_by')
                ->nullable()
                ->comment('Admin/Trader who performed this action');

            $table->enum('performed_by_type', ['admin', 'trader', 'system'])
                ->default('system')
                ->comment('Type of user who performed the action');

            // Notes/Remarks
            $table->text('remarks')
                ->nullable()
                ->comment('Additional notes about this stock movement');

            $table->timestamps();

            // Foreign Keys - Commented out to avoid constraint errors
            // $table->foreign('product_id')
            //     ->references('id')
            //     ->on('products')
            //     ->onDelete('cascade');

            // Indexes
            $table->index(['product_id', 'created_at'], 'idx_product_movements');
            $table->index('movement_type', 'idx_movement_type');
            $table->index(['reference_type', 'reference_id'], 'idx_reference');
            $table->index('performed_by', 'idx_performed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_stock_movements');
    }
};
