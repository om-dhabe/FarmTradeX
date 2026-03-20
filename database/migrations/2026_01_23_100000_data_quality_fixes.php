<?php

use App\Models\ProductInventory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    /**
     * Run the data quality fixes.
     *
     * This migration fixes common data issues identified during codebase analysis:
     * 1. Orphaned cart items (products/inventory deleted)
     * 2. Invalid status values in orders
     * 3. Reserved stock exceeding available stock
     * 4. Null constraint fixes for commonly queried fields
     * 5. Add performance indexes for common queries
     */
    public function up(): void
    {
        Log::info('Starting data quality fixes migration');

        // Fix 1: Remove orphaned cart items
        $this->fixOrphanedCartItems();

        // Fix 2: Normalize order statuses
        $this->normalizeOrderStatuses();

        // Fix 3: Fix invalid stock values
        $this->fixInvalidStockValues();

        // Fix 4: Clean up invalid status values
        $this->cleanInvalidStatuses();

        // Fix 5: Set default for null created_at/updated_at
        $this->fixNullTimestamps();

        Log::info('Completed data quality fixes migration');
    }

    /**
     * Remove cart items where product or inventory no longer exists.
     */
    private function fixOrphanedCartItems(): void
    {
        $count = DB::table('cart_items')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('products')
                    ->whereColumn('products.id', 'cart_items.product_id');
            })
            ->count();

        if ($count > 0) {
            DB::table('cart_items')
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('products')
                        ->whereColumn('products.id', 'cart_items.product_id');
                })
                ->delete();

            Log::info("Removed {$count} orphaned cart items (products deleted)");
        }

        // Also check for orphaned inventory items
        $orphanInventoryCount = DB::table('cart_items')
            ->whereNotNull('inventory_id')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('product_inventories')
                    ->whereColumn('product_inventories.id', 'cart_items.inventory_id');
            })
            ->count();

        if ($orphanInventoryCount > 0) {
            DB::table('cart_items')
                ->whereNotNull('inventory_id')
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('product_inventories')
                        ->whereColumn('product_inventories.id', 'cart_items.inventory_id');
                })
                ->update(['inventory_id' => null]);

            Log::info("Updated {$orphanInventoryCount} cart items with missing inventory (set to null)");
        }
    }

    /**
     * Normalize order statuses to valid enum values.
     */
    private function normalizeOrderStatuses(): void
    {
        $validStatuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];

        $invalidOrders = DB::table('orders')
            ->whereNotIn('order_status', $validStatuses)
            ->count();

        if ($invalidOrders > 0) {
            DB::table('orders')
                ->whereNotIn('order_status', $validStatuses)
                ->update(['order_status' => 'pending']);

            Log::info("Normalized {$invalidOrders} orders with invalid status to 'pending'");
        }

        // Also fix trader_orders
        $invalidTraderOrders = DB::table('trader_orders')
            ->whereNotIn('status', $validStatuses)
            ->count();

        if ($invalidTraderOrders > 0) {
            DB::table('trader_orders')
                ->whereNotIn('status', $validStatuses)
                ->update(['status' => 'pending']);

            Log::info("Normalized {$invalidTraderOrders} trader orders with invalid status to 'pending'");
        }
    }

    /**
     * Fix cases where reserved_quantity exceeds available_quantity.
     */
    private function fixInvalidStockValues(): void
    {
        $invalidInventory = ProductInventory::whereColumn('reserved_quantity', '>', 'available_quantity')
            ->count();

        if ($invalidInventory > 0) {
            ProductInventory::whereColumn('reserved_quantity', '>', 'available_quantity')
                ->get()
                ->each(function ($inventory) {
                    $diff = $inventory->reserved_quantity - $inventory->available_quantity;
                    $inventory->reserved_quantity = $inventory->available_quantity;
                    $inventory->save();

                    Log::info("Fixed inventory ID {$inventory->id}: reduced reserved by {$diff}");
                });

            Log::info("Fixed {$invalidInventory} inventory items with invalid stock values");
        }

        // Fix negative values
        ProductInventory::where('available_quantity', '<', 0)
            ->update(['available_quantity' => 0]);

        ProductInventory::where('reserved_quantity', '<', 0)
            ->update(['reserved_quantity' => 0]);

        ProductInventory::where('sold_quantity', '<', 0)
            ->update(['sold_quantity' => 0]);
    }

    /**
     * Clean up invalid/null status values in various tables.
     */
    private function cleanInvalidStatuses(): void
    {
        // Fix null order_status
        DB::table('orders')->whereNull('order_status')->update(['order_status' => 'pending']);
        DB::table('trader_orders')->whereNull('status')->update(['status' => 'pending']);

        // Fix null payment_status
        DB::table('provisional_pos')->whereNull('payment_status')->update(['payment_status' => 'pending']);
        DB::table('orders')->whereNull('payment_status')->update(['payment_status' => 'pending']);

        // Fix invalid fulfillment_status in trader_orders
        $validFulfillmentStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        DB::table('trader_orders')
            ->whereNotNull('fulfillment_status')
            ->whereNotIn('fulfillment_status', $validFulfillmentStatuses)
            ->update(['fulfillment_status' => 'pending']);
    }

    /**
     * Fix null created_at and updated_at timestamps.
     */
    private function fixNullTimestamps(): void
    {
        $tables = [
            'orders', 'trader_orders', 'provisional_pos',
            'products', 'product_inventory', 'cart_items',
            'users', 'traders'
        ];

        foreach ($tables as $table) {
            $nullCreated = DB::table($table)->whereNull('created_at')->count();
            if ($nullCreated > 0) {
                DB::table($table)->whereNull('created_at')->update([
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                Log::info("Fixed {$nullCreated} null timestamps in {$table}");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This is a data fix migration - no rollback needed
        // Data fixes are idempotent and safe to re-run
    }
};
