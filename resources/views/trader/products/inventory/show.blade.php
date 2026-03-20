@extends('trader.layouts.app')

@section('title', 'Inventory Details - ' . ($product->product_name ?? 'Product'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Inventory Details: {{ $product->product_name }}</h4>
                    <div>
                        <a href="{{ route('trader.products.inventory.edit', [$product->id, $inventory->id]) }}"
                            class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('trader.products.inventory.index', $product->id) }}"
                            class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Basic Information -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2 mb-3">Basic Information</h5>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td class="fw-bold bg-light" width="40%">Consignment Load Type</td>
                                        <td width="60%">{{ $inventory->consignment_names }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold bg-light">UOM</td>
                                        <td>{{ $inventory->uom_names }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold bg-light">Consignment Quantity</td>
                                        <td>{{ number_format($inventory->available_quantity, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td class="fw-bold bg-light" width="40%">HSN Code</td>
                                        <td width="60%">{{ $product->hsn_code ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold bg-light">Net Weight (Kg)</td>
                                        <td>{{ number_format($inventory->net_weight ?? 0, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold bg-light">Minimum Stock Level</td>
                                        <td>{{ number_format($inventory->min_stock_level ?? 0, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Stock Status -->
                    @if($product->track_inventory)
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2 mb-3">Stock Status</h5>
                        </div>
                        <div class="col-md-3">
                            <div class="alert alert-info mb-0">
                                <strong>Available:</strong> {{ number_format($inventory->available_quantity, 2) }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="alert alert-warning mb-0">
                                <strong>Reserved:</strong> {{ number_format($inventory->reserved_quantity ?? 0, 2) }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="alert alert-success mb-0">
                                <strong>Sold:</strong> {{ number_format($inventory->sold_quantity ?? 0, 2) }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="alert alert-secondary mb-0">
                                <strong>Total:</strong> {{ number_format(($inventory->available_quantity ?? 0) +
                                ($inventory->reserved_quantity ?? 0) + ($inventory->sold_quantity ?? 0), 2) }}
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Pricing Details - Regular Format -->
                    @if($product->format_type === 'regular')
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2 mb-3">Pricing Details - Regular Format</h5>
                        </div>
                        <div class="col-md-8 offset-md-2">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold bg-light" width="50%">Cost per UOM / Gross Consignment
                                                Value (₹)</td>
                                            <td class="text-end" width="50%">{{ number_format($inventory->sub_total ??
                                                0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">GST Amount (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->gst_amount ?? 0, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Freight Charges (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->freight ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Insurance Charges (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->insurance ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Miscellaneous Charges (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->misc_charges ?? 0, 2) }}
                                            </td>
                                        </tr>
                                        <tr class="table-warning">
                                            <td class="fw-bold">TOTAL (₹)</td>
                                            <td class="fw-bold text-end">
                                                {{ number_format(($inventory->sub_total ?? 0) + ($inventory->gst_amount
                                                ?? 0) + ($inventory->freight ?? 0) + ($inventory->insurance ?? 0) +
                                                ($inventory->misc_charges ?? 0), 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Discount (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->discount ?? 0, 2) }}</td>
                                        </tr>
                                        <tr class="table-primary">
                                            <td class="fw-bold">NET AMOUNT PAYABLE (₹)</td>
                                            <td class="fw-bold text-end">{{ number_format($inventory->final_price ?? 0,
                                                2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Pricing Details - Mandi Format -->
                    @if($product->format_type === 'mandi')
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2 mb-3">Pricing Details - Mandi Format</h5>
                        </div>
                        <div class="col-md-8 offset-md-2">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold bg-light" width="50%">Base Price (₹)</td>
                                            <td class="text-end" width="50%">{{ number_format($inventory->sub_total ??
                                                0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Sorting Charges (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->sorting_charges ?? 0, 2)
                                                }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Packing Charges (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->packing_charges ?? 0, 2)
                                                }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Handling Charges (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->handling_charges ?? 0, 2)
                                                }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Loading Charges (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->loading_charges ?? 0, 2)
                                                }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Mandi Tax (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->mandi_tax ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Primary Commission (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->primary_commission ?? 0,
                                                2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold bg-light">Secondary Commission (₹)</td>
                                            <td class="text-end">{{ number_format($inventory->secondary_commission ?? 0,
                                                2) }}</td>
                                        </tr>
                                        <tr class="table-primary">
                                            <td class="fw-bold">TOTAL MANDI PRICE (₹)</td>
                                            <td class="fw-bold text-end">{{ number_format($inventory->final_price ?? 0,
                                                2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Status & Timestamps -->
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2 mb-3">Additional Information</h5>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td class="fw-bold bg-light" width="40%">Created At</td>
                                        <td width="60%">{{ $inventory->created_at ? $inventory->created_at->format('d M
                                            Y, h:i A') : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold bg-light">Last Updated</td>
                                        <td>{{ $inventory->updated_at ? $inventory->updated_at->format('d M Y, h:i A') :
                                            'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('trader.products.inventory.index', $product->id) }}"
                                    class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                                <div>
                                    <a href="{{ route('trader.products.inventory.edit', [$product->id, $inventory->id]) }}"
                                        class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Edit Inventory
                                    </a>
                                    <form method="POST"
                                        action="{{ route('trader.products.inventory.destroy', [$product->id, $inventory->id]) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this inventory item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection