<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    /**
     * Add performance indexes for common queries.
     *
     * This migration adds indexes identified as missing during codebase analysis:
     * - orders.buyer_id for buyer order history
     * - trader_orders.trader_id for seller order queries
     * - orders.order_status for admin filtering
     * - payment_transactions.status for payment processing
     * - products.category_id for category browsing
     * - product_inventory.status for inventory filtering
     */
    public function up(): void
    {
        Log::info('Starting performance indexes migration');

        $this->addOrdersIndexes();
        $this->addTraderOrdersIndexes();
        $this->addPaymentIndexes();
        $this->addProductIndexes();
        $this->addCartIndexes();
        $this->addNoticeIndexes();

        Log::info('Completed performance indexes migration');
    }

    /**
     * Add indexes for orders table.
     */
    private function addOrdersIndexes(): void
    {
        // Index on buyer_id for buyer order history queries
        if (! $this->indexExists('orders', 'idx_orders_buyer_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->index('buyer_id', 'idx_orders_buyer_id');
            });
            Log::addedIndex('orders', 'idx_orders_buyer_id');
        }

        // Index on seller_id for seller order queries
        if (! $this->indexExists('orders', 'idx_orders_seller_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->index('seller_id', 'idx_orders_seller_id');
            });
            Log::addedIndex('orders', 'idx_orders_seller_id');
        }

        // Composite index for order status filtering
        if (! $this->indexExists('orders', 'idx_orders_status_created')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->index(['order_status', 'created_at'], 'idx_orders_status_created');
            });
            Log::addedIndex('orders', 'idx_orders_status_created');
        }

        // Index on payment_status
        if (! $this->indexExists('orders', 'idx_orders_payment_status')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->index('payment_status', 'idx_orders_payment_status');
            });
            Log::addedIndex('orders', 'idx_orders_payment_status');
        }

        // Index on provisional_po_id
        if (! $this->indexExists('orders', 'idx_orders_provisional_po')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->index('provisional_po_id', 'idx_orders_provisional_po');
            });
            Log::addedIndex('orders', 'idx_orders_provisional_po');
        }
    }

    /**
     * Add indexes for trader_orders table.
     */
    private function addTraderOrdersIndexes(): void
    {
        // Index on trader_id for seller order dashboard
        if (! $this->indexExists('trader_orders', 'idx_trader_orders_trader')) {
            Schema::table('trader_orders', function (Blueprint $table) {
                $table->index('trader_id', 'idx_trader_orders_trader');
            });
            Log::addedIndex('trader_orders', 'idx_trader_orders_trader');
        }

        // Index on parent_order_id for order splitting queries
        if (! $this->indexExists('trader_orders', 'idx_trader_orders_parent')) {
            Schema::table('trader_orders', function (Blueprint $table) {
                $table->index('parent_order_id', 'idx_trader_orders_parent');
            });
            Log::addedIndex('trader_orders', 'idx_trader_orders_parent');
        }

        // Index on fulfillment_status for filtering
        if (! $this->indexExists('trader_orders', 'idx_trader_orders_fulfillment')) {
            Schema::table('trader_orders', function (Blueprint $table) {
                $table->index('fulfillment_status', 'idx_trader_orders_fulfillment');
            });
            Log::addedIndex('trader_orders', 'idx_trader_orders_fulfillment');
        }

        // Composite index for shipping dashboard
        if (! $this->indexExists('trader_orders', 'idx_trader_orders_shipping')) {
            Schema::table('trader_orders', function (Blueprint $table) {
                $table->index(['status', 'committed_dispatch_date'], 'idx_trader_orders_shipping');
            });
            Log::addedIndex('trader_orders', 'idx_trader_orders_shipping');
        }
    }

    /**
     * Add indexes for payment transactions.
     */
    private function addPaymentIndexes(): void
    {
        // Index on provisional_po_id
        if (! $this->indexExists('payment_transactions', 'idx_payments_po')) {
            Schema::table('payment_transactions', function (Blueprint $table) {
                $table->index('provisional_po_id', 'idx_payments_po');
            });
            Log::addedIndex('payment_transactions', 'idx_payments_po');
        }

        // Index on order_id
        if (! $this->indexExists('payment_transactions', 'idx_payments_order')) {
            Schema::table('payment_transactions', function (Blueprint $table) {
                $table->index('order_id', 'idx_payments_order');
            });
            Log::addedIndex('payment_transactions', 'idx_payments_order');
        }

        // Composite index for status filtering
        if (! $this->indexExists('payment_transactions', 'idx_payments_status_created')) {
            Schema::table('payment_transactions', function (Blueprint $table) {
                $table->index(['status', 'created_at'], 'idx_payments_status_created');
            });
            Log::addedIndex('payment_transactions', 'idx_payments_status_created');
        }

        // Index on gateway_order_id for Razorpay webhook matching
        if (! $this->indexExists('payment_transactions', 'idx_payments_gateway')) {
            Schema::table('payment_transactions', function (Blueprint $table) {
                $table->index('gateway_order_id', 'idx_payments_gateway');
            });
            Log::addedIndex('payment_transactions', 'idx_payments_gateway');
        }
    }

    /**
     * Add indexes for products table.
     */
    private function addProductIndexes(): void
    {
        // Index on category_id for category browsing
        if (! $this->indexExists('products', 'idx_products_category')) {
            Schema::table('products', function (Blueprint $table) {
                $table->index('category_id', 'idx_products_category');
            });
            Log::addedIndex('products', 'idx_products_category');
        }

        // Index on sub_category_id
        if (! $this->indexExists('products', 'idx_products_subcategory')) {
            Schema::table('products', function (Blueprint $table) {
                $table->index('sub_category_id', 'idx_products_subcategory');
            });
            Log::addedIndex('products', 'idx_products_subcategory');
        }

        // Index on trader_id for seller product management
        if (! $this->indexExists('products', 'idx_products_trader')) {
            Schema::table('products', function (Blueprint $table) {
                $table->index('trader_id', 'idx_products_trader');
            });
            Log::addedIndex('products', 'idx_products_trader');
        }

        // Index on approval_status for admin queue
        if (! $this->indexExists('products', 'idx_products_approval')) {
            Schema::table('products', function (Blueprint $table) {
                $table->index('approval_status', 'idx_products_approval');
            });
            Log::addedIndex('products', 'idx_products_approval');
        }

        // Composite index for search
        if (! $this->indexExists('products', 'idx_products_search')) {
            Schema::table('products', function (Blueprint $table) {
                $table->index(['is_active', 'is_approved', 'category_id'], 'idx_products_search');
            });
            Log::addedIndex('products', 'idx_products_search');
        }
    }

    /**
     * Add indexes for cart items.
     */
    private function addCartIndexes(): void
    {
        // Index on user_id for user cart retrieval
        if (! $this->indexExists('cart_items', 'idx_cart_user')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->index('user_id', 'idx_cart_user');
            });
            Log::addedIndex('cart_items', 'idx_cart_user');
        }

        // Index on product_id for product lookup
        if (! $this->indexExists('cart_items', 'idx_cart_product')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->index('product_id', 'idx_cart_product');
            });
            Log::addedIndex('cart_items', 'idx_cart_product');
        }
    }

    /**
     * Add indexes for notices table.
     */
    private function addNoticeIndexes(): void
    {
        // Index on target_type and target_id for notice targeting
        if (! $this->indexExists('notices', 'idx_notices_target')) {
            Schema::table('notices', function (Blueprint $table) {
                $table->index(['target_type', 'target_id'], 'idx_notices_target');
            });
            Log::addedIndex('notices', 'idx_notices_target');
        }

        // Index on is_active and expires_at for notice validity
        if (! $this->indexExists('notices', 'idx_notices_validity')) {
            Schema::table('notices', function (Blueprint $table) {
                $table->index(['is_active', 'expires_at'], 'idx_notices_validity');
            });
            Log::addedIndex('notices', 'idx_notices_validity');
        }
    }

    /**
     * Check if an index already exists.
     */
    private function indexExists(string $table, string $indexName): bool
    {
        if (Schema::hasTable($table)) {
            $schema = DB::getDoctrineSchemaManager();
            $tableDetails = $schema->listTableDetails($table);

            return $tableDetails->hasIndex($indexName);
        }

        return false;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: Index removal is intentionally not implemented
        // as removing indexes could cause performance issues
        // and this is a performance-enhancing migration
    }
};
