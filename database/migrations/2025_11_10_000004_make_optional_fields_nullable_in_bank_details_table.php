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
        Schema::table('bank_details', function (Blueprint $table) {
            // Make optional fields nullable
            $table->string('micr_code')->nullable()->change();
            $table->string('branch_email')->nullable()->change();
            $table->string('address_line_1')->nullable()->change();
            $table->string('address_line_2')->nullable()->change();
            $table->string('zip_code')->nullable()->change();
            $table->string('approval_status')->nullable()->change();
            $table->text('rejection_reason')->nullable()->change();
            $table->timestamp('approved_at')->nullable()->change();
            $table->unsignedBigInteger('approved_by')->nullable()->change();
            $table->string('attachment')->nullable()->change();
            $table->unsignedBigInteger('created_by')->nullable()->change();
            $table->unsignedBigInteger('updated_by')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_details', function (Blueprint $table) {
            // Revert to non-nullable (if needed)
            $table->string('micr_code')->nullable(false)->change();
            $table->string('branch_email')->nullable(false)->change();
            $table->string('address_line_1')->nullable(false)->change();
            $table->string('address_line_2')->nullable(false)->change();
            $table->string('zip_code')->nullable(false)->change();
            $table->string('approval_status')->nullable(false)->change();
            $table->text('rejection_reason')->nullable(false)->change();
            $table->timestamp('approved_at')->nullable(false)->change();
            $table->unsignedBigInteger('approved_by')->nullable(false)->change();
            $table->string('attachment')->nullable(false)->change();
            $table->unsignedBigInteger('created_by')->nullable(false)->change();
            $table->unsignedBigInteger('updated_by')->nullable(false)->change();
        });
    }
};
