<?php

namespace App\Http\Controllers;

use App\Models\BuyerAddress;
use App\Models\BuyerPaymentReceipt;
use App\Models\Cart;
use App\Models\Order;
use App\Models\ProvisionalPO;
use App\Models\Trader;
use App\Services\ProvisionalPOPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    protected $pdfService;

    public function __construct(ProvisionalPOPdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    /**
     * Step 1: Show checkout page with cart review and address form
     */
    public function index()
    {
        $trader = Auth::guard('trader')->user();
        $cart = Cart::where('user_id', $trader->id)
            ->active()
            ->with(['items.product', 'items.inventory'])
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty. Please add items before checkout.');
        }

        // Load saved addresses with eager loading
        $savedShippingAddresses = $trader->addresses()
            ->shipping()
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $savedBillingAddresses = $trader->addresses()
            ->billing()
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get default addresses for pre-selection
        $defaultShipping = $trader->defaultShippingAddress;
        $defaultBilling = $trader->defaultBillingAddress;

        // Prepare empty address arrays for manual entry (backward compatibility)
        $billingAddress = $this->getTraderBillingAddress($trader);
        $shippingAddress = $this->getTraderShippingAddress($trader);
        $statutoryDetails = $this->getTraderStatutoryDetails($trader);

        return view('checkout.index', compact(
            'cart',
            'trader',
            'savedShippingAddresses',
            'savedBillingAddresses',
            'defaultShipping',
            'defaultBilling',
            'billingAddress',
            'shippingAddress',
            'statutoryDetails'
        ));
    }

    /**
     * AJAX endpoint to get address details by ID
     */
    public function getAddress($id)
    {
        $trader = Auth::guard('trader')->user();
        
        try {
            $address = $trader->addresses()->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'address' => [
                    'contact_name' => $address->contact_name,
                    'phone' => $address->phone,
                    'address_line_1' => $address->address_line_1,
                    'address_line_2' => $address->address_line_2,
                    'city' => $address->city,
                    'state' => $address->state,
                    'pincode' => $address->pincode,
                    'country' => $address->country,
                    'landmark' => $address->landmark,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found or you do not have permission to access it.'
            ], 404);
        }
    }
    
    /**
     * Save address for future use from checkout page
     */
    public function saveAddress(Request $request)
    {
        $trader = Auth::guard('trader')->user();
        
        $validated = $request->validate([
            'type' => 'required|in:shipping,billing',
            'label' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'address_line_1' => 'required|string',
            'address_line_2' => 'nullable|string',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'country' => 'required|string|max:100',
            'landmark' => 'nullable|string',
            'is_default' => 'boolean',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Create new address
            $address = $trader->addresses()->create($validated);
            
            if ($request->input('is_default')) {
                $address->setAsDefault();
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => ucfirst($validated['type']) . ' address saved successfully!',
                'address_id' => $address->id
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save address from checkout failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to save address. Please try again.'
            ], 500);
        }
    }

    /**
     * Step 2: Review order and create provisional PO
     */
    public function review(Request $request)
    {
        $trader = Auth::guard('trader')->user();
        
        // Determine if using saved addresses or manual entry
        $usingSavedBilling = $request->filled('saved_billing_address_id');
        $usingSavedShipping = $request->filled('saved_shipping_address_id');
        $useBillingAsShipping = $request->boolean('use_billing_as_shipping');
        
        $validationRules = [];
        
        // Validate based on input type for billing address
        if ($usingSavedBilling) {
            $validationRules['saved_billing_address_id'] = 'required|exists:buyer_addresses,id';
        } else {
            $validationRules = array_merge($validationRules, [
                'billing_address' => 'required|array',
                'billing_address.country' => 'required|string',
                'billing_address.state' => 'required|string',
                'billing_address.city' => 'required|string',
                'billing_address.zip_code' => 'required|string',
                'billing_address.address_line_1' => 'required|string',
            ]);
        }
        
        // Validate shipping address if not using billing as shipping
        if (!$useBillingAsShipping) {
            if ($usingSavedShipping) {
                $validationRules['saved_shipping_address_id'] = 'required|exists:buyer_addresses,id';
            } else {
                $validationRules = array_merge($validationRules, [
                    'shipping_address' => 'required|array',
                    'shipping_address.country' => 'required|string',
                    'shipping_address.state' => 'required|string',
                    'shipping_address.city' => 'required|string',
                    'shipping_address.zip_code' => 'required|string',
                    'shipping_address.address_line_1' => 'required|string',
                ]);
            }
        }
        
        $validator = Validator::make($request->all(), $validationRules);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please provide valid address information.');
        }
        
        // Retrieve or construct billing address
        if ($usingSavedBilling) {
            $billingAddressModel = $trader->addresses()->findOrFail($request->saved_billing_address_id);
            $billingAddress = $this->convertModelToArray($billingAddressModel);
        } else {
            $billingAddress = $request->billing_address;
        }
        
        // Retrieve or construct shipping address
        if ($useBillingAsShipping) {
            $shippingAddress = $billingAddress;
        } elseif ($usingSavedShipping) {
            $shippingAddressModel = $trader->addresses()->findOrFail($request->saved_shipping_address_id);
            $shippingAddress = $this->convertModelToArray($shippingAddressModel);
        } else {
            $shippingAddress = $request->shipping_address;
        }
        
        $cart = Cart::where('user_id', $trader->id)->active()->first();
        
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }
        
        // Load relationships for the review page
        $cart->load(['items.product.trader', 'items.inventory']);
        
        // Store addresses in session for review
        session([
            'checkout.billing_address' => $billingAddress,
            'checkout.shipping_address' => $shippingAddress,
        ]);
        
        return view('checkout.review', compact('cart', 'trader'));
    }

    /**
     * Step 3: Create provisional PO and generate PDF
     */
    public function createProvisionalPO(Request $request)
    {
        $trader = Auth::guard('trader')->user();
        $cart = Cart::where('user_id', $trader->id)
            ->active()
            ->with(['items.product.trader', 'items.inventory', 'items.product'])
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.'
            ], 400);
        }

        // Get addresses from session
        $billingAddress = session('checkout.billing_address');
        $shippingAddress = session('checkout.shipping_address');

        if (!$billingAddress || !$shippingAddress) {
            return response()->json([
                'success' => false,
                'message' => 'Address information is missing. Please go back and fill the form.'
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Create provisional PO
            $provisionalPO = $this->generateProvisionalPO($trader, $cart, $billingAddress, $shippingAddress);

            // Try to generate PDF (but don't fail if it doesn't work)
            // Temporarily disabled PDF generation in development environment
            try {
                // Skip PDF generation for now since wkhtmltopdf is not available
                Log::info('PDF generation skipped - wkhtmltopdf not available in development environment');
                $pdfPath = null;
            } catch (\Exception $pdfException) {
                Log::warning('PDF generation failed: ' . $pdfException->getMessage());
                $pdfPath = null;
            }

            // Clear checkout session data but keep cart
            session()->forget('checkout');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Provisional Purchase Order created successfully.',
                'data' => [
                    'provisional_po_id' => $provisionalPO->id,
                    'po_number' => $provisionalPO->po_number,
                    'total_amount' => $provisionalPO->total_amount,
                    'pdf_url' => $provisionalPO->pdf_path ? route('checkout.provisional-po.view-pdf', $provisionalPO->id) : null,
                    'redirect_url' => route('checkout.provisional-po', $provisionalPO->id),
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log detailed error information
            Log::error('Provisional PO creation failed: ' . $e->getMessage(), [
                'trader_id' => $trader->id,
                'cart_id' => $cart->id,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            // In development, show detailed error
            $errorMessage = 'Failed to create provisional purchase order. Please try again.';
            if (config('app.debug')) {
                $errorMessage .= ' Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine();
            }

            return response()->json([
                'success' => false,
                'message' => $errorMessage,
                'debug' => config('app.debug') ? [
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ] : null
            ], 500);
        }
    }

    /**
     * Show provisional PO details and payment options
     */
    public function showProvisionalPO($id)
    {
        $trader = Auth::guard('trader')->user();

        $provisionalPO = ProvisionalPO::with(['buyer', 'items.trader', 'items.product'])
            ->where('buyer_id', $trader->id)
            ->findOrFail($id);

        // Check if expired
        $provisionalPO->checkAndMarkExpired();

        if ($provisionalPO->isExpired()) {
            return redirect()->route('cart.index')
                ->with('error', 'This provisional purchase order has expired. Please create a new order.');
        }

        if ($provisionalPO->isConverted()) {
            return redirect()->route('trader.orders.show', $provisionalPO->order_id)
                ->with('info', 'This provisional PO has already been converted to an order.');
        }

        $itemsByTrader = $provisionalPO->itemsByTrader();

        return view('checkout.provisional-po', compact('provisionalPO', 'itemsByTrader'));
    }

    /**
     * Show payment request page with company bank details
     * Only accessible when PO is approved by admin
     */
    public function showPaymentRequest($id)
    {
        $trader = Auth::guard('trader')->user();

        $provisionalPO = ProvisionalPO::with(['buyer', 'items.trader', 'items.product.subCategory'])
            ->where('buyer_id', $trader->id)
            ->findOrFail($id);

        // Check if PO is approved and awaiting payment
        if (!$provisionalPO->isApprovedAwaitingPayment()) {
            return redirect()->route('trader.provisional-pos.show', $provisionalPO->id)
                ->with('error', 'This PO is not yet approved for payment or payment has already been submitted.');
        }

        // Check if expired
        $provisionalPO->checkAndMarkExpired();
        if ($provisionalPO->isExpired()) {
            return redirect()->route('cart.index')
                ->with('error', 'This provisional purchase order has expired.');
        }

        // Get company details for bank information
        $company = \App\Models\CompanyMaster::getInstance();

        // Calculate commission breakdown
        $commissionBreakdown = [];
        $totalCommission = 0;

        foreach ($provisionalPO->items as $item) {
            $subcategory = $item->product->subCategory ?? null;
            if ($subcategory && $subcategory->our_margin) {
                $itemCommission = ($item->total * $subcategory->our_margin) / 100;
                $totalCommission += $itemCommission;

                $commissionBreakdown[] = [
                    'product_name' => $item->product_name,
                    'subtotal' => $item->total,
                    'commission_rate' => $subcategory->our_margin,
                    'commission_amount' => round($itemCommission, 2),
                ];
            }
        }

        // Calculate net payable: Use total_amount (which includes all charges) - commission
        // The total_amount already includes: subtotal + tax + all additional charges - discount
        $netPayable = $provisionalPO->total_amount - $totalCommission;
        $itemsByTrader = $provisionalPO->itemsByTrader();

        return view('checkout.payment-request', compact(
            'provisionalPO',
            'itemsByTrader',
            'company',
            'commissionBreakdown',
            'totalCommission',
            'netPayable'
        ));
    }

    /**
     * Download provisional PO PDF
     */
    public function downloadProvisionalPO($id)
    {
        $trader = Auth::guard('trader')->user();

        $provisionalPO = ProvisionalPO::where('buyer_id', $trader->id)
            ->findOrFail($id);

        try {
            return $this->pdfService->downloadPdf($provisionalPO);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to download PDF. Please try again.');
        }
    }

    /**
     * View provisional PO PDF in browser
     */
    public function viewProvisionalPOPdf($id)
    {
        $trader = Auth::guard('trader')->user();

        $provisionalPO = ProvisionalPO::where('buyer_id', $trader->id)
            ->findOrFail($id);

        try {
            return $this->pdfService->viewPdf($provisionalPO);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to view PDF. Please try again.');
        }
    }

    /**
     * Process payment and convert provisional PO to order
     *
     * @deprecated This method is deprecated in favor of the new workflow:
     *             1. Buyer creates PO
     *             2. Admin approves PO
     *             3. Buyer submits payment proof (see submitPaymentProof method)
     *             4. Admin verifies payment
     *             5. Order is created automatically
     *
     * @todo Remove this method after ensuring all references are updated
     */
    public function processPayment(Request $request, $id)
    {
        // THIS METHOD IS DEPRECATED - Use new workflow instead
        return response()->json([
            'success' => false,
            'message' => 'Direct payment is no longer supported. Please wait for admin approval and then submit payment proof.'
        ], 400);

        /* OLD CODE - DEPRECATED
        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|in:cod,online,bank_transfer',
            'transaction_id' => 'required_if:payment_method,online,bank_transfer|nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment information.',
                'errors' => $validator->errors()
            ], 422);
        }

        $trader = Auth::guard('trader')->user();

        $provisionalPO = ProvisionalPO::where('buyer_id', $trader->id)
            ->findOrFail($id);

        // Check if already converted
        if ($provisionalPO->isConverted()) {
            return response()->json([
                'success' => false,
                'message' => 'This provisional PO has already been converted to an order.'
            ], 400);
        }

        // Check if expired
        $provisionalPO->checkAndMarkExpired();
        if ($provisionalPO->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'This provisional PO has expired. Please create a new order.'
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Convert provisional PO to order
            $order = $provisionalPO->convertToOrder([
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id,
            ]);

            // Clear the cart since order is confirmed
            $cart = Cart::where('user_id', $trader->id)->active()->first();
            if ($cart) {
                $cart->clearCart();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully! Your order has been confirmed.',
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'redirect_url' => route('checkout.success', $order->id),
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment processing failed: ' . $e->getMessage(), [
                'trader_id' => $trader->id,
                'provisional_po_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed. Please try again or contact support.'
            ], 500);
        }
        */
    }

    /**
     * NEW WORKFLOW: Buyer submits payment proof after admin approval
     * Creates BuyerPaymentReceipt with status pending_verification
     * Does NOT auto-convert to order - admin must verify first
     */
    public function submitPaymentProof(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'payment_mode' => 'required|in:bank_transfer,neft,rtgs,imps,cheque,demand_draft,upi',
            'reference_number' => 'required|string|max:100',
            'paid_amount' => 'required|numeric|min:0',
            'receipt_date' => 'required|date|before_or_equal:today',
            'bank_name' => 'nullable|string|max:100',
            'instrument_date' => 'nullable|date',
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB max
            'remarks' => 'nullable|string|max:1000',
        ]);

        // Additional validation for instrument date when payment mode requires it
        if (in_array($request->payment_mode, ['cheque', 'demand_draft'])) {
            $validator->addRules([
                'instrument_date' => 'required|date',
            ]);
        }

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please provide all required payment details.');
        }

        $trader = Auth::guard('trader')->user();

        $provisionalPO = ProvisionalPO::with(['items.product.subCategory'])
            ->where('buyer_id', $trader->id)
            ->findOrFail($id);

        // Check if PO is approved and awaiting payment
        if (!$provisionalPO->isApprovedAwaitingPayment()) {
            return redirect()->back()
                ->with('error', 'This PO is not approved for payment or is no longer valid.');
        }

        // Check if payment already submitted
        if ($provisionalPO->isPaymentSubmitted()) {
            return redirect()->back()
                ->with('error', 'Payment proof has already been submitted. Please wait for admin verification.');
        }

        DB::beginTransaction();

        try {
            // Upload payment proof
            $attachmentPath = $request->file('payment_proof')->store('payment-proofs', 'public');

            // Calculate commission from items' subcategories
            $totalCommissionAmount = 0;
            $orderSubtotal = $provisionalPO->subtotal;

            // Get weighted average commission rate from items
            $totalCommissionRate = 0;
            $itemCount = $provisionalPO->items->count();

            foreach ($provisionalPO->items as $item) {
                $subcategory = $item->product->subCategory ?? null;
                if ($subcategory && isset($subcategory->our_margin) && $subcategory->our_margin > 0) {
                    $totalCommissionRate += $subcategory->our_margin;
                    $itemCommission = ($item->total * $subcategory->our_margin) / 100;
                    $totalCommissionAmount += $itemCommission;
                }
            }

            $avgCommissionRate = $itemCount > 0 ? round($totalCommissionRate / $itemCount, 2) : 0;

            // Create payment receipt record
            $receipt = BuyerPaymentReceipt::create([
                'provisional_po_id' => $provisionalPO->id,
                'buyer_id' => $trader->id,
                'receipt_number' => BuyerPaymentReceipt::generateReceiptNumber(),
                'receipt_date' => $request->receipt_date,
                'received_amount' => $request->paid_amount,
                'order_subtotal' => $orderSubtotal,
                'commission_rate' => $avgCommissionRate,
                'commission_amount' => round($totalCommissionAmount, 2),
                'net_payable' => round($orderSubtotal - $totalCommissionAmount, 2),
                'payment_mode' => $request->payment_mode,
                'reference_number' => $request->reference_number,
                'bank_name' => $request->bank_name,
                'instrument_date' => $request->instrument_date,
                'verification_status' => BuyerPaymentReceipt::STATUS_PENDING,
                'remarks' => $request->remarks,
                'attachment_path' => $attachmentPath,
                'created_by' => null, // No admin creates buyer-submitted payments
                'submitted_by' => $trader->id,
                'submitted_at' => now(),
            ]);

            // Update provisional PO status to payment submitted
            $provisionalPO->update([
                'status' => ProvisionalPO::STATUS_PAYMENT_SUBMITTED,
                'payment_proof_path' => $attachmentPath,
                'paid_amount' => $request->paid_amount,
                'payment_reference_number' => $request->reference_number,
                'payment_notes' => $request->remarks,
                'payment_submitted_at' => now(),
            ]);

            // TODO: Dispatch admin notification for payment proof submission
            // Note: Cannot use AdminPaymentVerificationRequired event here because
            // it requires an Order object, but the order is only created AFTER
            // admin verifies the payment. Need to create a separate event for
            // ProvisionalPO payment proof submission.
            // For now, admins can see pending payment proofs in the admin panel.

            DB::commit();

            return redirect()->route('trader.provisional-pos.show', $provisionalPO->id)
                ->with('success', 'Payment proof submitted successfully! Your payment is now under admin verification.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment proof submission failed: ' . $e->getMessage(), [
                'trader_id' => $trader->id,
                'provisional_po_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);

            // Return with more specific error message
            $errorMessage = 'Failed to submit payment proof.';
            if (str_contains($e->getMessage(), 'foreign key')) {
                $errorMessage .= ' Foreign key constraint violation.';
            } elseif (str_contains($e->getMessage(), 'unique')) {
                $errorMessage .= ' Duplicate entry.';
            } elseif (str_contains($e->getMessage(), 'storage')) {
                $errorMessage .= ' File upload failed.';
            }

            return redirect()->back()
                ->with('error', $errorMessage . ' Please try again or contact support.');
        }
    }

    /**
     * Show order success page
     */
    public function success($orderId)
    {
        $trader = Auth::guard('trader')->user();

        $order = Order::with(['items.trader', 'items.product'])
            ->where('buyer_id', $trader->id)
            ->findOrFail($orderId);

        $itemsByTrader = $order->itemsByTrader();

        return view('checkout.success', compact('order', 'itemsByTrader'));
    }

    /**
     * Cancel provisional PO
     */
    public function cancelProvisionalPO(Request $request, $id)
    {
        $trader = Auth::guard('trader')->user();

        $provisionalPO = ProvisionalPO::where('buyer_id', $trader->id)
            ->findOrFail($id);

        if ($provisionalPO->isConverted()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel a converted provisional PO.'
            ], 400);
        }

        try {
            $provisionalPO->cancel($request->reason);

            return response()->json([
                'success' => true,
                'message' => 'Provisional Purchase Order cancelled successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel provisional PO: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate provisional PO from cart
     */
    protected function generateProvisionalPO($trader, Cart $cart, array $billingAddress, array $shippingAddress): ProvisionalPO
    {
        // Calculate totals
        $totals = $cart->calculateTotals();

        // Prepare buyer details
        $buyerDetails = [
            'name' => $trader->name,
            'firm_name' => $trader->business_name ?? $trader->name,
            'contact' => $trader->mobile,
            'email' => $trader->email,
        ];

        // Get statutory details
        $statutoryDetails = $this->getTraderStatutoryDetails($trader);

        // Create provisional PO
        $provisionalPO = ProvisionalPO::create([
            'po_number' => ProvisionalPO::generatePONumber(),
            'buyer_id' => $trader->id,
            'po_date' => now()->toDateString(),
            'buyer_details' => $buyerDetails,
            'billing_address' => $billingAddress,
            'shipping_address' => $shippingAddress,
            'statutory_details' => $statutoryDetails,
            'subtotal' => $totals['subtotal'],
            'tax_amount' => $totals['tax'],
            'total_amount' => $totals['total'],
            'status' => ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL, // NEW: Wait for admin approval
            'expires_at' => now()->addDays(7)->endOfDay(), // NEW: 7 days expiry (more time for approval workflow)
        ]);

        // Create provisional PO items from cart items
        foreach ($cart->items as $cartItem) {
            $inventory = $cartItem->inventory;
            $product = $cartItem->product;

            // Safely get trader details
            $traderDetails = [
                'business_name' => 'N/A',
                'contact' => 'N/A',
            ];
            
            if ($product && $product->trader) {
                // MASKED FOR PRIVACY: Use 'Verified Seller' instead of actual business name
                $traderDetails = [
                    'business_name' => 'Verified Seller',
                    'contact' => 'Available upon order confirmation',
                ];
            }

            $provisionalPO->items()->create([
                'trader_id' => $product->trader_id,
                'product_id' => $product->id,
                'inventory_id' => $inventory->id,
                'product_name' => $product->product_name,
                'product_code' => $product->product_code ?? 'N/A',
                'product_specifications' => $product->specifications ?? [],
                'inventory_display_name' => $cartItem->inventory_display_name,
                'quantity' => $cartItem->quantity,
                'unit_price' => $cartItem->price_at_addition,
                'subtotal' => $cartItem->subtotal,
                'tax_rate' => $inventory->tax_rate ?? 0,
                'tax_amount' => $cartItem->tax_amount,
                'total' => $cartItem->total,
                'trader_details' => $traderDetails,
            ]);
        }

        return $provisionalPO;
    }

    /**
     * Convert BuyerAddress model to array format expected by ProvisionalPO
     */
    protected function convertModelToArray(BuyerAddress $address): array
    {
        return [
            'contact_name' => $address->contact_name,
            'phone' => $address->phone,
            'address_line_1' => $address->address_line_1,
            'address_line_2' => $address->address_line_2,
            'city' => $address->city,
            'state' => $address->state,
            'zip_code' => $address->pincode, // Map pincode to zip_code
            'country' => $address->country,
            'landmark' => $address->landmark,
            'building' => '', // Not in BuyerAddress model
            'street' => '', // Not in BuyerAddress model
        ];
    }

    /**
     * Get trader's billing address
     */
    protected function getTraderBillingAddress(Trader $trader): array
    {
        // Return empty array for manual entry (backward compatibility)
        return [
            'country' => '',
            'state' => '',
            'city' => '',
            'building' => '',
            'street' => '',
            'landmark' => '',
            'address_line_1' => '',
            'address_line_2' => '',
            'zip_code' => '',
        ];
    }

    /**
     * Get trader's shipping address
     */
    protected function getTraderShippingAddress(Trader $trader): array
    {
        // Return empty array for manual entry (backward compatibility)
        return [
            'country' => '',
            'state' => '',
            'city' => '',
            'building' => '',
            'street' => '',
            'landmark' => '',
            'address_line_1' => '',
            'address_line_2' => '',
            'zip_code' => '',
        ];
    }

    /**
     * Get trader's statutory details
     */
    protected function getTraderStatutoryDetails(Trader $trader): array
    {
        // TODO: Fetch from trader's profile when statutory details are implemented
        return [
            'firm_name' => $trader->business_name ?? $trader->name,
            'firm_type' => 1, // 1=Sole Proprietor, 2=Partnership, etc.
            'gst_number' => '',
            'pan_number' => '',
        ];
    }
}
