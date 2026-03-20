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
            // Transport Charges Configuration
            $table->enum('transport_charges_type', [
                'paid_by_seller',    // Seller bears transport cost
                'paid_by_buyer',     // Buyer pays separately for transport
                'included',          // Transport cost included in product price
                'negotiable',        // To be negotiated between parties
            ])->default('negotiable')
              ->after('auto_disable_on_zero')
              ->comment('Who pays for transport/freight charges');

            $table->decimal('transport_charges_amount', 12, 2)
                ->nullable()
                ->after('transport_charges_type')
                ->comment('Fixed transport charges (if applicable)');

            $table->text('transport_charges_notes')
                ->nullable()
                ->after('transport_charges_amount')
                ->comment('Additional notes about transport charges');

            // Insurance Configuration
            $table->enum('insurance_type', [
                'not_available',     // No insurance offered
                'optional',          // Buyer can opt for insurance
                'included',          // Insurance included in price
                'mandatory',         // Insurance is mandatory/required
            ])->default('not_available')
              ->after('transport_charges_notes')
              ->comment('Insurance availability and requirement');

            $table->decimal('insurance_charges', 12, 2)
                ->nullable()
                ->after('insurance_type')
                ->comment('Insurance charges (fixed or percentage base)');

            $table->enum('insurance_charges_type', ['fixed', 'percentage'])
                ->default('percentage')
                ->after('insurance_charges')
                ->comment('Insurance charges calculation type');

            $table->text('insurance_details')
                ->nullable()
                ->after('insurance_charges_type')
                ->comment('Insurance coverage details and terms');

            // Packaging & Handling
            $table->decimal('packaging_charges', 12, 2)
                ->nullable()
                ->after('insurance_details')
                ->comment('Packaging and handling charges');

            $table->boolean('packaging_charges_included')
                ->default(true)
                ->after('packaging_charges')
                ->comment('Whether packaging charges are included in base price');

            // Loading/Unloading
            $table->decimal('loading_charges', 12, 2)
                ->nullable()
                ->after('packaging_charges_included')
                ->comment('Loading charges at dispatch location');

            $table->decimal('unloading_charges', 12, 2)
                ->nullable()
                ->after('loading_charges')
                ->comment('Unloading charges at delivery location');

            $table->boolean('loading_unloading_included')
                ->default(false)
                ->after('unloading_charges')
                ->comment('Whether loading/unloading charges are included');

            // Delivery Terms
            $table->enum('delivery_terms', [
                'ex_warehouse',      // EXW - Ex Works
                'fob',              // FOB - Free on Board
                'cif',              // CIF - Cost, Insurance & Freight
                'cfr',              // CFR - Cost and Freight
                'delivered',        // DAP - Delivered at Place
                'custom',           // Custom terms
            ])->nullable()
              ->after('loading_unloading_included')
              ->comment('Standard delivery/shipment terms (Incoterms)');

            $table->text('delivery_terms_notes')
                ->nullable()
                ->after('delivery_terms')
                ->comment('Additional delivery terms and conditions');

            // Indexes for filtering
            $table->index('transport_charges_type', 'idx_transport_type');
            $table->index('insurance_type', 'idx_insurance_type');
            $table->index('delivery_terms', 'idx_delivery_terms');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex('idx_transport_type');
            $table->dropIndex('idx_insurance_type');
            $table->dropIndex('idx_delivery_terms');

            // Drop columns
            $table->dropColumn([
                'transport_charges_type',
                'transport_charges_amount',
                'transport_charges_notes',
                'insurance_type',
                'insurance_charges',
                'insurance_charges_type',
                'insurance_details',
                'packaging_charges',
                'packaging_charges_included',
                'loading_charges',
                'unloading_charges',
                'loading_unloading_included',
                'delivery_terms',
                'delivery_terms_notes',
            ]);
        });
    }
};
