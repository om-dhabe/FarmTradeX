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
        Schema::table('product_inventory', function (Blueprint $table) {
            // Add price_per_uom column after available_quantity
            $table->decimal('price_per_uom', 10, 2)->default(0)->after('available_quantity');

            // Add gst_percentage column after sub_total
            $table->decimal('gst_percentage', 5, 2)->default(0)->after('sub_total');

            // Change available_quantity to decimal to allow fractional quantities
            $table->decimal('available_quantity', 10, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_inventory', function (Blueprint $table) {
            $table->dropColumn(['price_per_uom', 'gst_percentage']);

            // Revert available_quantity back to integer
            $table->integer('available_quantity')->default(0)->change();
        });
    }
};
