@extends('trader.layouts.app')

@section('title', 'Edit Inventory - ' . ($product->product_name ?? 'Product'))

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Edit Inventory for: {{ $product->product_name }}</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('trader.products.inventory.update', [$product->id, $inventory->id]) }}">
                            @csrf
                            @method('PUT')

                            <!-- Section 1: Consignment Details -->
                            <h5 class="border-bottom pb-2 mb-3"><i class="bi bi-truck me-2"></i>Consignment Details</h5>
                            
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Consignment Load Type <span class="text-danger">*</span></label>
                                        <div class="bg-light p-3 rounded border">
                                            <div class="row">
                                                @php
                                                    $selectedIds = old('consignment_ids', $inventory->consignment_ids ?? ($inventory->consignment_id ? [$inventory->consignment_id] : []));
                                                    if (!is_array($selectedIds)) {
                                                        $selectedIds = json_decode($selectedIds, true) ?? [];
                                                    }
                                                @endphp
                                                @foreach ($consignments as $index => $c)
                                                    <div class="col-md-4 col-sm-6 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" 
                                                                name="consignment_ids[]" 
                                                                value="{{ $c->id }}" 
                                                                id="consignment_{{ $c->id }}"
                                                                {{ in_array($c->id, $selectedIds) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="consignment_{{ $c->id }}">
                                                                {{ $c->consignment_name }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <small class="text-muted">Select one or more load types (e.g., Heavy Commercial Vehicle, Container, etc.)</small>
                                        @error('consignment_ids')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                        @error('consignment_ids.*')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">UOM (Unit of Measurement) <span class="text-danger">*</span></label>
                                        <div class="bg-light p-3 rounded border">
                                            <div class="row">
                                                @php
                                                    $selectedUoms = old('uoms', $inventory->uoms ?? ($inventory->uom ? [$inventory->uom] : []));
                                                    if (!is_array($selectedUoms)) {
                                                        $selectedUoms = json_decode($selectedUoms, true) ?? [];
                                                    }
                                                @endphp
                                                @foreach ($uoms as $uom)
                                                    <div class="col-md-3 col-sm-4 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" 
                                                                name="uoms[]" 
                                                                value="{{ $uom }}" 
                                                                id="uom_{{ Str::slug($uom) }}"
                                                                {{ in_array($uom, $selectedUoms) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="uom_{{ Str::slug($uom) }}">
                                                                {{ $uom }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <small class="text-muted">Select one or more units of measurement</small>
                                        @error('uoms')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                        @error('uoms.*')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Consignment Quantity <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" name="available_quantity" id="available_quantity" 
                                            class="form-control" min="0.01" value="{{ old('available_quantity', $inventory->available_quantity ?? 1) }}" required>
                                        <small class="text-muted">Number of units (e.g., 10)</small>
                                        @error('available_quantity')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Price per UOM (₹) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" step="0.01" name="price_per_uom" id="price_per_uom" 
                                                class="form-control" min="0" value="{{ old('price_per_uom', $inventory->price_per_uom ?? 0) }}" required>
                                        </div>
                                        <small class="text-muted">e.g., ₹25,000 per M.T.</small>
                                        @error('price_per_uom')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Total Consignment Value (₹)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">₹</span>
                                            <input type="text" id="total_consignment_value" class="form-control fw-bold text-success" 
                                                readonly value="0.00">
                                        </div>
                                        <small class="text-muted">Quantity × Price per UOM</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Net Weight (kg)</label>
                                        <input type="number" step="0.01" name="net_weight" id="net_weight" 
                                            class="form-control" value="{{ old('net_weight', $inventory->net_weight ?? 0) }}">
                                        <small class="text-muted">Total weight in kilograms</small>
                                        @error('net_weight')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">HSN Code</label>
                                        <input type="text" name="hsn_code" class="form-control" 
                                            value="{{ $product->hsn_code ?? '' }}" readonly>
                                        <small class="text-muted">Product HSN code</small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Min Stock Alert</label>
                                        <input type="number" name="min_stock_alert" class="form-control" 
                                            min="0" value="{{ old('min_stock_alert', $inventory->min_stock_alert ?? 0) }}">
                                        <small class="text-muted">Alert when stock is low</small>
                                        @error('min_stock_alert')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2: Packing Details -->
                            <hr class="my-4">
                            <h5 class="border-bottom pb-2 mb-3"><i class="bi bi-box-seam me-2"></i>Packing Details</h5>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Package Type</label>
                                        <select name="package_type_id" id="package_type_id" class="form-select">
                                            <option value="">-- Select Package Type --</option>
                                            @foreach ($packageTypes as $pt)
                                                <option value="{{ $pt->id }}" {{ ($inventory->package_type_id ?? old('package_type_id')) == $pt->id ? 'selected' : '' }}>
                                                    {{ $pt->package_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Select the type of packaging used</small>
                                        @error('package_type_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Package Description</label>
                                        <textarea name="package_description" id="package_description" class="form-control" 
                                            rows="2" maxlength="500" placeholder="Describe the packaging details (max 50 words)">{{ old('package_description', $inventory->package_description) }}</textarea>
                                        <small class="text-muted">Brief description of packaging (optional)</small>
                                        @error('package_description')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden fields for backwards compatibility -->
                            <input type="hidden" name="consignment_quantity_id" value="{{ $inventory->consignment_quantity_id }}">
                            <input type="hidden" name="custom_quantity" value="{{ $inventory->custom_quantity }}">
                            <input type="hidden" name="custom_quantity_label" value="{{ $inventory->custom_quantity_label }}">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Pricing Format <span class="text-danger">*</span></label>
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check" name="format_type" id="format_regular" value="regular" 
                                            {{ old('format_type', $inventory->format_type ?? 'regular') === 'regular' ? 'checked' : '' }} autocomplete="off">
                                        <label class="btn btn-outline-primary" for="format_regular">Regular Format</label>

                                        <input type="radio" class="btn-check" name="format_type" id="format_mandi" value="mandi" 
                                            {{ old('format_type', $inventory->format_type) === 'mandi' ? 'checked' : '' }} autocomplete="off">
                                        <label class="btn btn-outline-success" for="format_mandi">Mandi Format</label>
                                    </div>
                                    <div class="form-text text-muted smaller mt-1">
                                        <span class="format-desc d-none" id="desc_regular">Includes freight, insurance, and misc charges.</span>
                                        <span class="format-desc d-none" id="desc_mandi">Includes sorting, packing, handling, mandi tax, and commissions.</span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th width="40%">Charge Description</th>
                                                    <th width="20%" class="text-center">Percentage (%)</th>
                                                    <th width="40%">Amount (₹)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Base Amount -->
                                                <tr class="table-info">
                                                    <td class="fw-bold"><i class="bi bi-currency-rupee"></i> GROSS CONSIGNMENT VALUE</td>
                                                    <td class="text-center">-</td>
                                                    <td>
                                                        <input type="number" step="0.01" name="sub_total" id="sub_total" 
                                                            class="form-control text-end fw-bold" value="{{ old('sub_total', $inventory->sub_total ?? 0) }}" readonly>
                                                        <small class="text-muted">Quantity × Price per UOM</small>
                                                    </td>
                                                </tr>
                                                <!-- GST -->
                                                <tr>
                                                    <td class="fw-bold">GST</td>
                                                    <td>
                                                        <div class="input-group input-group-sm">
                                                            <input type="number" step="0.01" name="gst_percentage" id="gst_percentage" 
                                                                class="form-control text-end" value="{{ old('gst_percentage', $inventory->gst_percentage ?? 0) }}" min="0" max="100">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.01" name="gst_amount" id="gst_amount" 
                                                            class="form-control text-end" value="{{ old('gst_amount', $inventory->gst_amount ?? 0) }}" readonly>
                                                    </td>
                                                </tr>
                                                
                                                <!-- Regular Charges Section -->
                                                <tbody id="regular_charges_section" class="border-0">
                                                    <tr>
                                                        <td class="fw-bold">Freight Charges</td>
                                                        <td class="text-center">-</td>
                                                        <td>
                                                            <input type="number" step="0.01" name="freight" id="freight" 
                                                                class="form-control text-end" value="{{ old('freight', $inventory->freight ?? 0) }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Insurance</td>
                                                        <td class="text-center">-</td>
                                                        <td>
                                                            <input type="number" step="0.01" name="insurance" id="insurance" 
                                                                class="form-control text-end" value="{{ old('insurance', $inventory->insurance ?? 0) }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Miscellaneous Expenses</td>
                                                        <td class="text-center">-</td>
                                                        <td>
                                                            <input type="number" step="0.01" name="misc_charges" id="misc_charges" 
                                                                class="form-control text-end" value="{{ old('misc_charges', $inventory->misc_charges ?? 0) }}">
                                                        </td>
                                                    </tr>
                                                </tbody>

                                                <!-- Mandi Charges Section -->
                                                <tbody id="mandi_charges_section" class="border-0" style="display: none;">
                                                    <tr class="table-success">
                                                        <td colspan="3" class="fw-bold text-center">
                                                            <i class="bi bi-shop"></i> MANDI FORMAT CHARGES
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Sorting & Grading Charges</td>
                                                        <td>
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" step="0.01" name="sorting_charges_percentage" id="sorting_charges_percentage" 
                                                                    class="form-control text-end" value="{{ old('sorting_charges_percentage', $inventory->sub_total > 0 ? round(($inventory->sorting_charges / $inventory->sub_total) * 100, 2) : 0) }}" min="0" max="100">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" name="sorting_charges" id="sorting_charges" 
                                                                class="form-control text-end" value="{{ old('sorting_charges', $inventory->sorting_charges ?? 0) }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Packing Charges</td>
                                                        <td>
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" step="0.01" name="packing_charges_percentage" id="packing_charges_percentage" 
                                                                    class="form-control text-end" value="{{ old('packing_charges_percentage', $inventory->sub_total > 0 ? round(($inventory->packing_charges / $inventory->sub_total) * 100, 2) : 0) }}" min="0" max="100">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" name="packing_charges" id="packing_charges" 
                                                                class="form-control text-end" value="{{ old('packing_charges', $inventory->packing_charges ?? 0) }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Handling Charges</td>
                                                        <td>
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" step="0.01" name="handling_charges_percentage" id="handling_charges_percentage" 
                                                                    class="form-control text-end" value="{{ old('handling_charges_percentage', $inventory->sub_total > 0 ? round(($inventory->handling_charges / $inventory->sub_total) * 100, 2) : 0) }}" min="0" max="100">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" name="handling_charges" id="handling_charges" 
                                                                class="form-control text-end" value="{{ old('handling_charges', $inventory->handling_charges ?? 0) }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Loading Charges</td>
                                                        <td>
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" step="0.01" name="loading_charges_percentage" id="loading_charges_percentage" 
                                                                    class="form-control text-end" value="{{ old('loading_charges_percentage', $inventory->sub_total > 0 ? round(($inventory->loading_charges / $inventory->sub_total) * 100, 2) : 0) }}" min="0" max="100">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" name="loading_charges" id="loading_charges" 
                                                                class="form-control text-end" value="{{ old('loading_charges', $inventory->loading_charges ?? 0) }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Mandi Tax</td>
                                                        <td>
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" step="0.01" name="mandi_tax_percentage" id="mandi_tax_percentage" 
                                                                    class="form-control text-end" value="{{ old('mandi_tax_percentage', $inventory->sub_total > 0 ? round(($inventory->mandi_tax / $inventory->sub_total) * 100, 2) : 0) }}" min="0" max="100">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" name="mandi_tax" id="mandi_tax" 
                                                                class="form-control text-end" value="{{ old('mandi_tax', $inventory->mandi_tax ?? 0) }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Primary Commission</td>
                                                        <td>
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" step="0.01" name="primary_commission_percentage" id="primary_commission_percentage" 
                                                                    class="form-control text-end" value="{{ old('primary_commission_percentage', $inventory->sub_total > 0 ? round(($inventory->primary_commission / $inventory->sub_total) * 100, 2) : 0) }}" min="0" max="100">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" name="primary_commission" id="primary_commission" 
                                                                class="form-control text-end" value="{{ old('primary_commission', $inventory->primary_commission ?? 0) }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Secondary Commission</td>
                                                        <td>
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" step="0.01" name="secondary_commission_percentage" id="secondary_commission_percentage" 
                                                                    class="form-control text-end" value="{{ old('secondary_commission_percentage', $inventory->sub_total > 0 ? round(($inventory->secondary_commission / $inventory->sub_total) * 100, 2) : 0) }}" min="0" max="100">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" name="secondary_commission" id="secondary_commission" 
                                                                class="form-control text-end" value="{{ old('secondary_commission', $inventory->secondary_commission ?? 0) }}">
                                                        </td>
                                                    </tr>
                                                </tbody>

                                                <!-- Subtotal -->
                                                <tr class="table-warning">
                                                    <td class="fw-bold" colspan="2">TOTAL (Before Discount)</td>
                                                    <td>
                                                        <input type="text" id="total_amount" class="form-control text-end fw-bold" 
                                                            readonly value="0.00">
                                                    </td>
                                                </tr>

                                                <!-- Discount -->
                                                <tr>
                                                    <td class="fw-bold">Discount / Cash Discount</td>
                                                    <td class="text-center">-</td>
                                                    <td>
                                                        <input type="number" step="0.01" name="discount" id="discount" 
                                                            class="form-control text-end" value="{{ old('discount', $inventory->discount ?? 0) }}">
                                                    </td>
                                                </tr>

                                                <!-- Final Net Payable -->
                                                <tr class="table-primary">
                                                    <td class="fw-bold fs-5" colspan="2">
                                                        <i class="bi bi-cash-coin"></i> NET AMOUNT PAYABLE
                                                    </td>
                                                    <td>
                                                        <input type="text" id="final_price" name="final_price" 
                                                            class="form-control text-end fw-bold fs-5 bg-primary text-white" 
                                                            readonly value="{{ old('final_price', $inventory->final_price ?? 0) }}">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                </div>
                            </div>

                            @if($inventory->status === 'inactive')
                                <div class="alert alert-warning my-3">
                                    <h5 class="alert-heading"><i class="bi bi-exclamation-triangle"></i> Inventory Inactive</h5>
                                    <p class="mb-0">This inventory item has expired (Valid until: {{ $inventory->valid_until ? $inventory->valid_until->format('d M, Y') : 'N/A' }}). Updating will renew its validity.</p>
                                </div>
                            @elseif($inventory->valid_until)
                                <div class="alert alert-info my-3 px-3 py-2">
                                    <small><i class="bi bi-clock"></i> Valid until: {{ $inventory->valid_until->format('d M, Y H:i') }}</small>
                                </div>
                            @endif

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-circle me-2"></i>
                                    {{ $inventory->status === 'inactive' ? 'Update & Resubmit' : 'Update Inventory' }}
                                </button>
                                <a href="{{ route('trader.products.inventory.index', $product->id) }}" class="btn btn-secondary px-4">
                                    <i class="bi bi-x-circle me-2"></i>Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <script>
        (function() {
            function fmt(v) {
                return Number(v || 0).toFixed(2);
            }

            function formatCurrency(v) {
                return Number(v || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            // Calculate subtotal (quantity × price per UOM)
            function calcSubTotal() {
                var quantity = parseFloat(document.getElementById('available_quantity').value) || 0;
                var pricePerUom = parseFloat(document.getElementById('price_per_uom').value) || 0;

                var subtotal = quantity * pricePerUom;
                document.getElementById('sub_total').value = fmt(subtotal);
                document.getElementById('total_consignment_value').value = formatCurrency(subtotal);

                // Trigger dependent calculations
                calcGST();
                calcMandiPercentages();
                calcTotal();
            }

            // Calculate GST amount from percentage
            function calcGST() {
                var subtotal = parseFloat(document.getElementById('sub_total').value) || 0;
                var gstPercentage = parseFloat(document.getElementById('gst_percentage').value) || 0;

                var gstAmount = (subtotal * gstPercentage) / 100;
                document.getElementById('gst_amount').value = fmt(gstAmount);

                calcTotal();
            }

            // Calculate mandi charges from percentages
            function calcMandiPercentages() {
                var subtotal = parseFloat(document.getElementById('sub_total').value) || 0;

                var mandiCharges = [
                    { percentageId: 'sorting_charges_percentage', amountId: 'sorting_charges' },
                    { percentageId: 'packing_charges_percentage', amountId: 'packing_charges' },
                    { percentageId: 'handling_charges_percentage', amountId: 'handling_charges' },
                    { percentageId: 'loading_charges_percentage', amountId: 'loading_charges' },
                    { percentageId: 'mandi_tax_percentage', amountId: 'mandi_tax' },
                    { percentageId: 'primary_commission_percentage', amountId: 'primary_commission' },
                    { percentageId: 'secondary_commission_percentage', amountId: 'secondary_commission' }
                ];

                mandiCharges.forEach(function(charge) {
                    var percentageElem = document.getElementById(charge.percentageId);
                    var amountElem = document.getElementById(charge.amountId);

                    if (percentageElem && amountElem) {
                        var percentage = parseFloat(percentageElem.value) || 0;
                        var amount = (subtotal * percentage) / 100;
                        amountElem.value = fmt(amount);
                    }
                });

                calcTotal();
            }

            // Toggle format sections
            function toggleFormat() {
                var checked = document.querySelector('input[name="format_type"]:checked');
                var format = checked ? checked.value : 'regular';
                
                // Safety logic
                if (!checked) {
                    var regRadio = document.getElementById('format_regular');
                    if (regRadio) {
                         regRadio.checked = true;
                         format = 'regular';
                    }
                }

                var regularSection = document.getElementById('regular_charges_section');
                var mandiSection = document.getElementById('mandi_charges_section');
                var descRegular = document.getElementById('desc_regular');
                var descMandi = document.getElementById('desc_mandi');

                // Function to toggle inputs disabled state
                var toggleInputs = function(container, disable) {
                    if (!container) return;
                    var inputs = container.querySelectorAll('input');
                    inputs.forEach(function(input) {
                        input.disabled = disable;
                    });
                };

                if (format === 'regular') {
                    if (regularSection) regularSection.style.display = 'table-row-group';
                    if (mandiSection) mandiSection.style.display = 'none';
                    if (descRegular) descRegular.classList.remove('d-none');
                    if (descMandi) descMandi.classList.add('d-none');
                    
                    toggleInputs(regularSection, false); // Enable Regular
                    toggleInputs(mandiSection, true);    // Disable Mandi
                } else {
                    if (regularSection) regularSection.style.display = 'none';
                    if (mandiSection) mandiSection.style.display = 'table-row-group';
                    if (descRegular) descRegular.classList.add('d-none');
                    if (descMandi) descMandi.classList.remove('d-none');
                    
                    toggleInputs(regularSection, true);  // Disable Regular
                    toggleInputs(mandiSection, false);   // Enable Mandi
                }
                calcTotal();
            }

            // Calculate final total
            function calcTotal() {
                var subtotal = parseFloat(document.getElementById('sub_total').value) || 0;
                var gst = parseFloat(document.getElementById('gst_amount').value) || 0;
                var discount = parseFloat(document.getElementById('discount').value) || 0;
                
                var checked = document.querySelector('input[name="format_type"]:checked');
                var format = checked ? checked.value : 'regular';

                var total = subtotal + gst;

                if (format === 'regular') {
                    var freight = parseFloat(document.getElementById('freight').value) || 0;
                    var insurance = parseFloat(document.getElementById('insurance').value) || 0;
                    var misc = parseFloat(document.getElementById('misc_charges').value) || 0;
                    total += freight + insurance + misc;
                } else {
                    // Add mandi charges
                    var mandiChargeIds = ['sorting_charges', 'packing_charges', 'handling_charges', 'loading_charges',
                        'mandi_tax', 'primary_commission', 'secondary_commission'];
                    mandiChargeIds.forEach(function(id) {
                        var elem = document.getElementById(id);
                        if (elem) {
                            total += parseFloat(elem.value) || 0;
                        }
                    });
                }

                // Calculate net after discount
                var net = total - discount;

                document.getElementById('total_amount').value = fmt(total);
                document.getElementById('final_price').value = fmt(net);
            }

            // Attach event listeners
            document.getElementById('available_quantity').addEventListener('input', calcSubTotal);
            document.getElementById('price_per_uom').addEventListener('input', calcSubTotal);
            document.getElementById('gst_percentage').addEventListener('input', calcGST);

            ['freight', 'insurance', 'misc_charges', 'discount'].forEach(function(id) {
                var elem = document.getElementById(id);
                if (elem) elem.addEventListener('input', calcTotal);
            });

            // Mandi percentage listeners
            var mandiPercentageFields = [
                'sorting_charges_percentage', 'packing_charges_percentage', 'handling_charges_percentage',
                'loading_charges_percentage', 'mandi_tax_percentage', 'primary_commission_percentage',
                'secondary_commission_percentage'
            ];

            mandiPercentageFields.forEach(function(id) {
                var elem = document.getElementById(id);
                if (elem) {
                    elem.addEventListener('input', calcMandiPercentages);
                }
            });

            // Format change listeners
            var formatRadios = document.querySelectorAll('input[name="format_type"]');
            formatRadios.forEach(function(radio) {
                radio.addEventListener('change', toggleFormat);
            });

            // Initial calculation
            toggleFormat();
            calcSubTotal();
        })();
    </script>
@endsection
