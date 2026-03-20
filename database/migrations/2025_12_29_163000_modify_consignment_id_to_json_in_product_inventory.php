<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Convert single consignment_id to JSON array consignment_ids for multiple selections
     */
    public function up(): void
    {
        Schema::table('product_inventory', function (Blueprint $table) {
            // Add new JSON column for multiple consignment IDs
            $table->json('consignment_ids')->nullable()->after('product_id');
        });

        // Migrate existing data: convert single consignment_id to array
        DB::statement("UPDATE product_inventory SET consignment_ids = CONCAT('[', consignment_id, ']') WHERE consignment_id IS NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_inventory', function (Blueprint $table) {
            $table->dropColumn('consignment_ids');
        });
    }
};
