<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add uoms JSON column for multiple UOM selections
     */
    public function up(): void
    {
        Schema::table('product_inventory', function (Blueprint $table) {
            // Add new JSON column for multiple UOM selections
            $table->json('uoms')->nullable()->after('uom');
        });

        // Migrate existing data: convert single uom to array
        DB::statement("UPDATE product_inventory SET uoms = CONCAT('[\"', uom, '\"]') WHERE uom IS NOT NULL AND uom != ''");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_inventory', function (Blueprint $table) {
            $table->dropColumn('uoms');
        });
    }
};
