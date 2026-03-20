<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * Currency Exchange Rates - Support multi-currency (INR/USD)
     */
    public function up(): void
    {
        Schema::create('currency_rates', function (Blueprint $table) {
            $table->id();

            // Currency Pair
            $table->string('from_currency', 3)->comment('INR, USD');
            $table->string('to_currency', 3)->comment('INR, USD');

            // Exchange Rate
            $table->decimal('rate', 12, 6)->comment('1 USD = X INR');
            $table->decimal('inverse_rate', 12, 6)->comment('1 INR = X USD');

            // Rate Metadata
            $table->date('effective_date')->comment('Date from which rate is effective');
            $table->date('expiry_date')->nullable()->comment('Rate validity end date');

            // Source & Status
            $table->enum('source', ['manual', 'api', 'rbi', 'ecb'])->default('manual')
                ->comment('How rate was obtained');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_current')->default(false)->comment('Currently active rate for the pair');

            // API Integration
            $table->string('api_source', 100)->nullable()->comment('API provider name');
            $table->json('api_response')->nullable()->comment('Raw API response');

            // Margins & Fees
            $table->decimal('bank_margin', 5, 4)->default(0)->comment('Bank conversion margin %');
            $table->decimal('platform_margin', 5, 4)->default(0)->comment('Platform conversion margin %');
            $table->decimal('final_rate', 12, 6)->comment('Rate after margins');

            // Admin Tracking
            $table->foreignId('created_by')->nullable()->comment('Admin who created rate');
            $table->foreignId('approved_by')->nullable()->comment('Admin who approved rate');
            $table->timestamp('approved_at')->nullable();

            // Notes
            $table->text('remarks')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['from_currency', 'to_currency', 'effective_date']);
            $table->index(['from_currency', 'to_currency', 'is_current']);
            $table->index(['is_active', 'effective_date']);
            $table->unique(['from_currency', 'to_currency', 'effective_date'], 'unique_currency_rate_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currency_rates');
    }
};
