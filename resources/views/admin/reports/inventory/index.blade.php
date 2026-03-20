@extends('admin.layouts.app')

@section('title', 'Inventory Status Report')

@push('styles')
<style>
    .report-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        position: relative;
    }
    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    .report-card .card-body {
        padding: 1.5rem;
        z-index: 1;
        position: relative;
    }
    .report-card .bg-icon {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 5rem;
        opacity: 0.1;
        transform: rotate(-15deg);
        z-index: 0;
    }
    
    /* Gradient Variants */
    .bg-gradient-success {
        background: linear-gradient(135deg, #20c997 0%, #28a745 100%) !important;
        color: white;
    }
    .bg-gradient-warning {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%) !important;
        color: white;
    }
    .bg-gradient-danger {
        background: linear-gradient(135deg, #ff6b6b 0%, #dc3545 100%) !important;
        color: white;
    }
    .bg-gradient-info {
        background: linear-gradient(135deg, #17a2b8 0%, #007bff 100%) !important;
        color: white;
    }
    
    .text-white-70 {
        color: rgba(255, 255, 255, 0.8);
    }

    .table-card {
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
    }
    .table-card .card-header {
        background: white;
        border-bottom: 1px solid #eee;
        padding: 1.5rem;
        border-radius: 15px 15px 0 0;
    }
    .table thead th {
        background: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-top: none;
    }
    .badge-soft-danger {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 font-size-18 fw-bold">Inventory Status Report</h4>
                <p class="text-muted mb-0 mt-1">Real-time overview of platform inventory health.</p>
            </div>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Inventory Report</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card report-card bg-gradient-success">
            <div class="card-body">
                <div>
                    <h2 class="mb-1 mt-1 fw-bold">{{ $totalActive }}</h2>
                    <p class="text-white-70 mb-0 font-size-16">Active Listings</p>
                </div>
                <i class="bx bx-check-circle bg-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card report-card bg-gradient-warning">
            <div class="card-body">
                <div>
                    <h2 class="mb-1 mt-1 fw-bold">{{ $expiringSoon }}</h2>
                    <p class="text-white-70 mb-0 font-size-16">Expiring Soon (3 Days)</p>
                </div>
                <i class="bx bx-time-five bg-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card report-card bg-gradient-danger">
            <div class="card-body">
                <div>
                    <h2 class="mb-1 mt-1 fw-bold">{{ $expiredToday }}</h2>
                    <p class="text-white-70 mb-0 font-size-16">Expired Today</p>
                </div>
                <i class="bx bx-x-circle bg-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card report-card bg-gradient-info">
            <div class="card-body">
                <div>
                    <h2 class="mb-1 mt-1 fw-bold">{{ $totalInactive }}</h2>
                    <p class="text-white-70 mb-0 font-size-16">Total Inactive Listings</p>
                </div>
                <i class="bx bx-archive bg-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card table-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold"><i class="bx bx-time text-warning me-2"></i>Expiring Soon</h5>
                <span class="badge bg-warning text-dark rounded-pill">Next 3 Days</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Product Details</th>
                                <th>Validity</th>
                                <th>Seller</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expiringItems as $item)
                            <tr>
                                <td class="ps-4">
                                    <h6 class="font-size-14 mb-1 text-dark fw-semibold">{{ $item->product->product_name ?? 'N/A' }}</h6>
                                    <small class="text-muted">{{ $item->product->subCategory->sub_category_name ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-dark fw-medium">{{ $item->valid_until ? $item->valid_until->format('d M') : '-' }}</span>
                                        <small class="text-danger fw-bold">{{ $item->valid_until ? $item->valid_until->diffForHumans() : '' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-xs me-2">
                                            <span class="avatar-title rounded-circle bg-soft-primary text-primary font-size-10">
                                                {{ substr($item->product->trader->business_name ?? 'S', 0, 1) }}
                                            </span>
                                        </div>
                                        <span class="text-truncate" style="max-width: 120px;">
                                            {{ $item->product->trader->business_name ?? 'N/A' }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bx bx-check-circle display-4 mb-2 text-success opacity-50"></i>
                                        <p class="mb-0">No items expiring soon.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card table-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold"><i class="bx bx-history text-muted me-2"></i>Recently Expired</h5>
                <span class="badge bg-soft-danger text-danger rounded-pill">Inactive</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Product Details</th>
                                <th>Expired On</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentExpired as $item)
                            <tr>
                                <td class="ps-4">
                                    <h6 class="font-size-14 mb-1 text-dark fw-semibold">{{ $item->product->product_name ?? 'N/A' }}</h6>
                                    <small class="text-muted">{{ $item->product->subCategory->sub_category_name ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $item->valid_until ? $item->valid_until->format('d M Y') : '-' }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-soft-danger font-size-12">Inactive</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bx bx-info-circle display-4 mb-2 opacity-50"></i>
                                        <p class="mb-0">No recently expired items.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
