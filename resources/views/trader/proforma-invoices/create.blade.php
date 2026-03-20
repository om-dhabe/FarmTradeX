@extends('trader.layouts.app')

@section('title', 'Create Proforma Invoice')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Create Proforma Invoice</h1>
                <p class="text-muted mb-0">Generate proforma invoice for Order #{{ $order->trader_order_number }}</p>
            </div>
            <a href="{{ route('trader.seller-orders.show', $order->id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Order
            </a>
        </div>

        <!-- Alert Messages -->
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Invoice Form -->
        <form action="{{ route('trader.proforma-invoices.store') }}" method="POST">
            @csrf

            <input type="hidden" name="trader_order_id" value="{{ $order->id }}">

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Order Details</h6>
                </div>
                <div class="card-body">
                    <!-- Buyer Info -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-primary">Buyer Information:</h6>
                            <p class="mb-0">
                                <strong>{{ $order->parentOrder->buyer->business_name ?? $order->parentOrder->buyer->name }}</strong>
                            </p>
                            <p class="mb-0">{{ $order->parentOrder->buyer->email }}</p>
                            <p class="mb-0">{{ $order->parentOrder->buyer->mobile }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Order Information:</h6>
                            <p class="mb-0"><strong>Order Number:</strong> {{ $order->trader_order_number }}</p>
                            <p class="mb-0"><strong>Order Date:</strong> {{ $order->created_at->format('d M, Y') }}</p>
                            <p class="mb-0"><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                        </div>
                    </div>

                    <hr>

                    <!-- Order Items -->
                    <h6 class="mb-3">Order Items</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="40%">Product</th>
                                    <th width="15%">Unit Price</th>
                                    <th width="10%">Quantity</th>
                                    <th width="15%">Tax</th>
                                    <th width="15%" class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $subtotal = 0;
                                    $totalTax = 0;
                                @endphp
                                @foreach ($order->items as $item)
                                    @php
                                        $itemSubtotal = $item->unit_price * $item->quantity;
                                        $itemTax = $item->tax_amount;
                                        $itemTotal = $itemSubtotal + $itemTax;
                                        $subtotal += $itemSubtotal;
                                        $totalTax += $itemTax;
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $item->product->product_name }}</strong><br>
                                            <small class="text-muted">Code: {{ $item->product->product_code }}</small>
                                        </td>
                                        <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                        <td>{{ $item->quantity }} {{ $item->unit ?? 'units' }}</td>
                                        <td>₹{{ number_format($itemTax, 2) }}</td>
                                        <td class="text-end">₹{{ number_format($itemTotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Invoice Details -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Invoice Details</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Valid Until -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Valid Until <span class="text-danger">*</span></label>
                                <input type="date" name="valid_until" class="form-control"
                                    min="{{ now()->addDay()->format('Y-m-d') }}"
                                    value="{{ old('valid_until', now()->addDays(30)->format('Y-m-d')) }}" required>
                                <small class="text-muted">Invoice validity period</small>
                                @error('valid_until')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Subtotal -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Subtotal <span class="text-danger">*</span></label>
                                <input type="number" name="subtotal" class="form-control" step="0.01" min="0"
                                    value="{{ old('subtotal', number_format($subtotal, 2, '.', '')) }}" readonly required>
                                @error('subtotal')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Tax Amount -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tax Amount <span class="text-danger">*</span></label>
                                <input type="number" name="tax_amount" class="form-control" step="0.01" min="0"
                                    value="{{ old('tax_amount', number_format($totalTax, 2, '.', '')) }}" readonly
                                    required>
                                @error('tax_amount')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Shipping Charges -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Shipping Charges</label>
                                <input type="number" name="shipping_charges" class="form-control" step="0.01"
                                    min="0" value="{{ old('shipping_charges', '0') }}" id="shipping_charges"
                                    onchange="calculateTotal()">
                                <small class="text-muted">Optional</small>
                                @error('shipping_charges')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Other Charges -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Other Charges</label>
                                <input type="number" name="other_charges" class="form-control" step="0.01"
                                    min="0" value="{{ old('other_charges', '0') }}" id="other_charges"
                                    onchange="calculateTotal()">
                                <small class="text-muted">Optional</small>
                                @error('other_charges')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Total Amount -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Total Amount <span class="text-danger">*</span></label>
                                <input type="number" name="total_amount" class="form-control" step="0.01"
                                    min="0"
                                    value="{{ old('total_amount', number_format($subtotal + $totalTax, 2, '.', '')) }}"
                                    id="total_amount" readonly required>
                                @error('total_amount')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Terms & Conditions</label>
                                <textarea name="terms_conditions" class="form-control" rows="4">{{ old('terms_conditions', "1. Payment must be made before delivery.\n2. This invoice is valid for 30 days from the date of issue.\n3. Goods once sold will not be taken back.") }}</textarea>
                                <small class="text-muted">Invoice terms and conditions</small>
                                @error('terms_conditions')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Notes</label>
                                <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                                <small class="text-muted">Additional notes for the buyer</small>
                                @error('notes')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end mt-3">
                        <a href="{{ route('trader.seller-orders.show', $order->id) }}" class="btn btn-secondary me-2">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Create Invoice
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function calculateTotal() {
            const subtotal = parseFloat(document.querySelector('input[name="subtotal"]').value) || 0;
            const taxAmount = parseFloat(document.querySelector('input[name="tax_amount"]').value) || 0;
            const shippingCharges = parseFloat(document.getElementById('shipping_charges').value) || 0;
            const otherCharges = parseFloat(document.getElementById('other_charges').value) || 0;

            const total = subtotal + taxAmount + shippingCharges + otherCharges;
            document.getElementById('total_amount').value = total.toFixed(2);
        }

        // Initialize total on page load
        document.addEventListener('DOMContentLoaded', calculateTotal);
    </script>
@endpush
