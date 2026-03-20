<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Trader;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\UnitOfMeasure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    /**
     * Display a listing of all products with filters.
     */
    public function index(Request $request)
    {
        $query = Product::with(['trader', 'category', 'subCategory', 'inventory']);

        // Filter by approval status
        if ($request->has('approval_status') && $request->approval_status !== '') {
            $query->where('approval_status', $request->approval_status);
        }

        // Filter by trader
        if ($request->has('trader_id') && $request->trader_id) {
            $query->where('trader_id', $request->trader_id);
        }

        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by format type
        if ($request->has('format_type') && $request->format_type) {
            $query->where('format_type', $request->format_type);
        }

        // Filter by active status
        if ($request->has('is_active') && $request->is_active !== '') {
            $query->where('is_active', $request->is_active);
        }

        // Filter by created_by_type
        if ($request->has('created_by_type') && $request->created_by_type) {
            $query->where('created_by_type', $request->created_by_type);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('product_code', 'like', "%{$search}%")
                    ->orWhere('hsn_code', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $products = $query->paginate(setting('products.display.per_page', 20));

        // Get filter options

        $traders = Trader::where('profile_status', Trader::PROFILE_APPROVED)->orderBy('organization_name')->get();

        $categories = Category::active()->orderBy('category_name')->get();

        // Statistics
        $stats = [
            'total' => Product::count(),
            'pending' => Product::where('approval_status', 0)->count(),
            'approved' => Product::where('approval_status', 1)->count(),
            'rejected' => Product::where('approval_status', 2)->count(),
            'active' => Product::where('is_active', true)->count(),
            'trader_created' => Product::where('created_by_type', 'trader')->count(),
            'admin_created' => Product::where('created_by_type', 'admin')->count(),
        ];

        return view('admin.products.index', compact('products', 'stats', 'traders', 'categories'));
    }

    /**
     * Show the form for creating a new product (admin-created).
     */
    public function create()
    {

        $categories = Category::active()->orderBy('category_name')->get();

        $states = State::where('active', true)->orderBy('state_name')->get();


        return view('admin.products.create', compact('categories', 'states'));
    }

    /**
     * Store a newly created admin product (auto-approved).
     */
    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            // Basic Information
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'product_name' => 'required|string|max:255',
            'hsn_code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',

            // Format Type
            'format_type' => 'required|in:regular,mandi',

            // Commodity Specifications (Legacy hardcoded fields only - others are dynamic parameters)
            'origin_of_commodity' => 'nullable|string|max:200',
            'local_name' => 'nullable|string|max:200',
            'brand_trademark' => 'nullable|string|max:200',
            'commodity_specification' => 'nullable|string',
            'packaging_type' => 'nullable|string|max:200',
            'quality_standards' => 'nullable|array',
            'quality_standards.*' => 'string',

            // Dispatch Location
            'dispatch_country' => 'nullable|string|max:255',
            'dispatch_state_id' => 'nullable|exists:states,id',
            'dispatch_city' => 'nullable|string|max:100',
            'dispatch_port' => 'nullable|string|max:255',
            'dispatch_pincode' => 'nullable|string|max:20',
            'supply_area' => 'nullable|string',

            // Transport & Insurance
            'transport_charges_type' => 'nullable|in:paid_by_seller,paid_by_buyer,included,negotiable',
            'transport_charges_amount' => 'nullable|numeric|min:0',
            'transport_charges_notes' => 'nullable|string',
            'insurance_type' => 'nullable|in:not_available,optional,included,mandatory',
            'insurance_charges' => 'nullable|numeric|min:0',
            'insurance_charges_type' => 'nullable|in:fixed,percentage',
            'insurance_details' => 'nullable|string',
            'packaging_charges' => 'nullable|numeric|min:0',
            'packaging_charges_included' => 'nullable|boolean',
            'loading_charges' => 'nullable|numeric|min:0',
            'unloading_charges' => 'nullable|numeric|min:0',
            'loading_unloading_included' => 'nullable|boolean',
            'delivery_terms' => 'nullable|in:ex_warehouse,fob,cif,cfr,delivered,custom',
            'delivery_terms_notes' => 'nullable|string',

            // Validity
            'quotation_validity_period' => 'nullable|integer|min:1|max:365',
            'spot_price_subject_to_market' => 'nullable|boolean',

            // Media
            'image_primary' => 'nullable|image|max:' . setting('products.media.max_image_size', 2048),
            'image_gallery.*' => 'nullable|image|max:' . setting('products.media.max_image_size', 2048),
            'video_url' => 'nullable|url',

            // Additional
            'return_goods_policy' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',

            // Admin-specific field
            'trader_id' => 'nullable|exists:traders,id',
        ]);

        try {
            DB::beginTransaction();

            // Generate unique product code if not provided
            if (!isset($validated['product_code'])) {
                $validated['product_code'] = $this->generateProductCode();
            }

            // Admin-created products are auto-approved
            $validated['created_by_type'] = 'admin';
            $validated['approval_status'] = 1; // Auto-approved
            $validated['is_approved'] = true;
            $validated['is_active'] = true;
            $validated['created_by'] = $admin->id;
            $validated['approved_by'] = $admin->id;
            $validated['approved_at'] = now();
            $validated['approval_remarks'] = 'Admin-created product (auto-approved)';

            // Handle quality standards array -> JSON conversion
            if (isset($validated['quality_standards']) && is_array($validated['quality_standards'])) {
                $validated['quality_standards'] = json_encode($validated['quality_standards']);
            }

            // Handle primary image upload
            if ($request->hasFile('image_primary')) {
                $validated['image_primary'] = $request->file('image_primary')->store('products/primary', 'public');
            }

            // Handle gallery images
            if ($request->hasFile('image_gallery')) {
                $galleryImages = [];
                $maxGalleryImages = setting('products.media.max_gallery_images', 5);

                foreach ($request->file('image_gallery') as $index => $image) {
                    if ($index >= $maxGalleryImages) {
                        break;
                    }
                    $galleryImages[] = $image->store('products/gallery', 'public');
                }

                $validated['image_gallery'] = json_encode($galleryImages);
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

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully and is now live.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to create product: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified product with full details.
     */
    public function show(Product $product)
    {
        $product->load([
            'trader',
            'category',
            'subCategory',
            'dispatchState',
            'dispatchCity',
            'stockUnit',
            'approvedBy',
            'parameterValues.parameter',
            'inventory',
        ]);

        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $categories = Category::active()->orderBy('category_name')->get();
        $subCategories = SubCategory::where('category_id', $product->category_id)
            ->where('active', true)
            ->orderBy('sub_category_name')
            ->get();
        $countries = Country::active()->orderBy('country_name')->get();

        // Load states for India (default)
        $india = Country::where('country_name', 'India')->first();
        $states = $india ? State::where('country_id', $india->id)
            ->where('active', true)
            ->orderBy('state_name')
            ->get() : collect();

        $uoms = UnitOfMeasure::active()->orderBy('unit_name')->get();

        // Load existing parameter values
        $product->load('parameterValues.parameter');

        return view('admin.products.edit', compact('product', 'categories', 'subCategories', 'countries', 'states', 'uoms'));
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            // Basic Information
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'product_name' => 'required|string|max:255',
            'hsn_code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',

            // Format Type
            'format_type' => 'required|in:regular,mandi',

            // Commodity Specifications (Legacy hardcoded fields only - others are dynamic parameters)
            'origin_of_commodity' => 'nullable|string|max:200',
            'local_name' => 'nullable|string|max:200',
            'brand_trademark' => 'nullable|string|max:200',
            'commodity_specification' => 'nullable|string',
            'packaging_type' => 'nullable|string|max:200',
            'quality_standards' => 'nullable|array',
            'quality_standards.*' => 'string',

            // Dispatch Location
            'dispatch_country' => 'nullable|string|max:255',
            'dispatch_state_id' => 'nullable|exists:states,id',
            'dispatch_city' => 'nullable|string|max:100',
            'dispatch_port' => 'nullable|string|max:255',
            'dispatch_pincode' => 'nullable|string|max:20',
            'supply_area' => 'nullable|string',

            // Transport & Insurance
            'transport_charges_type' => 'nullable|in:paid_by_seller,paid_by_buyer,included,negotiable',
            'transport_charges_amount' => 'nullable|numeric|min:0',
            'transport_charges_notes' => 'nullable|string',
            'insurance_type' => 'nullable|in:not_available,optional,included,mandatory',
            'insurance_charges' => 'nullable|numeric|min:0',
            'insurance_charges_type' => 'nullable|in:fixed,percentage',
            'insurance_details' => 'nullable|string',
            'packaging_charges' => 'nullable|numeric|min:0',
            'packaging_charges_included' => 'nullable|boolean',
            'loading_charges' => 'nullable|numeric|min:0',
            'unloading_charges' => 'nullable|numeric|min:0',
            'loading_unloading_included' => 'nullable|boolean',
            'delivery_terms' => 'nullable|in:ex_warehouse,fob,cif,cfr,delivered,custom',
            'delivery_terms_notes' => 'nullable|string',

            // Validity
            'quotation_validity_period' => 'nullable|integer|min:1|max:365',
            'spot_price_subject_to_market' => 'nullable|boolean',

            // Media
            'image_primary' => 'nullable|image|max:' . setting('products.media.max_image_size', 2048),
            'image_gallery.*' => 'nullable|image|max:' . setting('products.media.max_image_size', 2048),
            'video_url' => 'nullable|url',

            // Additional
            'return_goods_policy' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',

            // Admin-specific
            'trader_id' => 'nullable|exists:traders,id',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            // Admin updates
            $validated['updated_by'] = $admin->id;

            // Handle quality standards array -> JSON conversion
            if (isset($validated['quality_standards']) && is_array($validated['quality_standards'])) {
                $validated['quality_standards'] = json_encode($validated['quality_standards']);
            }

            // Handle primary image upload
            if ($request->hasFile('image_primary')) {
                // Delete old image
                if ($product->image_primary) {
                    Storage::disk('public')->delete($product->image_primary);
                }
                $validated['image_primary'] = $request->file('image_primary')->store('products/primary', 'public');
            }

            // Handle gallery images
            if ($request->hasFile('image_gallery')) {
                // Delete old gallery images
                if ($product->image_gallery) {
                    $oldImages = json_decode($product->image_gallery, true);
                    if (is_array($oldImages)) {
                        foreach ($oldImages as $oldImage) {
                            Storage::disk('public')->delete($oldImage);
                        }
                    }
                }

                $galleryImages = [];
                $maxGalleryImages = setting('products.media.max_gallery_images', 5);

                foreach ($request->file('image_gallery') as $index => $image) {
                    if ($index >= $maxGalleryImages) {
                        break;
                    }
                    $galleryImages[] = $image->store('products/gallery', 'public');
                }
                $validated['image_gallery'] = json_encode($galleryImages);
            }

            $product->update($validated);

            // Handle custom fields (dynamic parameters)
            if ($request->has('custom_fields') && is_array($request->custom_fields)) {
                // First, delete existing custom fields that are not in the new submission
                $submittedSlugs = array_keys($request->custom_fields);
                $product->parameterValues()->whereHas('parameter', function ($query) use ($submittedSlugs) {
                    $query->whereNotIn('parameter_slug', $submittedSlugs);
                })->delete();

                // Update or create custom field values
                foreach ($request->custom_fields as $parameterSlug => $value) {
                    if (!empty($value)) {
                        $product->setParameterValue($parameterSlug, $value);
                    } else {
                        // If value is empty, delete the parameter value
                        $parameter = \App\Models\Parameter::where('parameter_slug', $parameterSlug)->first();
                        if ($parameter) {
                            $product->parameterValues()->where('parameter_id', $parameter->id)->delete();
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified product (soft delete).
     */
    public function destroy(Product $product)
    {
        try {
            // Only allow deletion if product is not active or has no orders
            if ($product->is_active) {
                return back()->with('error', 'Cannot delete an active product. Please deactivate it first.');
            }

            $product->delete();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }

    /**
     * Show the approval queue (pending products).
     */
    public function approvalQueue(Request $request)
    {
        $query = Product::where('approval_status', 0)
            ->where('created_by_type', 'trader')
            ->with(['trader', 'category', 'subCategory', 'inventory'])
            ->orderBy('created_at', 'asc');

        // Filter by trader
        if ($request->has('trader_id') && $request->trader_id) {
            $query->where('trader_id', $request->trader_id);
        }

        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $pendingProducts = $query->paginate(setting('products.display.per_page', 20));


        $traders = Trader::where('profile_status', Trader::PROFILE_APPROVED)->orderBy('organization_name')->get();

        $categories = Category::active()->orderBy('category_name')->get();

        $stats = [
            'pending_count' => Product::where('approval_status', 0)->where('created_by_type', 'trader')->count(),
            'today_submissions' => Product::where('approval_status', 0)
                ->where('created_by_type', 'trader')
                ->whereDate('created_at', today())
                ->count(),
        ];

        return view('admin.products.approval-queue', compact('pendingProducts', 'traders', 'categories', 'stats'));
    }

    /**
     * Approve a product.
     */
    public function approve(Request $request, Product $product)
    {
        $admin = Auth::guard('admin')->user();

        // Validate that product is pending
        if ($product->approval_status !== 0) {
            return back()->with('error', 'Product is not pending approval.');
        }

        $validated = $request->validate([
            'approval_remarks' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $product->update([
                'approval_status' => 1,
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'approval_remarks' => $validated['approval_remarks'] ?? 'Product approved by admin.',
                'is_active' => true, // Auto-activate approved products
            ]);

            DB::commit();

            // TODO: Send email notification to trader
            // Notification::send($product->trader, new ProductApprovedNotification($product));

            return back()->with('success', 'Product approved successfully. Trader will be notified.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to approve product: ' . $e->getMessage());
        }
    }

    /**
     * Reject a product.
     */
    public function reject(Request $request, Product $product)
    {
        $admin = Auth::guard('admin')->user();

        // Validate that product is pending
        if ($product->approval_status !== 0) {
            return back()->with('error', 'Product is not pending approval.');
        }

        $validated = $request->validate([
            'approval_remarks' => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $product->update([
                'approval_status' => 2,
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'approval_remarks' => $validated['approval_remarks'],
                'is_active' => false,
            ]);

            DB::commit();

            // TODO: Send email notification to trader
            // Notification::send($product->trader, new ProductRejectedNotification($product));

            return back()->with('success', 'Product rejected. Trader will be notified with the rejection reason.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to reject product: ' . $e->getMessage());
        }
    }

    /**
     * Bulk approve products.
     */
    public function bulkApprove(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
            'approval_remarks' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $count = Product::whereIn('id', $validated['product_ids'])
                ->where('approval_status', 0)
                ->update([
                    'approval_status' => 1,
                    'approved_by' => $admin->id,
                    'approved_at' => now(),
                    'approval_remarks' => $validated['approval_remarks'] ?? 'Bulk approved by admin.',
                    'is_active' => true,
                ]);

            DB::commit();

            // TODO: Send email notifications to traders

            return back()->with('success', "Successfully approved {$count} products.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to bulk approve products: ' . $e->getMessage());
        }
    }

    /**
     * Bulk reject products.
     */
    public function bulkReject(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
            'approval_remarks' => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $count = Product::whereIn('id', $validated['product_ids'])
                ->where('approval_status', 0)
                ->update([
                    'approval_status' => 2,
                    'approved_by' => $admin->id,
                    'approved_at' => now(),
                    'approval_remarks' => $validated['approval_remarks'],
                    'is_active' => false,
                ]);

            DB::commit();

            // TODO: Send email notifications to traders

            return back()->with('success', "Successfully rejected {$count} products.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to bulk reject products: ' . $e->getMessage());
        }
    }

    /**
     * Toggle product active status.
     */
    public function toggleStatus(Product $product)
    {
        // Only approved products can have their status toggled
        if ($product->approval_status !== 1) {
            return back()->with('error', 'Only approved products can be activated/deactivated.');
        }

        try {
            $product->update([
                'is_active' => !$product->is_active,
            ]);

            $status = $product->is_active ? 'activated' : 'deactivated';
            return back()->with('success', "Product {$status} successfully.");
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to toggle product status: ' . $e->getMessage());
        }
    }

    /**
     * Generate unique product code.
     */
    private function generateProductCode()
    {
        do {
            $code = 'PROD-' . strtoupper(Str::random(8));
        } while (Product::where('product_code', $code)->exists());

        return $code;
    }
}
