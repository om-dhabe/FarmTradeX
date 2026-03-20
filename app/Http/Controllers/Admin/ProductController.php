<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Consignment;
use App\Models\ConsignmentQuantity;
use App\Models\Trader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        $query = Product::with(['trader', 'category', 'subCategory']);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('product_code', 'like', "%{$search}%")
                    ->orWhere('hsn_code', 'like', "%{$search}%");
            });
        }

        // Format filter
        if ($request->filled('format')) {
            $query->where('format_type', $request->format);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        // Approval filter
        if ($request->filled('approval')) {
            $query->where('approval_status', $request->approval);
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Trader filter
        if ($request->filled('trader_id')) {
            $query->where('trader_id', $request->trader_id);
        }

        $products = $query->latest()->paginate(15);

        $categories = Category::active()->get();
        $traders = Trader::where('status', 1)->get();

        return view('admin.products.index', compact('products', 'categories', 'traders'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = Category::active()->get();
        $traders = Trader::where('status', 1)->get();
        $consignments = Consignment::active()->with('activeQuantities')->get();

        return view('admin.products.create', compact('categories', 'traders', 'consignments'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'trader_id' => 'required|exists:traders,id',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'product_name' => 'required|string|max:255',
            'product_code' => 'nullable|string|unique:products,product_code',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'hsn_code' => 'nullable|string|max:20',
            'format_type' => 'required|in:regular,mandi',
            'dispatch_schedule' => 'required|string|in:same_day,day_2,day_3,day_4,day_5,day_6,to_be_confirmed',
            'base_price' => 'required|numeric|min:0',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'min_order_quantity' => 'nullable|numeric|min:1',
            'max_order_quantity' => 'nullable|numeric',
            'image_primary' => 'nullable|image|max:2048',
            'image_gallery.*' => 'nullable|image|max:2048',
            'featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        // Handle primary image upload
        if ($request->hasFile('image_primary')) {
            $validated['image_primary'] = $request->file('image_primary')->store('products', 'public');
        }

        // Handle gallery images upload
        if ($request->hasFile('image_gallery')) {
            $galleryImages = [];
            foreach ($request->file('image_gallery') as $image) {
                $galleryImages[] = $image->store('products/gallery', 'public');
            }
            $validated['image_gallery'] = $galleryImages;
        }

        // Calculate applicable tax
        $validated['applicable_tax'] = ($validated['base_price'] * $validated['tax_rate']) / 100;

        // Set defaults
        $validated['is_active'] = $request->has('is_active');
        $validated['featured'] = $request->has('featured');
        $validated['is_approved'] = false;
        $validated['approval_status'] = 0;
        $validated['created_by'] = auth()->guard('admin')->id();
        $validated['slug'] = Str::slug($validated['product_name']);

        // Validate custom fields (dynamic parameters)
        if ($request->has('custom_fields') && is_array($request->custom_fields)) {
            $customFields = $request->custom_fields;
            $parameterSlugs = array_keys($customFields);
            $parameters = \App\Models\Parameter::whereIn('parameter_slug', $parameterSlugs)->get()->keyBy('parameter_slug');

            $customErrors = [];
            foreach ($customFields as $slug => $value) {
                if (empty($value)) continue;
                
                if (isset($parameters[$slug])) {
                    $param = $parameters[$slug];
                    
                    // Numeric with optional percentage
                    if ($param->data_type === 'number') {
                        if (!preg_match('/^\d+(\.\d+)?%?$/', $value)) {
                            $customErrors["custom_fields.{$slug}"] = "The {$param->parameter_name} must be a number or percentage (e.g., 50%).";
                        }
                    }
                    // Alphanumeric
                    elseif ($param->data_type === 'alphanumeric') {
                        if (!preg_match('/^[a-zA-Z0-9\s]+$/', $value)) {
                            $customErrors["custom_fields.{$slug}"] = "The {$param->parameter_name} must only contain letters and numbers.";
                        }
                    }
                }
            }

            if (!empty($customErrors)) {
                return back()->withInput()->withErrors($customErrors);
            }
        }

        $product = Product::create($validated);

        // Handle custom fields (dynamic parameters)
        if ($request->has('custom_fields') && is_array($request->custom_fields)) {
            foreach ($request->custom_fields as $parameterSlug => $value) {
                if (!empty($value)) {
                    $product->setParameterValue($parameterSlug, $value);
                }
            }
        }

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'Product created successfully. Add inventory items next.');
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        $product->load(['trader', 'category', 'subCategory', 'inventory.consignment', 'inventory.consignmentQuantity', 'parameterValues.parameter']);

        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $categories = Category::active()->get();
        $subCategories = SubCategory::where('category_id', $product->category_id)->active()->get();
        $traders = Trader::where('status', 1)->get();
        $consignments = Consignment::active()->with('activeQuantities')->get();

        // Load subcategory with parameters including pivot data if product has a subcategory
        if ($product->subCategory) {
            $product->load(['subCategory.parameters' => function ($query) {
                $query->where('parameters.active', true)->orderBy('sub_category_parameter.order');
            }]);
        }

        return view('admin.products.edit', compact('product', 'categories', 'subCategories', 'traders', 'consignments'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'trader_id' => 'required|exists:traders,id',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'product_name' => 'required|string|max:255',
            'product_code' => 'nullable|string|unique:products,product_code,' . $product->id,
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'hsn_code' => 'nullable|string|max:20',
            'format_type' => 'required|in:regular,mandi',
            'dispatch_schedule' => 'required|string|in:same_day,day_2,day_3,day_4,day_5,day_6,to_be_confirmed',
            'base_price' => 'required|numeric|min:0',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'min_order_quantity' => 'nullable|numeric|min:1',
            'max_order_quantity' => 'nullable|numeric',
            'image_primary' => 'nullable|image|max:2048',
            'image_gallery.*' => 'nullable|image|max:2048',
            'featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        // Handle primary image upload
        if ($request->hasFile('image_primary')) {
            // Delete old image
            if ($product->image_primary) {
                Storage::disk('public')->delete($product->image_primary);
            }
            $validated['image_primary'] = $request->file('image_primary')->store('products', 'public');
        }

        // Handle gallery images upload
        if ($request->hasFile('image_gallery')) {
            // Delete old gallery images
            if ($product->image_gallery) {
                foreach ($product->image_gallery as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            $galleryImages = [];
            foreach ($request->file('image_gallery') as $image) {
                $galleryImages[] = $image->store('products/gallery', 'public');
            }
            $validated['image_gallery'] = $galleryImages;
        }

        // Calculate applicable tax
        $validated['applicable_tax'] = ($validated['base_price'] * $validated['tax_rate']) / 100;

        // Set boolean values
        $validated['is_active'] = $request->has('is_active');
        $validated['featured'] = $request->has('featured');
        $validated['updated_by'] = auth()->guard('admin')->id();

        // Update slug if name changed
        if ($product->product_name !== $validated['product_name']) {
            $validated['slug'] = Str::slug($validated['product_name']);
        }

        $product->update($validated);

        // Validate custom fields (dynamic parameters)
        if ($request->has('custom_fields') && is_array($request->custom_fields)) {
            $customFields = $request->custom_fields;
            $parameterSlugs = array_keys($customFields);
            $parameters = \App\Models\Parameter::whereIn('parameter_slug', $parameterSlugs)->get()->keyBy('parameter_slug');

            $customErrors = [];
            foreach ($customFields as $slug => $value) {
                if (empty($value)) continue;
                
                if (isset($parameters[$slug])) {
                    $param = $parameters[$slug];
                    
                    // Numeric with optional percentage
                    if ($param->data_type === 'number') {
                        if (!preg_match('/^\d+(\.\d+)?%?$/', $value)) {
                            $customErrors["custom_fields.{$slug}"] = "The {$param->parameter_name} must be a number or percentage (e.g., 50%).";
                        }
                    }
                    // Alphanumeric
                    elseif ($param->data_type === 'alphanumeric') {
                        if (!preg_match('/^[a-zA-Z0-9\s]+$/', $value)) {
                            $customErrors["custom_fields.{$slug}"] = "The {$param->parameter_name} must only contain letters and numbers.";
                        }
                    }
                }
            }

            if (!empty($customErrors)) {
                return back()->withInput()->withErrors($customErrors);
            }

            // Update or create custom field values
            $submittedSlugs = array_keys($request->custom_fields);
            $product->parameterValues()->whereHas('parameter', function ($query) use ($submittedSlugs) {
                $query->whereNotIn('parameter_slug', $submittedSlugs);
            })->delete();

            foreach ($request->custom_fields as $parameterSlug => $value) {
                if (!empty($value)) {
                    $product->setParameterValue($parameterSlug, $value);
                } else {
                    $parameter = \App\Models\Parameter::where('parameter_slug', $parameterSlug)->first();
                    if ($parameter) {
                        $product->parameterValues()->where('parameter_id', $parameter->id)->delete();
                    }
                }
            }
        }

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        // Delete images
        if ($product->image_primary) {
            Storage::disk('public')->delete($product->image_primary);
        }
        if ($product->image_gallery) {
            foreach ($product->image_gallery as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Approve a product.
     */
    public function approve(Request $request, Product $product)
    {
        $product->update([
            'is_approved' => true,
            'approval_status' => 1,
            'approval_remarks' => $request->input('remarks'),
            'approved_by' => auth()->guard('admin')->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Product approved successfully.');
    }

    /**
     * Reject a product.
     */
    public function reject(Request $request, Product $product)
    {
        $request->validate([
            'remarks' => 'required|string|max:500',
        ]);

        $product->update([
            'is_approved' => false,
            'approval_status' => 2,
            'approval_remarks' => $request->remarks,
            'approved_by' => auth()->guard('admin')->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Product rejected.');
    }

    /**
     * Get subcategories for a category.
     */
    public function getSubCategories($categoryId)
    {
        $subCategories = SubCategory::where('category_id', $categoryId)->active()->get();
        return response()->json($subCategories);
    }

    /**
     * Get quantities for a consignment.
     */
    public function getConsignmentQuantities($consignmentId)
    {
        $quantities = ConsignmentQuantity::where('consignment_id', $consignmentId)->active()->get();
        return response()->json($quantities);
    }
}
