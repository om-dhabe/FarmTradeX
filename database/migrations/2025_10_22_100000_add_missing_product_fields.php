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
            // Supply States - JSON array of state IDs where product can be supplied
            $table->json('supply_states')->nullable()->after('dispatch_pincode')
                ->comment('Array of state IDs where product can be supplied');

            // Delivery Information
            $table->string('delivery_time', 100)->nullable()->after('supply_area')
                ->comment('Expected delivery time (e.g., "3-5 business days")');

            $table->string('minimum_order', 100)->nullable()->after('delivery_time')
                ->comment('Minimum order requirement (e.g., "100 kg")');

            // Origin & Certification
            $table->string('country_of_origin', 100)->nullable()->after('local_name')
                ->comment('Country where the product is sourced from');

            $table->json('certifications')->nullable()->after('quality_standards')
                ->comment('Product certifications (FSSAI, APEDA, etc.)');

            // Packaging Information
            $table->string('packaging_type', 200)->nullable()->after('commodity_specification')
                ->comment('Type of packaging (PP Bags, Jute Bags, etc.)');

            // Payment & Business Terms
            $table->string('payment_terms', 200)->nullable()->after('shelf_life')
                ->comment('Payment terms and conditions');

            $table->boolean('sample_availability')->default(false)->after('payment_terms')
                ->comment('Whether product samples are available');

            $table->text('custom_notes')->nullable()->after('sample_availability')
                ->comment('Additional custom notes or special instructions');

            // Add indexes for commonly queried fields
            $table->index('sample_availability', 'idx_sample_availability');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop index
            $table->dropIndex('idx_sample_availability');

            // Drop columns
            $table->dropColumn([
                'supply_states',
                'delivery_time',
                'minimum_order',
                'country_of_origin',
                'certifications',
                'packaging_type',
                'payment_terms',
                'sample_availability',
                'custom_notes',
            ]);
        });
    }
};
