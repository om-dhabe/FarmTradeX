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
        Schema::table('products', function (Blueprint $table) {
            // Dispatch Location Fields
            $table->string('dispatch_country', 100)->nullable()->after('spot_price_subject_to_market');
            $table->unsignedBigInteger('dispatch_state_id')->nullable()->after('dispatch_country');
            $table->unsignedBigInteger('dispatch_city_id')->nullable()->after('dispatch_state_id');
            $table->string('dispatch_port', 100)->nullable()->after('dispatch_city_id');
            $table->string('dispatch_pincode', 10)->nullable()->after('dispatch_port');

            // Supply Area
            $table->text('supply_area')->nullable()->after('dispatch_pincode')
                ->comment('Areas where product can be supplied (state/city/region)');

            // Commodity Details
            $table->string('origin_of_commodity', 200)->nullable()->after('supply_area')
                ->comment('Origin/source of the commodity');
            $table->string('local_name', 200)->nullable()->after('origin_of_commodity')
                ->comment('Local/regional name of product');

            // Specifications - Store as foreign key references to parameters table
            $table->unsignedBigInteger('grade_id')->nullable()->after('local_name')
                ->comment('Grade parameter ID from parameters table');
            $table->unsignedBigInteger('variety_id')->nullable()->after('grade_id')
                ->comment('Variety parameter ID from parameters table');
            $table->string('brand_trademark', 200)->nullable()->after('variety_id');

            // Commodity Specification - Text field for additional details
            $table->text('commodity_specification')->nullable()->after('brand_trademark')
                ->comment('Detailed specifications of the commodity');

            // Physical Attributes
            $table->string('count', 100)->nullable()->after('commodity_specification')
                ->comment('Count/pieces per unit');
            $table->string('color', 100)->nullable()->after('count');
            $table->string('shelf_life', 100)->nullable()->after('color')
                ->comment('Shelf life/expiry duration');
            $table->string('sizes', 200)->nullable()->after('shelf_life')
                ->comment('Available sizes (e.g., S, M, L, XL or dimensions)');

            // Quality Standards - JSON array of parameter IDs
            $table->json('quality_standards')->nullable()->after('sizes')
                ->comment('Array of quality standard parameter IDs (FSSAI, BIS, Agmark, etc.)');

            // Vehicle/Consignment Load Type - Foreign key to parameters
            $table->unsignedBigInteger('vehicle_load_type_id')->nullable()->after('quality_standards')
                ->comment('Vehicle/consignment load type parameter ID');

            // Return Policy
            $table->text('return_goods_policy')->nullable()->after('vehicle_load_type_id')
                ->comment('Return/exchange policy for the product');

            // Video URL
            $table->string('video_url')->nullable()->after('return_goods_policy')
                ->comment('Product video URL (YouTube, Vimeo, etc.)');

            // Indexes for frequently queried fields
            $table->index('dispatch_state_id', 'idx_dispatch_state');
            $table->index('dispatch_city_id', 'idx_dispatch_city');
            $table->index('grade_id', 'idx_grade');
            $table->index('variety_id', 'idx_variety');
            $table->index('vehicle_load_type_id', 'idx_vehicle_load_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex('idx_dispatch_state');
            $table->dropIndex('idx_dispatch_city');
            $table->dropIndex('idx_grade');
            $table->dropIndex('idx_variety');
            $table->dropIndex('idx_vehicle_load_type');

            // Drop columns
            $table->dropColumn([
                'dispatch_country',
                'dispatch_state_id',
                'dispatch_city_id',
                'dispatch_port',
                'dispatch_pincode',
                'supply_area',
                'origin_of_commodity',
                'local_name',
                'grade_id',
                'variety_id',
                'brand_trademark',
                'commodity_specification',
                'count',
                'color',
                'shelf_life',
                'sizes',
                'quality_standards',
                'vehicle_load_type_id',
                'return_goods_policy',
                'video_url',
            ]);
        });
    }
};
