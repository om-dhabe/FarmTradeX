<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Task 28: Add third-party delivery fields
     * Task 30: Add additional charge fields for complete order calculations
     */
    public function up(): void
    {
        // Add fields to provisional_pos table
        Schema::table('provisional_pos', function (Blueprint $table) {
            // Task 28: Third-Party Delivery Management
            $table->text('third_party_delivery')->nullable()->after('shipping_address')
                ->comment('JSON: third-party delivery contact, address, evidence');

            // Task 30: Additional Charges - Regular & Mandi Format
            $table->decimal('freight_charges', 10, 2)->default(0)->after('tax_amount');
            $table->decimal('insurance_charges', 10, 2)->default(0)->after('freight_charges');
            $table->decimal('miscellaneous_charges', 10, 2)->default(0)->after('insurance_charges');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('miscellaneous_charges');

            // Mandi Format Additional Charges
            $table->decimal('mandi_tax', 10, 2)->default(0)->after('discount_amount');
            $table->decimal('sorting_charges', 10, 2)->default(0)->after('mandi_tax');
            $table->decimal('packing_charges', 10, 2)->default(0)->after('sorting_charges');
            $table->decimal('handling_charges', 10, 2)->default(0)->after('packing_charges');
            $table->decimal('loading_charges', 10, 2)->default(0)->after('handling_charges');
            $table->decimal('commission_l1', 10, 2)->default(0)->after('loading_charges');
            $table->decimal('commission_l2', 10, 2)->default(0)->after('commission_l1');

            // Pricing format identifier
            $table->enum('pricing_format', ['regular', 'mandi'])->default('regular')->after('commission_l2')
                ->comment('regular or mandi pricing format');
        });

        // Add fields to orders table
        Schema::table('orders', function (Blueprint $table) {
            // Task 28: Third-Party Delivery Management
            $table->text('third_party_delivery')->nullable()->after('shipping_address')
                ->comment('JSON: third-party delivery contact, address, evidence');

            // Task 30: Additional Charges - Regular & Mandi Format
            $table->decimal('freight_charges', 10, 2)->default(0)->after('shipping_charges');
            $table->decimal('insurance_charges', 10, 2)->default(0)->after('freight_charges');
            $table->decimal('miscellaneous_charges', 10, 2)->default(0)->after('insurance_charges');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('miscellaneous_charges');

            // Mandi Format Additional Charges
            $table->decimal('mandi_tax', 10, 2)->default(0)->after('discount_amount');
            $table->decimal('sorting_charges', 10, 2)->default(0)->after('mandi_tax');
            $table->decimal('packing_charges', 10, 2)->default(0)->after('sorting_charges');
            $table->decimal('handling_charges', 10, 2)->default(0)->after('packing_charges');
            $table->decimal('loading_charges', 10, 2)->default(0)->after('handling_charges');
            $table->decimal('commission_l1', 10, 2)->default(0)->after('loading_charges');
            $table->decimal('commission_l2', 10, 2)->default(0)->after('commission_l1');

            // Pricing format identifier
            $table->enum('pricing_format', ['regular', 'mandi'])->default('regular')->after('commission_l2')
                ->comment('regular or mandi pricing format');
        });

        // Add fields to trader_orders table
        Schema::table('trader_orders', function (Blueprint $table) {
            // Task 28: Third-Party Delivery Management (copy from parent order)
            $table->text('third_party_delivery')->nullable()->after('shipping_address')
                ->comment('JSON: third-party delivery contact, address, evidence');

            // Task 30: Charges allocated to this trader order
            $table->decimal('freight_charges', 10, 2)->default(0)->after('tax_amount');
            $table->decimal('insurance_charges', 10, 2)->default(0)->after('freight_charges');
            $table->decimal('miscellaneous_charges', 10, 2)->default(0)->after('insurance_charges');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('miscellaneous_charges');

            // Mandi Format charges
            $table->decimal('mandi_tax', 10, 2)->default(0)->after('discount_amount');
            $table->decimal('sorting_charges', 10, 2)->default(0)->after('mandi_tax');
            $table->decimal('packing_charges', 10, 2)->default(0)->after('sorting_charges');
            $table->decimal('handling_charges', 10, 2)->default(0)->after('packing_charges');
            $table->decimal('loading_charges', 10, 2)->default(0)->after('handling_charges');
            $table->decimal('commission_l1', 10, 2)->default(0)->after('loading_charges');
            $table->decimal('commission_l2', 10, 2)->default(0)->after('commission_l1');

            $table->enum('pricing_format', ['regular', 'mandi'])->default('regular')->after('commission_l2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('provisional_pos', function (Blueprint $table) {
            $table->dropColumn([
                'third_party_delivery',
                'freight_charges',
                'insurance_charges',
                'miscellaneous_charges',
                'discount_amount',
                'mandi_tax',
                'sorting_charges',
                'packing_charges',
                'handling_charges',
                'loading_charges',
                'commission_l1',
                'commission_l2',
                'pricing_format',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'third_party_delivery',
                'freight_charges',
                'insurance_charges',
                'miscellaneous_charges',
                'discount_amount',
                'mandi_tax',
                'sorting_charges',
                'packing_charges',
                'handling_charges',
                'loading_charges',
                'commission_l1',
                'commission_l2',
                'pricing_format',
            ]);
        });

        Schema::table('trader_orders', function (Blueprint $table) {
            $table->dropColumn([
                'third_party_delivery',
                'freight_charges',
                'insurance_charges',
                'miscellaneous_charges',
                'discount_amount',
                'mandi_tax',
                'sorting_charges',
                'packing_charges',
                'handling_charges',
                'loading_charges',
                'commission_l1',
                'commission_l2',
                'pricing_format',
            ]);
        });
    }
};
