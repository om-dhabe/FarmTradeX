@extends('trader.layouts.app')

@section('title', 'Transport Challan #' . $proformaInvoice->invoice_number)

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Transport Challan #{{ $proformaInvoice->invoice_number }}</h1>
            <div class="d-flex gap-2">
                @switch($proformaInvoice->status)
                    @case('draft')
                        <span class="badge bg-secondary fs-6">Draft</span>
                        @break
                    @case('sent')
                        <span class="badge bg-primary fs-6">Sent</span>
                        @break
                    @case('accepted')
                        <span class="badge bg-success fs-6">Accepted</span>
                        @break
                    @case('rejected')
                        <span class="badge bg-danger fs-6">Rejected</span>
                        @break
                    @case('expired')
                        <span class="badge bg-warning text-dark fs-6">Expired</span>
                        @break
                @endswitch
                <a href="{{ route('trader.proforma-invoices.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
                <a href="{{ route('trader.proforma-invoices.download', $proformaInvoice->id) }}" class="btn btn-primary">
                    <i class="bi bi-download"></i> Download PDF
                </a>
                @if ($proformaInvoice->status == 'draft')
                    <form action="{{ route('trader.proforma-invoices.send', $proformaInvoice->id) }}" method="POST"
                        class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success"
                            onclick="return confirm('Are you sure you want to send this invoice to the buyer?')">
                            <i class="bi bi-send"></i> Send to Buyer
                        </button>
                    </form>
                @endif
            </div>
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

        <!-- Invoice Details -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <!-- Header Section -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="text-primary">From (Seller):</h5>
                        <p class="mb-0">
                            <strong>{{ $proformaInvoice->trader->business_name ?? $proformaInvoice->trader->name }}</strong>
                        </p>
                        <p class="mb-0">{{ $proformaInvoice->trader->email }}</p>
                        <p class="mb-0">{{ $proformaInvoice->trader->mobile }}</p>
                        @if ($proformaInvoice->trader->address)
                        </div>
                        <div>{{ $proformaInvoice->trader->address }}</div>
                        <div>{{ $proformaInvoice->trader->city }}, {{ $proformaInvoice->trader->state }} {{ $proformaInvoice->trader->pincode }}</div>
                        <div>Email: {{ $proformaInvoice->trader->email }}</div>
                        <div>Phone: {{ $proformaInvoice->trader->mobile }}</div>
                    </div>

                    <div class="col-sm-6">
                        <h6 class="mb-3">To:</h6>
                        <div>
                            <strong>{{ $proformaInvoice->buyer->business_name ?? $proformaInvoice->buyer->name }}</strong>
                        </div>
                        <div>{{ $proformaInvoice->buyer->address }}</div>
                        <div>{{ $proformaInvoice->buyer->city }}, {{ $proformaInvoice->buyer->state }} {{ $proformaInvoice->buyer->pincode }}</div>
                        <div>Email: {{ $proformaInvoice->buyer->email }}</div>
                        <div>Phone: {{ $proformaInvoice->buyer->mobile }}</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-sm-6">
                        <h6 class="mb-3">Challan Details:</h6>
                        <div>
                            <strong>Challan Number:</strong> {{ $proformaInvoice->invoice_number }}
                        </div>
                        <div>
                            <strong>Challan Date:</strong> {{ $proformaInvoice->invoice_date->format('d M, Y') }}
                        </div>
                        @if($proformaInvoice->valid_until)
                        <div>
                            <strong>Valid Until:</strong> {{ $proformaInvoice->valid_until->format('d M, Y') }}
                        </div>
                        @endif
                        <div class="mt-2">
                            <span class="badge bg-{{ $proformaInvoice->status_badge }}">{{ ucfirst($proformaInvoice->status) }}</span>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <p><strong>Order Reference:</strong>
                            {{ $proformaInvoice->traderOrder->trader_order_number ?? 'N/A' }}</p>
                        @if ($proformaInvoice->sent_at)
                            <p><strong>Sent On:</strong> {{ $proformaInvoice->sent_at->format('d M, Y H:i') }}</p>
                        @endif
                        @if ($proformaInvoice->accepted_at)
                            <p><strong>Accepted On:</strong> {{ $proformaInvoice->accepted_at->format('d M, Y H:i') }}</p>
                        @endif
                        @if ($proformaInvoice->rejected_at)
                            <p><strong>Rejected On:</strong> {{ $proformaInvoice->rejected_at->format('d M, Y H:i') }}</p>
                            <p><strong>Rejection Reason:</strong> {{ $proformaInvoice->rejection_reason }}</p>
                        @endif
                    </div>
                </div>

                <!-- Order Items -->
                <h5 class="mb-3">Order Items</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="35%">Product</th>
                                <th width="15%">Unit Price</th>
                                <th width="15%">Quantity</th>
                                <th width="15%">Tax</th>
                                <th width="15%" class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($proformaInvoice->traderOrder->items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $item->product->product_name }}</strong><br>
                                        <small class="text-muted">Code: {{ $item->product->product_code }}</small>
                                    </td>
                                    <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ $item->quantity }} {{ $item->unit ?? 'units' }}</td>
                                    <td>₹{{ number_format($item->tax_amount, 2) }}</td>
                                    <td class="text-end">₹{{ number_format($item->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="row">
                    <div class="col-md-6">
                        @if ($proformaInvoice->notes)
                            <div class="mb-3">
                                <h6>Notes:</h6>
                                <p>{{ $proformaInvoice->notes }}</p>
                            </div>
                        @endif

                        @if ($proformaInvoice->terms_conditions)
                            <div>
                                <h6>Terms & Conditions:</h6>
                                <p>{!! nl2br(e($proformaInvoice->terms_conditions)) !!}</p>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td class="text-end"><strong>Subtotal:</strong></td>
                                <td class="text-end">₹{{ number_format($proformaInvoice->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="text-end"><strong>Tax Amount:</strong></td>
                                <td class="text-end">₹{{ number_format($proformaInvoice->tax_amount, 2) }}</td>
                            </tr>
                            @if ($proformaInvoice->shipping_charges > 0)
                                <tr>
                                    <td class="text-end"><strong>Shipping Charges:</strong></td>
                                    <td class="text-end">₹{{ number_format($proformaInvoice->shipping_charges, 2) }}</td>
                                </tr>
                            @endif
                            @if ($proformaInvoice->other_charges > 0)
                                <tr>
                                    <td class="text-end"><strong>Other Charges:</strong></td>
                                    <td class="text-end">₹{{ number_format($proformaInvoice->other_charges, 2) }}</td>
                                </tr>
                            @endif
                            <tr class="table-primary">
                                <td class="text-end"><strong>Total Amount:</strong></td>
                                <td class="text-end">
                                    <strong>₹{{ number_format($proformaInvoice->total_amount, 2) }}</strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
