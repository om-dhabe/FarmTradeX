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
            // Creator Type - Determines approval requirement
            $table->enum('created_by_type', ['admin', 'trader'])
                ->default('trader')
                ->after('trader_id')
                ->comment('Admin products auto-approved, trader products need approval');

            // Product Expiry Management
            $table->timestamp('expires_at')
                ->nullable()
                ->after('approved_at')
                ->comment('Product listing expiry date (null = no expiry)');

            // Quotation Validity
            $table->unsignedInteger('quotation_validity_period')
                ->nullable()
                ->after('expires_at')
                ->comment('Quotation validity in days (null = use default from config)');

            // Spot Price Flag
            $table->boolean('spot_price_subject_to_market')
                ->default(false)
                ->after('quotation_validity_period')
                ->comment('Price subject to market conditions at time of order');

            // Add index for expiry date queries
            $table->index(['expires_at', 'is_active'], 'idx_expiry_active');

            // Add index for creator type and approval workflow
            $table->index(['created_by_type', 'approval_status'], 'idx_creator_approval');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex('idx_expiry_active');
            $table->dropIndex('idx_creator_approval');

            // Drop columns
            $table->dropColumn([
                'created_by_type',
                'expires_at',
                'quotation_validity_period',
                'spot_price_subject_to_market',
            ]);
        });
    }
};
