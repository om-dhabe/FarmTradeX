@extends('admin.layouts.app')

@section('title', 'Provisional PO Details - ' . $provisionalPO->po_number)

@section('content')
    <div class="container-fluid">
        <!-- Back Button & Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('admin.provisional-pos.index') }}" class="btn btn-sm btn-secondary mb-2">
                    <i class="fas fa-arrow-left"></i> Back to Provisional POs
                </a>
                <h1 class="h3 mb-0 text-gray-800">Provisional PO Details</h1>
                <p class="text-muted mb-0">PO: {{ $provisionalPO->po_number }}</p>
            </div>
            <div>
                <span class="badge badge-{{ $provisionalPO->status_badge }} badge-lg">
                    {{ $provisionalPO->status_label }}
                </span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">
            <!-- Left Column: PO Details -->
            <div class="col-lg-8">
                <!-- PO Information -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">PO Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>PO Number:</strong> {{ $provisionalPO->po_number }}</p>
                                <p><strong>PO Date:</strong>
                                    {{ $provisionalPO->po_date ? $provisionalPO->po_date->format('d M Y') : 'N/A' }}</p>
                                <p><strong>Expires At:</strong>
                                    {{ $provisionalPO->expires_at ? $provisionalPO->expires_at->format('d M Y, h:i A') : 'N/A' }}
                                </p>
                                <p><strong>Buyer:</strong> {{ $provisionalPO->buyer->name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong>
                                    <span class="badge badge-{{ $provisionalPO->status_badge }}">
                                        {{ $provisionalPO->status_label }}
                                    </span>
                                </p>
                                <p><strong>Total Amount:</strong>
                                    ₹{{ number_format((float) $provisionalPO->total_amount, 2) }}</p>
                                <p><strong>Items Count:</strong> {{ $provisionalPO->items->count() }}</p>
                                @if ($provisionalPO->pdf_path)
                                    <p><strong>PDF:</strong>
                                        <a href="{{ route('admin.provisional-pos.download-pdf', $provisionalPO->id) }}"
                                            class="btn btn-sm btn-info" target="_blank">
                                            <i class="fas fa-download"></i> Download PDF
                                        </a>
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Admin Actions History -->
                        @if ($provisionalPO->admin_approved_at || $provisionalPO->admin_rejected_at)
                            <hr>
                            <h6 class="font-weight-bold">Admin Actions</h6>
                            @if ($provisionalPO->admin_approved_at)
                                <p class="text-success">
                                    <i class="fas fa-check-circle"></i>
                                    <strong>Approved</strong> by {{ $provisionalPO->adminApprovedBy->name ?? 'Admin' }}
                                    on {{ $provisionalPO->admin_approved_at->format('d M Y, h:i A') }}
                                    @if ($provisionalPO->admin_approval_notes)
                                        <br><small class="text-muted">{{ $provisionalPO->admin_approval_notes }}</small>
                                    @endif
                                </p>
                            @endif
                            @if ($provisionalPO->admin_rejected_at)
                                <p class="text-danger">
                                    <i class="fas fa-times-circle"></i>
                                    <strong>Rejected</strong> by {{ $provisionalPO->adminRejectedBy->name ?? 'Admin' }}
                                    on {{ $provisionalPO->admin_rejected_at->format('d M Y, h:i A') }}
                                    @if ($provisionalPO->admin_rejection_reason)
                                        <br><small class="text-muted">{{ $provisionalPO->admin_rejection_reason }}</small>
                                    @endif
                                </p>
                            @endif
                        @endif
                    </div>
                </div>

                <!-- PO Items by Trader -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">PO Items (Grouped by Trader)</h6>
                    </div>
                    <div class="card-body">
                        @foreach ($itemsByTrader as $traderId => $traderData)
                            <div class="border rounded p-3 mb-3">
                                <h6 class="text-info mb-3">
                                    <i class="fas fa-store"></i>
                                    {{ $traderData['trader']->business_name ?? 'Unknown Trader' }}
                                </h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered mb-2">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Product</th>
                                                <th>Inventory</th>
                                                <th>Qty</th>
                                                <th>Unit Price</th>
                                                <th>Subtotal</th>
                                                <th>Tax</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($traderData['items'] as $item)
                                                <tr>
                                                    <td>{{ $item->product_name }}</td>
                                                    <td>{{ $item->inventory_display_name }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>₹{{ number_format((float) $item->unit_price, 2) }}</td>
                                                    <td>₹{{ number_format((float) $item->subtotal, 2) }}</td>
                                                    <td>₹{{ number_format((float) $item->tax_amount, 2) }}</td>
                                                    <td>₹{{ number_format((float) $item->total, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Trader Subtotal:</strong> ₹{{ number_format($traderData['subtotal'], 2) }}
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <strong>Trader Total:</strong> ₹{{ number_format($traderData['total'], 2) }}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- PO Totals -->
                        <div class="row mt-3">
                            <div class="col-md-6 ml-auto">
                                <table class="table table-sm">
                                    <tr>
                                        <td class="text-right"><strong>Subtotal:</strong></td>
                                        <td class="text-right">₹{{ number_format((float) $provisionalPO->subtotal, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-right"><strong>Tax Amount:</strong></td>
                                        <td class="text-right">₹{{ number_format((float) $provisionalPO->tax_amount, 2) }}
                                        </td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="text-right">
                                            <h5><strong>Total Amount:</strong></h5>
                                        </td>
                                        <td class="text-right">
                                            <h5><strong>₹{{ number_format((float) $provisionalPO->total_amount, 2) }}</strong>
                                            </h5>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Commission Breakdown -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-success text-white">
                        <h6 class="m-0 font-weight-bold">Commission Breakdown</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Amount</th>
                                        <th>Commission Rate</th>
                                        <th>Commission Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($commissionBreakdown as $commission)
                                        <tr>
                                            <td>{{ $commission['product_name'] }}</td>
                                            <td>₹{{ number_format($commission['amount'], 2) }}</td>
                                            <td>{{ $commission['rate'] }}%</td>
                                            <td>₹{{ number_format($commission['commission'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="font-weight-bold">
                                        <td colspan="3" class="text-right">Total Commission:</td>
                                        <td>₹{{ number_format($totalCommission, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Actions & Company Info -->
            <div class="col-lg-4">
                <!-- Company Information -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Company Information</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Company:</strong> {{ $company->company_name ?? 'N/A' }}</p>
                        @if ($company->bank_name)
                            <p><strong>Bank:</strong> {{ $company->bank_name }}</p>
                            <p><strong>Account:</strong> {{ $company->account_number ?? 'N/A' }}</p>
                            <p><strong>IFSC:</strong> {{ $company->ifsc_code ?? 'N/A' }}</p>
                        @endif
                    </div>
                </div>

                <!-- Admin Actions -->
                @if ($provisionalPO->isPendingApproval())
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-warning text-white">
                            <h6 class="m-0 font-weight-bold">Admin Actions</h6>
                        </div>
                        <div class="card-body">
                            <!-- Approve PO -->
                            <form action="{{ route('admin.provisional-pos.approve', $provisionalPO->id) }}" method="POST"
                                class="mb-3">
                                @csrf
                                <div class="form-group">
                                    <label>Approval Notes (Optional)</label>
                                    <textarea name="approval_notes" class="form-control" rows="3" placeholder="Add approval notes..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-success btn-block">
                                    <i class="fas fa-check"></i> Approve PO
                                </button>
                            </form>

                            <!-- Reject PO -->
                            <button type="button" class="btn btn-danger btn-block" data-toggle="modal"
                                data-target="#rejectModal">
                                <i class="fas fa-times"></i> Reject PO
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Payment Information (if applicable) -->
                @if ($provisionalPO->isPaymentSubmitted() || $provisionalPO->isPaymentVerified())
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-info text-white">
                            <h6 class="m-0 font-weight-bold">Payment Information</h6>
                        </div>
                        <div class="card-body">
                            @if ($provisionalPO->payment_submitted_at)
                                <p><strong>Payment Submitted:</strong>
                                    {{ $provisionalPO->payment_submitted_at->format('d M Y, h:i A') }}</p>
                            @endif
                            @if ($provisionalPO->paid_amount)
                                <p><strong>Paid Amount:</strong>
                                    ₹{{ number_format((float) $provisionalPO->paid_amount, 2) }}</p>
                            @endif
                            @if ($provisionalPO->payment_reference_number)
                                <p><strong>Reference:</strong> {{ $provisionalPO->payment_reference_number }}</p>
                            @endif
                            @if ($provisionalPO->payment_verified_at)
                                <p><strong>Verified:</strong>
                                    {{ $provisionalPO->payment_verified_at->format('d M Y, h:i A') }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Order Link (if converted) -->
                @if ($provisionalPO->isConverted() && $provisionalPO->order)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-success text-white">
                            <h6 class="m-0 font-weight-bold">Order Created</h6>
                        </div>
                        <div class="card-body text-center">
                            <p class="mb-2">This PO has been converted to an order.</p>
                            <a href="{{ route('admin.orders.show', $provisionalPO->order->id) }}"
                                class="btn btn-light btn-block">
                                <i class="fas fa-eye"></i> View Order {{ $provisionalPO->order->order_number }}
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Reject PO Modal -->
    @if ($provisionalPO->isPendingApproval())
        <div class="modal fade" id="rejectModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.provisional-pos.reject', $provisionalPO->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Reject Provisional PO</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Rejection Reason <span class="text-danger">*</span></label>
                                <textarea name="rejection_reason" class="form-control" rows="4" required
                                    placeholder="Please provide a detailed reason for rejecting this PO..."></textarea>
                            </div>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                Rejecting this PO will prevent the buyer from proceeding with this purchase order.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Reject PO</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
