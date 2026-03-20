@extends('admin.layouts.app')

@section('title', 'Add Inventory - ' . ($product->product_name ?? 'Product'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Add Inventory for: {{ $product->product_name }}</h4>
                    <span class="badge bg-{{ $product->format_type === 'mandi' ? 'success' : 'primary' }}">
                        {{ ucfirst($product->format_type) }} Format
                    </span>
                </div>
                <div class="card-body">
                    @if($product->trader)
                    <div class="alert alert-info">
                        <strong><i class="fas fa-user"></i> Trader:</strong> {{ $product->trader->business_name }}
                        <small class="text-muted">(Adding inventory on behalf of trader)</small>
                    </div>
                    @else
                    <div class="alert alert-warning">
                        <strong><i class="fas fa-building"></i> In-House Product</strong>
                        <small class="text-muted">(Platform-managed inventory)</small>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('admin.products.inventory.store', $product->id) }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Consignment Load Type</label>
                                    <select name="consignment_id" id="consignment_id" class="form-select" required>
                                        <option value="">-- Select Consignment --</option>
                                        @foreach($consignments as $c)
                                        <option value="{{ $c->id }}">{{ $c->consignment_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Predefined Quantity Dropdown (shown when quantities exist) -->
                            <div class="col-md-6" id="predefined_quantity_section" style="display: none;">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">UOM</label>
                                    <select name="consignment_quantity_id" id="consignment_quantity_id"
                                        class="form-select">
                                        <option value="">-- Select Quantity --</option>
                                    </select>
                                    @error('consignment_quantity_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Custom Quantity Inputs (shown when no predefined quantities) -->
                            <div class="col-md-6" id="custom_quantity_section" style="display: none;">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Custom Quantity</label>
                                            <input type="number" step="0.01" name="custom_quantity" id="custom_quantity"
                                                class="form-control" min="0.01" placeholder="e.g., 7.5">
                                            @error('custom_quantity')
                                            <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">UOM</label>
                                            <select name="custom_uom" id="custom_uom" class="form-select">
                                                <option value="">-- Select UOM --</option>
                                                <option value="kg">kg</option>
                                                <option value="MT">MT</option>
                                                <option value="Quintal">Quintal</option>
                                                <option value="Ton">Ton</option>
                                                <option value="Litre">Litre</option>
                                                <option value="Piece">Piece</option>
                                                <option value="Box">Box</option>
                                                <option value="Bag">Bag</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="custom_quantity_label" id="custom_quantity_label">
                                @error('custom_quantity_label')
                                <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Explanation Alert -->
                        <div class="alert alert-info">
                            <h6 class="alert-heading"><i class="fas fa-info-circle"></i> How Quantity Works</h6>
                            <p class="mb-0">
                                <strong>UOM (Unit of Measure):</strong> This is the size of one consignment load (e.g.,
                                5 MT, 7.5 kg, 10
                                tonnes).<br>
                                <strong>Consignment Quantity:</strong> This is how many loads of the selected UOM you
                                have available.<br>
                                <strong>Example:</strong> If UOM = "5 MT" and Quantity = 10, you have <strong>10 loads ×
                                    5 MT = 50 MT
                                    total</strong>.
                            </p>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Number of Loads/Consignments <span
                                            class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="available_quantity" id="available_quantity"
                                        class="form-control" min="0" value="1" required>
                                    <small class="text-muted">How many loads do you have?</small>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Price per Load (₹) <span
                                            class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="price_per_uom" id="price_per_uom"
                                        class="form-control" min="0" value="0" required>
                                    <small class="text-muted">Price for one UOM load</small>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">HSN Code</label>
                                    <input type="text" name="hsn_code" class="form-control"
                                        value="{{ $product->hsn_code ?? '' }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Total Net Weight (kg)</label>
                                    <input type="number" step="0.01" name="net_weight" id="net_weight"
                                        class="form-control" value="0" readonly>
                                    <small class="text-muted">Loads × UOM weight</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Min Stock Alert</label>
                                    <input type="number" name="min_stock_alert" class="form-control" min="0" value="0">
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3"><i class="fas fa-calculator"></i> Pricing Breakdown</h5>

                        <!-- Unified Pricing Layout -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th width="40%">Charge Description</th>
                                                <th width="20%" class="text-center">Percentage (%)</th>
                                                <th width="40%">Amount (₹)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Base Amount -->
                                            <tr class="table-info">
                                                <td class="fw-bold"><i class="fas fa-rupee-sign"></i> GROSS CONSIGNMENT
                                                    VALUE</td>
                                                <td class="text-center">-</td>
                                                <td>
                                                    <input type="number" step="0.01" name="sub_total" id="sub_total"
                                                        class="form-control text-end fw-bold" value="0.00" readonly>
                                                    <small class="text-muted">Loads × Price per Load</small>
                                                </td>
                                            </tr>

                                            <!-- GST -->
                                            <tr>
                                                <td class="fw-bold">GST</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" step="0.01" name="gst_percentage"
                                                            id="gst_percentage" class="form-control text-end"
                                                            value="0.00" min="0" max="100">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" name="gst_amount" id="gst_amount"
                                                        class="form-control text-end" value="0.00" readonly>
                                                </td>
                                            </tr>

                                            <!-- Regular Charges -->
                                            <tr>
                                                <td class="fw-bold">Freight Charges</td>
                                                <td class="text-center">-</td>
                                                <td>
                                                    <input type="number" step="0.01" name="freight" id="freight"
                                                        class="form-control text-end" value="0.00">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Insurance</td>
                                                <td class="text-center">-</td>
                                                <td>
                                                    <input type="number" step="0.01" name="insurance" id="insurance"
                                                        class="form-control text-end" value="0.00">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Miscellaneous Expenses</td>
                                                <td class="text-center">-</td>
                                                <td>
                                                    <input type="number" step="0.01" name="misc_charges"
                                                        id="misc_charges" class="form-control text-end" value="0.00">
                                                </td>
                                            </tr>

                                            @if($product->format_type === 'mandi')
                                            <!-- Mandi Charges (only for mandi format) -->
                                            <tr class="table-success">
                                                <td colspan="3" class="fw-bold text-center">
                                                    <i class="fas fa-warehouse"></i> MANDI FORMAT CHARGES
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Sorting & Grading Charges</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" step="0.01"
                                                            name="sorting_charges_percentage"
                                                            id="sorting_charges_percentage"
                                                            class="form-control text-end" value="0.00" min="0"
                                                            max="100">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" name="sorting_charges"
                                                        id="sorting_charges" class="form-control text-end" value="0.00">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Packing Charges</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" step="0.01"
                                                            name="packing_charges_percentage"
                                                            id="packing_charges_percentage"
                                                            class="form-control text-end" value="0.00" min="0"
                                                            max="100">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" name="packing_charges"
                                                        id="packing_charges" class="form-control text-end" value="0.00">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Handling Charges</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" step="0.01"
                                                            name="handling_charges_percentage"
                                                            id="handling_charges_percentage"
                                                            class="form-control text-end" value="0.00" min="0"
                                                            max="100">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" name="handling_charges"
                                                        id="handling_charges" class="form-control text-end"
                                                        value="0.00">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Loading Charges</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" step="0.01"
                                                            name="loading_charges_percentage"
                                                            id="loading_charges_percentage"
                                                            class="form-control text-end" value="0.00" min="0"
                                                            max="100">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" name="loading_charges"
                                                        id="loading_charges" class="form-control text-end" value="0.00">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Mandi Tax</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" step="0.01" name="mandi_tax_percentage"
                                                            id="mandi_tax_percentage" class="form-control text-end"
                                                            value="0.00" min="0" max="100">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" name="mandi_tax" id="mandi_tax"
                                                        class="form-control text-end" value="0.00">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Labour Charges</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" step="0.01"
                                                            name="labour_charges_percentage"
                                                            id="labour_charges_percentage" class="form-control text-end"
                                                            value="0.00" min="0" max="100">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" name="labour_charges"
                                                        id="labour_charges" class="form-control text-end" value="0.00">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Transport Charges</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" step="0.01"
                                                            name="transport_charges_percentage"
                                                            id="transport_charges_percentage"
                                                            class="form-control text-end" value="0.00" min="0"
                                                            max="100">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" name="transport_charges"
                                                        id="transport_charges" class="form-control text-end"
                                                        value="0.00">
                                                </td>
                                            </tr>
                                            @endif

                                            <!-- Subtotal -->
                                            <tr class="table-warning">
                                                <td class="fw-bold" colspan="2">TOTAL (Before Discount)</td>
                                                <td>
                                                    <input type="text" id="total_amount"
                                                        class="form-control text-end fw-bold" readonly value="0.00">
                                                </td>
                                            </tr>

                                            <!-- Discount -->
                                            <tr>
                                                <td class="fw-bold">Discount / Cash Discount</td>
                                                <td class="text-center">-</td>
                                                <td>
                                                    <input type="number" step="0.01" name="discount" id="discount"
                                                        class="form-control text-end" value="0.00">
                                                </td>
                                            </tr>

                                            <!-- Final Net Payable -->
                                            <tr class="table-primary">
                                                <td class="fw-bold fs-5" colspan="2">
                                                    <i class="fas fa-money-bill-wave"></i> NET AMOUNT PAYABLE
                                                </td>
                                                <td>
                                                    <input type="text" id="final_price" name="final_price"
                                                        class="form-control text-end fw-bold fs-5 bg-primary text-white"
                                                        readonly value="0.00">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Save Inventory
                            </button>
                            <a href="{{ route('admin.products.inventory.index', $product->id) }}"
                                class="btn btn-secondary px-4">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        function fmt(v) {
            return Number(v || 0).toFixed(2);
        }

        // Calculate subtotal from quantity and price per UOM
        function calcSubTotal() {
            var quantity = parseFloat(document.getElementById('available_quantity').value) || 0;
            var pricePerUom = parseFloat(document.getElementById('price_per_uom').value) || 0;

            var subtotal = quantity * pricePerUom;
            document.getElementById('sub_total').value = fmt(subtotal);

            // Trigger all dependent calculations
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
                { percentageId: 'labour_charges_percentage', amountId: 'labour_charges' },
                { percentageId: 'transport_charges_percentage', amountId: 'transport_charges' }
            ];

            mandiCharges.forEach(function (charge) {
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

        // Calculate percentage when amount is manually entered
        function calcMandiAmountToPercentage(percentageId, amountId) {
            var subtotal = parseFloat(document.getElementById('sub_total').value) || 0;
            var amount = parseFloat(document.getElementById(amountId).value) || 0;
            var percentageElem = document.getElementById(percentageId);

            if (subtotal > 0 && percentageElem) {
                var percentage = (amount / subtotal) * 100;
                percentageElem.value = fmt(percentage);
            }

            calcTotal();
        }

        // Calculate final total
        function calcTotal() {
            var subtotal = parseFloat(document.getElementById('sub_total').value) || 0;
            var gst = parseFloat(document.getElementById('gst_amount').value) || 0;
            var freight = parseFloat(document.getElementById('freight').value) || 0;
            var insurance = parseFloat(document.getElementById('insurance').value) || 0;
            var misc = parseFloat(document.getElementById('misc_charges').value) || 0;
            var discount = parseFloat(document.getElementById('discount').value) || 0;

            // Add all regular charges
            var total = subtotal + gst + freight + insurance + misc;

            // Add mandi charges if they exist
            var mandiChargeIds = ['sorting_charges', 'packing_charges', 'handling_charges', 'loading_charges', 'mandi_tax', 'labour_charges', 'transport_charges'];
            mandiChargeIds.forEach(function (id) {
                var elem = document.getElementById(id);
                if (elem) {
                    total += parseFloat(elem.value) || 0;
                }
            });

            // Calculate net after discount
            var net = total - discount;

            document.getElementById('total_amount').value = fmt(total);
            document.getElementById('final_price').value = fmt(net);
        }

        // Attach event listeners for quantity and price changes
        document.getElementById('available_quantity').addEventListener('input', calcSubTotal);
        document.getElementById('price_per_uom').addEventListener('input', calcSubTotal);
        document.getElementById('gst_percentage').addEventListener('input', calcGST);

        // Attach event listeners for regular format fields
        ['freight', 'insurance', 'misc_charges', 'discount'].forEach(function (id) {
            document.getElementById(id).addEventListener('input', calcTotal);
        });

        // Attach event listeners for mandi percentage fields (if they exist)
        var mandiPercentageFields = [
            'sorting_charges_percentage', 'packing_charges_percentage', 'handling_charges_percentage',
            'loading_charges_percentage', 'mandi_tax_percentage', 'labour_charges_percentage', 'transport_charges_percentage'
        ];

        mandiPercentageFields.forEach(function (id) {
            var elem = document.getElementById(id);
            if (elem) {
                elem.addEventListener('input', calcMandiPercentages);
            }
        });

        // Attach event listeners for mandi amount fields - calculate percentage when manually entered
        var mandiAmountFields = [
            { percentageId: 'sorting_charges_percentage', amountId: 'sorting_charges' },
            { percentageId: 'packing_charges_percentage', amountId: 'packing_charges' },
            { percentageId: 'handling_charges_percentage', amountId: 'handling_charges' },
            { percentageId: 'loading_charges_percentage', amountId: 'loading_charges' },
            { percentageId: 'mandi_tax_percentage', amountId: 'mandi_tax' },
            { percentageId: 'labour_charges_percentage', amountId: 'labour_charges' },
            { percentageId: 'transport_charges_percentage', amountId: 'transport_charges' }
        ];

        mandiAmountFields.forEach(function (field) {
            var elem = document.getElementById(field.amountId);
            if (elem) {
                elem.addEventListener('input', function () {
                    calcMandiAmountToPercentage(field.percentageId, field.amountId);
                });
            }
        });

        // Dynamic consignment quantity loading with custom quantity support
        var consignmentSelect = document.getElementById('consignment_id');
        var quantitySelect = document.getElementById('consignment_quantity_id');
        var predefinedSection = document.getElementById('predefined_quantity_section');
        var customSection = document.getElementById('custom_quantity_section');
        var customQuantityInput = document.getElementById('custom_quantity');
        var customUomInput = document.getElementById('custom_uom');
        var customQuantityLabelInput = document.getElementById('custom_quantity_label');

        function updateCustomQuantityLabel() {
            var qty = customQuantityInput.value;
            var uom = customUomInput.value;
            if (qty && uom) {
                customQuantityLabelInput.value = qty + ' ' + uom;
            } else {
                customQuantityLabelInput.value = '';
            }
        }

        // Update net weight when quantity or consignment changes
        function updateNetWeight() {
            var quantitySelect = document.getElementById('consignment_quantity_id');
            var availableQuantity = parseFloat(document.getElementById('available_quantity').value) || 0;
            var netWeightInput = document.getElementById('net_weight');

            // Get selected option data
            if (quantitySelect && quantitySelect.selectedOptions[0]) {
                var selectedOption = quantitySelect.selectedOptions[0];
                var unitWeight = parseFloat(selectedOption.getAttribute('data-net-weight')) || 0;
                if (unitWeight === 0) {
                    var label = selectedOption.textContent;
                    var match = label.match(/(\d+(?:\.\d+)?)\s*kg/i);
                    if (match) {
                        unitWeight = parseFloat(match[1]);
                    }
                }
                netWeightInput.value = fmt(unitWeight * availableQuantity);
            }
        }

        function loadQuantities(consignmentId) {
            if (!consignmentId) {
                predefinedSection.style.display = 'none';
                customSection.style.display = 'none';
                return;
            }

            // Use common API endpoint (accessible by all)
            fetch('/api/consignments/' + consignmentId + '/quantities')
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.has_predefined && data.quantities.length > 0) {
                        predefinedSection.style.display = 'block';
                        customSection.style.display = 'none';

                        quantitySelect.innerHTML = '<option value="">-- Select Quantity --</option>';
                        quantitySelect.required = true;

                        data.quantities.forEach(function (q) {
                            var opt = document.createElement('option');
                            opt.value = q.id;
                            opt.textContent = q.quantity_label || (q.quantity + ' ' + q.uom);
                            opt.setAttribute('data-net-weight', q.net_weight || q.quantity);
                            quantitySelect.appendChild(opt);
                        });

                        customQuantityInput.value = '';
                        customQuantityInput.required = false;
                        customUomInput.value = '';
                        customUomInput.required = false;
                        customQuantityLabelInput.value = '';
                    } else {
                        predefinedSection.style.display = 'none';
                        customSection.style.display = 'block';

                        quantitySelect.innerHTML = '<option value="">-- Select Quantity --</option>';
                        quantitySelect.required = false;
                        quantitySelect.value = '';

                        customQuantityInput.required = true;
                        customUomInput.required = true;
                    }
                }).catch(function (err) {
                    console.error('Failed to load quantities', err);
                    predefinedSection.style.display = 'none';
                    customSection.style.display = 'block';
                    customQuantityInput.required = true;
                    customUomInput.required = true;
                });
        }

        consignmentSelect.addEventListener('change', function (e) {
            loadQuantities(e.target.value);
        });

        quantitySelect.addEventListener('change', updateNetWeight);
        document.getElementById('available_quantity').addEventListener('input', updateNetWeight);

        customQuantityInput.addEventListener('input', updateCustomQuantityLabel);
        customUomInput.addEventListener('change', updateCustomQuantityLabel);

        // Initial calculation on page load
        calcSubTotal();
        calcGST();
        calcTotal();
    })();
</script>
@endsection