<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('trader_orders', function (Blueprint $table) {
            // Add supplier_po_number column if it doesn't exist
            if (!Schema::hasColumn('trader_orders', 'supplier_po_number')) {
                $table->string('supplier_po_number', 50)->unique()->after('trader_order_number')->nullable()->comment('Format: DDMMYYYY-SEQUENCE');
            }

            // Add numeric status field for spec compliance (0=Pending, 1=Confirmed, 2=Shipped, 3=Completed)
            if (!Schema::hasColumn('trader_orders', 'status')) {
                $table->tinyInteger('status')->default(0)->after('fulfillment_status')->comment('0=Pending, 1=Confirmed, 2=Shipped, 3=Completed');
            }

            // Add PDF storage path for generated PDFs
            if (!Schema::hasColumn('trader_orders', 'pdf_path')) {
                $table->string('pdf_path', 255)->nullable()->after('admin_notes')->comment('Path to generated PDF file');
            }

            // Add supplier details snapshot
            if (!Schema::hasColumn('trader_orders', 'supplier_details')) {
                $table->json('supplier_details')->nullable()->after('buyer_details')->comment('Snapshot of supplier info at order creation');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trader_orders', function (Blueprint $table) {
            $table->dropColumn(['supplier_po_number', 'status', 'pdf_path', 'supplier_details']);
        });
    }
};
