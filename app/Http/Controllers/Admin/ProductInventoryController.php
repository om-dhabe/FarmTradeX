<?php

namespace App\Http\Controllers\Admin;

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
     * List inventory items for a product (admin can view any product).
     */
    public function index(Product $product, Request $request)
    {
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

        $inventories = $query->paginate(15);

        return view('admin.products.inventory.index', compact('product', 'inventories'));
    }

    /**
     * Show form to create a new inventory item for a product.
     */
    public function create(Product $product)
    {
        $consignments = Consignment::where('is_active', true)->orderBy('sort_order')->get();
        $consignmentQuantities = ConsignmentQuantity::where('is_active', true)->get();

        return view('admin.products.inventory.create', compact('product', 'consignments', 'consignmentQuantities'));
    }

    /**
     * Store a new inventory item.
     */
    public function store(Request $request, Product $product)
    {
        $rules = [
            'consignment_id' => 'required|exists:consignments,id',
            // Either predefined quantity OR custom quantity required
            'consignment_quantity_id' => 'required_without:custom_quantity|nullable|exists:consignment_quantities,id',
            'custom_quantity' => 'required_without:consignment_quantity_id|nullable|numeric|min:0.01',
            'custom_uom' => 'required_with:custom_quantity|nullable|string|max:20',
            'custom_quantity_label' => 'required_with:custom_quantity|nullable|string|max:100',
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
            'sorting_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'packing_charges' => 'nullable|numeric|min:0',
            'packing_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'handling_charges' => 'nullable|numeric|min:0',
            'handling_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'loading_charges' => 'nullable|numeric|min:0',
            'loading_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'mandi_tax' => 'nullable|numeric|min:0',
            'mandi_tax_percentage' => 'nullable|numeric|min:0|max:100',
            'labour_charges' => 'nullable|numeric|min:0',
            'labour_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'transport_charges' => 'nullable|numeric|min:0',
            'transport_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'final_price' => 'required|numeric|min:0',
        ];

        $messages = [
            'consignment_quantity_id.required_without' => 'Please select a predefined quantity or enter custom quantity details.',
            'custom_quantity.required_without' => 'Please enter a custom quantity or select a predefined quantity.',
            'custom_quantity_label.required_with' => 'Custom quantity label is required when entering custom quantity.',
            'custom_uom.required_with' => 'Unit of measure is required when entering custom quantity.',
        ];

        $data = $request->validate($rules, $messages);

        try {
            DB::beginTransaction();

            $data['product_id'] = $product->id;
            $data['reserved_quantity'] = 0;
            $data['sold_quantity'] = 0;
            $data['is_in_stock'] = (isset($data['available_quantity']) && $data['available_quantity'] > 0);
            $data['created_by'] = Auth::guard('admin')->id();

            // Set tax_rate from gst_percentage for tax calculations
            $data['tax_rate'] = $data['gst_percentage'] ?? 0;

            $inventory = ProductInventory::create($data);

            DB::commit();

            return redirect()->route('admin.products.inventory.index', $product->id)
                ->with('success', 'Inventory item added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to add inventory: ' . $e->getMessage());
        }
    }

    /**
     * Show an inventory item.
     */
    public function show(Product $product, ProductInventory $inventory)
    {
        if ($inventory->product_id !== $product->id) {
            abort(404, 'Inventory item not found for this product.');
        }

        $inventory->load(['consignment', 'consignmentQuantity']);
        return view('admin.products.inventory.show', compact('product', 'inventory'));
    }

    /**
     * Show edit form for an inventory item.
     */
    public function edit(Product $product, ProductInventory $inventory)
    {
        if ($inventory->product_id !== $product->id) {
            abort(404, 'Inventory item not found for this product.');
        }

        $consignments = Consignment::where('is_active', true)->orderBy('sort_order')->get();
        $consignmentQuantities = ConsignmentQuantity::where('is_active', true)->get();

        return view('admin.products.inventory.edit', compact('product', 'inventory', 'consignments', 'consignmentQuantities'));
    }

    /**
     * Update inventory item.
     */
    public function update(Request $request, Product $product, ProductInventory $inventory)
    {
        if ($inventory->product_id !== $product->id) {
            abort(404, 'Inventory item not found for this product.');
        }

        $rules = [
            'consignment_id' => 'required|exists:consignments,id',
            // Either predefined quantity OR custom quantity required
            'consignment_quantity_id' => 'required_without:custom_quantity|nullable|exists:consignment_quantities,id',
            'custom_quantity' => 'required_without:consignment_quantity_id|nullable|numeric|min:0.01',
            'custom_uom' => 'required_with:custom_quantity|nullable|string|max:20',
            'custom_quantity_label' => 'required_with:custom_quantity|nullable|string|max:100',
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
            'sorting_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'packing_charges' => 'nullable|numeric|min:0',
            'packing_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'handling_charges' => 'nullable|numeric|min:0',
            'handling_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'loading_charges' => 'nullable|numeric|min:0',
            'loading_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'mandi_tax' => 'nullable|numeric|min:0',
            'mandi_tax_percentage' => 'nullable|numeric|min:0|max:100',
            'labour_charges' => 'nullable|numeric|min:0',
            'labour_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'transport_charges' => 'nullable|numeric|min:0',
            'transport_charges_percentage' => 'nullable|numeric|min:0|max:100',
            'final_price' => 'required|numeric|min:0',
            'valid_until' => 'nullable|date',
            'status' => 'nullable|in:active,inactive',
        ];

        $messages = [
            'consignment_quantity_id.required_without' => 'Please select a predefined quantity or enter custom quantity details.',
            'custom_quantity.required_without' => 'Please enter a custom quantity or select a predefined quantity.',
            'custom_quantity_label.required_with' => 'Custom quantity label is required when entering custom quantity.',
            'custom_uom.required_with' => 'Unit of measure is required when entering custom quantity.',
        ];

        $data = $request->validate($rules, $messages);

        try {
            DB::beginTransaction();

            $data['updated_by'] = Auth::guard('admin')->id();
            $data['is_in_stock'] = (isset($data['available_quantity']) && $data['available_quantity'] > 0);

            // Set tax_rate from gst_percentage for tax calculations
            $data['tax_rate'] = $data['gst_percentage'] ?? 0;

            $inventory->update($data);

            DB::commit();

            return redirect()->route('admin.products.inventory.index', $product->id)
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
        if ($inventory->product_id !== $product->id) {
            abort(404, 'Inventory item not found for this product.');
        }

        try {
            $inventory->delete();
            return back()->with('success', 'Inventory item deleted.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete inventory: ' . $e->getMessage());
        }
    }
}
