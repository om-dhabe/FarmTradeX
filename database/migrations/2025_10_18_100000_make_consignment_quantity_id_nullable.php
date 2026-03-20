<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * Make consignment_quantity_id nullable to allow custom quantity input
     * when no predefined quantities exist for a consignment type.
     */
    public function up(): void
    {
        Schema::table('product_inventory', function (Blueprint $table) {
            // Make consignment_quantity_id nullable
            $table->unsignedBigInteger('consignment_quantity_id')->nullable()->change();

            // Add custom quantity fields for when no predefined quantity exists
            $table->decimal('custom_quantity', 10, 2)->nullable()->after('consignment_quantity_id');
            $table->string('custom_quantity_label', 100)->nullable()->after('custom_quantity');

            // Add index on custom quantity
            $table->index('custom_quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_inventory', function (Blueprint $table) {
            $table->dropIndex(['custom_quantity']);
            $table->dropColumn(['custom_quantity', 'custom_quantity_label']);
            $table->unsignedBigInteger('consignment_quantity_id')->nullable(false)->change();
        });
    }
};
