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
        Schema::create('trader_orders', function (Blueprint $table) {
            $table->id();
            $table->string('trader_order_number', 50)->unique()->comment('Format: TO-ORD-00001-01');
            $table->unsignedBigInteger('parent_order_id')->comment('Link to orders.id');
            $table->unsignedBigInteger('trader_id')->comment('Trader/seller ID');

            // Copied from parent order for fulfillment
            $table->json('buyer_details')->nullable()->comment('For shipping purpose');
            $table->json('shipping_address')->nullable();

            // Trader-specific financials (sum of this trader's items)
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);

            // Fulfillment status
            $table->enum('fulfillment_status', [
                'pending',
                'confirmed',
                'processing',
                'shipped',
                'delivered',
                'cancelled',
                'returned'
            ])->default('confirmed');

            // Tracking information
            $table->string('tracking_number', 100)->nullable();
            $table->string('courier_name', 100)->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            // Notes
            $table->text('fulfillment_notes')->nullable();
            $table->text('admin_notes')->nullable()->comment('Internal admin notes');

            $table->timestamps();
            $table->softDeletes();


// Foreign keys - Commented out to avoid constraint errors
// $table->foreign('parent_order_id')->references('id')->on('orders')->onDelete('cascade');
// $table->foreign('trader_id')->references('id')->on('traders')->onDelete('cascade');


            // Indexes
            $table->index(['trader_id', 'fulfillment_status']);
            $table->index('parent_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trader_orders');
    }
};
