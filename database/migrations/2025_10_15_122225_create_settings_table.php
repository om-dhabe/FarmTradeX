<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // Setting Key (unique identifier)
            $table->string('key', 100)->unique()->comment('Setting key (dot notation: products.expiry.enabled)');

            // Setting Value (stored as text, can be JSON)
            $table->text('value')->nullable()->comment('Setting value (can be string, number, boolean, JSON)');

            // Setting Metadata
            $table->string('type', 20)->default('string')->comment('Data type: string, number, boolean, json, array');
            $table->string('group', 50)->default('general')->comment('Settings group for organization');
            $table->string('label')->comment('Human-readable label for admin interface');
            $table->text('description')->nullable()->comment('Help text for admin');

            // Validation & Constraints
            $table->json('validation_rules')->nullable()->comment('Laravel validation rules as JSON');
            $table->json('options')->nullable()->comment('Available options for select/radio fields');

            // UI Configuration
            $table->string('input_type', 30)->default('text')->comment('Input type: text, number, select, radio, checkbox, textarea, toggle');
            $table->integer('display_order')->default(0)->comment('Display order in settings page');

            // Security & Access
            $table->boolean('is_public')->default(false)->comment('Can be accessed publicly (frontend)');
            $table->boolean('is_editable')->default(true)->comment('Can be edited via admin interface');
            $table->boolean('requires_cache_clear')->default(false)->comment('Clear cache after update');

            // Audit Trail
            $table->unsignedBigInteger('updated_by')->nullable()->comment('Admin who last updated');

            $table->timestamps();

            // Indexes
            $table->index('group', 'idx_group');
            $table->index(['group', 'display_order'], 'idx_group_order');
            $table->index('is_public', 'idx_public');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
