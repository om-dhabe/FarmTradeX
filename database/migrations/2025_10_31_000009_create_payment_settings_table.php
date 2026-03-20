<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * Payment Settings - Configurable payment system settings
     */
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();

            $table->string('key', 100)->unique()->comment('Setting key');
            $table->string('value', 500)->nullable()->comment('Setting value');
            $table->string('type', 50)->default('string')->comment('string, number, boolean, json');
            $table->string('group', 100)->default('general')->comment('Setting group/category');
            $table->text('description')->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_editable')->default(true)->comment('Can admin edit this?');

            $table->timestamps();

            // Index
            $table->index(['group', 'is_active']);
        });

        // Insert default settings
        DB::table('payment_settings')->insert([
            [
                'key' => 'default_commission_rate',
                'value' => '2.5',
                'type' => 'number',
                'group' => 'commission',
                'description' => 'Default platform commission percentage if subcategory margin not set',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'cancellation_penalty_rate',
                'value' => '10',
                'type' => 'number',
                'group' => 'penalty',
                'description' => 'Penalty percentage for cancellation after payment (%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'post_dispatch_cancellation_penalty',
                'value' => '25',
                'type' => 'number',
                'group' => 'penalty',
                'description' => 'Higher penalty for cancellation after dispatch (%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'payment_gateway_fee_buyer',
                'value' => 'platform',
                'type' => 'string',
                'group' => 'gateway',
                'description' => 'Who bears gateway fee: platform or buyer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'auto_generate_commission_vouchers',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'commission',
                'description' => 'Auto-generate commission vouchers on order completion',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'payment_due_days_supplier',
                'value' => '7',
                'type' => 'number',
                'group' => 'payment',
                'description' => 'Days after goods receipt to pay supplier',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'min_withdrawal_amount',
                'value' => '1000',
                'type' => 'number',
                'group' => 'payment',
                'description' => 'Minimum amount for supplier withdrawal request',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'refund_processing_days',
                'value' => '5',
                'type' => 'number',
                'group' => 'refund',
                'description' => 'Working days to process refund',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'gst_on_commission',
                'value' => '18',
                'type' => 'number',
                'group' => 'tax',
                'description' => 'GST percentage on platform commission',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'enable_multi_currency',
                'value' => 'false',
                'type' => 'boolean',
                'group' => 'currency',
                'description' => 'Enable multi-currency support (INR/USD)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};
