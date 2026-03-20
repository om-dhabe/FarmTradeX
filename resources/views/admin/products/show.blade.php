@extends('admin.layouts.app')

@section('title', 'Product Details - ' . ($product->product_name ?? 'Product'))

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Product Details: {{ $product->product_name }}</h4>
                        <div>
                            @if ($product->approval_status == 0)
                                <button type="button" class="btn btn-success btn-sm approve-btn"
                                    data-id="{{ $product->id }}">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                                <button type="button" class="btn btn-danger btn-sm reject-btn"
                                    data-id="{{ $product->id }}">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                            @endif
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Approval Status Banner -->
                        @if ($product->approval_status == 0)
                            <div class="alert alert-warning" role="alert">
                                <i class="fas fa-clock"></i> <strong>Pending Approval</strong> - This product is awaiting
                                approval.
                                <div class="mt-2">
                                    <button type="button" class="btn btn-success btn-sm approve-btn"
                                        data-id="{{ $product->id }}">
                                        <i class="fas fa-check-circle"></i> Approve Now
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm reject-btn"
                                        data-id="{{ $product->id }}">
                                        <i class="fas fa-times-circle"></i> Reject
                                    </button>
                                </div>
                            </div>
                        @elseif($product->approval_status == 2)
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-times-circle"></i> <strong>Rejected</strong><br>
                                <strong>Reason:</strong> {{ $product->approval_remarks }}
                                @if ($product->approval_at)
                                    <br><small>Rejected on: {{ $product->approval_at->format('d M Y, h:i A') }}</small>
                                @endif
                            </div>
                        @elseif($product->approval_status == 1)
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle"></i> <strong>Approved</strong> - This product is approved and
                                {{ $product->is_active ? 'active' : 'inactive' }} in the marketplace.
                                @if ($product->approval_at)
                                    <br><small>Approved on: {{ $product->approval_at->format('d M Y, h:i A') }}</small>
                                @endif
                                @if ($product->approval_remarks)
                                    <br><strong>Remarks:</strong> {{ $product->approval_remarks }}
                                @endif
                            </div>
                        @endif

                        <!-- Trader Information (if applicable) -->
                        @if ($product->trader)
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <h5 class="border-bottom pb-2 mb-3">Trader Information</h5>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td class="fw-bold bg-light" width="40%">Company Name</td>
                                                <td width="60%">
                                                    {{ $product->trader->organization_name ?? ($product->trader->trader_name ?? 'N/A') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold bg-light">Contact Person</td>
                                                <td>{{ $product->trader->first_name }} {{ $product->trader->last_name }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold bg-light">Email</td>
                                                <td>{{ $product->trader->email }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td class="fw-bold bg-light" width="40%">Phone</td>
                                                <td width="60%">{{ $product->trader->mobile_no ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold bg-light">Registration Date</td>
                                                <td>{{ $product->trader->created_at->format('d M Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold bg-light">Actions</td>
                                                <td>
                                                    <a href="{{ route('admin.traders.show', $product->trader_id) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="fas fa-user"></i> View Trader Profile
                                                    </a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info mb-4">
                                <i class="fas fa-info-circle"></i> This product was created by an admin user.
                            </div>
                        @endif

                        <!-- Product Images -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2 mb-3">Product Images</h5>
                            </div>
                            <div class="col-md-4">
                                @if ($product->image_primary)
                                    <img src="{{ asset('storage/' . $product->image_primary) }}"
                                        alt="{{ $product->product_name }}" class="img-fluid rounded border">
                                @else
                                    <img src="{{ asset('images/no-image.png') }}" alt="No image"
                                        class="img-fluid rounded border">
                                @endif
                                <p class="text-center mt-2 text-muted small">Primary Image</p>
                            </div>
                            <div class="col-md-8">
                                @if ($product->gallery_images)
                                    <div class="row">
                                        @foreach (json_decode($product->gallery_images) as $img)
                                            <div class="col-md-3 mb-3">
                                                <img src="{{ asset('storage/' . $img) }}" alt="Gallery"
                                                    class="img-fluid rounded border">
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted">No gallery images</p>
                                @endif
                            </div>
                        </div>

                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2 mb-3">Basic Information</h5>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold bg-light" width="40%">Product Code</td>
                                            <td width="60%">{{ $product->product_code }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Product Name</td>
                                            <td>{{ $product->product_name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Category</td>
                                            <td>{{ $product->category->category_name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Sub Category</td>
                                            <td>{{ $product->subCategory->sub_category_name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">HSN Code</td>
                                            <td>{{ $product->hsn_code ?? 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold bg-light" width="40%">Format Type</td>
                                            <td width="60%">
                                                <span
                                                    class="badge bg-{{ $product->format_type == 'regular' ? 'primary' : 'success' }}">
                                                    {{ ucfirst($product->format_type) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Base Price</td>
                                            <td><strong>₹{{ number_format($product->base_price, 2) }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Status</td>
                                            <td>
                                                @if ($product->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Created At</td>
                                            <td>{{ $product->created_at->format('d M Y, h:i A') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Last Updated</td>
                                            <td>{{ $product->updated_at->format('d M Y, h:i A') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Product Description -->
                        @if ($product->product_description)
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <h5 class="border-bottom pb-2 mb-3">Product Description</h5>
                                    <p>{{ $product->product_description }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Commodity Specifications -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2 mb-3">Commodity Specifications</h5>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold bg-light" width="40%">Grade/Quality</td>
                                            <td width="60%">{{ $product->getParameterValue('grade') ?: 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Variety</td>
                                            <td>{{ $product->getParameterValue('variety') ?: 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Brand/Trademark</td>
                                            <td>{{ $product->brand_trademark ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Origin</td>
                                            <td>{{ $product->origin_of_commodity ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Local Name</td>
                                            <td>{{ $product->local_name ?? 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold bg-light" width="40%">Color</td>
                                            <td width="60%">{{ $product->getParameterValue('color') ?: 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Count</td>
                                            <td>{{ $product->getParameterValue('count') ?: 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Sizes</td>
                                            <td>{{ $product->getParameterValue('sizes') ?: 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Shelf Life</td>
                                            <td>{{ $product->getParameterValue('shelf-life') ?: 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Quality Standards</td>
                                            <td>
                                                @php
                                                    $qualityStandards = is_array($product->quality_standards)
                                                        ? $product->quality_standards
                                                        : [];
                                                @endphp
                                                @if (!empty($qualityStandards))
                                                    @foreach ($qualityStandards as $standard)
                                                        <span class="badge bg-info me-1">{{ $standard }}</span>
                                                    @endforeach
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if ($product->commodity_specification)
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <h6 class="text-primary">Commodity Specification Details</h6>
                                    <p>{{ $product->commodity_specification }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Dispatch & Supply Information -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2 mb-3">Dispatch & Supply Information</h5>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold bg-light" width="40%">Dispatch Schedule</td>
                                            <td width="60%">
                                                @php
                                                    $scheduleLabels = [
                                                        'same_day' => 'Same day (Order received today → Dispatch today)',
                                                        'day_2' => 'Next day (Order received today → Dispatch tomorrow)',
                                                        'day_3' => 'Day 3 (Order received today → Dispatch after 2 days)',
                                                        'day_4' => 'Day 4 (Order received today → Dispatch after 3 days)',
                                                        'day_5' => 'Day 5 (Order received today → Dispatch after 4 days)',
                                                        'day_6' => 'Day 6 (Order received today → Dispatch after 5 days)',
                                                        'to_be_confirmed' => 'To be confirmed upon order',
                                                    ];
                                                    
                                                    $daysToAdd = 0;
                                                    if ($product->dispatch_schedule == 'day_2') $daysToAdd = 1;
                                                    elseif ($product->dispatch_schedule == 'day_3') $daysToAdd = 2;
                                                    elseif ($product->dispatch_schedule == 'day_4') $daysToAdd = 3;
                                                    elseif ($product->dispatch_schedule == 'day_5') $daysToAdd = 4;
                                                    elseif ($product->dispatch_schedule == 'day_6') $daysToAdd = 5;
                                                    
                                                    $estimatedDate = now()->addDays($daysToAdd);
                                                @endphp
                                                <div class="d-flex flex-column">
                                                    <span class="badge bg-success mb-1">
                                                        <i class="fas fa-calendar-check me-1"></i>
                                                        {{ $scheduleLabels[$product->dispatch_schedule] ?? ($product->dispatch_schedule ?? 'N/A') }}
                                                    </span>
                                                    @if($product->dispatch_schedule && $product->dispatch_schedule !== 'to_be_confirmed')
                                                        <span class="badge bg-info">
                                                            <i class="fas fa-clock me-1"></i>
                                                            Est. Dispatch: {{ $estimatedDate->format('M d, Y') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Dispatch Country</td>
                                            <td width="60%">{{ $product->dispatch_country ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Dispatch State</td>
                                            <td>{{ $product->dispatchState->state_name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Dispatch City</td>
                                            <td>{{ $product->dispatch_city ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Dispatch Pincode</td>
                                            <td>{{ $product->dispatch_pincode ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Dispatch Port</td>
                                            <td>{{ $product->dispatch_port ?? 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold bg-light" width="40%">Supply Area</td>
                                            <td width="60%">{{ $product->supply_area ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Transport Charges</td>
                                            <td>{{ $product->transport_charges_type ? ucfirst(str_replace('_', ' ', $product->transport_charges_type)) : 'N/A' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Insurance Type</td>
                                            <td>{{ $product->insurance_type ? ucfirst($product->insurance_type) : 'N/A' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Insurance Charges</td>
                                            <td>₹{{ number_format($product->insurance_charges ?? 0, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if ($product->return_goods_policy)
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <h6 class="text-primary">Return Goods Policy</h6>
                                    <p>{{ $product->return_goods_policy }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Video -->
                        @if ($product->video_url)
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <h5 class="border-bottom pb-2 mb-3">Product Video</h5>
                                    <a href="{{ $product->video_url }}" target="_blank" class="btn btn-outline-primary">
                                        <i class="fas fa-play-circle"></i> Watch Video
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Inventory Summary -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2 mb-3">Inventory Summary</h5>
                            </div>
                            <div class="col-md-12">
                                @if ($product->inventory && $product->inventory->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Consignment Type</th>
                                                    <th>UOM</th>
                                                    <th>Available Quantity</th>
                                                    <th>Reserved</th>
                                                    <th>Sold</th>
                                                    <th>Final Price</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($product->inventory as $inventoryItem)
                                                    <tr>
                                                        <td>{{ $inventoryItem->consignment->consignment_name ?? 'N/A' }}
                                                        </td>
                                                        <td>{{ $inventoryItem->consignmentQuantity->quantity_label ?? 'N/A' }}
                                                        </td>
                                                        <td>{{ number_format($inventoryItem->available_quantity, 2) }}</td>
                                                        <td>{{ number_format($inventoryItem->reserved_quantity ?? 0, 2) }}
                                                        </td>
                                                        <td>{{ number_format($inventoryItem->sold_quantity ?? 0, 2) }}</td>
                                                        <td><strong>₹{{ number_format($inventoryItem->final_price, 2) }}</strong>
                                                        </td>
                                                        <td>
                                                            @if ($inventoryItem->available_quantity > 0)
                                                                <span class="badge bg-success">In Stock</span>
                                                            @else
                                                                <span class="badge bg-danger">Out of Stock</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i> No inventory items added yet.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Back to List
                                    </a>
                                    <div>
                                        @if ($product->approval_status == 0)
                                            <button type="button" class="btn btn-success approve-btn"
                                                data-id="{{ $product->id }}">
                                                <i class="fas fa-check-circle"></i> Approve Product
                                            </button>
                                            <button type="button" class="btn btn-danger reject-btn"
                                                data-id="{{ $product->id }}">
                                                <i class="fas fa-times-circle"></i> Reject Product
                                            </button>
                                        @endif
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="btn btn-warning">
                                            <i class="fas fa-edit"></i> Edit Product
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Approve Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="approveForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to approve this product?</p>
                        <div class="mb-3">
                            <label class="form-label">Approval Remarks (Optional)</label>
                            <textarea name="approval_remarks" class="form-control" rows="3" placeholder="Add any remarks..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check"></i> Approve
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Reject Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to reject this product?</p>
                        <div class="mb-3">
                            <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="approval_remarks" class="form-control" rows="3" required
                                placeholder="Explain why this product is being rejected..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            // Approve buttons
            document.querySelectorAll('.approve-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const productId = this.getAttribute('data-id');
                    const form = document.getElementById('approveForm');
                    form.action = `/admin/products/${productId}/approve`;
                    new bootstrap.Modal(document.getElementById('approveModal')).show();
                });
            });

            // Reject buttons
            document.querySelectorAll('.reject-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const productId = this.getAttribute('data-id');
                    const form = document.getElementById('rejectForm');
                    form.action = `/admin/products/${productId}/reject`;
                    new bootstrap.Modal(document.getElementById('rejectModal')).show();
                });
            });
        })();
    </script>
@endpush
