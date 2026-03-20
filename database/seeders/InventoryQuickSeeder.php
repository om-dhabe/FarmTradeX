<?php

namespace Database\Seeders;

use App\Models\Consignment;
use App\Models\ConsignmentQuantity;
use App\Models\Product;
use App\Models\ProductInventory;
use Illuminate\Database\Seeder;

class InventoryQuickSeeder extends Seeder
{
    /**
     * Quick seeder to add inventory to existing products.
     */
    public function run(): void
    {
        $this->command->info('Creating inventory for existing products...');

        // Get products WITHOUT inventory
        $productsWithoutInventory = Product::where('is_active', true)
            ->whereDoesntHave('inventory')
            ->get();

        if ($productsWithoutInventory->isEmpty()) {
            $this->command->info('All products already have inventory.');
            return;
        }

        // Get first available consignment and quantity
        $consignment = Consignment::first();
        $consignmentQuantity = ConsignmentQuantity::first();

        if (!$consignment || !$consignmentQuantity) {
            $this->command->error('No consignment or quantity found. Run LegacyDataMigrationSeeder first.');
            return;
        }

        foreach ($productsWithoutInventory as $product) {
            // Create 2-3 inventory items per product
            $inventoryCount = rand(2, 3);

            for ($i = 0; $i < $inventoryCount; $i++) {
                $basePrice = rand(50, 200);
                $taxRate = [5, 12, 18][rand(0, 2)];
                $quantity = rand(100, 1000);

                // Use different consignment quantities if available
                $cq = ConsignmentQuantity::skip($i)->first() ?? $consignmentQuantity;

                ProductInventory::create([
                    'product_id' => $product->id,
                    'consignment_id' => $consignment->id,
                    'consignment_quantity_id' => $cq->id,
                    'available_quantity' => $quantity,
                    'reserved_quantity' => 0,
                    'sold_quantity' => 0,
                    'min_stock_alert' => 10,
                    'net_weight' => rand(5, 50),
                    'uom' => ['kg', 'tonne', 'quintal'][rand(0, 2)],
                    // Pricing
                    'price_per_uom' => $basePrice,
                    'tax_rate' => $taxRate,
                    'applicable_tax' => null,
                    // Order constraints
                    'min_order_quantity' => rand(10, 50),
                    'max_order_quantity' => rand(500, 2000),
                    // Stock tracking
                    'track_inventory' => true,
                    'auto_disable_on_zero' => rand(0, 1) == 1,
                    // Regular format pricing
                    'sub_total' => 0,
                    'gst_percentage' => $taxRate,
                    'gst_amount' => 0,
                    'gross_value' => 0,
                    'total' => 0,
                    'net_amount' => 0,
                    // Cost
                    'cost_per_uom' => $basePrice * 0.8, // 20% margin
                    'final_price' => $basePrice,
                    'is_in_stock' => true,
                ]);
            }

            $this->command->info("✓ Created {$inventoryCount} inventory items for: {$product->product_name}");
        }

        $this->command->info('✅ Inventory seeding completed!');
    }
}
