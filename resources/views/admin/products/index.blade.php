@extends('admin.layouts.app')

@section('title', 'Product Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Product Management</h1>
            <p class="text-muted mb-0">Manage trader products and approval queue</p>
        </div>
        <div>
            <a href="{{ route('admin.products.approval.queue') }}" class="btn btn-warning me-2">
                <i class="fas fa-clock"></i> Approval Queue
                @if($stats['pending'] > 0)
                <span class="badge bg-danger">{{ $stats['pending'] }}</span>
                @endif
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Product (Admin)
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Products</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Approval
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approved</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['approved'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rejected</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['rejected'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Products</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.products.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="trader_id" class="form-label">Trader</label>
                    <select name="trader_id" id="trader_id" class="form-select">
                        <option value="">All Traders</option>
                        @foreach($traders as $trader)
                        <option value="{{ $trader->id }}" {{ request('trader_id')==$trader->id ? 'selected' : '' }}>
                            {{ $trader->company_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="category_id" class="form-label">Category</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id')==$cat->id ? 'selected' : '' }}>
                            {{ $cat->category_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="format_type" class="form-label">Format</label>
                    <select name="format_type" id="format_type" class="form-select">
                        <option value="">All Formats</option>
                        <option value="regular" {{ request('format_type')=='regular' ? 'selected' : '' }}>Regular
                        </option>
                        <option value="mandi" {{ request('format_type')=='mandi' ? 'selected' : '' }}>Mandi</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="approval_status" class="form-label">Approval Status</label>
                    <select name="approval_status" id="approval_status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="0" {{ request('approval_status')==='0' ? 'selected' : '' }}>Pending</option>
                        <option value="1" {{ request('approval_status')==='1' ? 'selected' : '' }}>Approved</option>
                        <option value="2" {{ request('approval_status')==='2' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" name="search" id="search" class="form-control"
                        placeholder="Product name, code..." value="{{ request('search') }}">
                </div>

                <div class="col-md-12 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Products Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Products List</h6>
            <div>
                <button type="button" class="btn btn-sm btn-success" id="bulkApproveBtn" disabled>
                    <i class="fas fa-check"></i> Bulk Approve
                </button>
                <button type="button" class="btn btn-sm btn-danger" id="bulkRejectBtn" disabled>
                    <i class="fas fa-times"></i> Bulk Reject
                </button>
            </div>
        </div>
        <div class="card-body">
            @if($products->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="3%">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th width="5%">#</th>
                            <th width="8%">Image</th>
                            <th width="20%">Product Name</th>
                            <th width="12%">Trader</th>
                            <th width="10%">Category</th>
                            <th width="8%">Price</th>
                            <th width="8%">Format</th>
                            <th width="10%">Approval</th>
                            <th width="6%">Status</th>
                            <th width="10%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                @if($product->approval_status == 0)
                                <input type="checkbox" class="form-check-input product-checkbox"
                                    value="{{ $product->id }}">
                                @endif
                            </td>
                            <td>{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>
                            <td>
                                @if($product->image_primary)
                                <img src="{{ asset('storage/' . $product->image_primary) }}"
                                    alt="{{ $product->product_name }}" class="img-thumbnail"
                                    style="max-width: 60px; max-height: 60px;">
                                @else
                                <img src="{{ asset('images/no-image.png') }}" alt="No image" class="img-thumbnail"
                                    style="max-width: 60px; max-height: 60px;">
                                @endif
                            </td>
                            <td>
                                <strong>{{ $product->product_name }}</strong><br>
                                <small class="text-muted">Code: {{ $product->product_code }}</small>
                            </td>
                            <td>
                                @if($product->trader)
                                {{ $product->trader->organization_name }}<br>
                                <small class="text-muted">{{ $product->trader->email }}</small>
                                @else
                                <span class="badge bg-info">Admin Created</span>
                                @endif
                            </td>
                            <td>{{ $product->category->category_name ?? 'N/A' }}</td>
                            <td><strong>₹{{ number_format($product->base_price, 2) }}</strong></td>
                            <td>
                                <span class="badge bg-{{ $product->format_type == 'regular' ? 'primary' : 'success' }}">
                                    {{ ucfirst($product->format_type) }}
                                </span>
                            </td>
                            <td>
                                @switch($product->approval_status)
                                @case(0)
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-clock"></i> Pending
                                </span>
                                @break
                                @case(1)
                                <span class="badge bg-success">
                                    <i class="fas fa-check"></i> Approved
                                </span>
                                @break
                                @case(2)
                                <span class="badge bg-danger">
                                    <i class="fas fa-times"></i> Rejected
                                </span>
                                @break
                                @endswitch
                            </td>
                            <td>
                                @if($product->is_active)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.products.show', $product->id) }}"
                                        class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                        class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($product->approval_status == 0)
                                    <button type="button" class="btn btn-sm btn-success approve-btn"
                                        data-id="{{ $product->id }}" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger reject-btn"
                                        data-id="{{ $product->id }}" title="Reject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }}
                    products
                </div>
                <div>
                    {{ $products->links() }}
                </div>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No products found</h4>
                <p class="text-muted">Try adjusting your filters or search criteria.</p>
            </div>
            @endif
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
                        <textarea name="approval_remarks" class="form-control" rows="3"
                            placeholder="Add any remarks..."></textarea>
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

@push('styles')
<style>
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }

    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }

    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }

    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        // Select all checkbox
        document.getElementById('selectAll')?.addEventListener('change', function () {
            document.querySelectorAll('.product-checkbox').forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkButtons();
        });

        // Individual checkboxes
        document.querySelectorAll('.product-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkButtons);
        });

        function updateBulkButtons() {
            const checked = document.querySelectorAll('.product-checkbox:checked').length;
            document.getElementById('bulkApproveBtn').disabled = checked === 0;
            document.getElementById('bulkRejectBtn').disabled = checked === 0;
        }

        // Individual approve buttons
        document.querySelectorAll('.approve-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const productId = this.getAttribute('data-id');
                const form = document.getElementById('approveForm');
                form.action = `/admin/products/${productId}/approve`;
                new bootstrap.Modal(document.getElementById('approveModal')).show();
            });
        });

        // Individual reject buttons
        document.querySelectorAll('.reject-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const productId = this.getAttribute('data-id');
                const form = document.getElementById('rejectForm');
                form.action = `/admin/products/${productId}/reject`;
                new bootstrap.Modal(document.getElementById('rejectModal')).show();
            });
        });

        // Bulk approve
        document.getElementById('bulkApproveBtn')?.addEventListener('click', function () {
            const selectedIds = Array.from(document.querySelectorAll('.product-checkbox:checked'))
                .map(cb => cb.value);

            if (confirm(`Are you sure you want to approve ${selectedIds.length} product(s)?`)) {
                // Submit bulk approval
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("admin.products.bulk-approve") }}';

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);

                const ids = document.createElement('input');
                ids.type = 'hidden';
                ids.name = 'product_ids';
                ids.value = JSON.stringify(selectedIds);
                form.appendChild(ids);

                document.body.appendChild(form);
                form.submit();
            }
        });

        // Bulk reject
        document.getElementById('bulkRejectBtn')?.addEventListener('click', function () {
            const selectedIds = Array.from(document.querySelectorAll('.product-checkbox:checked'))
                .map(cb => cb.value);

            const reason = prompt(`Enter rejection reason for ${selectedIds.length} product(s):`);
            if (reason) {
                // Submit bulk rejection
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("admin.products.bulk-reject") }}';

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);

                const ids = document.createElement('input');
                ids.type = 'hidden';
                ids.name = 'product_ids';
                ids.value = JSON.stringify(selectedIds);
                form.appendChild(ids);

                const remarks = document.createElement('input');
                remarks.type = 'hidden';
                remarks.name = 'approval_remarks';
                remarks.value = reason;
                form.appendChild(remarks);

                document.body.appendChild(form);
                form.submit();
            }
        });
    })();
</script>
@endpush