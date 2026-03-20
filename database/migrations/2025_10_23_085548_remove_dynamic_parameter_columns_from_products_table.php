<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * Remove hardcoded parameter columns that should be dynamic via product_parameter_values table.
     * KEEP legacy fields: origin_of_commodity, local_name, brand_trademark, commodity_specification, packaging_type
     * REMOVE: grade/grade_id, variety/variety_id, color, count, shelf_life, sizes (should be parameters)
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex('idx_grade');
            $table->dropIndex('idx_variety');

            // Drop the columns that should be dynamic parameters
            $table->dropColumn([
                'grade_id',           // Should be dynamic parameter
                'grade',              // Should be dynamic parameter
                'variety_id',         // Should be dynamic parameter
                'variety',            // Should be dynamic parameter
                'color',              // Should be dynamic parameter
                'count',              // Should be dynamic parameter
                'shelf_life',         // Should be dynamic parameter
                'sizes',              // Should be dynamic parameter
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Restore columns in reverse order
            $table->unsignedBigInteger('grade_id')->nullable()->after('country_of_origin');
            $table->string('grade', 100)->nullable()->after('grade_id');
            $table->unsignedBigInteger('variety_id')->nullable()->after('grade');
            $table->string('variety', 100)->nullable()->after('variety_id');
            $table->string('count', 100)->nullable()->after('commodity_specification');
            $table->string('color', 100)->nullable()->after('count');
            $table->string('shelf_life', 100)->nullable()->after('color');
            $table->string('sizes', 200)->nullable()->after('shelf_life');

            // Restore indexes
            $table->index('grade_id', 'idx_grade');
            $table->index('variety_id', 'idx_variety');
        });
    }
};
