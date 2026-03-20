<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\AdminUser;
use App\Models\Trader;
use App\Models\Product;
use App\Models\Category;
use App\Models\UnitOfMeasure;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\State;
use App\Models\Country;

class AggregatorWorkflowTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "🌱 Seeding Aggregator Workflow Test Data...\n\n";

        DB::beginTransaction();

        try {
            // 1. Create Admin User
            echo "👤 Creating admin user...\n";

            // Get India country ID
            $india = Country::where('country_code', 'IN')->first();
            if (!$india) {
                echo "   ⚠️  India country not found. Please run country seeder first.\n";
                DB::rollBack();
                return;
            }

            $admin = AdminUser::firstOrCreate(
                ['email' => 'admin@farmtradex.test'],
                [
                    'first_name' => 'Test',
                    'last_name' => 'Admin',
                    'mobile_no_cc' => $india->id,
                    'mobile_no' => '9999999999',
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'email_verified' => true,
                    'mobile_no_verified' => true,
                    'approval' => true,
                    'trading' => true,
                    'users' => true,
                    'masters' => true,
                    'payments' => true,
                    'reports' => true,
                ]
            );
            echo "   ✅ Admin: {$admin->email}\n\n";

            // 2. Get or create necessary master data
            echo "📦 Setting up master data...\n";

            $state = State::first();
            if (!$state) {
                echo "   ⚠️  No states found. Please run state seeder first.\n";
                DB::rollBack();
                return;
            }

            $category = Category::firstOrCreate(
                ['category_name' => 'Grains & Cereals'],
                [
                    'category_slug' => 'grains-cereals',
                    'description' => 'Agricultural grains and cereals',
                    'active' => true,
                ]
            );

            $uom = UnitOfMeasure::firstOrCreate(
                ['unit_symbol' => 'KG'],
                [
                    'unit_name' => 'Kilogram',
                    'unit_type' => UnitOfMeasure::TYPE_WEIGHT,
                    'active' => true,
                ]
            );
            echo "   ✅ Category and UOM ready\n\n";

            // 3. Create Seller Traders
            echo "🏪 Creating seller traders...\n";
            $sellers = [];
            $sellerData = [
                [
                    'trader_name' => 'Maharashtra Grain Suppliers',
                    'organization_name' => 'Maharashtra Grain Suppliers Pvt Ltd',
                    'first_name' => 'Rajesh',
                    'last_name' => 'Sharma',
                    'email' => 'seller1@farmtradex.test',
                    'mobile_no' => '9876543210',
                ],
                [
                    'trader_name' => 'Punjab Agricultural Co-op',
                    'organization_name' => 'Punjab Agricultural Cooperative Society',
                    'first_name' => 'Gurpreet',
                    'last_name' => 'Singh',
                    'email' => 'seller2@farmtradex.test',
                    'mobile_no' => '9876543211',
                ],
                [
                    'trader_name' => 'Karnataka Spice Traders',
                    'organization_name' => 'Karnataka Spice Trading Company',
                    'first_name' => 'Suresh',
                    'last_name' => 'Kumar',
                    'email' => 'seller3@farmtradex.test',
                    'mobile_no' => '9876543212',
                ],
            ];

            foreach ($sellerData as $index => $data) {
                $seller = Trader::firstOrCreate(
                    ['email' => $data['email']],
                    array_merge($data, [
                        'trader_id' => 'TR' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                        'password' => Hash::make('password'),
                        'mobile_no_cc' => $india->id,
                        'user_type' => Trader::TYPE_SELLER,
                        'is_approved' => true,
                        'is_active' => true,
                        'profile_status' => 5, // Approved
                        'email_verified' => true,
                        'mobile_no_verified' => true,
                        'email_verified_at' => now(),
                        'mobile_verified_at' => now(),
                        'approved_at' => now(),
                        'approved_by' => $admin->id,
                    ])
                );
                $sellers[] = $seller;
                echo "   ✅ Seller: {$seller->trader_name} ({$seller->email})\n";
            }
            echo "\n";

            // 4. Create Buyer Traders
            echo "🛒 Creating buyer traders...\n";
            $buyers = [];
            $buyerData = [
                [
                    'trader_name' => 'Bangalore Wholesale Market',
                    'organization_name' => 'Bangalore Wholesale Market Ltd',
                    'first_name' => 'Anand',
                    'last_name' => 'Reddy',
                    'email' => 'buyer1@farmtradex.test',
                    'mobile_no' => '9876543220',
                ],
                [
                    'trader_name' => 'Delhi Food Distributors',
                    'organization_name' => 'Delhi Food Distribution Network',
                    'first_name' => 'Amit',
                    'last_name' => 'Verma',
                    'email' => 'buyer2@farmtradex.test',
                    'mobile_no' => '9876543221',
                ],
                [
                    'trader_name' => 'Mumbai Grain Merchants',
                    'organization_name' => 'Mumbai Grain Merchants Association',
                    'first_name' => 'Sanjay',
                    'last_name' => 'Patel',
                    'email' => 'buyer3@farmtradex.test',
                    'mobile_no' => '9876543222',
                ],
            ];

            foreach ($buyerData as $index => $data) {
                $buyer = Trader::firstOrCreate(
                    ['email' => $data['email']],
                    array_merge($data, [
                        'trader_id' => 'TR' . str_pad($index + 10, 6, '0', STR_PAD_LEFT),
                        'password' => Hash::make('password'),
                        'mobile_no_cc' => $india->id,
                        'user_type' => Trader::TYPE_BUYER,
                        'is_approved' => true,
                        'is_active' => true,
                        'profile_status' => 5, // Approved
                        'email_verified' => true,
                        'mobile_no_verified' => true,
                        'email_verified_at' => now(),
                        'mobile_verified_at' => now(),
                        'approved_at' => now(),
                        'approved_by' => $admin->id,
                    ])
                );
                $buyers[] = $buyer;
                echo "   ✅ Buyer: {$buyer->trader_name} ({$buyer->email})\n";
            }
            echo "\n";

            // 5. Create Products
            echo "📦 Creating products...\n";
            $products = [];
            $productData = [
                ['name' => 'Premium Basmati Rice', 'seller_index' => 0, 'price' => 850],
                ['name' => 'Organic Wheat Flour', 'seller_index' => 0, 'price' => 420],
                ['name' => 'Yellow Maize', 'seller_index' => 1, 'price' => 180],
                ['name' => 'Red Jowar', 'seller_index' => 1, 'price' => 320],
                ['name' => 'Green Moong Dal', 'seller_index' => 2, 'price' => 950],
                ['name' => 'Toor Dal', 'seller_index' => 2, 'price' => 880],
                ['name' => 'Black Pepper', 'seller_index' => 2, 'price' => 6500],
                ['name' => 'Turmeric Powder', 'seller_index' => 2, 'price' => 2200],
                ['name' => 'Sunflower Oil', 'seller_index' => 1, 'price' => 1450],
                ['name' => 'Groundnut Oil', 'seller_index' => 0, 'price' => 1620],
            ];

            foreach ($productData as $index => $data) {
                $seller = $sellers[$data['seller_index']];
                $product = Product::firstOrCreate(
                    [
                        'product_code' => 'PRD' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                    ],
                    [
                        'product_name' => $data['name'],
                        'slug' => \Illuminate\Support\Str::slug($data['name']),
                        'trader_id' => $seller->id,
                        'category_id' => $category->id,
                        'base_price' => $data['price'],
                        'min_order_quantity' => 100,
                        'max_order_quantity' => 10000,
                        'is_active' => true,
                        'is_approved' => true,
                        'approval_status' => 1,
                        'approved_by' => $admin->id,
                        'approved_at' => now(),
                        'created_by' => $seller->id,
                        'created_by_type' => 'trader',
                        'quotation_validity_period' => 30,
                    ]
                );
                $products[] = $product;
                echo "   ✅ Product: {$product->product_name} by {$seller->trader_name}\n";
            }
            echo "\n";

            // 6. Create Test Orders
            echo "📋 Creating test orders...\n";

            // Order 1: Pending Admin Confirmation (buyer1)
            $order1 = Order::create([
                'order_number' => 'ORD' . now()->format('Ymd') . '001',
                'buyer_id' => $buyers[0]->id,
                'order_date' => now()->subDays(2)->toDateString(),
                'buyer_details' => [
                    'name' => $buyers[0]->trader_name,
                    'firm' => $buyers[0]->organization_name,
                    'email' => $buyers[0]->email,
                    'mobile' => $buyers[0]->mobile_no,
                ],
                'billing_address' => [
                    'address' => '123 Market Road',
                    'city' => 'Bangalore',
                    'state' => 'Karnataka',
                    'pincode' => '560001',
                ],
                'shipping_address' => [
                    'address' => '123 Market Road',
                    'city' => 'Bangalore',
                    'state' => 'Karnataka',
                    'pincode' => '560001',
                ],
                'subtotal' => 168500.00,
                'tax_amount' => 16850.00,
                'total_amount' => 185350.00,
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'admin_confirmed' => false,
                'split_to_traders' => false,
                'created_at' => now()->subDays(2),
            ]);

            // TODO: Add OrderItems once product_inventory is set up
            // OrderItem::create([...]);

            echo "   ✅ Order 1: {$order1->order_number} - Pending admin confirmation\n";

            // Order 2: Admin Confirmed, Awaiting Payment & Split (buyer2)
            $order2 = Order::create([
                'order_number' => 'ORD' . now()->format('Ymd') . '002',
                'buyer_id' => $buyers[1]->id,
                'order_date' => now()->subDays(3)->toDateString(),
                'buyer_details' => [
                    'name' => $buyers[1]->trader_name,
                    'firm' => $buyers[1]->organization_name,
                    'email' => $buyers[1]->email,
                    'mobile' => $buyers[1]->mobile_no,
                ],
                'billing_address' => [
                    'address' => '456 Trade Center',
                    'city' => 'Delhi',
                    'state' => 'Delhi',
                    'pincode' => '110001',
                ],
                'shipping_address' => [
                    'address' => '456 Trade Center',
                    'city' => 'Delhi',
                    'state' => 'Delhi',
                    'pincode' => '110001',
                ],
                'subtotal' => 258000.00,
                'tax_amount' => 25800.00,
                'total_amount' => 283800.00,
                'payment_status' => 'pending',
                'order_status' => 'confirmed',
                'admin_confirmed' => true,
                'admin_confirmed_by' => $admin->id,
                'admin_confirmed_at' => now()->subDay(),
                'split_to_traders' => false,
                'created_at' => now()->subDays(3),
            ]);

            // TODO: Add OrderItems once product_inventory is set up

            echo "   ✅ Order 2: {$order2->order_number} - Admin confirmed, awaiting payment\n";

            // Order 3: Paid, Ready to Split (buyer3)
            $order3 = Order::create([
                'order_number' => 'ORD' . now()->format('Ymd') . '003',
                'buyer_id' => $buyers[2]->id,
                'order_date' => now()->subDays(4)->toDateString(),
                'buyer_details' => [
                    'name' => $buyers[2]->trader_name,
                    'firm' => $buyers[2]->organization_name,
                    'email' => $buyers[2]->email,
                    'mobile' => $buyers[2]->mobile_no,
                ],
                'billing_address' => [
                    'address' => '789 Commerce Street',
                    'city' => 'Mumbai',
                    'state' => 'Maharashtra',
                    'pincode' => '400001',
                ],
                'shipping_address' => [
                    'address' => '789 Commerce Street',
                    'city' => 'Mumbai',
                    'state' => 'Maharashtra',
                    'pincode' => '400001',
                ],
                'subtotal' => 145000.00,
                'tax_amount' => 14500.00,
                'total_amount' => 159500.00,
                'payment_status' => 'paid',
                'order_status' => 'confirmed',
                'payment_method' => 'bank_transfer',
                'transaction_id' => 'TXN123456789',
                'paid_amount' => 159500.00,
                'paid_at' => now()->subHours(6),
                'admin_confirmed' => true,
                'admin_confirmed_by' => $admin->id,
                'admin_confirmed_at' => now()->subDays(2),
                'split_to_traders' => false,
                'created_at' => now()->subDays(4),
            ]);

            // TODO: Add OrderItems once product_inventory is set up

            echo "   ✅ Order 3: {$order3->order_number} - Paid, ready to split to traders\n";

            DB::commit();

            echo "\n";
            echo "========================================\n";
            echo "✅ Test Data Seeded Successfully!\n";
            echo "========================================\n\n";

            echo "📊 Summary:\n";
            echo "   • Admin Users: 1\n";
            echo "   • Seller Traders: " . count($sellers) . "\n";
            echo "   • Buyer Traders: " . count($buyers) . "\n";
            echo "   • Products: " . count($products) . "\n";
            echo "   • Test Orders: 3\n\n";

            echo "🔐 Login Credentials (all passwords: 'password'):\n";
            echo "   Admin: admin@farmtradex.test\n";
            echo "   Seller 1: seller1@farmtradex.test (Maharashtra Grain)\n";
            echo "   Seller 2: seller2@farmtradex.test (Punjab Agri)\n";
            echo "   Seller 3: seller3@farmtradex.test (Karnataka Spice)\n";
            echo "   Buyer 1: buyer1@farmtradex.test (Bangalore Wholesale)\n";
            echo "   Buyer 2: buyer2@farmtradex.test (Delhi Food)\n";
            echo "   Buyer 3: buyer3@farmtradex.test (Mumbai Grain)\n\n";

            echo "📝 Test Orders:\n";
            echo "   Order 1: Pending admin confirmation\n";
            echo "   Order 2: Admin confirmed, awaiting payment details\n";
            echo "   Order 3: Paid, ready to split to traders\n\n";

            echo "📖 Refer to AGGREGATOR_TESTING_GUIDE.md for complete testing procedures.\n\n";

        } catch (\Exception $e) {
            DB::rollBack();
            echo "\n❌ Error: " . $e->getMessage() . "\n";
            echo "   File: " . $e->getFile() . "\n";
            echo "   Line: " . $e->getLine() . "\n\n";
            throw $e;
        }
    }
}
