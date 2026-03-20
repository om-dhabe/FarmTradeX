<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'trader_id',
        'category_id',
        'sub_category_id',
        'product_name',
        'product_code',
        'description',
        'short_description',
        'hsn_code',
        'format_type',
        'is_active',
        'featured',
        'is_approved',
        'approval_status',
        'approval_remarks',
        'image_primary',
        'image_gallery',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'slug',
        'created_by',
        'updated_by',
        'approved_by',
        'approved_at',
        'expires_at',
        // Task 2 fields
        'created_by_type',
        'quotation_validity_period',
        'spot_price_subject_to_market',
        // Task 3 fields
        'dispatch_country',
        'dispatch_state_id',
        'dispatch_city_id',
        'dispatch_city', // Text field for city name (in addition to optional FK)
        'dispatch_port',
        'dispatch_pincode',
        'supply_states', // JSON array of state IDs
        'supply_area',
        'delivery_time',
        'minimum_order',
        'origin_of_commodity',
        'local_name',
        'country_of_origin',
        'grade_id',
        'grade', // Text field for grade (in addition to optional FK)
        'variety_id',
        'variety', // Text field for variety (in addition to optional FK)
        'brand_trademark',
        'commodity_specification',
        'packaging_type',
        'count',
        'color',
        'shelf_life',
        'payment_terms',
        'sample_availability',
        'custom_notes',
        'sizes',
        'quality_standards',
        'certifications',
        'vehicle_load_type_id',
        'return_goods_policy',
        'video_url',
        // Task 4 fields - Stock Tracking
        'track_inventory',
        'total_stock_quantity',
        'sold_quantity',
        'reserved_quantity',
        'stock_unit_id',
        'low_stock_threshold',
        'auto_disable_on_zero',
        // Task 5 fields - Transport & Insurance
        'transport_charges_type',
        'transport_charges_amount',
        'transport_charges_notes',
        'insurance_type',
        'insurance_charges',
        'insurance_charges_type',
        'insurance_details',
        'packaging_charges',
        'packaging_charges_included',
        'loading_charges',
        'unloading_charges',
        'loading_unloading_included',
        'delivery_terms',
        'delivery_terms_notes',
        'dispatch_schedule',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'featured' => 'boolean',
        'is_approved' => 'boolean',
        'approval_status' => 'integer',
        'image_gallery' => 'array',
        'approved_at' => 'datetime',
        'expires_at' => 'datetime',
        // Task 2 casts
        'quotation_validity_period' => 'integer',
        'spot_price_subject_to_market' => 'boolean',
        // Task 3 casts
        'quality_standards' => 'array',
        'certifications' => 'array',
        'supply_states' => 'array',
        'dispatch_state_id' => 'integer',
        'dispatch_city_id' => 'integer',
        'grade_id' => 'integer',
        'variety_id' => 'integer',
        'vehicle_load_type_id' => 'integer',
        // Task 4 casts - Stock Tracking
        'track_inventory' => 'boolean',
        'total_stock_quantity' => 'decimal:2',
        'sold_quantity' => 'decimal:2',
        'reserved_quantity' => 'decimal:2',
        'stock_unit_id' => 'integer',
        'low_stock_threshold' => 'decimal:2',
        'auto_disable_on_zero' => 'boolean',
        // Task 5 casts - Transport & Insurance
        'transport_charges_amount' => 'decimal:2',
        'insurance_charges' => 'decimal:2',
        'packaging_charges' => 'decimal:2',
        'loading_charges' => 'decimal:2',
        'unloading_charges' => 'decimal:2',
        'packaging_charges_included' => 'boolean',
        'loading_unloading_included' => 'boolean',
        'sample_availability' => 'boolean',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug and product code
        static::creating(function ($product) {
            if (empty($product->slug)) {

                // Generate slug with random alphanumeric suffix for uniqueness
                $baseSlug = Str::slug($product->product_name);
                $randomSuffix = strtolower(Str::random(5)); // 5 character alphanumeric suffix
                $product->slug = $baseSlug . '-' . $randomSuffix;
            }
            if (empty($product->product_code)) {
                $product->product_code = 'PRD-' . strtoupper(Str::random(8));
            }

            // Auto-approve products created by admin
            if ($product->created_by_type === 'admin' && setting('products.approval.auto_approve_admin_products', true)) {
                $product->is_approved = true;
                $product->approval_status = 1; // Approved
                $product->approved_by = $product->created_by;
                $product->approved_at = now();
            } else {
                // Trader products need approval if setting is enabled
                if (setting('products.approval.require_approval_for_traders', true)) {
                    $product->is_approved = false;
                    $product->approval_status = 0; // Pending
                } else {
                    // Auto-approve if setting is disabled
                    $product->is_approved = true;
                    $product->approval_status = 1;
                }
            }

            // Set default quotation validity if not provided
            if (is_null($product->quotation_validity_period)) {
                $product->quotation_validity_period = setting('products.quotation.default_validity_days', 30);
            }

            // Set default inventory tracking settings if enabled
            if (setting('inventory.enabled', false) && is_null($product->track_inventory)) {
                $product->track_inventory = true;

                // Set default low stock threshold if not provided
                if (is_null($product->low_stock_threshold)) {
                    $product->low_stock_threshold = setting('inventory.default_low_stock_threshold', 10);
                }

                // Set auto-disable on zero stock
                if (is_null($product->auto_disable_on_zero)) {
                    $product->auto_disable_on_zero = setting('inventory.auto_disable_on_zero', true);
                }
            }

            // Set default transport and insurance settings
            if (is_null($product->transport_charges_type)) {
                $product->transport_charges_type = setting('transport.charges_type', 'negotiable');
            }

            if (is_null($product->packaging_charges_included)) {
                $product->packaging_charges_included = setting('transport.packaging_included', true);
            }

            if (is_null($product->loading_unloading_included)) {
                $product->loading_unloading_included = setting('transport.loading_unloading_included', false);
            }

            if (is_null($product->delivery_terms)) {
                $product->delivery_terms = setting('transport.default_delivery_terms', 'ex_warehouse');
            }

            if (is_null($product->insurance_type)) {
                $product->insurance_type = setting('insurance.type', 'optional');
            }

            if (is_null($product->insurance_charges_type)) {
                $product->insurance_charges_type = setting('insurance.charges_type', 'percentage');
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('product_name') && empty($product->slug)) {
                // Generate slug with random alphanumeric suffix for uniqueness
                $baseSlug = Str::slug($product->product_name);
                $randomSuffix = strtolower(Str::random(5)); // 5 character alphanumeric suffix
                $product->slug = $baseSlug . '-' . $randomSuffix;
            }

            // Auto-disable product when stock reaches zero if enabled
            if (
                $product->track_inventory &&
                $product->isDirty('total_stock_quantity') &&
                $product->total_stock_quantity <= 0 &&
                setting('inventory.auto_disable_on_zero', true) &&
                $product->auto_disable_on_zero
            ) {
                $product->is_active = false;
            }
        });
    }

    /**
     * Get the trader that owns the product.
     */
    public function trader()
    {
        return $this->belongsTo(Trader::class);
    }

    /**
     * Get the category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the sub-category.
     */
    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    /**
     * Get all parameter values for this product.
     */
    public function parameterValues()
    {
        return $this->hasMany(ProductParameterValue::class);
    }

    /**
     * Get a specific parameter value.
     */
    public function getParameterValue($parameterSlug)
    {
        $parameter = Parameter::where('parameter_slug', $parameterSlug)->first();
        if (!$parameter) {
            return null;
        }

        $value = $this->parameterValues()
            ->where('parameter_id', $parameter->id)
            ->first();

        return $value ? $value->value : null;
    }

    /**
     * Set a parameter value.
     */
    public function setParameterValue($parameterSlug, $value)
    {
        $parameter = Parameter::where('parameter_slug', $parameterSlug)->first();
        if (!$parameter) {
            return false;
        }

        $this->parameterValues()->updateOrCreate(
            ['parameter_id' => $parameter->id],
            ['value' => $value]
        );

        return true;
    }

    /**
     * Get all parameter values as key-value array.
     */
    public function getParameterValuesArray()
    {
        return $this->parameterValues()
            ->with('parameter')
            ->get()
            ->pluck('value', 'parameter.parameter_slug')
            ->toArray();
    }

    /**
     * Get all inventory items for this product.
     */
    public function inventory()
    {
        return $this->hasMany(ProductInventory::class);
    }

    /**
     * Get the admin who approved the product.
     */
    public function approvedBy()
    {
        return $this->belongsTo(AdminUser::class, 'approved_by');
    }

    /**
     * Get the user who created the product.
     */
    public function creator()
    {
        return $this->belongsTo(AdminUser::class, 'created_by');
    }

    /**
     * Get the user who last updated the product.
     */
    public function updater()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by');
    }

    /**
     * Get the dispatch state.
     */
    public function dispatchState()
    {
        return $this->belongsTo(State::class, 'dispatch_state_id');
    }

    /**
     * Get the dispatch city.
     */
    public function dispatchCity()
    {
        return $this->belongsTo(City::class, 'dispatch_city_id');
    }

    /**
     * Get the grade parameter.
     */
    public function grade()
    {
        return $this->belongsTo(Parameter::class, 'grade_id');
    }

    /**
     * Get the variety parameter.
     */
    public function variety()
    {
        return $this->belongsTo(Parameter::class, 'variety_id');
    }

    /**
     * Get the vehicle load type parameter.
     */
    public function vehicleLoadType()
    {
        return $this->belongsTo(Parameter::class, 'vehicle_load_type_id');
    }

    /**
     * Get quality standard parameters (multiple).
     */
    public function qualityStandardParameters()
    {
        if (!$this->quality_standards) {
            return collect();
        }

        return Parameter::whereIn('id', $this->quality_standards)->get();
    }

    /**
     * Get the stock unit parameter.
     */
    public function stockUnit()
    {
        return $this->belongsTo(Parameter::class, 'stock_unit_id');
    }

    /**
     * Get all stock movements for this product.
     */
    public function stockMovements()
    {
        return $this->hasMany(ItemStockMovement::class, 'product_id');
    }

    /**
     * Scope a query to only include active products.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include approved products.
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true)->where('approval_status', 1);
    }

    /**
     * Scope a query to only include featured products.
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    /**
     * Scope a query to filter by format type.
     */
    public function scopeByFormat($query, $format)
    {
        return $query->where('format_type', $format);
    }

    /**
     * Scope a query to only include products created by traders.
     */
    public function scopeByTraders($query)
    {
        return $query->where('created_by_type', 'trader');
    }

    /**
     * Scope a query to only include products created by admin.
     */
    public function scopeByAdmin($query)
    {
        return $query->where('created_by_type', 'admin');
    }

    /**
     * Check if product is regular format.
     */
    public function isRegularFormat(): bool
    {
        return $this->format_type === 'regular';
    }

    /**
     * Check if product is mandi format.
     */
    public function isMandiFormat(): bool
    {
        return $this->format_type === 'mandi';
    }

    /**
     * Get total available stock across all active inventory items.
     */
    public function getTotalStockAttribute(): int
    {
        return $this->inventory()->activeStatus()->sum('available_quantity');
    }

    /**
     * Check if product is in stock (active inventory only).
     */
    public function isInStock(): bool
    {
        return $this->inventory()->activeStatus()->where('is_in_stock', true)->where('available_quantity', '>', 0)->exists();
    }

    /**
     * Get approval status label.
     */
    public function getApprovalStatusLabelAttribute(): string
    {
        return match ($this->approval_status) {
            0 => 'Pending',
            1 => 'Approved',
            2 => 'Rejected',
            default => 'Unknown',
        };
    }

    /**
     * Get approval status badge class.
     */
    public function getApprovalStatusBadgeAttribute(): string
    {
        return match ($this->approval_status) {
            0 => 'warning',
            1 => 'success',
            2 => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get primary image URL with fallback.
     */
    public function getPrimaryImageUrlAttribute(): string
    {
        if ($this->image_primary) {
            return asset('storage/' . $this->image_primary);
        }
        return asset('images/default-product.png');
    }

    /**
     * Get gallery images as URLs.
     */
    public function getGalleryImagesAttribute(): array
    {
        if (!$this->image_gallery) {
            return [];
        }

        return array_map(function ($path) {
            return asset('storage/' . $path);
        }, $this->image_gallery);
    }

    /**
     * Get base price from active inventory (minimum price across all active items).
     */
    public function getBasePriceAttribute(): float
    {
        // Get the minimum price_per_uom from active inventory, or 0 if no inventory
        return $this->inventory()->activeStatus()->min('price_per_uom') ?? 0;
    }

    /**
     * Get applicable tax from active inventory (minimum tax rate across all active items).
     */
    public function getApplicableTaxAttribute(): float
    {
        // Get the minimum applicable_tax from active inventory, or 0 if no inventory
        return $this->inventory()->activeStatus()->min('applicable_tax') ?? 0;
    }

    /**
     * Check if product was created by admin.
     */
    public function isCreatedByAdmin(): bool
    {
        return $this->created_by_type === 'admin';
    }

    /**
     * Check if product was created by trader.
     */
    public function isCreatedByTrader(): bool
    {
        return $this->created_by_type === 'trader';
    }

    /**
     * Get quotation validity days (from config if not set).
     */
    public function getQuotationValidityDays(): int
    {
        return $this->quotation_validity_period ?? config('products.quotation.default_validity_days', 30);
    }

    /**
     * Check if product allows spot pricing.
     */
    public function allowsSpotPricing(): bool
    {
        return $this->spot_price_subject_to_market && config('products.quotation.allow_spot_price', true);
    }

    /**
     * Auto-approve product (admin only action).
     */
    public function autoApprove(int $approvedById): void
    {
        $this->update([
            'is_approved' => true,
            'approval_status' => 1,
            'approved_by' => $approvedById,
            'approved_at' => now(),
            'approval_remarks' => 'Auto-approved by admin',
        ]);
    }

    /**
     * Approve product.
     */
    public function approve(int $approvedById, ?string $remarks = null): void
    {
        $this->update([
            'is_approved' => true,
            'approval_status' => 1,
            'approved_by' => $approvedById,
            'approved_at' => now(),
            'approval_remarks' => $remarks,
        ]);
    }

    /**
     * Reject product.
     */
    public function reject(int $rejectedById, string $remarks): void
    {
        $this->update([
            'is_approved' => false,
            'approval_status' => 2,
            'approved_by' => $rejectedById,
            'approved_at' => now(),
            'approval_remarks' => $remarks,
        ]);
    }

    /**
     * Check if product can be edited (only pending or rejected products).
     */
    public function canBeEdited(): bool
    {
        return in_array($this->approval_status, [0, 2]) && config('products.approval.allow_edit_pending', true);
    }

    // ==================== Stock Tracking Methods ====================

    /**
     * Get available stock quantity (total - sold - reserved).
     */
    public function getAvailableStockAttribute(): float
    {
        if (!$this->track_inventory) {
            return 0;
        }

        return max(0, $this->total_stock_quantity - $this->sold_quantity - $this->reserved_quantity);
    }

    /**
     * Check if stock tracking is enabled.
     */
    public function hasStockTracking(): bool
    {
        return $this->track_inventory && config('products.inventory.enabled', false);
    }

    /**
     * Check if product has sufficient stock.
     */
    public function hasStock(float $quantity = 1): bool
    {
        if (!$this->hasStockTracking()) {
            return true; // No tracking = always available
        }

        return $this->available_stock >= $quantity;
    }

    /**
     * Check if stock is low (below threshold).
     */
    public function isLowStock(): bool
    {
        if (!$this->hasStockTracking() || !$this->low_stock_threshold) {
            return false;
        }

        return $this->available_stock <= $this->low_stock_threshold;
    }

    /**
     * Check if product is out of stock.
     */
    public function isOutOfStock(): bool
    {
        if (!$this->hasStockTracking()) {
            return false;
        }

        return $this->available_stock <= 0;
    }

    /**
     * Add stock to product.
     */
    public function addStock(
        float $quantity,
        string $movementType = 'purchase',
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?int $performedBy = null,
        string $performedByType = 'system',
        ?string $remarks = null
    ): void {
        if (!$this->hasStockTracking()) {
            return;
        }

        $stockBefore = $this->total_stock_quantity;
        $this->increment('total_stock_quantity', $quantity);
        $this->refresh();

        // Log movement
        ItemStockMovement::create([
            'product_id' => $this->id,
            'movement_type' => $movementType,
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $this->total_stock_quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'performed_by' => $performedBy,
            'performed_by_type' => $performedByType,
            'remarks' => $remarks,
        ]);
    }

    /**
     * Reduce stock from product.
     */
    public function reduceStock(
        float $quantity,
        string $movementType = 'sale',
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?int $performedBy = null,
        string $performedByType = 'system',
        ?string $remarks = null
    ): void {
        if (!$this->hasStockTracking()) {
            return;
        }

        $stockBefore = $this->total_stock_quantity;
        $this->decrement('total_stock_quantity', $quantity);
        $this->refresh();

        // Log movement
        ItemStockMovement::create([
            'product_id' => $this->id,
            'movement_type' => $movementType,
            'quantity' => -$quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $this->total_stock_quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'performed_by' => $performedBy,
            'performed_by_type' => $performedByType,
            'remarks' => $remarks,
        ]);

        // Auto-disable if zero and flag is set
        if ($this->auto_disable_on_zero && $this->isOutOfStock()) {
            $this->update(['is_active' => false]);
        }
    }

    /**
     * Reserve stock for order/cart.
     */
    public function reserveStock(
        float $quantity,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $remarks = null
    ): bool {
        if (!$this->hasStockTracking()) {
            return true;
        }

        if (!$this->hasStock($quantity)) {
            return false;
        }

        $stockBefore = $this->reserved_quantity;
        $this->increment('reserved_quantity', $quantity);
        $this->refresh();

        // Log movement
        ItemStockMovement::create([
            'product_id' => $this->id,
            'movement_type' => 'reserved',
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $this->reserved_quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'performed_by_type' => 'system',
            'remarks' => $remarks ?? 'Stock reserved for order/cart',
        ]);

        return true;
    }

    /**
     * Unreserve stock (cancel order/cart).
     */
    public function unreserveStock(
        float $quantity,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $remarks = null
    ): void {
        if (!$this->hasStockTracking()) {
            return;
        }

        $stockBefore = $this->reserved_quantity;
        $this->decrement('reserved_quantity', $quantity);
        $this->refresh();

        // Log movement
        ItemStockMovement::create([
            'product_id' => $this->id,
            'movement_type' => 'unreserved',
            'quantity' => -$quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $this->reserved_quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'performed_by_type' => 'system',
            'remarks' => $remarks ?? 'Stock unreserved from order/cart',
        ]);
    }

    /**
     * Confirm sale (move from reserved to sold).
     */
    public function confirmSale(
        float $quantity,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $remarks = null
    ): void {
        if (!$this->hasStockTracking()) {
            return;
        }

        // Unreserve
        if ($this->reserved_quantity >= $quantity) {
            $this->decrement('reserved_quantity', $quantity);
        }

        // Mark as sold
        $soldBefore = $this->sold_quantity;
        $this->increment('sold_quantity', $quantity);
        $this->refresh();

        // Log movement
        ItemStockMovement::create([
            'product_id' => $this->id,
            'movement_type' => 'sale',
            'quantity' => $quantity,
            'stock_before' => $soldBefore,
            'stock_after' => $this->sold_quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'performed_by_type' => 'system',
            'remarks' => $remarks ?? 'Sale confirmed',
        ]);

        // Auto-disable if zero and flag is set
        if ($this->auto_disable_on_zero && $this->isOutOfStock()) {
            $this->update(['is_active' => false]);
        }
    }

    /**
     * Adjust stock manually (admin only).
     */
    public function adjustStock(
        float $newQuantity,
        int $performedBy,
        string $performedByType = 'admin',
        ?string $remarks = null
    ): void {
        if (!$this->hasStockTracking()) {
            return;
        }

        $stockBefore = $this->total_stock_quantity;
        $difference = $newQuantity - $stockBefore;

        $this->update(['total_stock_quantity' => $newQuantity]);

        // Log movement
        ItemStockMovement::create([
            'product_id' => $this->id,
            'movement_type' => 'adjustment',
            'quantity' => $difference,
            'stock_before' => $stockBefore,
            'stock_after' => $newQuantity,
            'performed_by' => $performedBy,
            'performed_by_type' => $performedByType,
            'remarks' => $remarks ?? 'Manual stock adjustment',
        ]);
    }

    /**
     * Get stock status for display.
     */
    public function getStockStatusAttribute(): string
    {
        if (!$this->hasStockTracking()) {
            return 'available';
        }

        if ($this->isOutOfStock()) {
            return 'out_of_stock';
        }

        if ($this->isLowStock()) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    /**
     * Get stock status label.
     */
    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'available' => 'Available',
            'in_stock' => 'In Stock',
            'low_stock' => 'Low Stock',
            'out_of_stock' => 'Out of Stock',
            default => 'Unknown',
        };
    }

    /**
     * Get stock status badge class.
     */
    public function getStockStatusBadgeAttribute(): string
    {
        return match ($this->stock_status) {
            'available', 'in_stock' => 'success',
            'low_stock' => 'warning',
            'out_of_stock' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Scope to include only products with stock.
     */
    public function scopeInStock($query)
    {
        return $query->where(function ($q) {
            $q->where('track_inventory', false)
                ->orWhereRaw('(total_stock_quantity - sold_quantity - reserved_quantity) > 0');
        });
    }

    /**
     * Scope to include only low stock products.
     */
    public function scopeLowStock($query)
    {
        return $query->where('track_inventory', true)
            ->whereNotNull('low_stock_threshold')
            ->whereRaw('(total_stock_quantity - sold_quantity - reserved_quantity) <= low_stock_threshold')
            ->whereRaw('(total_stock_quantity - sold_quantity - reserved_quantity) > 0');
    }

    /**
     * Scope to include only out of stock products.
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('track_inventory', true)
            ->whereRaw('(total_stock_quantity - sold_quantity - reserved_quantity) <= 0');
    }

    // ==================== Transport & Insurance Methods ====================

    /**
     * Check if transport charges are paid by seller.
     */
    public function isTransportPaidBySeller(): bool
    {
        return $this->transport_charges_type === 'paid_by_seller';
    }

    /**
     * Check if transport charges are paid by buyer.
     */
    public function isTransportPaidByBuyer(): bool
    {
        return $this->transport_charges_type === 'paid_by_buyer';
    }

    /**
     * Check if transport charges are included in price.
     */
    public function isTransportIncluded(): bool
    {
        return $this->transport_charges_type === 'included';
    }

    /**
     * Check if transport charges are negotiable.
     */
    public function isTransportNegotiable(): bool
    {
        return $this->transport_charges_type === 'negotiable';
    }

    /**
     * Get transport charges type label.
     */
    public function getTransportChargesLabelAttribute(): string
    {
        return match ($this->transport_charges_type) {
            'paid_by_seller' => 'Paid by Seller',
            'paid_by_buyer' => 'Paid by Buyer',
            'included' => 'Included in Price',
            'negotiable' => 'Negotiable',
            default => 'Not Specified',
        };
    }

    /**
     * Get transport charges badge class.
     */
    public function getTransportChargesBadgeAttribute(): string
    {
        return match ($this->transport_charges_type) {
            'paid_by_seller' => 'success',
            'paid_by_buyer' => 'warning',
            'included' => 'info',
            'negotiable' => 'primary',
            default => 'secondary',
        };
    }

    /**
     * Check if insurance is available.
     */
    public function hasInsurance(): bool
    {
        return $this->insurance_type !== 'not_available';
    }

    /**
     * Check if insurance is mandatory.
     */
    public function isInsuranceMandatory(): bool
    {
        return $this->insurance_type === 'mandatory';
    }

    /**
     * Check if insurance is optional.
     */
    public function isInsuranceOptional(): bool
    {
        return $this->insurance_type === 'optional';
    }

    /**
     * Check if insurance is included in price.
     */
    public function isInsuranceIncluded(): bool
    {
        return $this->insurance_type === 'included';
    }

    /**
     * Get insurance type label.
     */
    public function getInsuranceTypeLabelAttribute(): string
    {
        return match ($this->insurance_type) {
            'not_available' => 'Not Available',
            'optional' => 'Optional',
            'included' => 'Included in Price',
            'mandatory' => 'Mandatory',
            default => 'Not Specified',
        };
    }

    /**
     * Get insurance type badge class.
     */
    public function getInsuranceTypeBadgeAttribute(): string
    {
        return match ($this->insurance_type) {
            'not_available' => 'secondary',
            'optional' => 'info',
            'included' => 'success',
            'mandatory' => 'warning',
            default => 'secondary',
        };
    }

    /**
     * Calculate insurance charges for given order value.
     */
    public function calculateInsuranceCharges(float $orderValue): float
    {
        if (!$this->hasInsurance() || !$this->insurance_charges) {
            return 0;
        }

        if ($this->insurance_charges_type === 'percentage') {
            return ($orderValue * $this->insurance_charges) / 100;
        }

        return $this->insurance_charges; // Fixed amount
    }

    /**
     * Get delivery terms label.
     */
    public function getDeliveryTermsLabelAttribute(): string
    {
        return match ($this->delivery_terms) {
            'ex_warehouse' => 'EXW - Ex Works',
            'fob' => 'FOB - Free on Board',
            'cif' => 'CIF - Cost, Insurance & Freight',
            'cfr' => 'CFR - Cost and Freight',
            'delivered' => 'DAP - Delivered at Place',
            'custom' => 'Custom Terms',
            default => 'Not Specified',
        };
    }

    /**
     * Check if packaging charges are included.
     */
    public function hasPackagingIncluded(): bool
    {
        return $this->packaging_charges_included;
    }

    /**
     * Check if loading/unloading charges are included.
     */
    public function hasLoadingUnloadingIncluded(): bool
    {
        return $this->loading_unloading_included;
    }

    /**
     * Get total additional charges (packaging, loading, unloading).
     */
    public function getTotalAdditionalCharges(): float
    {
        $total = 0;

        if (!$this->packaging_charges_included && $this->packaging_charges) {
            $total += $this->packaging_charges;
        }

        if (!$this->loading_unloading_included) {
            if ($this->loading_charges) {
                $total += $this->loading_charges;
            }
            if ($this->unloading_charges) {
                $total += $this->unloading_charges;
            }
        }

        return $total;
    }

    /**
     * Get total transport-related charges.
     */
    public function getTotalTransportCharges(): float
    {
        $total = 0;

        // Base transport charges
        if ($this->transport_charges_amount && !$this->isTransportIncluded()) {
            $total += $this->transport_charges_amount;
        }

        // Additional charges
        $total += $this->getTotalAdditionalCharges();

        return $total;
    }

    /**
     * Calculate final price including all charges.
     */
    public function calculateFinalPrice(
        float $quantity = 1,
        bool $includeTransport = false,
        bool $includeInsurance = false
    ): float {
        $price = $this->base_price * $quantity;

        // Add tax
        $price += $this->applicable_tax * $quantity;

        // Add transport charges if requested and applicable
        if ($includeTransport && $this->isTransportPaidByBuyer()) {
            $price += $this->getTotalTransportCharges();
        }

        // Add insurance charges if requested and applicable
        if ($includeInsurance && $this->isInsuranceOptional()) {
            $price += $this->calculateInsuranceCharges($price);
        }

        return $price;
    }

    /**
     * Get price breakdown for display.
     */
    public function getPriceBreakdown(float $quantity = 1): array
    {
        $breakdown = [
            'base_price' => $this->base_price * $quantity,
            'tax' => $this->applicable_tax * $quantity,
            'subtotal' => ($this->base_price + $this->applicable_tax) * $quantity,
        ];

        // Transport charges
        if ($this->isTransportIncluded()) {
            $breakdown['transport'] = 0;
            $breakdown['transport_note'] = 'Included in price';
        } elseif ($this->isTransportPaidByBuyer() && $this->transport_charges_amount) {
            $breakdown['transport'] = $this->transport_charges_amount;
            $breakdown['transport_note'] = 'Buyer pays';
        } elseif ($this->isTransportPaidBySeller()) {
            $breakdown['transport'] = 0;
            $breakdown['transport_note'] = 'Seller pays';
        } else {
            $breakdown['transport'] = 0;
            $breakdown['transport_note'] = 'Negotiable';
        }

        // Additional charges
        if (!$this->packaging_charges_included && $this->packaging_charges) {
            $breakdown['packaging'] = $this->packaging_charges;
        }

        if (!$this->loading_unloading_included) {
            if ($this->loading_charges) {
                $breakdown['loading'] = $this->loading_charges;
            }
            if ($this->unloading_charges) {
                $breakdown['unloading'] = $this->unloading_charges;
            }
        }

        // Insurance
        if ($this->isInsuranceIncluded()) {
            $breakdown['insurance'] = 0;
            $breakdown['insurance_note'] = 'Included in price';
        } elseif ($this->hasInsurance() && $this->insurance_charges) {
            $insuranceAmount = $this->calculateInsuranceCharges($breakdown['subtotal']);
            $breakdown['insurance'] = $insuranceAmount;
            $breakdown['insurance_note'] = $this->isInsuranceMandatory() ? 'Mandatory' : 'Optional';
        }

        // Calculate total
        $breakdown['total'] = $breakdown['subtotal'];
        if (isset($breakdown['transport'])) {
            $breakdown['total'] += $breakdown['transport'];
        }
        if (isset($breakdown['packaging'])) {
            $breakdown['total'] += $breakdown['packaging'];
        }
        if (isset($breakdown['loading'])) {
            $breakdown['total'] += $breakdown['loading'];
        }
        if (isset($breakdown['unloading'])) {
            $breakdown['total'] += $breakdown['unloading'];
        }
        if (isset($breakdown['insurance']) && $this->isInsuranceMandatory()) {
            $breakdown['total'] += $breakdown['insurance'];
        }

        return $breakdown;
    }

    // ==================== Product Expiry Management Methods ====================

    /**
     * Scope to include only expired products.
     */
    public function scopeExpired($query)
    {
        return $query->whereNotNull('expires_at')
            ->where('expires_at', '<', now());
    }

    /**
     * Scope to include products expiring soon (within specified days).
     */
    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->whereNotNull('expires_at')
            ->where('expires_at', '>', now())
            ->where('expires_at', '<=', now()->addDays($days));
    }

    /**
     * Scope to include only non-expired products.
     */
    public function scopeNotExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        });
    }

    /**
     * Check if product has expired.
     */
    public function isExpired(): bool
    {
        if (!$this->expires_at) {
            return false;
        }

        return $this->expires_at->isPast();
    }

    /**
     * Check if product is expiring soon (within specified days).
     */
    public function isExpiringSoon(int $days = 30): bool
    {
        if (!$this->expires_at) {
            return false;
        }

        return !$this->isExpired() && $this->expires_at->lte(now()->addDays($days));
    }

    /**
     * Get days until expiry (negative if expired).
     */
    public function daysUntilExpiry(): ?int
    {
        if (!$this->expires_at) {
            return null;
        }

        return now()->diffInDays($this->expires_at, false);
    }

    /**
     * Get expiry status: 'expired', 'expiring_soon', 'active', or 'no_expiry'.
     */
    public function expiryStatus(): string
    {
        if (!$this->expires_at) {
            return 'no_expiry';
        }

        if ($this->isExpired()) {
            return 'expired';
        }

        if ($this->isExpiringSoon(7)) {
            return 'expiring_soon';
        }

        return 'active';
    }

    /**
     * Get expiry status label.
     */
    public function getExpiryStatusLabelAttribute(): string
    {
        return match ($this->expiryStatus()) {
            'expired' => 'Expired',
            'expiring_soon' => 'Expiring Soon',
            'active' => 'Active',
            'no_expiry' => 'No Expiry',
            default => 'Unknown',
        };
    }

    /**
     * Get expiry status badge class.
     */
    public function getExpiryStatusBadgeAttribute(): string
    {
        return match ($this->expiryStatus()) {
            'expired' => 'danger',
            'expiring_soon' => 'warning',
            'active' => 'success',
            'no_expiry' => 'info',
            default => 'secondary',
        };
    }

    /**
     * Extend expiry date by specified days.
     */
    public function extendExpiry(int $days = 30): void
    {
        if (!$this->expires_at) {
            // If no expiry set, start from now
            $this->expires_at = now()->addDays($days);
        } elseif ($this->isExpired()) {
            // If already expired, extend from now
            $this->expires_at = now()->addDays($days);
        } else {
            // If active, extend from current expiry date
            $this->expires_at = $this->expires_at->addDays($days);
        }

        $this->save();
    }

    /**
     * Remove expiry date (make product permanent).
     */
    public function removeExpiry(): void
    {
        $this->expires_at = null;
        $this->save();
    }

    /**
     * Set expiry date.
     */
    public function setExpiry($expiryDate): void
    {
        $this->expires_at = $expiryDate;
        $this->save();
    }

    /**
     * Format expiry date for display.
     */
    public function getFormattedExpiryDateAttribute(): string
    {
        if (!$this->expires_at) {
            return 'No Expiry';
        }

        return $this->expires_at->format('d M Y, h:i A');
    }

    /**
     * Get human-readable time until/since expiry.
     */
    public function getExpiryTimeHumanAttribute(): string
    {
        if (!$this->expires_at) {
            return 'No Expiry';
        }

        if ($this->isExpired()) {
            return 'Expired ' . $this->expires_at->diffForHumans();
        }

        return 'Expires ' . $this->expires_at->diffForHumans();
    }

    /**
     * Check if stock is low and trigger alert if needed
     */
    public function checkLowStock(): void
    {
        if (!$this->track_inventory || !$this->low_stock_threshold) {
            return;
        }

        $availableStock = $this->total_stock_quantity - $this->sold_quantity - $this->reserved_quantity;

        if ($availableStock <= $this->low_stock_threshold) {
            event(new \App\Events\LowStockAlert($this, $availableStock));
        }
    }
}
