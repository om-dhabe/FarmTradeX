<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrate existing city_id data to city text field
        DB::statement("
            UPDATE traders t
            LEFT JOIN cities c ON t.city_id = c.id
            SET t.city = c.city_name
            WHERE t.city_id IS NOT NULL AND t.city IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse this data migration
    }
};
