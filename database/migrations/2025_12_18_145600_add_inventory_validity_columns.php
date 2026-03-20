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
        Schema::table('sub_categories', function (Blueprint $table) {
            $table->integer('inventory_validity_days')->default(7)->after('our_margin');
        });

        Schema::table('product_inventory', function (Blueprint $table) {
            $table->timestamp('valid_from')->nullable()->after('stock_notes');
            $table->timestamp('valid_until')->nullable()->after('valid_from');
            $table->string('status')->default('active')->after('valid_until'); // active, inactive, expired
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sub_categories', function (Blueprint $table) {
            $table->dropColumn('inventory_validity_days');
        });

        Schema::table('product_inventory', function (Blueprint $table) {
            $table->dropColumn(['valid_from', 'valid_until', 'status']);
        });
    }
};
