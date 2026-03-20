@extends('admin.layouts.app')

@section('title', 'Product Approval Queue')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Product Approval Queue</h1>
                <p class="text-muted mb-0">Review and approve trader-submitted products</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to All Products
            </a>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Queue Statistics -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Products
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_count'] ?? 0 }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Today's Submissions
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['today_submissions'] ?? 0 }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-upload fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Traders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $traders->count() }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.products.approval.queue') }}" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Trader</label>
                        <select name="trader_id" class="form-select">
                            <option value="">All Traders</option>
                            @foreach ($traders as $trader)
                                <option value="{{ $trader->id }}"
                                    {{ request('trader_id') == $trader->id ? 'selected' : '' }}>
                                    {{ $trader->business_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        @if (request()->hasAny(['trader_id', 'category_id']))
                            <a href="{{ route('admin.products.approval.queue') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        @if ($pendingProducts->count() > 0)
            <!-- Bulk Actions -->
            <div class="card shadow mb-3">
                <div class="card-body">
                    <form id="bulkActionForm" method="POST">
                        @csrf
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                                <label for="selectAll" class="form-check-label fw-bold ms-1">Select All</label>
                            </div>
                            <div class="col-auto">
                                <button type="button" id="bulkApproveBtn" class="btn btn-success btn-sm" disabled>
                                    <i class="fas fa-check-double"></i> Bulk Approve
                                </button>
                            </div>
                            <div class="col-auto">
                                <button type="button" id="bulkRejectBtn" class="btn btn-danger btn-sm" disabled>
                                    <i class="fas fa-times-circle"></i> Bulk Reject
                                </button>
                            </div>
                            <div class="col">
                                <span id="selectedCount" class="text-muted"></span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Pending Products List -->
            @foreach ($pendingProducts as $product)
                <div class="card shadow mb-4">
                    <div class="card-header bg-warning text-dark">
                        <div class="row align-items-center">
                            <div class="col-md-1">
                                <input type="checkbox" class="form-check-input product-checkbox"
                                    value="{{ $product->id }}" id="product{{ $product->id }}">
                            </div>
                            <div class="col-md-7">
                                <h5 class="mb-0">
                                    <i class="fas fa-box"></i> {{ $product->product_name }}
                                    <span
                                        class="badge bg-{{ $product->format_type == 'regular' ? 'primary' : 'success' }} ms-2">
                                        {{ ucfirst($product->format_type) }}
                                    </span>
                                </h5>
                                <small class="text-dark">
                                    Code: {{ $product->product_code }} |
                                    Submitted: {{ $product->created_at->format('d M Y, h:i A') }}
                                </small>
                            </div>
                            <div class="col-md-4 text-end">
                                <button type="button" class="btn btn-success btn-sm approve-btn"
                                    data-id="{{ $product->id }}">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                                <button type="button" class="btn btn-danger btn-sm reject-btn"
                                    data-id="{{ $product->id }}">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                                <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Product Image -->
                            <div class="col-md-2">
                                @if ($product->image_primary)
                                    <img src="{{ asset('storage/' . $product->image_primary) }}"
                                        alt="{{ $product->product_name }}" class="img-fluid rounded border">
                                @else
                                    <img src="{{ asset('images/no-image.png') }}" alt="No image"
                                        class="img-fluid rounded border">
                                @endif
                            </div>

                            <!-- Product Information -->
                            <div class="col-md-10">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-sm table-bordered">
                                            <tr>
                                                <td class="fw-bold bg-light" width="40%">Trader</td>
                                                <td width="60%">
                                                    {{ $product->trader->business_name ?? 'N/A' }}<br>
                                                    <small class="text-muted">{{ $product->trader->email ?? '' }}</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold bg-light">Category</td>
                                                <td>
                                                    {{ $product->category->category_name ?? 'N/A' }}
                                                    @if ($product->subCategory)
                                                        <br><small
                                                            class="text-muted">{{ $product->subCategory->sub_category_name }}</small>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold bg-light">HSN Code</td>
                                                <td>{{ $product->hsn_code ?? 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </div>

                                    <div class="col-md-6">
                                        <table class="table table-sm table-bordered">
                                            <tr>
                                                <td class="fw-bold bg-light" width="40%">Base Price</td>
                                                <td width="60%">
                                                    <strong>₹{{ number_format($product->base_price, 2) }}</strong></td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold bg-light">Format Type</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $product->format_type == 'regular' ? 'primary' : 'success' }}">
                                                        {{ ucfirst($product->format_type) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold bg-light">Inventory Items</td>
                                                <td>{{ $product->inventory ? $product->inventory->count() : 0 }} items</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <!-- Product Description -->
                                @if ($product->description)
                                    <div class="row mt-2">
                                        <div class="col-md-12">
                                            <p class="mb-0"><strong>Description:</strong></p>
                                            <p class="text-muted">{{ Str::limit($product->description, 200) }}</p>
                                        </div>
                                    </div>
                                @endif

                                <!-- Commodity Specs Summary -->
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <div class="d-flex flex-wrap gap-2">
                                            @if ($product->grade)
                                                <span class="badge bg-secondary"><i class="fas fa-award"></i> Grade:
                                                    {{ $product->grade }}</span>
                                            @endif
                                            @if ($product->variety)
                                                <span class="badge bg-secondary"><i class="fas fa-seedling"></i>
                                                    {{ $product->variety }}</span>
                                            @endif
                                            @if ($product->origin_of_commodity)
                                                <span class="badge bg-secondary"><i class="fas fa-map-marker-alt"></i>
                                                    {{ $product->origin_of_commodity }}</span>
                                            @endif
                                            @php
                                                $qualityStandards = $product->quality_standards ?? [];
                                                if (!is_array($qualityStandards)) {
                                                    $qualityStandards = [];
                                                }
                                            @endphp
                                            @if ($qualityStandards)
                                                @foreach ($qualityStandards as $standard)
                                                    <span class="badge bg-info">{{ $standard }} Certified</span>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i>
                                Review this product carefully before approval. Check all specifications, images, and pricing
                                details.
                            </small>
                            <div>
                                <button type="button" class="btn btn-success approve-btn"
                                    data-id="{{ $product->id }}">
                                    <i class="fas fa-check-circle"></i> Approve Product
                                </button>
                                <button type="button" class="btn btn-danger reject-btn" data-id="{{ $product->id }}">
                                    <i class="fas fa-times-circle"></i> Reject Product
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $pendingProducts->withQueryString()->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                    <h4 class="text-muted">All Caught Up!</h4>
                    <p class="text-muted">There are no products pending approval at the moment.</p>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary">
                        <i class="fas fa-boxes"></i> View All Products
                    </a>
                </div>
            </div>
        @endif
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
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Important:</strong> The trader will be notified via email once you approve this product.
                        </div>
                        <p>Are you sure you want to approve this product?</p>
                        <div class="mb-3">
                            <label class="form-label">Approval Remarks (Optional)</label>
                            <textarea name="approval_remarks" class="form-control" rows="3"
                                placeholder="Add any remarks or suggestions..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check-circle"></i> Approve Product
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
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Note:</strong> The trader will receive an email with your rejection reason. Please be
                            specific and constructive.
                        </div>
                        <p>Are you sure you want to reject this product?</p>
                        <div class="mb-3">
                            <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="approval_remarks" class="form-control" rows="4" required
                                placeholder="Explain why this product is being rejected. Be specific about what needs to be corrected..."></textarea>
                            <small class="text-muted">This message will be sent to the trader.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times-circle"></i> Reject Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Bulk Approve Modal -->
    <div class="modal fade" id="bulkApproveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Bulk Approve Products</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="bulkApproveForm" method="POST" action="{{ route('admin.products.bulk-approve') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Important:</strong> All selected traders will be notified via email.
                        </div>
                        <p>Are you sure you want to approve all selected products?</p>
                        <div class="mb-3">
                            <label class="form-label">Approval Remarks (Optional)</label>
                            <textarea name="approval_remarks" class="form-control" rows="3"
                                placeholder="Add any remarks or suggestions for all products..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check-circle"></i> Approve All Selected
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Reject Modal -->
    <div class="modal fade" id="bulkRejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Bulk Reject Products</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="bulkRejectForm" method="POST" action="{{ route('admin.products.bulk-reject') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Note:</strong> All selected traders will receive an email with your rejection reason.
                        </div>
                        <p>Are you sure you want to reject all selected products?</p>
                        <div class="mb-3">
                            <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="approval_remarks" class="form-control" rows="4" required
                                placeholder="Explain why these products are being rejected. This message will be sent to all traders."></textarea>
                            <small class="text-muted">This message will be sent to all affected traders.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times-circle"></i> Reject All Selected
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .border-left-warning {
            border-left: 0.25rem solid #f6c23e !important;
        }

        .border-left-success {
            border-left: 0.25rem solid #1cc88a !important;
        }

        .border-left-danger {
            border-left: 0.25rem solid #e74a3b !important;
        }

        .border-left-info {
            border-left: 0.25rem solid #36b9cc !important;
        }

        .border-left-primary {
            border-left: 0.25rem solid #4e73df !important;
        }

        .gap-2 {
            gap: 0.5rem;
        }
    </style>
@endpush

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

            // Bulk action functionality
            const selectAllCheckbox = document.getElementById('selectAll');
            const productCheckboxes = document.querySelectorAll('.product-checkbox');
            const bulkApproveBtn = document.getElementById('bulkApproveBtn');
            const bulkRejectBtn = document.getElementById('bulkRejectBtn');
            const selectedCountSpan = document.getElementById('selectedCount');

            function updateBulkActionButtons() {
                const selectedProducts = Array.from(productCheckboxes).filter(cb => cb.checked);
                const count = selectedProducts.length;

                if (count > 0) {
                    bulkApproveBtn.disabled = false;
                    bulkRejectBtn.disabled = false;
                    selectedCountSpan.textContent = `${count} product(s) selected`;
                } else {
                    bulkApproveBtn.disabled = true;
                    bulkRejectBtn.disabled = true;
                    selectedCountSpan.textContent = '';
                }
            }

            // Select all checkbox
            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    productCheckboxes.forEach(cb => {
                        cb.checked = this.checked;
                    });
                    updateBulkActionButtons();
                });
            }

            // Individual checkboxes
            productCheckboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    const allChecked = Array.from(productCheckboxes).every(cb => cb.checked);
                    if (selectAllCheckbox) {
                        selectAllCheckbox.checked = allChecked;
                    }
                    updateBulkActionButtons();
                });
            });

            // Bulk approve button
            if (bulkApproveBtn) {
                bulkApproveBtn.addEventListener('click', function() {
                    const selectedIds = Array.from(productCheckboxes)
                        .filter(cb => cb.checked)
                        .map(cb => cb.value);

                    if (selectedIds.length === 0) {
                        alert('Please select at least one product.');
                        return;
                    }

                    console.log('Selected product IDs for approval:', selectedIds);

                    // Clear existing product_ids inputs
                    const form = document.getElementById('bulkApproveForm');
                    const existingInputs = form.querySelectorAll('input[name="product_ids[]"]');
                    existingInputs.forEach(input => input.remove());

                    // Add new product_ids inputs
                    selectedIds.forEach(id => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'product_ids[]';
                        input.value = id;
                        form.appendChild(input);
                    });

                    new bootstrap.Modal(document.getElementById('bulkApproveModal')).show();
                });
            }

            // Bulk reject button
            if (bulkRejectBtn) {
                bulkRejectBtn.addEventListener('click', function() {
                    const selectedIds = Array.from(productCheckboxes)
                        .filter(cb => cb.checked)
                        .map(cb => cb.value);

                    if (selectedIds.length === 0) {
                        alert('Please select at least one product.');
                        return;
                    }

                    // Clear existing product_ids inputs
                    const rejectForm = document.getElementById('bulkRejectForm');
                    const existingRejectInputs = rejectForm.querySelectorAll('input[name="product_ids[]"]');
                    existingRejectInputs.forEach(input => input.remove());

                    // Add new product_ids inputs
                    selectedIds.forEach(id => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'product_ids[]';
                        input.value = id;
                        rejectForm.appendChild(input);
                    });

                    new bootstrap.Modal(document.getElementById('bulkRejectModal')).show();
                });
            }
        })();
    </script>
@endpush
