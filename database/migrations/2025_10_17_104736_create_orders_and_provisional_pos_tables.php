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
        // Orders - Confirmed orders after payment (Create first as provisional_pos references it)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique()->comment('Auto-generated order number');

$table->foreignId('buyer_id'); // ->constrained('traders')->onDelete('cascade'); // FK removed - handle in code

            $table->date('order_date');

            // Buyer Information (Snapshot)
            $table->text('buyer_details')->comment('JSON: buyer name, firm, contact');
            $table->text('billing_address')->comment('JSON: billing address details');
            $table->text('shipping_address')->comment('JSON: shipping address details');
            $table->text('statutory_details')->nullable()->comment('JSON: GST, PAN, firm details');

            // Financial Details
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('shipping_charges', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            // Payment Information
            $table->string('payment_method', 50)->nullable()->comment('cod, online, bank_transfer');
            $table->string('payment_status', 20)->default('pending')->comment('pending, paid, partial, refunded');
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->string('transaction_id')->nullable();
            $table->timestamp('paid_at')->nullable();

            // Order Status
            $table->string('order_status', 30)->default('pending')->comment('pending, confirmed, processing, shipped, delivered, cancelled');
            $table->text('status_notes')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('buyer_id');
            $table->index('order_number');
            $table->index('order_status');
            $table->index('payment_status');
            $table->index('order_date');
        });

        // Provisional Purchase Orders - Created from cart before payment
        Schema::create('provisional_pos', function (Blueprint $table) {
            $table->id();
            $table->string('po_number', 50)->unique()->comment('Auto-generated PO number');

$table->foreignId('buyer_id'); // ->constrained('traders')->onDelete('cascade'); // FK removed - handle in code

            $table->date('po_date');

            // Buyer Information (Snapshot)
            $table->text('buyer_details')->comment('JSON: buyer name, firm, contact');
            $table->text('billing_address')->comment('JSON: billing address details');
            $table->text('shipping_address')->comment('JSON: shipping address details');
            $table->text('statutory_details')->nullable()->comment('JSON: GST, PAN, firm details');

            // Financial Details
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            // PDF & Documents
            $table->string('pdf_filename')->nullable()->comment('Generated PDF filename');
            $table->string('pdf_path')->nullable()->comment('Storage path to PDF');

            // Status tracking
            $table->tinyInteger('status')->default(1)->comment('1=Pending Payment, 2=Paid, 3=Cancelled, 4=Expired');
            $table->text('remarks')->nullable();
            $table->timestamp('expires_at')->nullable()->comment('PO expires if not converted to order');
            $table->timestamp('converted_at')->nullable()->comment('When converted to order');

$table->foreignId('order_id')->nullable(); // ->constrained('orders')->onDelete('set null')->comment('Linked order after conversion'); // FK removed - handle in code


            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('buyer_id');
            $table->index('po_number');
            $table->index('status');
            $table->index('po_date');
            $table->index('expires_at');
        });

        // Now add foreign key to orders table pointing to provisional_pos
        Schema::table('orders', function (Blueprint $table) {

$table->foreignId('provisional_po_id')->nullable()->after('buyer_id'); // ->constrained('provisional_pos')->onDelete('set null'); // FK removed - handle in code

        });

        // Provisional PO Items - Items in provisional PO grouped by trader/supplier
        Schema::create('provisional_po_items', function (Blueprint $table) {
            $table->id();

$table->foreignId('provisional_po_id'); // ->constrained('provisional_pos')->onDelete('cascade'); // FK removed - handle in code
$table->foreignId('trader_id'); // ->constrained('traders')->onDelete('cascade')->comment('Supplier/seller'); // FK removed - handle in code
$table->foreignId('product_id'); // ->constrained('products')->onDelete('cascade'); // FK removed - handle in code
$table->foreignId('inventory_id'); // ->constrained('product_inventory')->onDelete('cascade'); // FK removed - handle in code


            // Product Details (Snapshot at time of PO)
            $table->string('product_name');
            $table->string('product_code', 50);
            $table->text('product_specifications')->nullable()->comment('JSON: specifications');
            $table->string('inventory_display_name')->comment('Consignment • Quantity format');

            // Pricing & Quantity
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2)->comment('Price per unit at PO creation');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total', 15, 2);

            // Additional Info
            $table->text('notes')->nullable();
            $table->text('trader_details')->nullable()->comment('JSON: trader business info');

            $table->timestamps();

            // Indexes
            $table->index('provisional_po_id');
            $table->index('trader_id');
            $table->index('product_id');
        });

        // Order Items - Individual items in orders grouped by trader
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

$table->foreignId('order_id'); // ->constrained('orders')->onDelete('cascade'); // FK removed - handle in code
$table->foreignId('trader_id'); // ->constrained('traders')->onDelete('cascade')->comment('Supplier/seller'); // FK removed - handle in code
$table->foreignId('product_id'); // ->constrained('products')->onDelete('cascade'); // FK removed - handle in code
$table->foreignId('inventory_id'); // ->constrained('product_inventory')->onDelete('cascade'); // FK removed - handle in code


            // Product Details (Snapshot at time of order)
            $table->string('product_name');
            $table->string('product_code', 50);
            $table->text('product_specifications')->nullable()->comment('JSON: specifications');
            $table->string('inventory_display_name')->comment('Consignment • Quantity format');

            // Pricing & Quantity
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2)->comment('Locked price at order time');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total', 15, 2);

            // Fulfillment Status
            $table->string('fulfillment_status', 30)->default('pending')->comment('pending, confirmed, shipped, delivered, cancelled');
            $table->integer('shipped_quantity')->default(0);
            $table->integer('delivered_quantity')->default(0);
            $table->text('notes')->nullable();
            $table->text('trader_details')->nullable()->comment('JSON: trader business info');

            // Shipment Tracking
            $table->string('tracking_number')->nullable();
            $table->string('courier_name')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('order_id');
            $table->index('trader_id');
            $table->index('product_id');
            $table->index('fulfillment_status');
        });

        // Order Status History - Track all status changes
        Schema::create('order_status_history', function (Blueprint $table) {
            $table->id();

$table->foreignId('order_id'); // ->constrained('orders')->onDelete('cascade'); // FK removed - handle in code

            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);
            $table->text('notes')->nullable();

$table->foreignId('changed_by')->nullable(); // ->constrained('traders')->onDelete('set null'); // FK removed - handle in code

            $table->string('changed_by_type', 20)->default('buyer')->comment('buyer, trader, admin');
            $table->timestamps();

            $table->index('order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_status_history');
        Schema::dropIfExists('order_items');


// Drop provisional_po_id column from orders

        Schema::table('orders', function (Blueprint $table) {

// $table->dropForeign(['provisional_po_id']); // FK removed - no need to drop

            $table->dropColumn('provisional_po_id');
        });

        Schema::dropIfExists('provisional_po_items');
        Schema::dropIfExists('provisional_pos');
        Schema::dropIfExists('orders');
    }
};
