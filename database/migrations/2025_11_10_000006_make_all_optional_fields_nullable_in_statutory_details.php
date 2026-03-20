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
            // Get all columns in the table
            $columns = Schema::getColumnListing('statutory_details');
            
            // List of fields that should remain NOT NULL
            $requiredFields = ['id', 'trader_id', 'created_at', 'updated_at'];
            
            // Make all other fields nullable
            $optionalFields = [
                'company_name',
                'company_address',
                'city_id',
                'state_id',
                'pincode',
                'country_id',
                'pan_number',
                'gst_number',
                'aadhaar_number',
                'tan_number',
                'cin_number',
                'msme_number',
                'import_export_code',
                'fssai_license',
                'other_licenses',
                'verification_status',
                'verified_by',
                'verified_at',
                'created_by',
                'updated_by',
                'rejection_reason',
            ];
            
            foreach ($optionalFields as $field) {
                if (in_array($field, $columns)) {
                    // Determine the column type
                    if (in_array($field, ['other_licenses'])) {
                        $table->json($field)->nullable()->change();
                    } elseif (in_array($field, ['verified_at'])) {
                        $table->timestamp($field)->nullable()->change();
                    } elseif (in_array($field, ['verification_status', 'verified_by', 'created_by', 'updated_by', 'city_id', 'state_id', 'country_id'])) {
                        $table->unsignedBigInteger($field)->nullable()->change();
                    } elseif (in_array($field, ['rejection_reason', 'company_address'])) {
                        $table->text($field)->nullable()->change();
                    } else {
                        $table->string($field)->nullable()->change();
                    }
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Not reversing as it would break existing data
    }
};
