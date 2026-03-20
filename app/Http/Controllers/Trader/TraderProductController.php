<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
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

class TraderProductController extends Controller
{
    /**
     * Display the trader dashboard with statistics.
     */
    public function dashboard()
    {
        $trader = Auth::guard('trader')->user();

        // Gather statistics
        $stats = [
            'total_products' => Product::where('trader_id', $trader->id)->count(),
            'pending_approval_products' => Product::where('trader_id', $trader->id)->where('approval_status', 0)->count(),
            'active_supplier_orders' => \App\Models\TraderOrder::where('trader_id', $trader->id)
                ->whereIn('fulfillment_status', ['pending', 'confirmed', 'shipped'])->count(),
            'total_orders' => \App\Models\TraderOrder::where('trader_id', $trader->id)->count(),
            'pending_orders' => \App\Models\TraderOrder::where('trader_id', $trader->id)
                ->where('fulfillment_status', 'pending')->count(),
            'total_revenue' => \App\Models\TraderOrder::where('trader_id', $trader->id)
                ->whereHas('parentOrder', function ($q) {
                    $q->where('payment_status', 'paid');
                })
                ->sum('total_amount'),
        ];

        // Low stock alerts (products with inventory < 10)
        $lowStockProducts = Product::where('trader_id', $trader->id)
            ->whereHas('inventory', function ($q) {
                $q->where('available_quantity', '<', 10);
            })
            ->with('inventory')
            ->take(5)
            ->get();

        // Expiring products (within 30 days)
        $expiringProducts = Product::where('trader_id', $trader->id)
            ->where('is_active', true)
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '<=', now()->addDays(30))
            ->whereDate('expires_at', '>=', now())
            ->take(5)
            ->get();

        // Get recent orders (orders to fulfill as seller)
        $recentOrders = \App\Models\TraderOrder::where('trader_id', $trader->id)
            ->with(['parentOrder.buyer', 'items'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get recent purchase orders (orders where trader is the buyer)
        $recentPurchaseOrders = \App\Models\Order::where('buyer_id', $trader->id)
            ->with(['items'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('trader.dashboard', compact('stats', 'recentOrders', 'recentPurchaseOrders', 'lowStockProducts', 'expiringProducts'));
    }

    /**
     * Display a listing of trader's products.
     */
    public function index(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $query = Product::where('trader_id', $trader->id)
            ->with(['category', 'subCategory']);

        // Filter by approval status
        if ($request->has('status')) {
            switch ($request->status) {
                case 'pending':
                    $query->where('approval_status', 0);
                    break;
                case 'approved':
                    $query->where('approval_status', 1);
                    break;
                case 'rejected':
                    $query->where('approval_status', 2);
                    break;
                case 'active':
                    $query->where('is_active', true);
                    break;
                case 'inactive':
                    $query->where('is_active', false);
                    break;
            }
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

        $products = $query->paginate(setting('products.display.per_page', 15));

        // Stats for dashboard
        $stats = [
            'total' => Product::where('trader_id', $trader->id)->count(),
            'pending' => Product::where('trader_id', $trader->id)->where('approval_status', 0)->count(),
            'approved' => Product::where('trader_id', $trader->id)->where('approval_status', 1)->count(),
            'rejected' => Product::where('trader_id', $trader->id)->where('approval_status', 2)->count(),
            'active' => Product::where('trader_id', $trader->id)->where('is_active', true)->count(),
        ];

        return view('trader.products.index', compact('products', 'stats'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {

        $categories = Category::active()->orderBy('category_name')->get();

        $states = State::active()->orderBy('state_name')->get();


        return view('trader.products.create', compact('categories', 'states'));
    }
    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $trader = Auth::guard('trader')->user();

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
            'custom_fields' => 'nullable|array',
            'custom_fields.*' => 'nullable|string|max:255',

            // Dispatch Location
            'dispatch_country' => 'nullable|string|max:255',
            'dispatch_state_id' => 'nullable|exists:states,id',
            'dispatch_city' => 'nullable|string|max:100',
            'dispatch_port' => 'nullable|string|max:255',
            'dispatch_pincode' => 'nullable|string|max:20',
            'dispatch_schedule' => 'required|string|in:same_day,day_2,day_3,day_4,day_5,day_6,to_be_confirmed',
            'supply_area' => 'nullable|string',

            // Transport & Insurance
            'transport_charges_type' => 'nullable|in:paid_by_seller,paid_by_buyer,included,negotiable',
            'transport_charges_amount' => 'nullable|numeric|min:0',
            'transport_charges_notes' => 'nullable|string',
            'insurance_type' => 'nullable|in:not_available,optional,included,mandatory,extra',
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
        ]);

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
                        // Regex: matches 123, 123.45, 123%, 123.45%
                        if (!preg_match('/^\d+(\.\d+)?%?$/', $value)) {
                            $customErrors["custom_fields.{$slug}"] = "The {$param->parameter_name} must be a number or percentage (e.g., 50%).";
                        }
                    }
                    // Alphanumeric
                    elseif ($param->data_type === 'alphanumeric') {
                        // Regex: Alphanumeric and spaces allowed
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

        DB::beginTransaction();

        try {
            // Set trader-specific fields
            $validated['trader_id'] = $trader->id;
            $validated['created_by'] = $trader->id;
            $validated['created_by_type'] = 'trader';

            // Auto-set approval status based on settings
            if (setting('products.approval.require_approval_for_traders', true)) {
                $validated['approval_status'] = 0; // Pending
                $validated['is_approved'] = false;
            } else {
                $validated['approval_status'] = 1; // Auto-approved
                $validated['is_approved'] = true;
                $validated['approved_by'] = null;
                $validated['approved_at'] = now();
            }

            // Set default active status
            $validated['is_active'] = true;

            // Handle quality standards array -> JSON conversion
            if (isset($validated['quality_standards']) && is_array($validated['quality_standards'])) {
                $validated['quality_standards'] = json_encode($validated['quality_standards']);
            }

            // Handle image uploads
            if ($request->hasFile('image_primary')) {
                $validated['image_primary'] = $request->file('image_primary')->store('products/primary', 'public');
            }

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

            // Create product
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

            // Send notification to admin if approval is required
            if (setting('products.approval.require_approval_for_traders', true)) {
                event(new \App\Events\AdminNewProductSubmission($product));
            }

            return redirect()
                ->route('trader.products.index')
                ->with('success', 'Product created successfully! ' .
                    (setting('products.approval.require_approval_for_traders', true)
                        ? 'It will be visible after admin approval.'
                        : ''));
        } catch (\Exception $e) {
            DB::rollBack();

            // Log the error for debugging


            return back()
                ->withInput()
                ->with('error', 'Failed to create product: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        $trader = Auth::guard('trader')->user();

        // Ensure trader can only view their own products
        if ($product->trader_id != $trader->id) {
            abort(403, 'Unauthorized access to this product.');
        }

        $product->load(['category', 'subCategory', 'dispatchState', 'dispatchCity', 'stockUnit', 'parameterValues.parameter']);

        return view('trader.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $trader = Auth::guard('trader')->user();

        // Ensure trader can only edit their own products
        if ($product->trader_id != $trader->id) {
            // Better error message for debugging
            $errorMsg = 'Unauthorized access to this product. ';
            if (config('app.debug')) {
                $errorMsg .= "Product belongs to trader ID: {$product->trader_id}, but you are logged in as trader ID: {$trader->id}";
            }
            abort(403, $errorMsg);
        }

        // Check if product can be edited based on approval status
        if (!$this->canEditProduct($product)) {
            return back()->with('error', 'This product cannot be edited in its current state.');
        }

        $categories = Category::active()->orderBy('category_name')->get();
        $subCategories = SubCategory::where('category_id', $product->category_id)->active()->get();
        $countries = Country::active()->orderBy('country_name')->get();

        // Find country ID based on dispatch_country name, default to India (ID 1)
        $countryId = 1; // Default to India
        if ($product->dispatch_country) {
            $country = Country::where('country_name', $product->dispatch_country)->first();
            if ($country) {
                $countryId = $country->id;
            }
        }

        $states = State::where('country_id', $countryId)->active()->get();
        $cities = City::where('state_id', $product->dispatch_state_id)->active()->get();
        $uoms = UnitOfMeasure::active()->orderBy('unit_name')->get();

        // Load existing parameter values
        $product->load('parameterValues.parameter');

        return view('trader.products.edit', compact('product', 'categories', 'subCategories', 'countries', 'states', 'cities', 'uoms'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $trader = Auth::guard('trader')->user();

        // Ensure trader can only update their own products
        if ($product->trader_id != $trader->id) {
            abort(403, 'Unauthorized access to this product.');
        }

        // Check if product can be edited
        if (!$this->canEditProduct($product)) {
            return back()->with('error', 'This product cannot be edited in its current state.');
        }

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
            'custom_fields' => 'nullable|array',
            'custom_fields.*' => 'nullable|string|max:255',

            // Dispatch Location
            'dispatch_country' => 'nullable|string|max:255',
            'dispatch_state_id' => 'nullable|exists:states,id',
            'dispatch_city' => 'nullable|string|max:100',
            'dispatch_port' => 'nullable|string|max:255',
            'dispatch_pincode' => 'nullable|string|max:20',
            'dispatch_schedule' => 'required|string|in:same_day,day_2,day_3,day_4,day_5,day_6',
            'supply_area' => 'nullable|string',

            // Transport & Insurance
            'transport_charges_type' => 'nullable|in:paid_by_seller,paid_by_buyer,included,negotiable',
            'transport_charges_amount' => 'nullable|numeric|min:0',
            'transport_charges_notes' => 'nullable|string',
            'insurance_type' => 'nullable|in:not_available,optional,included,mandatory,extra',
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
        ]);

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
                        // Regex: matches 123, 123.45, 123%, 123.45%
                        if (!preg_match('/^\d+(\.\d+)?%?$/', $value)) {
                            $customErrors["custom_fields.{$slug}"] = "The {$param->parameter_name} must be a number or percentage (e.g., 50%).";
                        }
                    }
                    // Alphanumeric
                    elseif ($param->data_type === 'alphanumeric') {
                        // Regex: Alphanumeric and spaces allowed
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

        DB::beginTransaction();

        try {
            $validated['updated_by'] = $trader->id;

            // Reset approval status if editing an approved product
            if ($product->is_approved && setting('products.approval.require_approval_for_traders', true)) {
                $validated['approval_status'] = 0; // Back to pending
                $validated['is_approved'] = false;
                $validated['approved_by'] = null;
                $validated['approved_at'] = null;
                $validated['approval_remarks'] = null;
            }

            // Handle image uploads
            if ($request->hasFile('image_primary')) {
                // Delete old image
                if ($product->image_primary) {
                    Storage::disk('public')->delete($product->image_primary);
                }
                $validated['image_primary'] = $request->file('image_primary')->store('products/primary', 'public');
            }

            if ($request->hasFile('image_gallery')) {
                // Delete old gallery images
                if ($product->image_gallery) {
                    $oldImages = $product->image_gallery;
                    foreach ($oldImages as $oldImage) {
                        Storage::disk('public')->delete($oldImage);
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

            return redirect()
                ->route('trader.products.show', $product->id)
                ->with('success', 'Product updated successfully! ' .
                    ($product->wasChanged('approval_status')
                        ? 'It will need re-approval from admin.'
                        : ''));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified product from storage (soft delete).
     */
    public function destroy(Product $product)
    {
        $trader = Auth::guard('trader')->user();

        // Ensure trader can only delete their own products
        if ($product->trader_id != $trader->id) {
            abort(403, 'Unauthorized access to this product.');
        }

        // Prevent deletion of approved/active products
        if ($product->is_approved && $product->is_active) {
            return back()->with('error', 'Cannot delete an active approved product. Please deactivate it first.');
        }

        try {
            $product->delete();

            return redirect()
                ->route('trader.products.index')
                ->with('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }

    /**
     * Toggle product active status.
     */
    public function toggleStatus(Product $product)
    {
        $trader = Auth::guard('trader')->user();

        if ($product->trader_id != $trader->id) {
            abort(403);
        }

        // Only allow toggling approved products
        if (!$product->is_approved) {
            return back()->with('error', 'Only approved products can be activated/deactivated.');
        }

        $product->is_active = !$product->is_active;
        $product->save();

        return back()->with('success', 'Product ' . ($product->is_active ? 'activated' : 'deactivated') . ' successfully.');
    }

    /**
     * Check if product can be edited.
     */
    private function canEditProduct(Product $product): bool
    {
        // Allow edit if:
        // 1. Product is pending approval (status = 0)
        // 2. Product is rejected (status = 2)
        // 3. Setting allows editing pending products and product is pending

        if (in_array($product->approval_status, [0, 2])) {
            if ($product->approval_status == 0 && !setting('products.approval.allow_edit_pending', true)) {
                return false;
            }
            return true;
        }

        // Approved products can be edited but will require re-approval
        return true;
    }

    /**
     * Preview product as buyers will see it.
     */
    public function preview($id)
    {
        $trader = Auth::guard('trader')->user();

        // Load product with all necessary relationships
        $product = Product::with([
            'category',
            'subCategory',
            'trader.country',
            'trader.state',
            'trader.city',
            'inventory',
            'inventory.consignment',
            'parameterValues.parameter'
        ])->findOrFail($id);

        // Verify ownership
        if ($product->trader_id != $trader->id) {
            abort(403, 'Unauthorized access.');
        }

        // Get pricing summary from inventory
        $pricingSummary = $product->inventory()
            ->selectRaw('MIN(final_price) as min_price, MAX(final_price) as max_price, COUNT(*) as inventory_count')
            ->first();

        // Check if user is authenticated as buyer for cart functionality
        $isBuyer = Auth::guard('web')->check();

        return view('trader.products.preview', compact('product', 'pricingSummary', 'isBuyer'));
    }

    /**
     * Display expired products.
     */
    public function expiredProducts(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $query = Product::where('trader_id', $trader->id);

        // Filter by expiry status
        $expiryFilter = $request->get('status', 'expired');

        switch ($expiryFilter) {
            case 'expiring_soon':
                $days = (int) $request->get('days', 7);
                $query->expiringSoon($days);
                break;
            case 'all_with_expiry':
                $query->whereNotNull('expires_at');
                break;
            case 'expired':
            default:
                $query->expired();
                break;
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('product_code', 'like', "%{$search}%")
                    ->orWhere('hsn_code', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }

        // Order by expiry date
        $query->orderBy('expires_at', 'asc');

        $products = $query->with(['category', 'subCategory', 'inventory'])
            ->paginate(20)
            ->appends($request->query());

        // Get categories for filter
        $categories = \App\Models\Category::whereHas('products', function ($q) use ($trader) {
            $q->where('trader_id', $trader->id)
                ->whereNotNull('expires_at');
        })->get();

        // Get statistics
        $stats = [
            'expired_count' => Product::where('trader_id', $trader->id)->expired()->count(),
            'expiring_soon_7_days' => Product::where('trader_id', $trader->id)->expiringSoon(7)->count(),
            'expiring_soon_30_days' => Product::where('trader_id', $trader->id)->expiringSoon(30)->count(),
        ];

        return view('trader.products.expired', compact('products', 'categories', 'expiryFilter', 'stats'));
    }

    /**
     * Extend expiry date for a product.
     */
    public function extendExpiry(Request $request, Product $product)
    {
        $trader = Auth::guard('trader')->user();

        // Verify ownership
        if ($product->trader_id != $trader->id) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'days' => 'required|integer|min:1|max:365',
        ]);

        $product->extendExpiry($request->days);

        return redirect()->back()->with('success', "Product expiry extended by {$request->days} days successfully.");
    }

    /**
     * Remove expiry date from a product.
     */
    public function removeExpiry(Product $product)
    {
        $trader = Auth::guard('trader')->user();

        // Verify ownership
        if ($product->trader_id != $trader->id) {
            abort(403, 'Unauthorized access.');
        }

        $product->removeExpiry();

        return redirect()->back()->with('success', 'Product expiry removed successfully. Product is now permanent.');
    }
}
