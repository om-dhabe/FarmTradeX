<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\ProvisionalPO;
use App\Models\ProvisionalPOItem;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Trader;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates comprehensive test data for order processing flow:
     * - Provisional POs (pending payment)
     * - Confirmed Orders (paid)
     * - Order Items with different traders/suppliers
     * - Order Status History
     * - Various order statuses for testing admin workflows
     */
    public function run(): void
    {
        $this->command->info('Seeding orders, provisional POs, and related data...');

        // Get traders (buyers and sellers)
        $buyers = Trader::where('user_type', Trader::TYPE_BUYER)
            ->where('is_approved', true)
            ->limit(5)
            ->get();

        $sellers = Trader::where('user_type', Trader::TYPE_SELLER)
            ->where('is_approved', true)
            ->limit(5)
            ->get();

        if ($buyers->isEmpty() || $sellers->isEmpty()) {
            $this->command->warn('No approved buyers or sellers found. Run TraderSeeder first.');
            return;
        }

        // Get products with inventory
        $inventoryItems = ProductInventory::with(['product', 'consignment', 'consignmentQuantity'])
            ->where('is_in_stock', true)
            ->where('available_quantity', '>', 0)
            ->limit(20)
            ->get();

        if ($inventoryItems->isEmpty()) {
            $this->command->warn('No inventory items found. Run ProductSeeder first.');
            return;
        }

        DB::beginTransaction();

        try {
            // Scenario 1: Provisional PO - Pending Payment (expires in 8 hours)
            $this->createProvisionalPO($buyers[0], $sellers->take(2), $inventoryItems->take(3), 'pending');

            // Scenario 2: Provisional PO - Expired (created 2 days ago)
            $this->createProvisionalPO($buyers->get(0), $sellers->take(2), $inventoryItems->skip(3)->take(2), 'expired');

            // Scenario 3: Confirmed Order - Payment Received, Pending Confirmation
            $order1 = $this->createConfirmedOrder($buyers->get(0), $sellers->take(2), $inventoryItems->take(3), 'pending');
            $this->command->info("✓ Created Order: {$order1->order_number} - Status: pending");

            // Scenario 4: Confirmed Order - Processing (admin confirmed)
            $order2 = $this->createConfirmedOrder($buyers->get(0), $sellers->skip(1)->take(2), $inventoryItems->skip(4)->take(3), 'confirmed');
            $this->command->info("✓ Created Order: {$order2->order_number} - Status: confirmed");

            // Scenario 5: Order - Shipped (split to traders)
            $order3 = $this->createConfirmedOrder($buyers->get(0), $sellers->take(2), $inventoryItems->skip(7)->take(4), 'processing');
            $this->updateOrderToShipped($order3);
            $this->command->info("✓ Created Order: {$order3->order_number} - Status: processing (items shipped)");

            // If we have more buyers, create more orders
            if ($buyers->count() > 1) {
                // Scenario 6: Order - Delivered
                $order4 = $this->createConfirmedOrder($buyers->get(0), $sellers->take(2), $inventoryItems->skip(11)->take(2), 'delivered');
                $this->command->info("✓ Created Order: {$order4->order_number} - Status: delivered");
            }

            DB::commit();
            $this->command->info('✅ Order seeding completed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Order seeding failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create a provisional PO (before payment)
     */
    private function createProvisionalPO($buyer, $sellers, $inventoryItems, $status = 'pending')
    {
        $isExpired = $status === 'expired';
        $createdAt = $isExpired ? Carbon::now()->subDays(2) : Carbon::now();
        $expiresAt = $createdAt->copy()->addHours(8);

        $provisionalPo = ProvisionalPo::create([
            'po_number' => 'PO-' . strtoupper(uniqid()),
            'buyer_id' => $buyer->id,
            'po_date' => $createdAt->toDateString(),
            'buyer_details' => json_encode([
                'name' => $buyer->trader_name,
                'firm' => $buyer->firm_name,
                'contact' => $buyer->mobile,
                'email' => $buyer->email,
            ]),
            'billing_address' => json_encode([
                'address' => $buyer->address ?? '123 Business Street',
                'city' => $buyer->city ?? 'Mumbai',
                'state' => $buyer->state ?? 'Maharashtra',
                'pincode' => $buyer->pincode ?? '400001',
            ]),
            'shipping_address' => json_encode([
                'address' => $buyer->address ?? '123 Business Street',
                'city' => $buyer->city ?? 'Mumbai',
                'state' => $buyer->state ?? 'Maharashtra',
                'pincode' => $buyer->pincode ?? '400001',
            ]),
            'statutory_details' => json_encode([
                'gst_number' => $buyer->gst_number,
                'pan' => $buyer->pan_number,
            ]),
            'subtotal' => 0,
            'tax_amount' => 0,
            'total_amount' => 0,
            'status' => $isExpired ? 4 : 1, // 1=Pending, 4=Expired
            'remarks' => $isExpired ? 'PO expired - payment not received within 8 hours' : 'Awaiting payment',
            'expires_at' => $expiresAt,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        // Add items from different sellers
        $subtotal = 0;
        $taxAmount = 0;

        foreach ($inventoryItems as $index => $inventory) {
            $seller = $sellers->get($index % $sellers->count());
            if (!$seller) {
                $seller = $sellers->first(); // Fallback to first seller
            }
            $quantity = rand(10, 50);
            $unitPrice = (float) $inventory->price_per_uom;
            $itemSubtotal = $quantity * $unitPrice;
            $taxRate = (float) $inventory->tax_rate;
            $itemTax = $itemSubtotal * ($taxRate / 100);
            $itemTotal = $itemSubtotal + $itemTax;

            ProvisionalPoItem::create([
                'provisional_po_id' => $provisionalPo->id,
                'trader_id' => $seller->id,
                'product_id' => $inventory->product_id,
                'inventory_id' => $inventory->id,
                'product_name' => $inventory->product->product_name,
                'product_code' => $inventory->product->product_code,
                'product_specifications' => json_encode([
                    'hsn_code' => $inventory->product->hsn_code,
                    'category' => $inventory->product->category->category_name ?? 'N/A',
                ]),
                'inventory_display_name' => $inventory->quantity_label ?? 'Standard Pack',
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $itemSubtotal,
                'tax_rate' => $taxRate,
                'tax_amount' => $itemTax,
                'total' => $itemTotal,
                'trader_details' => json_encode([
                    'name' => $seller->trader_name,
                    'firm' => $seller->firm_name,
                    'gst' => $seller->gst_number,
                ]),
            ]);

            $subtotal += $itemSubtotal;
            $taxAmount += $itemTax;
        }

        // Update totals
        $provisionalPo->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $subtotal + $taxAmount,
        ]);

        $this->command->info("✓ Created Provisional PO: {$provisionalPo->po_number} - Status: " . ($isExpired ? 'expired' : 'pending payment'));

        return $provisionalPo;
    }

    /**
     * Create a confirmed order (after payment)
     */
    private function createConfirmedOrder($buyer, $sellers, $inventoryItems, $orderStatus = 'pending')
    {
        // Create provisional PO first
        $provisionalPo = $this->createProvisionalPO($buyer, $sellers, $inventoryItems, 'paid');

        // Create order
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'buyer_id' => $buyer->id,
            'provisional_po_id' => $provisionalPo->id,
            'order_date' => Carbon::now()->toDateString(),
            'buyer_details' => $provisionalPo->buyer_details,
            'billing_address' => $provisionalPo->billing_address,
            'shipping_address' => $provisionalPo->shipping_address,
            'statutory_details' => $provisionalPo->statutory_details,
            'subtotal' => $provisionalPo->subtotal,
            'tax_amount' => $provisionalPo->tax_amount,
            'shipping_charges' => 0,
            'total_amount' => $provisionalPo->total_amount,
            'payment_method' => 'bank_transfer',
            'payment_status' => 'paid',
            'paid_amount' => $provisionalPo->total_amount,
            'transaction_id' => 'TXN-' . strtoupper(uniqid()),
            'paid_at' => Carbon::now(),
            'order_status' => $orderStatus,
            'confirmed_at' => in_array($orderStatus, ['confirmed', 'processing', 'shipped', 'delivered']) ? Carbon::now() : null,
            'shipped_at' => in_array($orderStatus, ['shipped', 'delivered']) ? Carbon::now()->addDays(1) : null,
            'delivered_at' => $orderStatus === 'delivered' ? Carbon::now()->addDays(3) : null,
            'cancelled_at' => $orderStatus === 'cancelled' ? Carbon::now() : null,
            'cancellation_reason' => $orderStatus === 'cancelled' ? 'Buyer requested cancellation' : null,
        ]);

        // Link provisional PO to order
        $provisionalPo->update([
            'order_id' => $order->id,
            'status' => 2, // Paid/Converted
            'converted_at' => Carbon::now(),
        ]);

        // Create order items from provisional PO items
        $provisionalPoItems = ProvisionalPoItem::where('provisional_po_id', $provisionalPo->id)->get();

        foreach ($provisionalPoItems as $poItem) {
            $fulfillmentStatus = $this->getFulfillmentStatus($orderStatus);

            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'trader_id' => $poItem->trader_id,
                'product_id' => $poItem->product_id,
                'inventory_id' => $poItem->inventory_id,
                'product_name' => $poItem->product_name,
                'product_code' => $poItem->product_code,
                'product_specifications' => $poItem->product_specifications,
                'inventory_display_name' => $poItem->inventory_display_name,
                'quantity' => $poItem->quantity,
                'unit_price' => $poItem->unit_price,
                'subtotal' => $poItem->subtotal,
                'tax_rate' => $poItem->tax_rate,
                'tax_amount' => $poItem->tax_amount,
                'total' => $poItem->total,
                'fulfillment_status' => $fulfillmentStatus,
                'shipped_quantity' => in_array($fulfillmentStatus, ['shipped', 'delivered']) ? $poItem->quantity : 0,
                'delivered_quantity' => $fulfillmentStatus === 'delivered' ? $poItem->quantity : 0,
                'trader_details' => $poItem->trader_details,
                'tracking_number' => in_array($fulfillmentStatus, ['shipped', 'delivered']) ? 'TRK-' . strtoupper(uniqid()) : null,
                'courier_name' => in_array($fulfillmentStatus, ['shipped', 'delivered']) ? 'Blue Dart' : null,
                'shipped_at' => in_array($fulfillmentStatus, ['shipped', 'delivered']) ? Carbon::now()->addDays(1) : null,
                'delivered_at' => $fulfillmentStatus === 'delivered' ? Carbon::now()->addDays(3) : null,
            ]);

            // Reserve stock
            $inventory = ProductInventory::find($poItem->inventory_id);
            if ($inventory && $inventory->track_inventory) {
                $inventory->reserveStock($poItem->quantity);
            }
        }

        // Create status history
        $this->createStatusHistory($order, null, $orderStatus);

        return $order;
    }

    /**
     * Update order to shipped status
     */
    private function updateOrderToShipped($order)
    {
        $order->update([
            'order_status' => 'shipped',
            'shipped_at' => Carbon::now()->addDays(2),
        ]);

        // Update some items to shipped
        $items = OrderItem::where('order_id', $order->id)->get();
        foreach ($items->take(2) as $item) {
            $item->update([
                'fulfillment_status' => 'shipped',
                'shipped_quantity' => $item->quantity,
                'tracking_number' => 'TRK-' . strtoupper(uniqid()),
                'courier_name' => 'DTDC',
                'shipped_at' => Carbon::now()->addDays(2),
            ]);
        }

        $this->createStatusHistory($order, 'processing', 'shipped');
    }

    /**
     * Create order status history entry
     */
    private function createStatusHistory($order, $oldStatus, $newStatus)
    {
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => 1, // Admin user
            'changed_by_type' => 'admin',
            'notes' => $this->getStatusRemarks($newStatus),
            'created_at' => Carbon::now(),
        ]);
    }

    /**
     * Get fulfillment status based on order status
     */
    private function getFulfillmentStatus($orderStatus)
    {
        return match ($orderStatus) {
            'pending' => 'pending',
            'confirmed' => 'confirmed',
            'processing' => 'confirmed',
            'shipped' => 'shipped',
            'delivered' => 'delivered',
            'cancelled' => 'cancelled',
            default => 'pending',
        };
    }

    /**
     * Get status change remarks
     */
    private function getStatusRemarks($status)
    {
        return match ($status) {
            'pending' => 'Order received, awaiting confirmation',
            'confirmed' => 'Order confirmed by admin, notified to suppliers',
            'processing' => 'Order being processed by suppliers',
            'shipped' => 'Order items shipped to buyer',
            'delivered' => 'Order delivered successfully',
            'cancelled' => 'Order cancelled',
            default => 'Status updated',
        };
    }
}
