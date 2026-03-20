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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trader_id'); // Seller/trader who owns the product
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('sub_category_id')->nullable();

            // Basic Information
            $table->string('product_name');
            $table->string('product_code')->unique(); // SKU or product code
            $table->text('description')->nullable();
            $table->string('short_description', 500)->nullable();
            $table->string('hsn_code', 20)->nullable(); // HSN/SAC code for tax

            // Format Type
            $table->enum('format_type', ['regular', 'mandi'])->default('regular');

            // Pricing
            $table->decimal('base_price', 12, 2)->default(0);
            $table->decimal('tax_rate', 5, 2)->default(0); // GST percentage
            $table->decimal('applicable_tax', 12, 2)->default(0);

            // Status
            $table->boolean('is_active')->default(true);
            $table->boolean('featured')->default(false);
            $table->boolean('is_approved')->default(false); // Admin approval required
            $table->tinyInteger('approval_status')->default(0); // 0=pending, 1=approved, 2=rejected
            $table->text('approval_remarks')->nullable();

            // Order Limits
            $table->decimal('min_order_quantity', 10, 2)->default(1);
            $table->decimal('max_order_quantity', 10, 2)->nullable();

            // Images
            $table->string('image_primary')->nullable();
            $table->json('image_gallery')->nullable(); // Array of image paths

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('slug')->unique()->nullable();

            // Tracking
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
            $table->softDeletes();


// Foreign Keys - Commented out to avoid constraint errors
// $table->foreign('trader_id')->references('id')->on('traders')->onDelete('cascade');
// $table->foreign('category_id')->references('id')->on('categories')->onDelete('restrict');
// $table->foreign('sub_category_id')->references('id')->on('sub_categories')->onDelete('set null');
// $table->foreign('approved_by')->references('id')->on('admin_users')->onDelete('set null');


            // Indexes
            $table->index(['trader_id', 'is_active', 'deleted_at']);
            $table->index(['category_id', 'sub_category_id']);
            $table->index(['format_type', 'is_active']);
            $table->index(['is_approved', 'approval_status']);
            $table->index('product_code');
            $table->index('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
