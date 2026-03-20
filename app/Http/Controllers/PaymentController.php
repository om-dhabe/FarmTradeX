<?php

namespace App\Http\Controllers;

use App\Models\BuyerPaymentReceipt;
use App\Models\PaymentTransaction;
use App\Models\ProvisionalPO;
use App\Services\Payment\RazorpayGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    protected RazorpayGatewayService $razorpayService;

    public function __construct(RazorpayGatewayService $razorpayService)
    {
        $this->razorpayService = $razorpayService;
        $this->middleware('auth:trader');
    }

    /**
     * Display buyer's payment history
     */
    public function index()
    {
        $buyerId = Auth::guard('trader')->id();

        $payments = PaymentTransaction::with(['provisionalPo', 'order', 'gateway'])
            ->forBuyer($buyerId)
            ->latest()
            ->paginate(20);

        $receipts = BuyerPaymentReceipt::with('provisionalPo')
            ->where('buyer_id', $buyerId)
            ->latest()
            ->paginate(20);

        return view('buyer.payments.index', compact('payments', 'receipts'));
    }

    /**
     * Initiate online payment via Razorpay
     */
    public function initiate(ProvisionalPo $provisionalPo)
    {
        // Verify ownership
        if ($provisionalPo->buyer_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized access to provisional PO');
        }

        // Check if already paid
        if ($provisionalPo->payment_status === 'paid') {
            return redirect()
                ->route('checkout.success', $provisionalPo->id)
                ->with('warning', 'This order has already been paid.');
        }

        // Check if payment is already in progress
        $existingTransaction = PaymentTransaction::forProvisionalPo($provisionalPo->id)
            ->whereIn('status', [PaymentTransaction::STATUS_INITIATED, PaymentTransaction::STATUS_PENDING])
            ->first();

        if ($existingTransaction && $existingTransaction->created_at->diffInMinutes(now()) < 15) {
            // Reuse existing transaction if less than 15 minutes old
            $gatewayDetails = $this->razorpayService->getGatewayDetails();

            return view('checkout.payment', [
                'provisionalPo' => $provisionalPo,
                'transaction' => $existingTransaction,
                'razorpayKeyId' => $gatewayDetails['key_id'],
                'razorpayOrderId' => $existingTransaction->gateway_order_id,
                'amount' => $provisionalPo->total_amount,
            ]);
        }

        try {
            // Create Razorpay order
            $orderData = $this->razorpayService->createOrder($provisionalPo, $provisionalPo->total_amount);

            return view('checkout.payment', [
                'provisionalPo' => $provisionalPo,
                'transaction' => $orderData['transaction'],
                'razorpayKeyId' => $orderData['key_id'],
                'razorpayOrderId' => $orderData['order_id'],
                'amount' => $provisionalPo->total_amount,
            ]);
        } catch (\Exception $e) {
            Log::error('Payment initiation failed', [
                'provisional_po_id' => $provisionalPo->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Failed to initiate payment. Please try again.');
        }
    }

    /**
     * Handle Razorpay payment callback
     */
    public function callback(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        try {
            // Verify payment with Razorpay
            $result = $this->razorpayService->verifyPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature
            );

            if (!$result['success']) {
                return redirect()
                    ->route('payment.failed', ['transaction' => $result['transaction']->id])
                    ->with('error', $result['message']);
            }

            // Payment successful - convert provisional PO to order
            $transaction = $result['transaction'];
            $provisionalPo = $transaction->provisionalPo;

            DB::beginTransaction();
            try {
                // Convert to order
                $order = $this->convertProvisionalPoToOrder($provisionalPo, $transaction);

                // Update provisional PO status
                $provisionalPo->update([
                    'payment_status' => 'paid',
                    'order_id' => $order->id,
                ]);

                // Link transaction to order
                $transaction->update([
                    'order_id' => $order->id,
                ]);

                DB::commit();

                return redirect()
                    ->route('checkout.success', $order->id)
                    ->with('success', 'Payment successful! Your order has been confirmed.');
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Order conversion failed after payment', [
                    'transaction_id' => $transaction->id,
                    'error' => $e->getMessage(),
                ]);

                return redirect()
                    ->route('payment.failed', ['transaction' => $transaction->id])
                    ->with('error', 'Payment successful but order creation failed. Please contact support.');
            }
        } catch (\Exception $e) {
            Log::error('Payment callback processing failed', [
                'error' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return redirect()
                ->route('checkout.cart')
                ->with('error', 'Payment verification failed. Please contact support if amount was deducted.');
        }
    }

    /**
     * Handle Razorpay webhook
     */
    public function webhook(Request $request)
    {
        try {
            // Verify webhook signature
            $signature = $request->header('X-Razorpay-Signature');
            if (!$this->razorpayService->verifyWebhookSignature($request->getContent(), $signature)) {
                Log::warning('Invalid Razorpay webhook signature');
                return response()->json(['error' => 'Invalid signature'], 400);
            }

            // Process webhook event
            $payload = $request->all();
            $this->razorpayService->handleWebhook($payload);

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('Webhook processing failed', [
                'error' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json(['error' => 'Webhook processing failed'], 500);
        }
    }

    /**
     * Show offline payment upload form
     */
    public function showOfflinePaymentForm(ProvisionalPo $provisionalPo)
    {
        // Verify ownership
        if ($provisionalPo->buyer_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized access to provisional PO');
        }

        return view('checkout.payment-offline', compact('provisionalPo'));
    }

    /**
     * Upload offline payment proof
     */
    public function uploadOfflinePayment(Request $request, ProvisionalPo $provisionalPo)
    {
        // Verify ownership
        if ($provisionalPo->buyer_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized access to provisional PO');
        }

        $request->validate([
            'payment_method' => 'required|in:bank_transfer,neft,rtgs,imps,cash',
            'reference_number' => 'required|string|max:100',
            'payment_date' => 'required|date|before_or_equal:today',
            'amount' => 'required|numeric|min:0',
            'proof_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
            'remarks' => 'nullable|string|max:500',
        ]);

        // Upload file
        $proofPath = $request->file('proof_document')->store('payment-proofs', 'public');

        DB::beginTransaction();
        try {
            // Create buyer payment receipt
            $receipt = BuyerPaymentReceipt::create([
                'buyer_id' => Auth::guard('trader')->id(),
                'provisional_po_id' => $provisionalPo->id,
                'receipt_number' => BuyerPaymentReceipt::generateReceiptNumber(),
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'payment_method' => $request->payment_method,
                'transaction_reference' => $request->reference_number,
                'payment_proof_path' => $proofPath,
                'remarks' => $request->remarks,
                'status' => BuyerPaymentReceipt::STATUS_PENDING,
            ]);

            // Update provisional PO
            $provisionalPo->update([
                'payment_status' => 'pending_verification',
            ]);

            DB::commit();

            // TODO: Send notification to admin for verification

            return redirect()
                ->route('buyer.payments.index')
                ->with('success', 'Payment proof uploaded successfully. Admin will verify and confirm your order.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Offline payment upload failed', [
                'provisional_po_id' => $provisionalPo->id,
                'error' => $e->getMessage(),
            ]);

            // Delete uploaded file
            if (isset($proofPath)) {
                Storage::disk('public')->delete($proofPath);
            }

            return redirect()
                ->back()
                ->with('error', 'Failed to upload payment proof. Please try again.');
        }
    }

    /**
     * Show payment success page
     */
    public function success($orderId)
    {
        $order = \App\Models\Order::with('traderOrders.trader')->findOrFail($orderId);

        // Verify ownership
        if ($order->buyer_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized access to order');
        }

        return view('checkout.payment-success', compact('order'));
    }

    /**
     * Show payment failed page
     */
    public function failed(PaymentTransaction $transaction)
    {
        // Verify ownership
        if ($transaction->buyer_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized access to transaction');
        }

        return view('checkout.payment-failed', compact('transaction'));
    }

    /**
     * Download payment receipt
     */
    public function downloadReceipt(BuyerPaymentReceipt $receipt)
    {
        // Verify ownership
        if ($receipt->buyer_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized access to receipt');
        }

        // TODO: Generate PDF receipt
        // For now, redirect to view
        return view('buyer.payments.receipt', compact('receipt'));
    }

    /**
     * Convert provisional PO to order (private helper)
     */
    private function convertProvisionalPoToOrder(ProvisionalPo $provisionalPo, PaymentTransaction $transaction): \App\Models\Order
    {
        // Create main order
        $order = \App\Models\Order::create([
            'order_number' => \App\Models\Order::generateOrderNumber(),
            'buyer_id' => $provisionalPo->buyer_id,
            'total_amount' => $provisionalPo->total_amount,
            'tax_amount' => $provisionalPo->tax_amount,
            'grand_total' => $provisionalPo->grand_total,
            'order_date' => now(),
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'payment_method' => 'online',
            'payment_transaction_id' => $transaction->transaction_id,
            'delivery_address' => $provisionalPo->delivery_address,
            'delivery_city' => $provisionalPo->delivery_city,
            'delivery_state' => $provisionalPo->delivery_state,
            'delivery_pincode' => $provisionalPo->delivery_pincode,
        ]);

        // Create trader orders from provisional items
        $provisionalItems = $provisionalPo->items()->with('inventory.trader')->get();

        $groupedByTrader = $provisionalItems->groupBy('inventory.trader_id');

        foreach ($groupedByTrader as $traderId => $items) {
            $traderSubtotal = $items->sum(fn($item) => $item->price * $item->quantity);
            $traderTax = $traderSubtotal * 0.18; // Assuming 18% GST
            $traderTotal = $traderSubtotal + $traderTax;

            $traderOrder = \App\Models\TraderOrder::create([
                'order_id' => $order->id,
                'trader_id' => $traderId,
                'trader_order_number' => \App\Models\TraderOrder::generateTraderOrderNumber($traderId),
                'subtotal' => $traderSubtotal,
                'tax_amount' => $traderTax,
                'total_amount' => $traderTotal,
                'status' => 'pending',
                'delivery_address' => $order->delivery_address,
                'delivery_city' => $order->delivery_city,
                'delivery_state' => $order->delivery_state,
                'delivery_pincode' => $order->delivery_pincode,
            ]);

            // Create order items
            foreach ($items as $provisionalItem) {
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'trader_order_id' => $traderOrder->id,
                    'inventory_id' => $provisionalItem->inventory_id,
                    'product_name' => $provisionalItem->inventory->product_name,
                    'quantity' => $provisionalItem->quantity,
                    'price' => $provisionalItem->price,
                    'total' => $provisionalItem->price * $provisionalItem->quantity,
                ]);
            }
        }

        return $order;
    }
}
