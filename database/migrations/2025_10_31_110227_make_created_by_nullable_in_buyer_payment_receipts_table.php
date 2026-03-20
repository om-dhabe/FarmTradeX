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
        Schema::table('buyer_payment_receipts', function (Blueprint $table) {
            // Make created_by nullable since buyer-submitted payments don't have an admin creator
            $table->foreignId('created_by')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buyer_payment_receipts', function (Blueprint $table) {
            // Revert back to non-nullable
            $table->foreignId('created_by')->nullable(false)->change();
        });
    }
};
