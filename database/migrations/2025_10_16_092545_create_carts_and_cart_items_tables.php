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
        // Create carts table
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->comment('NULL for guest carts');
            $table->string('session_id', 255)->nullable()->comment('Session ID for guest carts');
            $table->timestamp('merged_at')->nullable()->comment('When guest cart was merged to user account');
            $table->timestamp('expires_at')->nullable()->comment('Cart expiry for cleanup (30 days)');
            $table->timestamps();

            // Indexes
            $table->index('user_id');
            $table->index('session_id');
            $table->index('expires_at');


// Foreign key - Commented out to avoid constraint errors
// $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

        });

        // Create cart_items table
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cart_id')->comment('FK to carts table');
            $table->unsignedBigInteger('product_id')->comment('FK to products table');
            $table->unsignedBigInteger('inventory_id')->comment('FK to product_inventory (specific consignment/packaging)');
            $table->unsignedInteger('quantity')->default(1)->comment('Quantity ordered');
            $table->decimal('price_at_addition', 12, 2)->comment('Price locked at time of adding to cart');
            $table->text('notes')->nullable()->comment('Special instructions from buyer');
            $table->timestamps();

            // Indexes
            $table->index('cart_id');
            $table->index('product_id');
            $table->index('inventory_id');


// Foreign keys - Commented out to avoid constraint errors
// $table->foreign('cart_id')->references('id')->on('carts')->onDelete('cascade');
// $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
// $table->foreign('inventory_id')->references('id')->on('product_inventory')->onDelete('cascade');


            // Unique constraint - one entry per inventory option in a cart
            $table->unique(['cart_id', 'inventory_id'], 'unique_cart_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
