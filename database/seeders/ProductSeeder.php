<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Trader;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\State;
use App\Models\Parameter;
use App\Models\Consignment;
use App\Models\ConsignmentQuantity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting Product Seeding...');

        // Get the approved seller trader (TR000002 - Sunita Devi Patel - Patel Agro Exports)
        $seller = Trader::where('trader_id', 'TR000002')->first();

        if (!$seller) {
            $this->command->error('Seller trader TR000002 not found. Please run TraderSeeder first.');
            return;
        }

        $this->command->info("Creating products for: {$seller->organization_name}");

        // Get necessary master data
        $maharashtra = State::where('state_name', 'Maharashtra')->first();
        $gujarat = State::where('state_name', 'Gujarat')->first();
        $karnataka = State::where('state_name', 'Karnataka')->first();


        // Get categories (using legacy category names from LegacyDataMigrationSeeder)
        $grains = Category::where('category_name', 'LIKE', '%BASMATI%')->first();
        if (!$grains) {
            $grains = Category::where('category_name', 'LIKE', '%RICE%')->first();
        }
        $pulses = Category::where('category_name', 'LIKE', '%DAL%')->first();
        $spices = Category::where('category_name', 'LIKE', '%SPICE%')->first();
        $oilseeds = Category::where('category_name', 'LIKE', '%OIL SEED%')->first();
        if (!$oilseeds) {
            $oilseeds = Category::where('category_name', 'LIKE', '%OIL%')->first();
        }


        // Get consignments by name (from ConsignmentSeeder or LegacyDataMigrationSeeder)
        $sack = Consignment::where('consignment_name', 'Sack')->orWhere('consignment_name', 'SACK')->first();
        $bag = Consignment::where('consignment_name', 'Bag')->orWhere('consignment_name', 'BAG')->first();
        $piece = Consignment::where('consignment_name', 'Piece')->orWhere('consignment_name', 'PIECE')->first();

        if (!$sack) {
            $sack = Consignment::where('consignment_name', 'LIKE', '%sack%')->orWhere('consignment_name', 'LIKE', '%bag%')->first();
        }
        if (!$bag) {
            $bag = Consignment::where('consignment_name', 'LIKE', '%bag%')->first();
        }

        // Get or create some ConsignmentQuantity records
        // Since quantities might not exist, we'll create them or use consignment directly
        $kg25 = null;
        $kg50 = null;
        $kg100 = null;

        if ($sack) {
            // Check if quantities exist for this consignment
            $existingQty = ConsignmentQuantity::where('consignment_id', $sack->id)->first();
            if (!$existingQty) {
                // Create default quantities for Sack
                $kg25 = ConsignmentQuantity::create([
                    'consignment_id' => $sack->id,
                    'quantity' => 25,
                    'uom' => 'kg',
                    'quantity_label' => '25 Kg',
                    'net_weight' => 25,
                    'sort_order' => 1,
                    'is_active' => true,
                ]);
                $kg50 = ConsignmentQuantity::create([
                    'consignment_id' => $sack->id,
                    'quantity' => 50,
                    'uom' => 'kg',
                    'quantity_label' => '50 Kg',
                    'net_weight' => 50,
                    'sort_order' => 2,
                    'is_active' => true,
                ]);
                $kg100 = ConsignmentQuantity::create([
                    'consignment_id' => $sack->id,
                    'quantity' => 100,
                    'uom' => 'kg',
                    'quantity_label' => '100 Kg',
                    'net_weight' => 100,
                    'sort_order' => 3,
                    'is_active' => true,
                ]);
            } else {
                $kg25 = ConsignmentQuantity::where('consignment_id', $sack->id)->where('quantity', 25)->first();
                $kg50 = ConsignmentQuantity::where('consignment_id', $sack->id)->where('quantity', 50)->first();
                $kg100 = ConsignmentQuantity::where('consignment_id', $sack->id)->where('quantity', 100)->first();

                if (!$kg25) $kg25 = ConsignmentQuantity::where('consignment_id', $sack->id)->first();
                if (!$kg50) $kg50 = $kg25;
                if (!$kg100) $kg100 = $kg25;
            }
        }

        if (!$maharashtra || !$grains || !$sack || !$kg25) {
            $this->command->error('Required master data not found. Creating missing data...');

            if (!$sack && Consignment::count() > 0) {
                $sack = Consignment::first();
                $this->command->info('Using first available consignment: ' . $sack->consignment_name);

                // Create quantities for it
                if (!ConsignmentQuantity::where('consignment_id', $sack->id)->exists()) {
                    $kg25 = ConsignmentQuantity::create([
                        'consignment_id' => $sack->id,
                        'quantity' => 25,
                        'uom' => 'kg',
                        'quantity_label' => '25 Kg',
                        'net_weight' => 25,
                        'sort_order' => 1,
                        'is_active' => true,
                    ]);
                    $kg50 = ConsignmentQuantity::create([
                        'consignment_id' => $sack->id,
                        'quantity' => 50,
                        'uom' => 'kg',
                        'quantity_label' => '50 Kg',
                        'net_weight' => 50,
                        'sort_order' => 2,
                        'is_active' => true,
                    ]);
                }
            }

            if (!$maharashtra || !$grains) {
                $this->command->error('Critical master data (states, categories) missing. Please ensure all seeders run properly.');
                return;
            }
        }        // 1. Basmati Rice - Premium Quality
        $this->command->info('Creating Product 1: Basmati Rice...');
        $product1 = Product::create([
            'trader_id' => $seller->id,
            'category_id' => $grains->id,
            'sub_category_id' => null,
            'product_name' => '1121 Golden Sella Basmati Rice',
            'product_code' => 'RICE-BS-1121',
            'description' => 'Premium quality 1121 Golden Sella Basmati Rice with extra-long grains, aged for perfect aroma and taste. Ideal for biryani and special occasions. Sourced directly from Punjab farmers.',
            'short_description' => 'Premium 1121 Basmati Rice - Extra Long Grain',
            'hsn_code' => '10063020',
            'format_type' => 'regular',
            'base_price' => 85.00,
            'tax_rate' => 5.00,
            'applicable_tax' => 4.25,
            'is_active' => true,
            'featured' => true,
            'is_approved' => true,
            'approval_status' => 1,
            'approval_remarks' => 'Excellent quality product approved',
            'min_order_quantity' => 100,
            'max_order_quantity' => 10000,
            'image_primary' => 'products/basmati_rice_primary.jpg',
            'image_gallery' => json_encode([
                'products/basmati_rice_1.jpg',
                'products/basmati_rice_2.jpg',
                'products/basmati_rice_3.jpg'
            ]),
            'meta_title' => '1121 Golden Sella Basmati Rice - Premium Quality',
            'meta_description' => 'Buy premium 1121 Basmati Rice online. Extra-long grain, aged rice perfect for biryani.',
            'slug' => Str::slug('1121 Golden Sella Basmati Rice'),
            'created_by' => $seller->id,
            'created_by_type' => 'trader',
            'approved_by' => 1,
            'approved_at' => now(),
            'expires_at' => now()->addMonths(3),
            'dispatch_country' => 'India',
            'dispatch_state_id' => $maharashtra->id,
            'dispatch_city' => 'Mumbai',
            'supply_area' => 'Maharashtra, Gujarat, Karnataka',
            'origin_of_commodity' => 'Punjab, India',
            'grade' => 'Grade A',
            'variety' => '1121 Golden Sella',
            'brand_trademark' => 'Premium Select',
            'commodity_specification' => 'Extra-long grain, aged rice with high aroma. Minimum 8.3mm length. Moisture content < 14%.',
            'shelf_life' => '12 months',
            'quality_standards' => json_encode(['ISO 9001:2015', 'FSSAI Certified', 'Export Quality']),
            'return_goods_policy' => 'Returns accepted within 7 days if product quality not as described',
            'track_inventory' => true,
            'quotation_validity_period' => 30,
            'transport_charges_type' => 'negotiable',
            'packaging_charges_included' => true,
            'loading_unloading_included' => false,
            'delivery_terms' => 'ex_warehouse',
            'insurance_type' => 'optional',
            'insurance_charges_type' => 'percentage',
        ]);

        // Create inventory for Basmati Rice
        if ($kg25 && $sack) {
            $this->createInventory($product1, $sack, $kg25, 100, 85.00, 'regular');
        }
        if ($kg50 && $bag) {
            $this->createInventory($product1, $bag, $kg50, 50, 850.00, 'regular');
        }
        if ($kg100 && $bag) {
            $this->createInventory($product1, $bag, $kg100, 10, 8500.00, 'regular');
        }

        // 2. Organic Turmeric Powder
        $this->command->info('Creating Product 2: Organic Turmeric Powder...');
        $product2 = Product::create([
            'trader_id' => $seller->id,
            'category_id' => $spices->id,
            'product_name' => 'Organic Turmeric Powder - Salem Variety',
            'product_code' => 'SPICE-TUR-ORG',
            'description' => 'Pure organic turmeric powder from Salem region, known for high curcumin content. Chemical-free, naturally grown, and sun-dried to retain maximum nutritional value. Perfect for cooking and medicinal use.',
            'short_description' => 'Organic Turmeric - High Curcumin Content',
            'hsn_code' => '09103020',
            'format_type' => 'mandi',
            'base_price' => 180.00,
            'tax_rate' => 5.00,
            'applicable_tax' => 9.00,
            'is_active' => true,
            'featured' => true,
            'is_approved' => true,
            'approval_status' => 1,
            'min_order_quantity' => 25,
            'max_order_quantity' => 5000,
            'image_primary' => 'products/turmeric_powder_primary.jpg',
            'image_gallery' => json_encode([
                'products/turmeric_1.jpg',
                'products/turmeric_2.jpg'
            ]),
            'slug' => Str::slug('Organic Turmeric Powder Salem Variety'),
            'created_by' => $seller->id,
            'created_by_type' => 'trader',
            'approved_by' => 1,
            'approved_at' => now(),
            'expires_at' => now()->addMonths(2),
            'dispatch_country' => 'India',
            'dispatch_state_id' => $maharashtra->id,
            'dispatch_city' => 'Nashik',
            'supply_area' => 'Maharashtra, Gujarat (Salem region)',
            'origin_of_commodity' => 'Salem, Tamil Nadu, India',
            'grade' => 'Premium',
            'variety' => 'Salem Variety',
            'commodity_specification' => 'High curcumin content (3-5%). Organic certified. Sun-dried and finely ground.',
            'shelf_life' => '18 months',
            'quality_standards' => json_encode(['Organic Certified', 'FSSAI Certified', 'High Curcumin']),
            'return_goods_policy' => 'Lab test reports available on request. Returns accepted for quality issues.',
            'track_inventory' => true,
            'quotation_validity_period' => 30,
            'transport_charges_type' => 'negotiable',
            'packaging_charges_included' => true,
            'loading_unloading_included' => false,
            'delivery_terms' => 'ex_warehouse',
            'insurance_type' => 'optional',
            'insurance_charges_type' => 'percentage',
        ]);

        // Create inventory for Turmeric (Mandi format)
        if ($kg25 && $sack) {
            $this->createInventory($product2, $sack, $kg25, 200, 180.00, 'mandi', 5, 8, 10, 12);
        }
        if ($kg50 && $bag) {
            $this->createInventory($product2, $bag, $kg50, 75, 1800.00, 'mandi', 50, 80, 100, 120);
        }

        // 3. Toor Dal (Arhar Dal)
        $this->command->info('Creating Product 3: Toor Dal...');
        $product3 = Product::create([
            'trader_id' => $seller->id,
            'category_id' => $pulses->id,
            'product_name' => 'Premium Toor Dal - Unpolished',
            'product_code' => 'PULSE-TOOR-001',
            'description' => 'Unpolished Toor Dal (Arhar Dal) rich in protein and essential nutrients. Directly sourced from Maharashtra farmers. No artificial polishing or oil coating, retaining natural goodness.',
            'short_description' => 'Unpolished Toor Dal - High Protein',
            'hsn_code' => '07132000',
            'format_type' => 'regular',
            'base_price' => 95.00,
            'tax_rate' => 0.00,
            'applicable_tax' => 0.00,
            'is_active' => true,
            'featured' => false,
            'is_approved' => true,
            'approval_status' => 1,
            'min_order_quantity' => 50,
            'max_order_quantity' => 10000,
            'image_primary' => 'products/toor_dal_primary.jpg',
            'image_gallery' => json_encode([
                'products/toor_dal_1.jpg'
            ]),
            'slug' => Str::slug('Premium Toor Dal Unpolished'),
            'created_by' => $seller->id,
            'created_by_type' => 'trader',
            'approved_by' => 1,
            'approved_at' => now(),
            'expires_at' => now()->addMonths(3),
            'dispatch_country' => 'India',
            'dispatch_state_id' => $maharashtra->id,

            'supply_states' => json_encode([$maharashtra->id, $karnataka->id]),
            'delivery_time' => '2-4 business days',
            'minimum_order' => '50 kg',
            'grade' => 'Grade A',
            'variety' => 'Maharashtra Variety',
            'country_of_origin' => 'India',
            'quality_standards' => json_encode(['FSSAI Certified', 'Unpolished', 'No Chemicals']),
            'packaging_type' => 'PP Bags',
            'shelf_life' => '12 months',
            'payment_terms' => 'Net banking / UPI accepted',
            'sample_availability' => true,
            'track_inventory' => true,
        ]);

        // Create inventory for Toor Dal
        if ($kg25 && $sack) {
            $this->createInventory($product3, $sack, $kg25, 300, 95.00, 'regular');
        }
        if ($kg50 && $bag) {
            $this->createInventory($product3, $bag, $kg50, 100, 950.00, 'regular');
        }

        // 4. Groundnut Oil (Peanut Oil)
        $this->command->info('Creating Product 4: Groundnut Oil...');
        if ($oilseeds) {
            $product4 = Product::create([
                'trader_id' => $seller->id,
                'category_id' => $oilseeds->id,
                'product_name' => 'Cold-Pressed Groundnut Oil',
                'product_code' => 'OIL-GND-CP',
                'description' => 'Pure cold-pressed groundnut oil extracted from premium quality peanuts. Chemical-free processing retains natural flavor and nutrients. Ideal for cooking, frying, and salad dressings.',
                'short_description' => 'Cold-Pressed Groundnut Oil - Chemical Free',
                'hsn_code' => '15081000',
                'format_type' => 'regular',
                'base_price' => 165.00,
                'tax_rate' => 5.00,
                'applicable_tax' => 8.25,
                'is_active' => true,
                'featured' => true,
                'is_approved' => true,
                'approval_status' => 1,
                'min_order_quantity' => 20,
                'max_order_quantity' => 2000,
                'image_primary' => 'products/groundnut_oil_primary.jpg',
                'image_gallery' => json_encode([
                    'products/groundnut_oil_1.jpg',
                    'products/groundnut_oil_2.jpg'
                ]),
                'slug' => Str::slug('Cold-Pressed Groundnut Oil'),
                'created_by' => $seller->id,
                'created_by_type' => 'trader',
                'approved_by' => 1,
                'approved_at' => now(),
                'expires_at' => now()->addMonths(2),
                'dispatch_country' => 'India',
                'dispatch_state_id' => $maharashtra->id,

                'supply_states' => json_encode([$maharashtra->id, $gujarat->id]),
                'delivery_time' => '3-5 business days',
                'minimum_order' => '20 liters',
                'grade' => 'Premium',
                'variety' => 'Cold-Pressed',
                'country_of_origin' => 'India',
                'quality_standards' => json_encode(['FSSAI Certified', 'Cold-Pressed', 'Chemical-Free']),
                'packaging_type' => 'Food-grade plastic containers / Tin containers',
                'shelf_life' => '6 months',
                'payment_terms' => 'Advance payment preferred',
                'sample_availability' => false,
                'track_inventory' => true,
            ]);

            // Create inventory for Groundnut Oil (in liters)
            if ($kg25 && $sack) {
                $this->createInventory($product4, $sack, $kg25, 500, 165.00, 'regular');
            }
        }

        // 5. Fresh Red Onions
        $this->command->info('Creating Product 5: Fresh Red Onions...');
        $vegetables = Category::where('category_name', 'LIKE', '%VEGETABLE%')
            ->orWhere('category_name', 'LIKE', '%ONION%')->first();
        if ($vegetables) {
            $product5 = Product::create([
                'trader_id' => $seller->id,
                'category_id' => $vegetables->id,
                'product_name' => 'Fresh Red Onions - Grade A',
                'product_code' => 'VEG-ONION-RED',
                'description' => 'Fresh Grade A quality red onions, directly sourced from farms. Firm, properly sized, and sorted. Perfect for wholesale buyers, restaurants, and retail chains.',
                'short_description' => 'Fresh Red Onions - Grade A Quality',
                'hsn_code' => '07031020',
                'format_type' => 'mandi',
                'base_price' => 25.00,
                'tax_rate' => 0.00,
                'applicable_tax' => 0.00,
                'is_active' => true,
                'featured' => false,
                'is_approved' => true,
                'approval_status' => 1,
                'min_order_quantity' => 500,
                'max_order_quantity' => 50000,
                'image_primary' => 'products/red_onion_primary.jpg',
                'image_gallery' => json_encode([
                    'products/red_onion_1.jpg'
                ]),
                'slug' => Str::slug('Fresh Red Onions Grade A'),
                'created_by' => $seller->id,
                'created_by_type' => 'trader',
                'approved_by' => 1,
                'approved_at' => now(),
                'expires_at' => now()->addDays(15), // Fresh produce
                'dispatch_country' => 'India',
                'dispatch_state_id' => $maharashtra->id,

                'supply_states' => json_encode([$maharashtra->id, $karnataka->id]),
                'delivery_time' => '1-2 business days',
                'minimum_order' => '500 kg',
                'grade' => 'Grade A',
                'variety' => 'Red Onion',
                'country_of_origin' => 'India',
                'quality_standards' => json_encode(['Fresh', 'Sorted', 'Grade A']),
                'packaging_type' => 'Mesh bags / Jute bags',
                'shelf_life' => '30 days',
                'payment_terms' => 'Cash on delivery available',
                'sample_availability' => false,
                'custom_notes' => 'Price subject to market fluctuations. Fresh stock available daily.',
                'track_inventory' => true,
            ]);

            // Create inventory for Onions (Mandi format)
            if ($kg50 && $sack) {
                $this->createInventory($product5, $sack, $kg50, 200, 250.00, 'mandi', 10, 15, 20, 25);
            }
            if ($kg100 && $bag) {
                $this->createInventory($product5, $bag, $kg100, 50, 2500.00, 'mandi', 100, 150, 200, 250);
            }
        }

        // 6. Wheat Flour (Atta)
        $this->command->info('Creating Product 6: Wheat Flour...');
        $product6 = Product::create([
            'trader_id' => $seller->id,
            'category_id' => $grains->id,
            'product_name' => 'Whole Wheat Flour (Chakki Atta)',
            'product_code' => 'FLOUR-WHT-001',
            'description' => 'Fresh stone-ground whole wheat flour (Chakki Atta) made from premium quality wheat. Rich in fiber and nutrients. Perfect for making rotis, parathas, and other Indian breads.',
            'short_description' => 'Fresh Chakki Atta - Stone Ground',
            'hsn_code' => '11010010',
            'format_type' => 'regular',
            'base_price' => 35.00,
            'tax_rate' => 5.00,
            'applicable_tax' => 1.75,
            'is_active' => true,
            'featured' => false,
            'is_approved' => true,
            'approval_status' => 1,
            'min_order_quantity' => 100,
            'max_order_quantity' => 10000,
            'image_primary' => 'products/wheat_flour_primary.jpg',
            'slug' => Str::slug('Whole Wheat Flour Chakki Atta'),
            'created_by' => $seller->id,
            'created_by_type' => 'trader',
            'approved_by' => 1,
            'approved_at' => now(),
            'expires_at' => now()->addMonths(3),
            'dispatch_country' => 'India',
            'dispatch_state_id' => $maharashtra->id,

            'supply_states' => json_encode([$maharashtra->id, $gujarat->id, $karnataka->id]),
            'delivery_time' => '3-5 business days',
            'minimum_order' => '100 kg',
            'grade' => 'Premium',
            'variety' => 'Whole Wheat',
            'country_of_origin' => 'India',
            'quality_standards' => json_encode(['FSSAI Certified', 'Fresh Ground', 'No Additives']),
            'packaging_type' => 'PP Bags',
            'shelf_life' => '3 months',
            'payment_terms' => 'Advance payment or COD',
            'sample_availability' => true,
            'track_inventory' => true,
        ]);

        // Create inventory for Wheat Flour
        $wheatConsignment = $bag ?? $sack ?? Consignment::first();
        if ($kg25 && $wheatConsignment) {
            $this->createInventory($product6, $wheatConsignment, $kg25, 500, 35.00, 'regular');
        }
        if ($kg50 && $wheatConsignment) {
            $this->createInventory($product6, $wheatConsignment, $kg50, 150, 350.00, 'regular');
        }

        $this->command->info('✅ Product seeding completed successfully!');
        $this->command->info('Total Products Created: 6');
        $this->command->info('  - Basmati Rice (Regular Format)');
        $this->command->info('  - Organic Turmeric (Mandi Format)');
        $this->command->info('  - Toor Dal (Regular Format)');
        $this->command->info('  - Groundnut Oil (Regular Format)');
        $this->command->info('  - Fresh Red Onions (Mandi Format)');
        $this->command->info('  - Wheat Flour (Regular Format)');
        $this->command->info('All products assigned to: ' . $seller->organization_name);
    }

    /**
     * Create inventory for product
     */
    private function createInventory(
        $product,
        $consignment,
        $uom,
        $quantity,
        $basePrice,
        $format,
        $sorting = 0,
        $packing = 0,
        $handling = 0,
        $loading = 0
    ) {
        $finalPrice = $basePrice;

        if ($format === 'mandi') {
            $finalPrice = $basePrice + $sorting + $packing + $handling + $loading;
        }

        // Get tax rate from product (if it exists) or use default
        $taxRate = $product->tax_rate ?? 5.00; // Default 5% GST

        ProductInventory::create([
            'product_id' => $product->id,
            'consignment_id' => $consignment->id,
            'consignment_quantity_id' => $uom->id,
            'net_weight' => $uom->net_weight,
            'uom' => $uom->uom,
            'cost_per_uom' => $basePrice,
            'tax_rate' => $taxRate, // Set tax rate for GST calculation
            'sorting_charges' => $format === 'mandi' ? $sorting : null,
            'packing_charges' => $format === 'mandi' ? $packing : null,
            'handling_charges' => $format === 'mandi' ? $handling : null,
            'loading_charges' => $format === 'mandi' ? $loading : null,
            'final_price' => $finalPrice,
            'available_quantity' => $quantity,
            'reserved_quantity' => 0,
            'sold_quantity' => 0,
            'is_in_stock' => true,
        ]);
    }
}
