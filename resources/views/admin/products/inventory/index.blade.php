@extends('admin.layouts.app')

@section('title', 'Manage Inventory - ' . ($product->product_name ?? 'Product'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Inventory Management</h4>
                            <p class="mb-0 text-muted">
                                <strong>Product:</strong> {{ $product->product_name }}
                                <span
                                    class="badge bg-{{ $product->format_type === 'mandi' ? 'success' : 'primary' }} ms-2">
                                    {{ ucfirst($product->format_type) }} Format
                                </span>
                                @if($product->trader)
                                <span class="badge bg-info ms-2">
                                    <i class="fas fa-user"></i> Trader: {{ $product->trader->business_name }}
                                </span>
                                @else
                                <span class="badge bg-warning ms-2">
                                    <i class="fas fa-building"></i> In-House Product
                                </span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('admin.products.inventory.create', $product->id) }}"
                                class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add Inventory
                            </a>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Products
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <form method="GET" action="{{ route('admin.products.inventory.index', $product->id) }}"
                        class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Stock Status</label>
                                <select name="stock_status" class="form-select">
                                    <option value="">All</option>
                                    <option value="in_stock" {{ request('stock_status')==='in_stock' ? 'selected' : ''
                                        }}>In Stock</option>
                                    <option value="out_of_stock" {{ request('stock_status')==='out_of_stock'
                                        ? 'selected' : '' }}>Out of Stock</option>
                                    <option value="low_stock" {{ request('stock_status')==='low_stock' ? 'selected' : ''
                                        }}>Low Stock</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Search Consignment/UOM</label>
                                <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                    placeholder="Search by consignment or UOM...">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-dark w-100">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                            </div>
                            @if(request()->hasAny(['stock_status', 'search']))
                            <div class="col-md-2 d-flex align-items-end">
                                <a href="{{ route('admin.products.inventory.index', $product->id) }}"
                                    class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-times me-2"></i>Clear
                                </a>
                            </div>
                            @endif
                        </div>
                    </form>

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h6 class="card-title">Total Inventory Items</h6>
                                    <h3>{{ $inventories->total() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h6 class="card-title">In Stock</h6>
                                    <h3>{{ $inventories->where('available_quantity', '>', 0)->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h6 class="card-title">Low Stock Alerts</h6>
                                    <h3>{{ $inventories->filter(function($inv) { return $inv->available_quantity > 0 &&
                                        $inv->available_quantity <= $inv->min_stock_alert; })->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h6 class="card-title">Out of Stock</h6>
                                    <h3>{{ $inventories->where('available_quantity', '<=', 0)->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Inventory Table -->
                    @if($inventories->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Consignment</th>
                                    <th>UOM</th>
                                    <th class="text-end">Available Loads</th>
                                    <th class="text-end">Net Weight (kg)</th>
                                    <th class="text-end">Price/Load</th>
                                    <th class="text-end">Final Price</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inventories as $inventory)
                                <tr
                                    class="{{ $inventory->available_quantity <= 0 ? 'table-danger' : ($inventory->available_quantity <= $inventory->min_stock_alert ? 'table-warning' : '') }}">
                                    <td>{{ $inventory->id }}</td>
                                    <td>
                                        <strong>{{ $inventory->consignment->consignment_name ?? 'N/A' }}</strong>
                                        @if($inventory->available_quantity <= $inventory->min_stock_alert &&
                                            $inventory->available_quantity > 0)
                                            <span class="badge bg-warning text-dark ms-1">
                                                <i class="fas fa-exclamation-triangle"></i> Low
                                            </span>
                                            @endif
                                    </td>
                                    <td>
                                        @if($inventory->consignmentQuantity)
                                        {{ $inventory->consignmentQuantity->quantity_label ??
                                        ($inventory->consignmentQuantity->quantity . ' ' .
                                        $inventory->consignmentQuantity->uom) }}
                                        @else
                                        <span class="badge bg-info">Custom</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <strong>{{ number_format($inventory->available_quantity, 2) }}</strong>
                                    </td>
                                    <td class="text-end">
                                        {{ $inventory->net_weight ? number_format($inventory->net_weight, 2) : '-' }}
                                    </td>
                                    <td class="text-end">
                                        ₹{{ number_format($inventory->price_per_uom, 2) }}
                                    </td>
                                    <td class="text-end">
                                        <strong class="text-success">₹{{ number_format($inventory->final_price, 2)
                                            }}</strong>
                                    </td>
                                    <td class="text-center">
                                        @if($inventory->available_quantity <= 0) <span class="badge bg-danger">Out of
                                            Stock</span>
                                            @elseif($inventory->available_quantity <= $inventory->min_stock_alert)
                                                <span class="badge bg-warning text-dark">Low Stock</span>
                                                @else
                                                <span class="badge bg-success">In Stock</span>
                                                @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.products.inventory.show', [$product->id, $inventory->id]) }}"
                                                class="btn btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.products.inventory.edit', [$product->id, $inventory->id]) }}"
                                                class="btn btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form
                                                action="{{ route('admin.products.inventory.destroy', [$product->id, $inventory->id]) }}"
                                                method="POST" style="display: inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this inventory item?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Showing {{ $inventories->firstItem() ?? 0 }} to {{ $inventories->lastItem() ?? 0 }}
                            of {{ $inventories->total() }} items
                        </div>
                        <div>
                            {{ $inventories->withQueryString()->links() }}
                        </div>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">No Inventory Found</h5>
                        @if(request()->hasAny(['stock_status', 'search']))
                        <p class="text-muted">No inventory matches your filters.</p>
                        <a href="{{ route('admin.products.inventory.index', $product->id) }}"
                            class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Clear Filters
                        </a>
                        @else
                        <p class="text-muted">Add your first inventory item for this product.</p>
                        <a href="{{ route('admin.products.inventory.create', $product->id) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Inventory
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection