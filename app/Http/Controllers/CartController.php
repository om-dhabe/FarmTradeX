<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    /**
     * Display the cart page
     */
    public function index()
    {
        $cart = $this->getCart();

        if (!$cart || $cart->isEmpty()) {
            return view('cart.index', [
                'cart' => $cart,
                'itemsGrouped' => collect(),
                'subtotal' => 0,
                'tax' => 0,
                'total' => 0
            ]);
        }

        // Get items with details and group by trader
        $itemsGrouped = $cart->items()
            ->with(['product.trader', 'inventory.consignment'])
            ->get()
            ->groupBy(function ($item) {
                return $item->product->trader_id;
            });

        return view('cart.index', [
            'cart' => $cart,
            'itemsGrouped' => $itemsGrouped,
            'subtotal' => $cart->calculateSubtotal(),
            'tax' => $cart->calculateTax(),
            'total' => $cart->calculateTotal()
        ]);
    }

    /**
     * Add item to cart (AJAX).
     */
    public function add(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'inventory_id' => 'required|exists:product_inventory,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid data provided.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Get or create cart
            $cart = $this->getOrCreateCart();

            // Get product and inventory
            $product = Product::findOrFail($request->product_id);
            $inventory = ProductInventory::findOrFail($request->inventory_id);

            // Validate product is active and approved
            if (!$product->is_active || $product->approval_status != 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'This product is not available for purchase.'
                ], 400);
            }

            // Validate stock (check inventory track_inventory field)
            if ($inventory->track_inventory && $inventory->available_quantity < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Only {$inventory->available_quantity} units available in stock."
                ], 400);
            }

            // Validate min order quantity
            if ($product->minimum_order && $request->quantity < $product->minimum_order) {
                return response()->json([
                    'success' => false,
                    'message' => "Minimum order quantity is {$product->minimum_order} units."
                ], 400);
            }

            // Check if item already exists in cart
            $existingItem = $cart->items()
                ->where('inventory_id', $request->inventory_id)
                ->first();

            if ($existingItem) {
                // Update quantity
                $newQuantity = $existingItem->quantity + $request->quantity;

                // Validate new quantity against stock
                if ($inventory->track_inventory && $inventory->available_quantity < $newQuantity) {
                    return response()->json([
                        'success' => false,
                        'message' => "Cannot add {$request->quantity} more units. Only {$inventory->available_quantity} units available."
                    ], 400);
                }

                $existingItem->quantity = $newQuantity;
                $existingItem->save();

                $message = 'Cart updated! Quantity increased.';
            } else {
                // Add new item
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $request->product_id,
                    'inventory_id' => $request->inventory_id,
                    'quantity' => $request->quantity,
                    'price_at_addition' => $inventory->net_payable_amount, // Use base price (before tax)
                    'notes' => $request->notes,
                ]);

                $message = 'Product added to cart successfully!';
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_count' => $cart->fresh()->getTotalItemsCount(),
                'cart_total' => number_format($cart->fresh()->calculateTotal(), 2),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Cart add error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to add item to cart. Please try again.'
            ], 500);
        }
    }

    /**
     * Update cart item quantity (AJAX).
     */
    public function update(Request $request, $itemId)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid quantity provided.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $cart = $this->getCart();

            if (!$cart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart not found.'
                ], 404);
            }

            $cartItem = $cart->items()->withDetails()->findOrFail($itemId);

            // Check if product still exists
            if (!$cartItem->product) {
                return response()->json([
                    'success' => false,
                    'message' => 'This product is no longer available.'
                ], 400);
            }

            // Check if inventory still exists
            if (!$cartItem->inventory) {
                return response()->json([
                    'success' => false,
                    'message' => 'This product inventory is no longer available.'
                ], 400);
            }

            // Validate stock (check inventory track_inventory field)
            if ($cartItem->inventory->track_inventory && $cartItem->inventory->available_quantity < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Only {$cartItem->inventory->available_quantity} units available."
                ], 400);
            }

            // Validate min order quantity
            if ($cartItem->product->minimum_order && $request->quantity < $cartItem->product->minimum_order) {
                return response()->json([
                    'success' => false,
                    'message' => "Minimum order quantity is {$cartItem->product->minimum_order} units."
                ], 400);
            }

            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            $cart = $cart->fresh();

            // Get detailed calculations
            $detailedTotals = $cart->calculateDetailedTotals();
            
            return response()->json([
                'success' => true,
                'message' => 'Cart updated successfully!',
                'item_subtotal' => number_format($cartItem->subtotal, 2),
                'cart_subtotal' => number_format($cart->calculateSubtotal(), 2),
                'cart_tax' => number_format($cart->calculateTax(), 2),
                'cart_total' => number_format($cart->calculateTotal(), 2),
                'cart_count' => $cart->getTotalItemsCount(),
                'detailed_totals' => [
                    'regular' => [
                        'subtotal' => number_format($detailedTotals['regular']['subtotal'], 2),
                        'freight' => number_format($detailedTotals['regular']['freight'], 2),
                        'insurance' => number_format($detailedTotals['regular']['insurance'], 2),
                        'misc_charges' => number_format($detailedTotals['regular']['misc_charges'], 2),
                        'discount' => number_format($detailedTotals['regular']['discount'], 2),
                        'tax' => number_format($detailedTotals['regular']['tax'], 2),
                        'total' => number_format($detailedTotals['regular']['total'], 2),
                    ],
                    'mandi' => [
                        'subtotal' => number_format($detailedTotals['mandi']['subtotal'], 2),
                        'sorting_charges' => number_format($detailedTotals['mandi']['sorting_charges'], 2),
                        'packing_charges' => number_format($detailedTotals['mandi']['packing_charges'], 2),
                        'handling_charges' => number_format($detailedTotals['mandi']['handling_charges'], 2),
                        'loading_charges' => number_format($detailedTotals['mandi']['loading_charges'], 2),
                        'mandi_tax' => number_format($detailedTotals['mandi']['mandi_tax'], 2),
                        'primary_commission' => number_format($detailedTotals['mandi']['primary_commission'], 2),
                        'secondary_commission' => number_format($detailedTotals['mandi']['secondary_commission'], 2),
                        'discount' => number_format($detailedTotals['mandi']['discount'], 2),
                        'tax' => number_format($detailedTotals['mandi']['tax'], 2),
                        'total' => number_format($detailedTotals['mandi']['total'], 2),
                    ],
                    'grand_total' => [
                        'subtotal' => number_format($detailedTotals['grand_total']['subtotal'], 2),
                        'additional_charges' => number_format($detailedTotals['grand_total']['additional_charges'], 2),
                        'discount' => number_format($detailedTotals['grand_total']['discount'], 2),
                        'tax' => number_format($detailedTotals['grand_total']['tax'], 2),
                        'total' => number_format($detailedTotals['grand_total']['total'], 2),
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Cart update error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update cart. Please try again.'
            ], 500);
        }
    }

    /**
     * Remove item from cart (AJAX).
     */
    public function remove($itemId)
    {
        try {
            $cart = $this->getCart();

            if (!$cart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart not found.'
                ], 404);
            }

            $cartItem = $cart->items()->findOrFail($itemId);
            $cartItem->delete();

            $cart = $cart->fresh();

            // Get detailed calculations
            $detailedTotals = $cart->calculateDetailedTotals();
            
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart.',
                'cart_subtotal' => number_format($cart->calculateSubtotal(), 2),
                'cart_tax' => number_format($cart->calculateTax(), 2),
                'cart_total' => number_format($cart->calculateTotal(), 2),
                'cart_count' => $cart->getTotalItemsCount(),
                'is_empty' => $cart->isEmpty(),
                'detailed_totals' => [
                    'regular' => [
                        'subtotal' => number_format($detailedTotals['regular']['subtotal'], 2),
                        'freight' => number_format($detailedTotals['regular']['freight'], 2),
                        'insurance' => number_format($detailedTotals['regular']['insurance'], 2),
                        'misc_charges' => number_format($detailedTotals['regular']['misc_charges'], 2),
                        'discount' => number_format($detailedTotals['regular']['discount'], 2),
                        'tax' => number_format($detailedTotals['regular']['tax'], 2),
                        'total' => number_format($detailedTotals['regular']['total'], 2),
                    ],
                    'mandi' => [
                        'subtotal' => number_format($detailedTotals['mandi']['subtotal'], 2),
                        'sorting_charges' => number_format($detailedTotals['mandi']['sorting_charges'], 2),
                        'packing_charges' => number_format($detailedTotals['mandi']['packing_charges'], 2),
                        'handling_charges' => number_format($detailedTotals['mandi']['handling_charges'], 2),
                        'loading_charges' => number_format($detailedTotals['mandi']['loading_charges'], 2),
                        'mandi_tax' => number_format($detailedTotals['mandi']['mandi_tax'], 2),
                        'primary_commission' => number_format($detailedTotals['mandi']['primary_commission'], 2),
                        'secondary_commission' => number_format($detailedTotals['mandi']['secondary_commission'], 2),
                        'discount' => number_format($detailedTotals['mandi']['discount'], 2),
                        'tax' => number_format($detailedTotals['mandi']['tax'], 2),
                        'total' => number_format($detailedTotals['mandi']['total'], 2),
                    ],
                    'grand_total' => [
                        'subtotal' => number_format($detailedTotals['grand_total']['subtotal'], 2),
                        'additional_charges' => number_format($detailedTotals['grand_total']['additional_charges'], 2),
                        'discount' => number_format($detailedTotals['grand_total']['discount'], 2),
                        'tax' => number_format($detailedTotals['grand_total']['tax'], 2),
                        'total' => number_format($detailedTotals['grand_total']['total'], 2),
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Cart remove error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to remove item. Please try again.'
            ], 500);
        }
    }

    /**
     * Clear entire cart (AJAX).
     */
    public function clear()
    {
        try {
            $cart = $this->getCart();

            if (!$cart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart not found.'
                ], 404);
            }

            $cart->clear();

            return response()->json([
                'success' => true,
                'message' => 'Cart cleared successfully!',
                'cart_count' => 0,
            ]);
        } catch (\Exception $e) {
            \Log::error('Cart clear error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to clear cart. Please try again.'
            ], 500);
        }
    }

    /**
     * Get cart item count (AJAX).
     */
    public function count()
    {
        $cart = $this->getCart();

        return response()->json([
            'success' => true,
            'count' => $cart ? $cart->getTotalItemsCount() : 0,
        ]);
    }

    /**
     * Validate cart stock before checkout (AJAX).
     */
    public function validateStock()
    {
        $cart = $this->getCart();

        if (!$cart || $cart->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.',
                'errors' => []
            ], 400);
        }

        $errors = $cart->validateStock();

        if (!empty($errors)) {
            return response()->json([
                'success' => false,
                'message' => 'Some items in your cart are no longer available.',
                'errors' => $errors
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'All items are available.',
        ]);
    }

    /**
     * Get mini cart data for navbar (AJAX)
     */
    public function miniCart()
    {
        try {
            $cart = $this->getCart();

            if (!$cart) {
                return response()->json([
                    'success' => true,
                    'cart_count' => 0,
                    'items' => [],
                    'subtotal' => 0
                ]);
            }

            // Get last 3 items with details
            $items = $cart->items()
                ->with(['product', 'inventory.consignment'])
                ->latest()
                ->take(3)
                ->get();

            return response()->json([
                'success' => true,
                'cart_count' => $cart->getTotalItemsCount(),
                'items' => $items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'product_name' => $item->product->product_name,
                        'product_slug' => $item->product->slug,
                        'image' => $item->product->image_primary ? asset('storage/' . $item->product->image_primary) : null,
                        'inventory_display_name' => $item->inventory_display_name,
                        'quantity' => $item->quantity,
                        'price' => $item->price_at_addition,
                        'subtotal' => $item->subtotal
                    ];
                }),
                'remaining_count' => max(0, $cart->getTotalItemsCount() - 3),
                'subtotal' => $cart->calculateSubtotal(),
                'tax' => $cart->calculateTax(),
                'total' => $cart->calculateTotal()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get mini cart: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to load cart'
            ], 500);
        }
    }

    /**
     * Get detailed cart calculations (AJAX endpoint for real-time updates)
     */
    public function getDetailedCalculations()
    {
        try {
            $cart = $this->getCart();

            if (!$cart || $cart->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'regular' => [
                            'subtotal' => '0.00',
                            'freight' => '0.00',
                            'insurance' => '0.00',
                            'misc_charges' => '0.00',
                            'discount' => '0.00',
                            'tax' => '0.00',
                            'total' => '0.00',
                        ],
                        'mandi' => [
                            'subtotal' => '0.00',
                            'sorting_charges' => '0.00',
                            'packing_charges' => '0.00',
                            'handling_charges' => '0.00',
                            'loading_charges' => '0.00',
                            'mandi_tax' => '0.00',
                            'primary_commission' => '0.00',
                            'secondary_commission' => '0.00',
                            'discount' => '0.00',
                            'tax' => '0.00',
                            'total' => '0.00',
                        ],
                        'grand_total' => [
                            'subtotal' => '0.00',
                            'additional_charges' => '0.00',
                            'discount' => '0.00',
                            'tax' => '0.00',
                            'total' => '0.00',
                        ]
                    ]
                ]);
            }

            $detailedTotals = $cart->calculateDetailedTotals();

            return response()->json([
                'success' => true,
                'data' => [
                    'regular' => [
                        'subtotal' => number_format($detailedTotals['regular']['subtotal'], 2),
                        'freight' => number_format($detailedTotals['regular']['freight'], 2),
                        'insurance' => number_format($detailedTotals['regular']['insurance'], 2),
                        'misc_charges' => number_format($detailedTotals['regular']['misc_charges'], 2),
                        'discount' => number_format($detailedTotals['regular']['discount'], 2),
                        'tax' => number_format($detailedTotals['regular']['tax'], 2),
                        'total' => number_format($detailedTotals['regular']['total'], 2),
                    ],
                    'mandi' => [
                        'subtotal' => number_format($detailedTotals['mandi']['subtotal'], 2),
                        'sorting_charges' => number_format($detailedTotals['mandi']['sorting_charges'], 2),
                        'packing_charges' => number_format($detailedTotals['mandi']['packing_charges'], 2),
                        'handling_charges' => number_format($detailedTotals['mandi']['handling_charges'], 2),
                        'loading_charges' => number_format($detailedTotals['mandi']['loading_charges'], 2),
                        'mandi_tax' => number_format($detailedTotals['mandi']['mandi_tax'], 2),
                        'primary_commission' => number_format($detailedTotals['mandi']['primary_commission'], 2),
                        'secondary_commission' => number_format($detailedTotals['mandi']['secondary_commission'], 2),
                        'discount' => number_format($detailedTotals['mandi']['discount'], 2),
                        'tax' => number_format($detailedTotals['mandi']['tax'], 2),
                        'total' => number_format($detailedTotals['mandi']['total'], 2),
                    ],
                    'grand_total' => [
                        'subtotal' => number_format($detailedTotals['grand_total']['subtotal'], 2),
                        'additional_charges' => number_format($detailedTotals['grand_total']['additional_charges'], 2),
                        'discount' => number_format($detailedTotals['grand_total']['discount'], 2),
                        'tax' => number_format($detailedTotals['grand_total']['tax'], 2),
                        'total' => number_format($detailedTotals['grand_total']['total'], 2),
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Detailed calculations error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to calculate detailed totals.'
            ], 500);
        }
    }

    /**
     * Get or create cart based on authentication status.
     */
    protected function getOrCreateCart(): Cart
    {
        // Check trader guard first (for public site users)
        if (Auth::guard('trader')->check()) {
            $cart = Cart::findOrCreateForUser(Auth::guard('trader')->id());

            // Merge guest cart if exists
            $sessionId = Session::getId();
            $guestCart = Cart::where('session_id', $sessionId)
                ->whereNull('user_id')
                ->whereNull('merged_at')
                ->first();

            if ($guestCart && !$guestCart->isEmpty()) {
                $guestCart->mergeInto($cart);
                Session::forget('cart_session_id');
            }

            return $cart;
        }
        // Check default guard (web) as fallback
        elseif (Auth::check()) {
            $cart = Cart::findOrCreateForUser(Auth::id());

            // Merge guest cart if exists
            $sessionId = Session::getId();
            $guestCart = Cart::where('session_id', $sessionId)
                ->whereNull('user_id')
                ->whereNull('merged_at')
                ->first();

            if ($guestCart && !$guestCart->isEmpty()) {
                $guestCart->mergeInto($cart);
                Session::forget('cart_session_id');
            }

            return $cart;
        }
        // Guest user - create session cart
        else {
            $sessionId = Session::getId();

            // Store session ID in session for later merge
            if (!Session::has('cart_session_id')) {
                Session::put('cart_session_id', $sessionId);
            }

            return Cart::findOrCreateBySession($sessionId);
        }
    }

    /**
     * Get existing cart (doesn't create new one).
     */
    protected function getCart(): ?Cart
    {
        // Check trader guard first
        if (Auth::guard('trader')->check()) {
            return Cart::where('user_id', Auth::guard('trader')->id())->active()->first();
        }
        // Check default guard as fallback
        elseif (Auth::check()) {
            return Cart::where('user_id', Auth::id())->active()->first();
        }
        // Guest user - check by session
        else {
            $sessionId = Session::has('cart_session_id')
                ? Session::get('cart_session_id')
                : Session::getId();

            return Cart::where('session_id', $sessionId)
                ->whereNull('user_id')
                ->whereNull('merged_at')
                ->first();
        }
    }
}
