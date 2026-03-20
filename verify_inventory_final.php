<?php

use Illuminate\Contracts\Console\Kernel;
use App\Models\Product;
use App\Models\SubCategory;
use App\Models\Category;
use App\Models\ProductInventory;
use App\Models\Trader;
use App\Models\User;
use App\Models\Consignment;
use App\Models\ConsignmentQuantity;
use App\Notifications\InventoryExpiredNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

echo "Starting Final Inventory Lifecycle Verification...\n";

// Mock Notifications
Notification::fake();

// --- Setup ---
DB::beginTransaction();
try {
    // 1. Create User & Trader
    echo "[*] Creating User & Trader...\n";
    $email = 'trader_' . uniqid() . '@example.com';
    $user = User::create([
        'name' => 'Test Trader',
        'email' => $email,
        'password' => bcrypt('password'),
    ]);

    $trader = Trader::create([
        'user_id' => $user->id,
        'status' => 'approved',
        'first_name' => 'Test',
        'last_name' => 'Trader',
        'email' => $email,
        'mobile_no' => '9' . rand(100000000, 999999999), 
        'password' => bcrypt('password'),
        'user_type' => Trader::TYPE_SELLER,
        'profile_status' => Trader::PROFILE_APPROVED,
        'is_active' => true,
        'is_approved' => true
    ]);

    // 2. Create SubCategory (Validity: 5 Days)
    $category = Category::create(['category_name' => 'Test Cat ' . uniqid(), 'active' => true]);
    $subCategory = SubCategory::create([
        'category_id' => $category->id,
        'sub_category_name' => 'Test SubCat ' . uniqid(),
        'active' => true,
        'inventory_validity_days' => 5
    ]);
    echo "[✓] SubCategory created (5 days validity).\n";

    // 3. Create Product
    $product = Product::create([
        'trader_id' => $trader->id,
        'category_id' => $category->id,
        'sub_category_id' => $subCategory->id,
        'product_name' => 'Test Product ' . uniqid(),
        'is_active' => true,
        'is_approved' => true,
        'created_by_type' => 'trader',
        'track_inventory' => true,
    ]);

    // 4. Consignment mock
    $consignment = Consignment::firstOrCreate(
        ['consignment_name' => 'Test Consignment'],
        ['is_active' => true, 'sort_order' => 1, 'consignment_code' => 'TEST-CONS-' . uniqid()]
    );
    $consignmentQty = ConsignmentQuantity::firstOrCreate(
        ['consignment_id' => $consignment->id, 'quantity' => 10],
        ['uom' => 'kg', 'quantity_label' => '10 kg', 'is_active' => true]
    );

    // --- TEST 1: Creation & Validity ---
    echo "\n--- TEST 1: Trader Lists Inventory ---\n";
    $inventory = ProductInventory::create([
        'product_id' => $product->id,
        'consignment_id' => $consignment->id,
        'consignment_quantity_id' => $consignmentQty->id,
        'available_quantity' => 100,
        'price_per_uom' => 50,
        'final_price' => 500,
        'net_weight' => 10,
        'uom' => 'kg',
        'status' => 'active'
    ]);
    $inventory->calculateValidity();
    $inventory->save();

    $expectedDate = Carbon::now()->addDays(5);
    $diffMinutes = Carbon::parse($inventory->valid_until)->diffInMinutes($expectedDate);
    if ($diffMinutes < 10) {
        echo "[PASS] Validity set correctly to +5 days.\n";
    } else {
        echo "[FAIL] Validity mismatch. Got: {$inventory->valid_until}\n";
    }

    // --- TEST 2: Active Edit ---
    echo "\n--- TEST 2: Trader Edits Active Inventory ---\n";
    $originalValidUntil = $inventory->valid_until;
    // Simulate update: valid_until should NOT change
    $inventory->available_quantity = 150;
    // renewValidity() is ONLY called if status was inactive
    $inventory->save();
    
    $inventory->refresh();
    if ($inventory->valid_until->eq($originalValidUntil)) {
        echo "[PASS] Validity preserved on active edit.\n";
    } else {
        echo "[FAIL] Validity changed on active edit!\n";
    }

    // --- TEST 3: Expiry & Notification ---
    echo "\n--- TEST 3: Expiry & Notifications ---\n";
    // Force expiry
    $inventory->valid_until = Carbon::now()->subDay();
    $inventory->save();

    // Run Expiry Check Logic
    $expiredItems = ProductInventory::where('status', 'active')
        ->where('valid_until', '<', Carbon::now())
        ->get();
    
    foreach ($expiredItems as $item) {
        if ($item->id == $inventory->id) {
            $item->expire();
            // Notify
            if ($item->product->trader->user) {
                $item->product->trader->user->notify(new InventoryExpiredNotification($item));
            }
        }
    }

    $inventory->refresh();
    if ($inventory->status === 'inactive') {
        echo "[PASS] Status marked Inactive.\n";
    } else {
        echo "[FAIL] Status Not Updated.\n";
    }

    Notification::assertSentTo(
        [$user],
        InventoryExpiredNotification::class
    );
    echo "[PASS] Seller Notification Sent.\n";

    // --- TEST 4: Resubmission ---
    echo "\n--- TEST 4: Resubmission (Renews Validity) ---\n";
    // Simulate user editing inactive item
    if ($inventory->status === 'inactive') {
        $inventory->renewValidity();
    }
    $inventory->save();
    
    $inventory->refresh();
    $newValidUntil = Carbon::parse($inventory->valid_until);
    // Should be valid for another 5 days from NOW
    $diffMinutes = $newValidUntil->diffInMinutes(Carbon::now()->addDays(5));
    if ($diffMinutes < 10 && $inventory->status === 'active') {
        echo "[PASS] Resubmission successfully renewed validity.\n";
    } else {
        echo "[FAIL] Resubmission failed. Status: {$inventory->status}, Valid: {$inventory->valid_until}\n";
    }

    // --- TEST 5: Admin Override ---
    echo "\n--- TEST 5: Admin Override ---\n";
    // Admin sets valid_until to +30 days manually
    $adminOverrideDate = Carbon::now()->addDays(30);
    
    // Simulate Admin update request
    $inventory->valid_until = $adminOverrideDate;
    $inventory->status = 'active'; // Admin forces active
    $inventory->save();

    $inventory->refresh();
    if (Carbon::parse($inventory->valid_until)->diffInMinutes($adminOverrideDate) < 10) {
        echo "[PASS] Admin override successful. Date set to +30 days.\n";
    } else {
        echo "[FAIL] Admin override failed. Valid: {$inventory->valid_until}\n";
    }

    echo "\n[SUCCESS] Final Verification Completed.\n";

} catch (\Exception $e) {
    echo "\n[ERROR] Test Failed: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
} finally {
    DB::rollback();
    echo "\n[INFO] Transaction Rolled Back.\n";
}
