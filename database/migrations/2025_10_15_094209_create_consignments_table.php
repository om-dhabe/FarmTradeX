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
        Schema::create('consignments', function (Blueprint $table) {
            $table->id();
            $table->string('consignment_name'); // e.g., "Box", "Bag", "Crate", "Carton"
            $table->string('consignment_code')->unique(); // Unique identifier (e.g., "BOX", "BAG")
            $table->text('description')->nullable();
            $table->string('icon')->nullable(); // Icon path or class for UI
            $table->integer('sort_order')->default(0); // Display order
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['is_active', 'sort_order', 'deleted_at']);
            $table->index('consignment_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consignments');
    }
};
