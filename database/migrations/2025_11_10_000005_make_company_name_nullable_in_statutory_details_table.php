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
        Schema::table('statutory_details', function (Blueprint $table) {
            // Make company_name nullable if it exists, or add it as nullable
            if (Schema::hasColumn('statutory_details', 'company_name')) {
                $table->string('company_name')->nullable()->change();
            } else {
                $table->string('company_name')->nullable()->after('trader_id');
            }
            
            // Only modify columns that exist
            if (Schema::hasColumn('statutory_details', 'aadhaar_number')) {
                $table->string('aadhaar_number')->nullable()->change();
            }
            if (Schema::hasColumn('statutory_details', 'tan_number')) {
                $table->string('tan_number')->nullable()->change();
            }
            if (Schema::hasColumn('statutory_details', 'cin_number')) {
                $table->string('cin_number')->nullable()->change();
            }
            if (Schema::hasColumn('statutory_details', 'msme_number')) {
                $table->string('msme_number')->nullable()->change();
            }
            if (Schema::hasColumn('statutory_details', 'import_export_code')) {
                $table->string('import_export_code')->nullable()->change();
            }
            if (Schema::hasColumn('statutory_details', 'fssai_license')) {
                $table->string('fssai_license')->nullable()->change();
            }
            if (Schema::hasColumn('statutory_details', 'other_licenses')) {
                $table->json('other_licenses')->nullable()->change();
            }
            if (Schema::hasColumn('statutory_details', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable()->change();
            }
            if (Schema::hasColumn('statutory_details', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->change();
            }
            if (Schema::hasColumn('statutory_details', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->change();
            }
            if (Schema::hasColumn('statutory_details', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('statutory_details', function (Blueprint $table) {
            if (Schema::hasColumn('statutory_details', 'company_name')) {
                $table->string('company_name')->nullable(false)->change();
            }
        });
    }
};
