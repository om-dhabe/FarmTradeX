<?php

namespace Database\Seeders;

use App\Models\BuyerPaymentReceipt;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPaymentSummary;
use App\Models\SupplierPaymentRecord;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentReceiptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates payment receipts and supplier payment records for orders.
     * Implements the offline payment processing workflow from legacy system.
     */
    public function run(): void
    {
        $this->command->info('Seeding payment receipts and supplier payment records...');

        // Get orders with different statuses
        $orders = Order::with(['items', 'buyer'])
            ->whereIn('order_status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered'])
            ->get();

        if ($orders->isEmpty()) {
            $this->command->warn('No orders found. Run OrderSeeder first.');
            return;
        }

        DB::beginTransaction();

        try {
            foreach ($orders as $order) {
                // Create payment summary for order
                $this->createPaymentSummary($order);

                // Create buyer payment receipts based on order status
                if ($order->payment_status === 'paid') {
                    $this->createBuyerPaymentReceipts($order);
                }

                // Create supplier payment records
                $this->createSupplierPaymentRecords($order);
            }

            DB::commit();
            $this->command->info('✅ Payment receipt seeding completed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Payment seeding failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create payment summary for an order
     */
    private function createPaymentSummary($order)
    {
        // Calculate supplier payables
        $supplierTotals = $order->items()
            ->selectRaw('trader_id, SUM(total) as trader_total')
            ->groupBy('trader_id')
            ->get();

        $totalPayable = 0;
        $totalCommission = 0;
        $commissionRate = 2.5; // 2.5% platform commission

        foreach ($supplierTotals as $supplierTotal) {
            $orderAmount = (float) $supplierTotal->trader_total;
            $commission = $orderAmount * ($commissionRate / 100);
            $totalCommission += $commission;
            $totalPayable += ($orderAmount - $commission);
        }

        // Count paid suppliers
        $paidSuppliersCount = SupplierPaymentRecord::where('order_id', $order->id)
            ->where('payment_status', 'paid')
            ->count();

        $pendingSuppliersCount = $supplierTotals->count() - $paidSuppliersCount;

        // Determine payable status
        $payableStatus = 'pending';
        if ($paidSuppliersCount > 0 && $pendingSuppliersCount > 0) {
            $payableStatus = 'partial';
        } elseif ($paidSuppliersCount === $supplierTotals->count()) {
            $payableStatus = 'completed';
        }

        // Get total received from buyer
        $totalReceived = BuyerPaymentReceipt::where('order_id', $order->id)
            ->where('verification_status', 'verified')
            ->sum('received_amount');

        $receiptCount = BuyerPaymentReceipt::where('order_id', $order->id)->count();
        $balanceDue = $order->total_amount - $totalReceived;

        // Determine receivable status
        $receivableStatus = 'unpaid';
        if ($totalReceived > 0 && $balanceDue > 0) {
            $receivableStatus = 'partial';
        } elseif ($balanceDue <= 0) {
            $receivableStatus = 'paid';
        }
        if ($totalReceived > $order->total_amount) {
            $receivableStatus = 'overpaid';
        }

        OrderPaymentSummary::updateOrCreate(
            ['order_id' => $order->id],
            [
                'order_total' => $order->total_amount,
                'total_received' => $totalReceived,
                'balance_due' => $balanceDue,
                'receipt_count' => $receiptCount,
                'receivable_status' => $receivableStatus,
                'total_payable' => $totalPayable,
                'total_paid_to_suppliers' => 0, // Will be updated when suppliers are paid
                'supplier_balance' => $totalPayable,
                'paid_supplier_count' => $paidSuppliersCount,
                'pending_supplier_count' => $pendingSuppliersCount,
                'payable_status' => $payableStatus,
                'total_commission' => $totalCommission,
            ]
        );

        $this->command->info("  ✓ Created payment summary for Order: {$order->order_number}");
    }

    /**
     * Create buyer payment receipts
     */
    private function createBuyerPaymentReceipts($order)
    {
        // For paid orders, create 1-2 payment receipts
        $numberOfReceipts = rand(1, 2);
        $remainingAmount = (float) $order->total_amount;

        for ($i = 0; $i < $numberOfReceipts; $i++) {
            $isLastReceipt = ($i === $numberOfReceipts - 1);
            $receiptAmount = $isLastReceipt ? $remainingAmount : ($remainingAmount * rand(40, 60) / 100);

            $paymentMode = ['bank_transfer', 'neft', 'rtgs', 'upi'][rand(0, 3)];
            $verificationStatus = rand(0, 100) > 10 ? 'verified' : 'pending'; // 90% verified

            BuyerPaymentReceipt::create([
                'order_id' => $order->id,
                'buyer_id' => $order->buyer_id,
                'receipt_number' => 'RCP-' . strtoupper(uniqid()),
                'receipt_date' => Carbon::now()->subDays(rand(0, 5)),
                'received_amount' => round($receiptAmount, 2),
                'payment_mode' => $paymentMode,
                'reference_number' => 'REF' . rand(100000, 999999),
                'bank_name' => ['HDFC Bank', 'ICICI Bank', 'SBI', 'Axis Bank'][rand(0, 3)],
                'verification_status' => $verificationStatus,
                'verified_by' => $verificationStatus === 'verified' ? 1 : null,
                'verified_at' => $verificationStatus === 'verified' ? Carbon::now()->subDays(rand(0, 3)) : null,
                'verification_remarks' => $verificationStatus === 'verified' ? 'Payment verified successfully' : null,
                'remarks' => "Payment for order {$order->order_number}",
                'created_by' => 1, // Admin user
            ]);

            $remainingAmount -= $receiptAmount;

            $this->command->info("    ✓ Created payment receipt: ₹" . number_format($receiptAmount, 2));
        }
    }

    /**
     * Create supplier payment records
     */
    private function createSupplierPaymentRecords($order)
    {
        $commissionRate = 2.5; // 2.5% platform commission

        // Group order items by supplier/trader
        $supplierGroups = $order->items()
            ->selectRaw('trader_id, SUM(total) as trader_total')
            ->groupBy('trader_id')
            ->get();

        foreach ($supplierGroups as $group) {
            $orderAmount = (float) $group->trader_total;
            $commissionAmount = $orderAmount * ($commissionRate / 100);
            $netPayable = $orderAmount - $commissionAmount;

            // Determine payment status based on order status
            $paymentStatus = 'pending';
            $goodsReceivedConfirmed = false;
            $paymentDate = null;
            $paymentReference = null;
            $processedBy = null;
            $processedAt = null;

            if (in_array($order->order_status, ['delivered'])) {
                // Delivered orders - some paid, some pending
                $paymentStatus = rand(0, 100) > 50 ? 'paid' : 'pending';
                $goodsReceivedConfirmed = true;
                if ($paymentStatus === 'paid') {
                    $paymentDate = Carbon::now()->subDays(rand(0, 2));
                    $paymentReference = 'UTR' . rand(1000000000, 9999999999);
                    $processedBy = 1;
                    $processedAt = $paymentDate;
                }
            } elseif (in_array($order->order_status, ['shipped'])) {
                $paymentStatus = 'processing';
                $goodsReceivedConfirmed = rand(0, 100) > 50;
            }

            SupplierPaymentRecord::create([
                'order_id' => $order->id,
                'trader_id' => $group->trader_id,
                'order_amount' => $orderAmount,
                'commission_percentage' => $commissionRate,
                'commission_amount' => $commissionAmount,
                'net_payable' => $netPayable,
                'payment_status' => $paymentStatus,
                'payment_due_date' => Carbon::now()->addDays(7),
                'payment_date' => $paymentDate,
                'payment_reference' => $paymentReference,
                'payment_method' => $paymentStatus === 'paid' ? 'bank_transfer' : null,
                'payment_remarks' => $paymentStatus === 'paid' ? 'Payment processed successfully' : null,
                'goods_received_confirmed' => $goodsReceivedConfirmed,
                'goods_received_date' => $goodsReceivedConfirmed ? Carbon::now()->subDays(rand(1, 5)) : null,
                'goods_receipt_notes' => $goodsReceivedConfirmed ? 'Goods received in good condition' : null,
                'processed_by' => $processedBy,
                'processed_at' => $processedAt,
            ]);

            $statusLabel = match ($paymentStatus) {
                'paid' => '✅ Paid',
                'processing' => '⏳ Processing',
                'pending' => '⏸️  Pending',
                default => $paymentStatus,
            };

            $this->command->info("    ✓ Supplier payment record: ₹" . number_format($netPayable, 2) . " - $statusLabel");
        }
    }
}
