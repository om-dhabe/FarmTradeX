@extends('admin.layouts.app')

@section('title', 'Payment Receipt Details - ' . $receipt->receipt_number)

@section('content')
    <div class="container-fluid">
        <!-- Back Button & Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('admin.payments.receipts.index') }}" class="btn btn-sm btn-secondary mb-2">
                    <i class="fas fa-arrow-left"></i> Back to Payment Receipts
                </a>
                <h1 class="h3 mb-0 text-gray-800">Payment Receipt Details</h1>
                <p class="text-muted mb-0">Receipt: {{ $receipt->receipt_number }}</p>
            </div>
            <div>
                <span class="badge bg-{{ $receipt->status_badge }} fs-6">
                    {{ $receipt->status_label }}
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
            <!-- Left Column: Receipt & PO Details -->
            <div class="col-lg-8">
                <!-- Receipt Information -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Payment Receipt Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Receipt Number:</strong> {{ $receipt->receipt_number }}</p>
                                <p><strong>Receipt Date:</strong>
                                    {{ $receipt->receipt_date ? $receipt->receipt_date->format('d M Y') : 'N/A' }}</p>
                                <p><strong>Payment Mode:</strong>
                                    {{ ucwords(str_replace('_', ' ', $receipt->payment_mode)) }}</p>
                                <p><strong>Reference Number:</strong> {{ $receipt->reference_number ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Received Amount:</strong> ₹{{ number_format($receipt->received_amount, 2) }}</p>
                                <p><strong>Bank Name:</strong> {{ $receipt->bank_name ?? 'N/A' }}</p>
                                <p><strong>Instrument Date:</strong>
                                    {{ $receipt->instrument_date ? $receipt->instrument_date->format('d M Y') : 'N/A' }}
                                </p>
                                <p><strong>Submitted At:</strong>
                                    {{ $receipt->submitted_at ? $receipt->submitted_at->format('d M Y, h:i A') : 'N/A' }}
                                </p>
                            </div>
                        </div>

                        @if ($receipt->remarks)
                            <div class="mt-3">
                                <strong>Remarks:</strong>
                                <p class="text-muted">{{ $receipt->remarks }}</p>
                            </div>
                        @endif

                        @if ($receipt->attachment_path)
                            <div class="mt-3">
                                <strong>Payment Proof:</strong>
                                <div class="mt-2">
                                    <a href="{{ route('admin.payments.receipts.download-proof', $receipt->id) }}"
                                        class="btn btn-sm btn-info" target="_blank">
                                        <i class="fas fa-download"></i> Download Proof
                                    </a>
                                    @if (strtolower(pathinfo($receipt->attachment_path, PATHINFO_EXTENSION)) === 'pdf')
                                        <a href="{{ $receipt->attachment_url }}" class="btn btn-sm btn-secondary ml-2"
                                            target="_blank">
                                            <i class="fas fa-eye"></i> View PDF
                                        </a>
                                    @else
                                        <a href="{{ $receipt->attachment_url }}" class="btn btn-sm btn-secondary ml-2"
                                            target="_blank">
                                            <i class="fas fa-eye"></i> View Image
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Provisional PO Details -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Provisional PO Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>PO Number:</strong>
                                    <a href="{{ route('admin.provisional-pos.show', $provisionalPO->id) }}"
                                        target="_blank">
                                        {{ $provisionalPO->po_number }}
                                    </a>
                                </p>
                                <p><strong>PO Date:</strong>
                                    {{ $provisionalPO->created_at ? $provisionalPO->created_at->format('d M Y') : 'N/A' }}
                                </p>
                                <p><strong>Buyer:</strong> {{ $provisionalPO->buyer->name ?? 'N/A' }}</p>
                                <p><strong>Buyer Email:</strong> {{ $provisionalPO->buyer->email ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong>
                                    <span class="badge bg-{{ $provisionalPO->status_badge }}">
                                        {{ $provisionalPO->status_label }}
                                    </span>
                                </p>
                                <p><strong>Total Amount:</strong>
                                    ₹{{ number_format((float) $provisionalPO->total_amount, 2) }}</p>
                                <p><strong>Items Count:</strong> {{ $provisionalPO->items->count() }}</p>
                            </div>
                        </div>

                        <!-- PO Items Summary -->
                        <div class="mt-3">
                            <h6 class="font-weight-bold">PO Items by Trader</h6>
                            @foreach ($provisionalPO->items->groupBy('trader_id') as $traderId => $items)
                                <div class="border rounded p-3 mb-2">
                                    <h6 class="text-info mb-2">
                                        <i class="fas fa-store"></i>
                                        {{ $items->first()->trader->business_name ?? 'Unknown Trader' }}
                                    </h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered mb-0">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Inventory</th>
                                                    <th>Qty</th>
                                                    <th>Unit Price</th>
                                                    <th>Subtotal</th>
                                                    <th>Commission</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($items as $item)
                                                    <tr>
                                                        <td>{{ $item->product_name }}</td>
                                                        <td>{{ $item->inventory_display_name }}</td>
                                                        <td>{{ $item->quantity }}</td>
                                                        <td>₹{{ number_format((float) $item->unit_price, 2) }}</td>
                                                        <td>₹{{ number_format((float) $item->subtotal, 2) }}</td>
                                                        <td>
                                                            @if ($item->product && $item->product->subCategory)
                                                                @php
                                                                    $commRate = (float) ($item->product->subCategory->our_margin ?? 0);
                                                                    // Commission is calculated on total (with tax), not subtotal
                                                                    $commAmount = ((float) $item->total) * ($commRate / 100);
                                                                @endphp
                                                                {{ $commRate }}%<br>
                                                                <small class="text-muted">(₹{{ number_format($commAmount, 2) }})</small>
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Commission Breakdown -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-success text-white">
                        <h6 class="m-0 font-weight-bold">Commission & Payment Breakdown</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Order Subtotal:</strong>
                                    ₹{{ number_format((float) $receipt->order_subtotal, 2) }}</p>
                                <p><strong>Commission Rate:</strong> {{ $receipt->commission_rate }}%</p>
                                <p><strong>Commission Amount:</strong>
                                    ₹{{ number_format((float) $receipt->commission_amount, 2) }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Net Payable to Traders:</strong>
                                    ₹{{ number_format((float) $receipt->net_payable, 2) }}</p>
                                <p><strong>Received Amount:</strong>
                                    ₹{{ number_format((float) $receipt->received_amount, 2) }}</p>
                                <p><strong>Balance:</strong>
                                    <span
                                        class="font-weight-bold {{ $receipt->received_amount >= $receipt->order_subtotal ? 'text-success' : 'text-danger' }}">
                                        ₹{{ number_format((float) ($receipt->received_amount - $receipt->order_subtotal), 2) }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Commission by Trader -->
                        <div class="mt-3">
                            <h6 class="font-weight-bold">Commission Breakdown by Trader</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Trader</th>
                                            <th>Subtotal</th>
                                            <th>Commission Rate</th>
                                            <th>Commission Amount</th>
                                            <th>Net Payable</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $traderCommissions = [];
                                            foreach (
                                                $provisionalPO->items->groupBy('trader_id')
                                                as $traderId => $items
                                            ) {
                                                $trader = $items->first()->trader;
                                                $subtotal = 0;
                                                $totalCommissionAmount = 0;
                                                
                                                // Calculate commission for each item individually
                                                // Note: Commission is calculated on item->total (includes tax), not subtotal
                                                foreach ($items as $item) {
                                                    $itemTotal = (float) $item->total; // Use total (with tax) not subtotal
                                                    $itemSubtotal = (float) $item->subtotal; // For display only
                                                    $itemCommissionRate = $item->product && $item->product->subCategory 
                                                        ? (float) ($item->product->subCategory->our_margin ?? 0)
                                                        : 0;
                                                    $itemCommissionAmount = $itemTotal * ($itemCommissionRate / 100); // Calculate on total
                                                    
                                                    $subtotal += $itemSubtotal; // Display subtotal for trader
                                                    $totalCommissionAmount += $itemCommissionAmount;
                                                }
                                                
                                                $avgCommissionRate = $subtotal > 0 ? ($totalCommissionAmount / $subtotal) * 100 : 0;
                                                $netPayable = $subtotal - $totalCommissionAmount;

                                                $traderCommissions[] = [
                                                    'trader' => $trader,
                                                    'subtotal' => $subtotal,
                                                    'commission_rate' => $avgCommissionRate,
                                                    'commission_amount' => $totalCommissionAmount,
                                                    'net_payable' => $netPayable,
                                                ];
                                            }
                                        @endphp
                                        @foreach ($traderCommissions as $commission)
                                            <tr>
                                                <td>{{ $commission['trader']->business_name ?? 'Unknown' }}</td>
                                                <td>₹{{ number_format((float) $commission['subtotal'], 2) }}</td>
                                                <td>{{ $commission['commission_rate'] }}%</td>
                                                <td>₹{{ number_format((float) $commission['commission_amount'], 2) }}</td>
                                                <td>₹{{ number_format((float) $commission['net_payable'], 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Actions & Verification -->
            <div class="col-lg-4">
                <!-- Verification Status -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Verification Status</h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <span class="badge bg-{{ $receipt->status_badge }} fs-6">
                                {{ $receipt->status_label }}
                            </span>
                        </div>

                        @if ($receipt->verified_at)
                            <p><strong>Verified By:</strong> {{ $receipt->verifiedBy->name ?? 'Unknown Admin' }}</p>
                            <p><strong>Verified At:</strong>
                                {{ $receipt->verified_at ? $receipt->verified_at->format('d M Y, h:i A') : 'N/A' }}</p>
                            @if ($receipt->verification_remarks)
                                <p><strong>Verification Remarks:</strong></p>
                                <p class="text-muted">{{ $receipt->verification_remarks }}</p>
                            @endif
                        @endif

                        @if ($receipt->isRejected() && $receipt->verification_remarks)
                            <p><strong>Rejection Reason:</strong></p>
                            <p class="text-danger">{{ $receipt->verification_remarks }}</p>
                        @endif
                    </div>
                </div>

                <!-- Admin Actions -->
                @if ($receipt->isPending())
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-warning text-white">
                            <h6 class="m-0 font-weight-bold">Admin Actions</h6>
                        </div>
                        <div class="card-body">
                            <!-- Verify Payment -->
                            <form action="{{ route('admin.payments.receipts.verify', $receipt->id) }}" method="POST"
                                class="mb-3" onsubmit="disableVerifyButton(event)">
                                @csrf
                                <div class="form-group">
                                    <label>Verification Remarks (Optional)</label>
                                    <textarea name="verification_remarks" class="form-control" rows="3" placeholder="Add any verification notes..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-success btn-block" id="verifySubmitBtn">
                                    <i class="fas fa-check"></i> Verify Payment & Create Order
                                </button>
                            </form> <!-- Reject Payment -->
                            <button type="button" class="btn btn-danger btn-block" data-toggle="modal"
                                data-target="#rejectModal">
                                <i class="fas fa-times"></i> Reject Payment
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Order Link (if verified) -->
                @if ($receipt->order)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-success text-white">
                            <h6 class="m-0 font-weight-bold">Order Created</h6>
                        </div>
                        <div class="card-body text-center">
                            <p class="mb-2">This payment has been verified and converted to an order.</p>
                            <a href="{{ route('admin.orders.show', $receipt->order->id) }}"
                                class="btn btn-light btn-block">
                                <i class="fas fa-eye"></i> View Order {{ $receipt->order->order_number }}
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Reject Payment Modal -->
    @if ($receipt->isPending())
        <div class="modal fade" id="rejectModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.payments.receipts.reject', $receipt->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Reject Payment Receipt</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Rejection Reason <span class="text-danger">*</span></label>
                                <textarea name="rejection_reason" class="form-control" rows="4" required
                                    placeholder="Please provide a detailed reason for rejecting this payment proof..."></textarea>
                            </div>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                Rejecting this payment will revert the Provisional PO status to "Approved - Awaiting
                                Payment"
                                and notify the buyer to resubmit payment proof.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Reject Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script>
        /**
         * Disable verify button on form submission to prevent double-click
         * This prevents multiple payment verification requests
         */
        function disableVerifyButton(event) {
            const button = document.getElementById('verifySubmitBtn');
            if (button) {
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                
                // Re-enable button after 10 seconds in case of error
                // This prevents the button from being stuck in "Processing..." state
                setTimeout(function() {
                    if (button.disabled) {
                        button.disabled = false;
                        button.innerHTML = '<i class="fas fa-check"></i> Verify Payment & Create Order';
                    }
                }, 10000);
            }
        }
    </script>
@endsection
