<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Consignment;
use App\Models\ConsignmentQuantity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductInventoryController extends Controller
{
    /**
     * List inventory items for a product (trader-scoped).
     */
    public function index(Product $product, Request $request)
    {
        $trader = Auth::guard('trader')->user();

        if ($product->trader_id != $trader->id) {
            abort(403, 'Unauthorized access to this product inventory.');
        }


        $query = $product->inventory()->with(['consignment', 'consignmentQuantity']);


        if ($request->has('in_stock') && $request->in_stock !== '') {
            $query->where('is_in_stock', (bool) $request->in_stock);
        }

        if ($request->has('search') && $request->search) {
            $s = $request->search;
            $query->whereHas('consignment', function ($q) use ($s) {
                $q->where('consignment_name', 'like', "%{$s}%");
            });
        }

        $inventories = $query->paginate(setting('products.display.per_page', 15));

        return view('trader.products.inventory.index', compact('product', 'inventories'));
    }

    /**
     * Show form to create a new inventory item for a product.
     */
    public function create(Product $product)
    {
        $trader = Auth::guard('trader')->user();
        if ($product->trader_id != $trader->id) {
            abort(403);
        }

        $consignments = Consignment::where('is_active', true)->orderBy('sort_order')->get();
        $consignmentQuantities = ConsignmentQuantity::where('is_active', true)->get();
        $packageTypes = \App\Models\PackageType::where('active', true)->orderBy('order')->get();
        $uoms = config('uom.all', ['Kg', 'Quintal', 'Metric Ton', 'Grams', 'Liters', 'Gallons']);

        return view('trader.products.inventory.create', compact('product', 'consignments', 'consignmentQuantities', 'packageTypes', 'uoms'));
    }

    /**
     * Store a new inventory item.
     */
    public function store(Request $request, Product $product)
    {
        $trader = Auth::guard('trader')->user();
        if ($product->trader_id != $trader->id) {
            abort(403);
        }

        // Log the request for debugging
        \Log::info('Inventory store request', [
            'product_id' => $product->id,
            'trader_id' => $trader->id,
            'request_data' => $request->all()
        ]);

        $rules = [
            'consignment_ids' => 'required|array|min:1',
            'consignment_ids.*' => 'exists:consignments,id',
            'uoms' => 'required|array|min:1',
            'uoms.*' => 'string',
            // These are now optional - kept for backwards compatibility
            'consignment_quantity_id' => 'nullable|exists:consignment_quantities,id',
            'custom_quantity' => 'nullable|numeric|min:0.01',
            'custom_quantity_label' => 'nullable|string|max:100',
            'available_quantity' => 'required|numeric|min:0',
            'price_per_uom' => 'required|numeric|min:0',
            'net_weight' => 'nullable|numeric|min:0',
            'min_stock_alert' => 'nullable|integer|min:0',
            // Pricing fields
            'sub_total' => 'nullable|numeric|min:0',
            'gst_percentage' => 'nullable|numeric|min:0|max:100',
            'gst_amount' => 'nullable|numeric|min:0',
            'freight' => 'nullable|numeric|min:0',
            'insurance' => 'nullable|numeric|min:0',
            'misc_charges' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            // Mandi fields
            'sorting_charges' => 'nullable|numeric|min:0',
            'packing_charges' => 'nullable|numeric|min:0',
            'handling_charges' => 'nullable|numeric|min:0',
            'loading_charges' => 'nullable|numeric|min:0',
            'mandi_tax' => 'nullable|numeric|min:0',
            'primary_commission' => 'nullable|numeric|min:0',
            'secondary_commission' => 'nullable|numeric|min:0',
            'final_price' => 'required|numeric|min:0',
            'package_type_id' => 'nullable|exists:package_types,id',
            'package_description' => 'nullable|string|max:500',
            'format_type' => 'required|in:regular,mandi',
        ];

        $messages = [
            'uoms.required' => 'Please select at least one unit of measurement (UOM).',
            'uoms.min' => 'Please select at least one unit of measurement (UOM).',
            'consignment_ids.required' => 'Please select at least one consignment load type.',
            'consignment_ids.min' => 'Please select at least one consignment load type.',
        ];

        $data = $request->validate($rules, $messages);

        \Log::info('Validation passed', ['validated_data' => $data]);

        try {
            DB::beginTransaction();

            // Set UOM for predefined quantities
            if (!empty($data['consignment_quantity_id'])) {
                $quantity = ConsignmentQuantity::find($data['consignment_quantity_id']);
                $data['uom'] = $quantity->uom;
            }

            // Set consignment_id for backward compatibility (use first selected)
            if (!empty($data['consignment_ids']) && is_array($data['consignment_ids'])) {
                $data['consignment_id'] = $data['consignment_ids'][0];
            }

            // Set uom for backward compatibility (use first selected)
            if (!empty($data['uoms']) && is_array($data['uoms'])) {
                $data['uom'] = $data['uoms'][0];
            }

            $data['product_id'] = $product->id;
            $data['reserved_quantity'] = 0;
            $data['sold_quantity'] = 0;
            $data['is_in_stock'] = (isset($data['available_quantity']) && $data['available_quantity'] > 0);
            $data['cost_per_uom'] = $data['price_per_uom']; // Set cost per UOM to the selling price

            $inventory = ProductInventory::create($data);

            // Load product relationship to ensure it's available
            $inventory->load('product');

            // Calculate validity based on logic
            $inventory->calculateValidity();
            $inventory->save();

            // calculate final price using model helper
            $inventory->updateFinalPrice();

            DB::commit();

            \Log::info('Inventory created successfully', ['inventory_id' => $inventory->id]);

            return redirect()->route('trader.products.inventory.index', $product->id)
                ->with('success', 'Inventory item added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to create inventory', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->withInput()->with('error', 'Failed to add inventory: ' . $e->getMessage());
        }
    }

    /**
     * Show an inventory item.
     */
    public function show(Product $product, ProductInventory $inventory)
    {
        $trader = Auth::guard('trader')->user();
        if ($product->trader_id != $trader->id || $inventory->product_id != $product->id) {
            abort(403);
        }

        $inventory->load(['consignment', 'consignmentQuantity']);
        return view('trader.products.inventory.show', compact('product', 'inventory'));
    }

    /**
     * Show edit form for an inventory item.
     */
    public function edit(Product $product, ProductInventory $inventory)
    {
        $trader = Auth::guard('trader')->user();
        if ($product->trader_id != $trader->id || $inventory->product_id != $product->id) {
            abort(403);
        }

        $consignments = Consignment::where('is_active', true)->orderBy('sort_order')->get();
        $consignmentQuantities = ConsignmentQuantity::where('is_active', true)->get();
        $packageTypes = \App\Models\PackageType::where('active', true)->orderBy('order')->get();
        $uoms = config('uom.all', ['Kg', 'Quintal', 'Metric Ton', 'Grams', 'Liters', 'Gallons']);

        return view('trader.products.inventory.edit', compact('product', 'inventory', 'consignments', 'consignmentQuantities', 'packageTypes', 'uoms'));
    }

    /**
     * Update inventory item.
     */
    public function update(Request $request, Product $product, ProductInventory $inventory)
    {
        $trader = Auth::guard('trader')->user();
        if ($product->trader_id != $trader->id || $inventory->product_id != $product->id) {
            abort(403);
        }

        $rules = [
            'consignment_ids' => 'required|array|min:1',
            'consignment_ids.*' => 'exists:consignments,id',
            'uoms' => 'required|array|min:1',
            'uoms.*' => 'string',
            // These are now optional - kept for backwards compatibility
            'consignment_quantity_id' => 'nullable|exists:consignment_quantities,id',
            'custom_quantity' => 'nullable|numeric|min:0.01',
            'custom_quantity_label' => 'nullable|string|max:100',
            'available_quantity' => 'required|numeric|min:0',
            'price_per_uom' => 'required|numeric|min:0',
            'net_weight' => 'nullable|numeric|min:0',
            'min_stock_alert' => 'nullable|integer|min:0',
            // Pricing fields same as store
            'sub_total' => 'nullable|numeric|min:0',
            'gst_percentage' => 'nullable|numeric|min:0|max:100',
            'gst_amount' => 'nullable|numeric|min:0',
            'freight' => 'nullable|numeric|min:0',
            'insurance' => 'nullable|numeric|min:0',
            'misc_charges' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'sorting_charges' => 'nullable|numeric|min:0',
            'packing_charges' => 'nullable|numeric|min:0',
            'handling_charges' => 'nullable|numeric|min:0',
            'loading_charges' => 'nullable|numeric|min:0',
            'mandi_tax' => 'nullable|numeric|min:0',
            'primary_commission' => 'nullable|numeric|min:0',
            'secondary_commission' => 'nullable|numeric|min:0',
            'final_price' => 'required|numeric|min:0',
            'package_type_id' => 'nullable|exists:package_types,id',
            'package_description' => 'nullable|string|max:500',
            'format_type' => 'required|in:regular,mandi',
        ];

        $messages = [
            'uoms.required' => 'Please select at least one unit of measurement (UOM).',
            'uoms.min' => 'Please select at least one unit of measurement (UOM).',
            'consignment_ids.required' => 'Please select at least one consignment load type.',
            'consignment_ids.min' => 'Please select at least one consignment load type.',
        ];

        $data = $request->validate($rules, $messages);

        try {
            DB::beginTransaction();

            // Set UOM for predefined quantities
            if (!empty($data['consignment_quantity_id'])) {
                $quantity = ConsignmentQuantity::find($data['consignment_quantity_id']);
                $data['uom'] = $quantity->uom;
            }

            // Set consignment_id for backward compatibility (use first selected)
            if (!empty($data['consignment_ids']) && is_array($data['consignment_ids'])) {
                $data['consignment_id'] = $data['consignment_ids'][0];
            }

            // Set uom for backward compatibility (use first selected)
            if (!empty($data['uoms']) && is_array($data['uoms'])) {
                $data['uom'] = $data['uoms'][0];
            }

            $isInactive = $inventory->status === 'inactive';

            $inventory->update($data);

            // If inventory was inactive, or if specifically requested (could be added to request), renew validity
            if ($isInactive) {
                $inventory->renewValidity();
            }

            $inventory->updateFinalPrice();

            DB::commit();

            return redirect()->route('trader.products.inventory.index', $product->id)
                ->with('success', 'Inventory item updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update inventory: ' . $e->getMessage());
        }
    }

    /**
     * Delete an inventory item.
     */
    public function destroy(Product $product, ProductInventory $inventory)
    {
        $trader = Auth::guard('trader')->user();
        if ($product->trader_id != $trader->id || $inventory->product_id != $product->id) {
            abort(403);
        }

        try {
            $inventory->delete();
            return back()->with('success', 'Inventory item deleted.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete inventory: ' . $e->getMessage());
        }
    }

    /**
     * Resubmit/Renew inventory validity (Task 124).
     */
    public function resubmit(Product $product, ProductInventory $inventory)
    {
        $trader = Auth::guard('trader')->user();
        if ($product->trader_id != $trader->id || $inventory->product_id != $product->id) {
            abort(403);
        }

        try {
            $inventory->renewValidity();
            return back()->with('success', 'Inventory resubmitted successfully. New validity period applied.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to resubmit inventory: ' . $e->getMessage());
        }
    }

    /**
     * Get consignment quantities for AJAX requests.
     * Used by create/edit forms to populate quantity dropdown.
     */
    public function getConsignmentQuantities($consignmentId)
    {
        $quantities = ConsignmentQuantity::where('consignment_id', $consignmentId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'quantity', 'uom', 'quantity_label', 'net_weight']);

        return response()->json([
            'success' => true,
            'quantities' => $quantities,
            'has_predefined' => $quantities->isNotEmpty()
        ]);
    }
}
