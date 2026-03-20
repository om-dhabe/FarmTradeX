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
        // Create package_types table if it doesn't exist
        if (!Schema::hasTable('package_types')) {
            Schema::create('package_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->unique();
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // Add package_type_id and package_description to product_inventory table
        Schema::table('product_inventory', function (Blueprint $table) {
            if (!Schema::hasColumn('product_inventory', 'package_type_id')) {
                $table->foreignId('package_type_id')->nullable()->after('consignment_quantity_id')->constrained('package_types')->nullOnDelete();
            }
            if (!Schema::hasColumn('product_inventory', 'package_description')) {
                $table->text('package_description')->nullable()->after('package_type_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_inventory', function (Blueprint $table) {
            if (Schema::hasColumn('product_inventory', 'package_type_id')) {
                $table->dropForeign(['package_type_id']);
                $table->dropColumn(['package_type_id']);
            }
            if (Schema::hasColumn('product_inventory', 'package_description')) {
                $table->dropColumn(['package_description']);
            }
        });

        Schema::dropIfExists('package_types');
    }
};
