@extends('trader.layouts.app')

@section('title', 'Transport Challans')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Transport Challans</h1>
            <a href="{{ route('trader.proforma-invoices.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Create Transport Challan
            </a>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle"></i> {{ session('info') }}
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
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Invoices</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-file-earmark-text fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-secondary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Draft</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['draft'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-file-earmark fa-2x text-gray-300"></i>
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
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Sent</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['sent'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-send fa-2x text-gray-300"></i>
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
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Accepted</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['accepted'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary">
                <h6 class="m-0 font-weight-bold text-white">Filter Transport Challans</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('trader.proforma-invoices.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                            <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted
                            </option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected
                            </option>
                            <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control"
                            placeholder="Search by challan number or buyer name..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <a href="{{ route('trader.proforma-invoices.index') }}" class="btn btn-secondary ms-2">
                            Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Invoices Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary">
                <h6 class="m-0 font-weight-bold text-white">Your Transport Challans</h6>
            </div>
            <div class="card-body">
                @if ($invoices->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="15%">Challan Number</th>
                                    <th width="20%">Buyer</th>
                                    <th width="12%">Challan Date</th>
                                    <th width="12%">Valid Until</th>
                                    <th width="12%">Amount</th>
                                    <th width="12%">Status</th>
                                    <th width="12%" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($invoices as $invoice)
                                    <tr>
                                        <td>{{ $loop->iteration + ($invoices->currentPage() - 1) * $invoices->perPage() }}
                                        </td>
                                        <td>
                                            <strong>{{ $invoice->invoice_number }}</strong><br>
                                            <small class="text-muted">Order:
                                                {{ $invoice->traderOrder->trader_order_number ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            {{ $invoice->buyer->business_name ?? ($invoice->buyer->name ?? 'N/A') }}<br>
                                            <small class="text-muted">{{ $invoice->buyer->email ?? '' }}</small>
                                        </td>
                                        <td>{{ $invoice->invoice_date->format('d M, Y') }}</td>
                                        <td>
                                            {{ $invoice->valid_until->format('d M, Y') }}<br>
                                            @if ($invoice->isExpired())
                                                <small class="text-danger">Expired</small>
                                            @else
                                                <small
                                                    class="text-success">{{ $invoice->valid_until->diffForHumans() }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>₹{{ number_format($invoice->total_amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            @switch($invoice->status)
                                                @case('draft')
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-file-earmark"></i> Draft
                                                    </span>
                                                @break

                                                @case('sent')
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="bi bi-send"></i> Sent
                                                    </span>
                                                @break

                                                @case('accepted')
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle"></i> Accepted
                                                    </span>
                                                @break

                                                @case('rejected')
                                                    <span class="badge bg-danger">
                                                        <i class="bi bi-x-circle"></i> Rejected
                                                    </span>
                                                @break

                                                @case('expired')
                                                    <span class="badge bg-dark">
                                                        <i class="bi bi-clock-history"></i> Expired
                                                    </span>
                                                @break
                                            @endswitch
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('trader.proforma-invoices.show', $invoice->id) }}"
                                                    class="btn btn-sm btn-info" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('trader.proforma-invoices.download', $invoice->id) }}"
                                                    class="btn btn-sm btn-primary" title="Download PDF">
                                                    <i class="bi bi-download"></i>
                                                </a>

                                                @if ($invoice->status == 'draft')
                                                    <form
                                                        action="{{ route('trader.proforma-invoices.send', $invoice->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success"
                                                            title="Send to Buyer"
                                                            onclick="return confirm('Are you sure you want to send this challan to the buyer?')">
                                                            <i class="bi bi-send"></i>
                                                        </button>
                                                    </form>

                                                    <form
                                                        action="{{ route('trader.proforma-invoices.destroy', $invoice->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            title="Delete"
                                                            onclick="return confirm('Are you sure you want to delete this challan?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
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
                            Showing {{ $invoices->firstItem() }} to {{ $invoices->lastItem() }} of
                            {{ $invoices->total() }} transport challans
                        </div>
                        <div>
                            {{ $invoices->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark-text fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No transport challans found</h4>
                        <p class="text-muted">
                            @if (request()->has('status') || request()->has('search'))
                                Try adjusting your filters or search criteria.
                            @else
                                Create transport challans from your orders to request upfront payment.
                            @endif
                        </p>
                    </div>
                @endif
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

        .border-left-secondary {
            border-left: 0.25rem solid #858796 !important;
        }
    </style>
@endpush
