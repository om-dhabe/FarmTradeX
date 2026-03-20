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
        Schema::table('trader_orders', function (Blueprint $table) {
            // Check and add missing fields from Tasks 43-50

            // Task 49: Insurance fields (if not exists)
            if (!Schema::hasColumn('trader_orders', 'insurance_policy_number')) {
                $table->string('insurance_policy_number', 100)->nullable();
            }
            if (!Schema::hasColumn('trader_orders', 'insurance_provider')) {
                $table->string('insurance_provider', 255)->nullable();
            }

            // Task 50: Freight fields (if not exists)
            if (!Schema::hasColumn('trader_orders', 'freight_payment_mode')) {
                $table->enum('freight_payment_mode', ['prepaid', 'to_pay'])->nullable();
            }
            if (!Schema::hasColumn('trader_orders', 'freight_paid_by')) {
                $table->enum('freight_paid_by', ['seller', 'buyer'])->nullable();
            }
            if (!Schema::hasColumn('trader_orders', 'freight_vehicle_type')) {
                $table->enum('freight_vehicle_type', ['SPS', 'MPS', 'LCV', 'MCV', 'HCV', 'CON20', 'CON40', 'TANKER', 'WHOLE_LOT'])->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trader_orders', function (Blueprint $table) {
            $table->dropColumn([
                'insurance_policy_number',
                'insurance_provider',
                'freight_payment_mode',
                'freight_paid_by',
                'freight_vehicle_type',
            ]);
        });
    }
};
