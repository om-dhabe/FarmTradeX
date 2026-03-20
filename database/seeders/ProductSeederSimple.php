<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Trader;
use App\Models\Category;
use App\Models\State;
use App\Models\Consignment;
use App\Models\ConsignmentQuantity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeederSimple extends Seeder
{
    public function run(): void
    {
        $this->command->info('Starting Simple Product Seeding...');

        // Get trader
        $seller = Trader::where('trader_id', 'TR000002')->first();
        if (!$seller) {
            $this->command->error('Trader TR000002 not found.');
            return;
        }

        // Get master data
        $grains = Category::where('category_name', 'Grains & Cereals')->first();
        $spices = Category::where('category_name', 'Spices & Condiments')->first();
        $pulses = Category::where('category_name', 'Pulses & Legumes')->first();
        $maharashtra = State::where('state_name', 'Maharashtra')->first();

        // Get consignments
        $sack = Consignment::where('consignment_name', 'Sack')->first();
        $bag = Consignment::where('consignment_name', 'Bag')->first();

        // Get quantities
        $qty1 = ConsignmentQuantity::find(1);
        $qty2 = ConsignmentQuantity::find(2);

        if (!$seller || !$grains || !$sack || !$qty1) {
            $this->command->error('Required master data missing');
            return;
        }

        // Product 1: Basmati Rice
        $this->command->info('Creating Basmati Rice...');
        $product1 = Product::create([
            'trader_id' => $seller->id,
            'category_id' => $grains->id,
            'product_name' => '1121 Golden Sella Basmati Rice',
            'product_code' => 'RICE-BS-1121',
            'description' => 'Premium quality 1121 Golden Sella Basmati Rice with extra-long grains, aged for perfect aroma and taste. Ideal for biryani and special occasions.',
            'hsn_code' => '10063020',
            'format_type' => 'regular',
            'base_price' => 85.00,
            'is_active' => true,
            'featured' => true,
            'approval_status' => 1,
            'min_order_quantity' => 100,
            'image_primary' => 'products/basmati_rice.jpg',
            'slug' => Str::slug('1121 Golden Sella Basmati Rice'),
            'created_by' => $seller->id,
            'created_by_type' => 'trader',
            'approved_by' => 1,
            'approved_at' => now(),
            'dispatch_state_id' => $maharashtra->id,
            'track_inventory' => true,
        ]);

        ProductInventory::create([
            'product_id' => $product1->id,
            'consignment_id' => $sack->id,
            'consignment_quantity_id' => $qty1->id,
            'available_quantity' => 1000,
            'reserved_quantity' => 0,
            'sold_quantity' => 0,
            'cost_per_uom' => 85.00,
            'final_price' => 85.00,
            'net_weight' => 50.00,
            'uom' => 'kg',
            'is_in_stock' => true,
            'sub_total' => 85.00,
            'net_amount' => 85.00,
        ]);

        // Product 2: Turmeric
        if ($spices) {
            $this->command->info('Creating Turmeric...');
            $product2 = Product::create([
                'trader_id' => $seller->id,
                'category_id' => $spices->id,
                'product_name' => 'Organic Turmeric Powder',
                'product_code' => 'SPICE-TUR-ORG',
                'description' => 'Pure organic turmeric powder with high curcumin content. Chemical-free and naturally grown.',
                'hsn_code' => '09103020',
                'format_type' => 'mandi',
                'base_price' => 180.00,
                'is_active' => true,
                'featured' => true,
                'approval_status' => 1,
                'min_order_quantity' => 25,
                'image_primary' => 'products/turmeric.jpg',
                'slug' => Str::slug('Organic Turmeric Powder'),
                'created_by' => $seller->id,
                'created_by_type' => 'trader',
                'approved_by' => 1,
                'approved_at' => now(),
                'dispatch_state_id' => $maharashtra->id,
                'track_inventory' => true,
            ]);

            ProductInventory::create([
                'product_id' => $product2->id,
                'consignment_id' => $sack->id,
                'consignment_quantity_id' => $qty1->id,
                'available_quantity' => 500,
                'reserved_quantity' => 0,
                'sold_quantity' => 0,
                'cost_per_uom' => 180.00,
                'sorting_charges' => 5.00,
                'packing_charges' => 8.00,
                'handling_charges' => 10.00,
                'loading_charges' => 12.00,
                'final_price' => 215.00,
                'net_weight' => 50.00,
                'uom' => 'kg',
                'is_in_stock' => true,
                'sub_total' => 180.00,
                'net_amount' => 215.00,
            ]);
        }

        // Product 3: Toor Dal
        $this->command->info('Creating Toor Dal...');
        if ($pulses) {
            $product3 = Product::create([
                'trader_id' => $seller->id,
                'category_id' => $pulses->id,
                'product_name' => 'Premium Toor Dal - Unpolished',
                'product_code' => 'PULSE-TOOR-001',
                'description' => 'Unpolished Toor Dal rich in protein and essential nutrients. No artificial polishing.',
                'hsn_code' => '07132000',
                'format_type' => 'regular',
                'base_price' => 95.00,
                'is_active' => true,
                'approval_status' => 1,
                'min_order_quantity' => 50,
                'image_primary' => 'products/toor_dal.jpg',
                'slug' => Str::slug('Premium Toor Dal Unpolished'),
                'created_by' => $seller->id,
                'created_by_type' => 'trader',
                'approved_by' => 1,
                'approved_at' => now(),
                'dispatch_state_id' => $maharashtra->id,
                'track_inventory' => true,
            ]);

            ProductInventory::create([
                'product_id' => $product3->id,
                'consignment_id' => $bag->id,
                'consignment_quantity_id' => $qty2->id,
                'available_quantity' => 800,
                'reserved_quantity' => 0,
                'sold_quantity' => 0,
                'cost_per_uom' => 95.00,
                'final_price' => 95.00,
                'net_weight' => 25.00,
                'uom' => 'kg',
                'is_in_stock' => true,
                'sub_total' => 95.00,
                'net_amount' => 95.00,
            ]);
        }

        $this->command->info('✅ Products seeded successfully!');
    }
}
