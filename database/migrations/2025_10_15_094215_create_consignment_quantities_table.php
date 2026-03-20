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
        Schema::create('consignment_quantities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('consignment_id'); // Belongs to consignment type
            $table->decimal('quantity', 10, 2); // e.g., 5, 10, 25
            $table->string('uom', 20); // Unit: kg, g, piece, liter
            $table->string('quantity_label'); // Display label: "5 Kg", "10 Kg", "25 Kg"
            $table->decimal('net_weight', 10, 2); // Actual weight (might differ from quantity for pieces)
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Foreign Keys - Commented out to avoid constraint errors
            // $table->foreign('consignment_id')->references('id')->on('consignments')->onDelete('cascade');

            // Unique constraint: Each consignment can only have one entry for a specific quantity+uom combo
            $table->unique(['consignment_id', 'quantity', 'uom', 'deleted_at'], 'consignment_quantity_unique');

            // Indexes
            $table->index(['consignment_id', 'is_active', 'deleted_at']);
            $table->index(['quantity', 'uom']);
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consignment_quantities');
    }
};
