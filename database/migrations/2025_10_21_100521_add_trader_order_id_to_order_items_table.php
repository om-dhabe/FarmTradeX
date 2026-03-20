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
        Schema::table('order_items', function (Blueprint $table) {
            // Link to trader_orders after order is split
            $table->unsignedBigInteger('trader_order_id')->nullable()->after('order_id');


// Foreign key - Commented out to avoid constraint errors
// $table->foreign('trader_order_id')->references('id')->on('trader_orders')->onDelete('cascade');


            // Index for faster queries
            $table->index('trader_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {

// $table->dropForeign(['trader_order_id']); // FK removed - no need to drop

            $table->dropIndex(['trader_order_id']);
            $table->dropColumn('trader_order_id');
        });
    }
};
