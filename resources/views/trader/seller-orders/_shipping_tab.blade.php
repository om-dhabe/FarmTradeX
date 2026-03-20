<!-- Shipping & Logistics Management Tab -->
<div class="card shadow mb-4">
    <div class="card-header py-3 bg-primary">
        <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active text-white bg-success border-0" id="dispatch-tab" data-bs-toggle="tab"
                    data-bs-target="#dispatch" type="button" role="tab">
                    <i class="fas fa-truck me-2"></i>Dispatch Details
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-white" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents"
                    type="button" role="tab">
                    <i class="fas fa-file-alt me-2"></i>Transport Docs
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-white" id="tracking-tab" data-bs-toggle="tab" data-bs-target="#tracking"
                    type="button" role="tab">
                    <i class="fas fa-route me-2"></i>Tracking
                    @if ($traderOrder->tracking_updates)
                        @php
                            $trackingUpdates = is_array($traderOrder->tracking_updates)
                                ? $traderOrder->tracking_updates
                                : json_decode($traderOrder->tracking_updates, true) ?? [];
                        @endphp
                        <span class="badge bg-warning text-dark">{{ count($trackingUpdates) }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-white" id="extras-tab" data-bs-toggle="tab" data-bs-target="#extras"
                    type="button" role="tab">
                    <i class="fas fa-ellipsis-h me-2"></i>Insurance & Freight
                </button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <!-- Dispatch Details Tab -->
            <div class="tab-pane fade show active" id="dispatch" role="tabpanel">
                <!-- Current Dispatch Info -->
                @if ($traderOrder->transport_mode || $traderOrder->vehicle_number)
                    <div class="alert alert-info mb-4">
                        <h6 class="alert-heading"><i class="fas fa-info-circle me-2"></i>Current Dispatch Details</h6>
                        <div class="row">
                            @if ($traderOrder->transport_mode)
                                <div class="col-md-3">
                                    <strong>Transport Mode:</strong>
                                    <br>{{ ucfirst($traderOrder->transport_mode) }}
                                </div>
                            @endif
                            @if ($traderOrder->transport_company_name)
                                <div class="col-md-3">
                                    <strong>Company:</strong>
                                    <br>{{ $traderOrder->transport_company_name }}
                                </div>
                            @endif
                            @if ($traderOrder->vehicle_number)
                                <div class="col-md-3">
                                    <strong>Vehicle:</strong>
                                    <br>{{ $traderOrder->vehicle_number }}
                                </div>
                            @endif
                            @if ($traderOrder->driver_name)
                                <div class="col-md-3">
                                    <strong>Driver:</strong>
                                    <br>{{ $traderOrder->driver_name }}
                                    @if ($traderOrder->driver_mobile)
                                        <br><small class="text-muted">{{ $traderOrder->driver_mobile }}</small>
                                    @endif
                                </div>
                            @endif
                            @if ($traderOrder->tentative_delivery_date)
                                <div class="col-md-3">
                                    <strong>Expected Delivery:</strong>
                                    <br>{{ $traderOrder->tentative_delivery_date->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Dispatch Form -->
                <form action="{{ route('trader.orders.shipping.dispatch', $traderOrder->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-route me-1"></i>Transport Mode <span
                                    class="text-danger">*</span></label>
                            <select name="transport_mode" class="form-control" required>
                                <option value="">Select Mode</option>
                                <option value="road" {{ $traderOrder->transport_mode === 'road' ? 'selected' : '' }}>
                                    Road Transport</option>
                                <option value="rail" {{ $traderOrder->transport_mode === 'rail' ? 'selected' : '' }}>
                                    Rail Transport</option>
                                <option value="air" {{ $traderOrder->transport_mode === 'air' ? 'selected' : '' }}>
                                    Air Transport</option>
                                <option value="sea" {{ $traderOrder->transport_mode === 'sea' ? 'selected' : '' }}>
                                    Sea Transport</option>
                                <option value="courier"
                                    {{ $traderOrder->transport_mode === 'courier' ? 'selected' : '' }}>
                                    Courier Service</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-building me-1"></i>Transport Company <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="transport_company_name" class="form-control"
                                value="{{ $traderOrder->transport_company_name }}" placeholder="e.g., VRL Logistics" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-truck me-1"></i>Vehicle Number</label>
                            <input type="text" name="vehicle_number" class="form-control"
                                value="{{ $traderOrder->vehicle_number }}" placeholder="e.g., MH12AB1234">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-phone me-1"></i>Transport Office Contact</label>
                            <input type="tel" name="transport_office_contact" class="form-control"
                                value="{{ $traderOrder->transport_office_contact }}" placeholder="Office contact number">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label"><i class="fas fa-user me-1"></i>Driver Name</label>
                            <input type="text" name="driver_name" class="form-control"
                                value="{{ $traderOrder->driver_name }}" placeholder="Driver name">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label"><i class="fas fa-phone me-1"></i>Driver Mobile</label>
                            <input type="tel" name="driver_mobile" class="form-control"
                                value="{{ $traderOrder->driver_mobile }}" placeholder="10-digit mobile">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label"><i class="fas fa-calendar me-1"></i>Expected Delivery</label>
                            <input type="date" name="tentative_delivery_date" class="form-control"
                                value="{{ $traderOrder->tentative_delivery_date ? $traderOrder->tentative_delivery_date->format('Y-m-d') : '' }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Dispatch Details
                    </button>
                </form>
            </div>

            <!-- Transport Documents Tab -->
            <div class="tab-pane fade" id="documents" role="tabpanel">
                <!-- Current Document Info -->
                @if ($traderOrder->transport_document_number)
                    <div class="alert alert-success mb-4">
                        <h6 class="alert-heading"><i class="fas fa-check-circle me-2"></i>Uploaded Document</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Type:</strong> <br>{{ strtoupper($traderOrder->transport_document_type) }}
                            </div>
                            <div class="col-md-5">
                                <strong>Number:</strong>
                                <br><span class="badge bg-info">{{ $traderOrder->transport_document_number }}</span>
                            </div>
                            @if ($traderOrder->transport_document_path)
                                <div class="col-md-3 text-end">
                                    <a href="{{ asset('storage/' . $traderOrder->transport_document_path) }}"
                                        class="btn btn-sm btn-primary" target="_blank">
                                        <i class="fas fa-download me-1"></i>View
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Document Upload Form -->
                <form action="{{ route('trader.orders.shipping.document', $traderOrder->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-file-alt me-1"></i>Document Type <span
                                    class="text-danger">*</span></label>
                            <select name="document_type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="LR"
                                    {{ $traderOrder->transport_document_type === 'LR' ? 'selected' : '' }}>
                                    LR - Lorry Receipt (Road)</option>
                                <option value="RR"
                                    {{ $traderOrder->transport_document_type === 'RR' ? 'selected' : '' }}>
                                    RR - Railway Receipt (Rail)</option>
                                <option value="AWB"
                                    {{ $traderOrder->transport_document_type === 'AWB' ? 'selected' : '' }}>AWB -
                                    Airway Bill (Air)</option>
                                <option value="BL"
                                    {{ $traderOrder->transport_document_type === 'BL' ? 'selected' : '' }}>
                                    BL - Bill of Lading (Sea)</option>
                                <option value="CD"
                                    {{ $traderOrder->transport_document_type === 'CD' ? 'selected' : '' }}>
                                    CD - Courier Docket</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-hashtag me-1"></i>Document Number <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="document_number" class="form-control"
                                value="{{ $traderOrder->transport_document_number }}" placeholder="e.g., LR123456789"
                                required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-upload me-1"></i>Upload Document (Optional)</label>
                        <input type="file" name="document_file" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Accepted: PDF, JPG, PNG (Max: 5MB)</small>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i>Upload Document
                    </button>
                </form>
            </div>

            <!-- Tracking Tab -->
            <div class="tab-pane fade" id="tracking" role="tabpanel">
                <!-- Tracking History -->
                @if ($traderOrder->tracking_updates)
                    @php
                        $trackingUpdates = is_array($traderOrder->tracking_updates)
                            ? $traderOrder->tracking_updates
                            : json_decode($traderOrder->tracking_updates, true) ?? [];
                    @endphp
                    <div class="mb-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-history me-2"></i>Tracking History</h6>
                        <div class="tracking-timeline">
                            @foreach (array_reverse($trackingUpdates) as $update)
                                <div class="timeline-item mb-3">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="timeline-badge bg-{{ $update['status'] === 'delivered' ? 'success' : 'info' }} text-white rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px;">
                                                <i
                                                    class="fas fa-{{ $update['status'] === 'delivered' ? 'check' : 'truck' }}"></i>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div
                                                class="card border-start border-3 border-{{ $update['status'] === 'delivered' ? 'success' : 'info' }}">
                                                <div class="card-body py-2">
                                                    <div class="d-flex justify-content-between">
                                                        <span
                                                            class="badge bg-{{ $update['status'] === 'delivered' ? 'success' : 'info' }}">
                                                            {{ ucfirst($update['status'] ?? 'update') }}
                                                        </span>
                                                        <small class="text-muted">
                                                            {{ \Carbon\Carbon::parse($update['timestamp'])->format('d M Y, h:i A') }}
                                                        </small>
                                                    </div>
                                                    <p class="mb-1 mt-2">{{ $update['notes'] ?? 'No notes' }}</p>
                                                    @if (isset($update['location']))
                                                        <small class="text-muted">
                                                            <i
                                                                class="fas fa-map-marker-alt me-1"></i>{{ $update['location'] }}
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <hr>
                    </div>
                @endif

                <!-- Add Tracking Update Form -->
                <h6 class="text-primary mb-3"><i class="fas fa-plus-circle me-2"></i>Add Tracking Update</h6>
                <form action="{{ route('trader.orders.shipping.tracking', $traderOrder->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label"><i class="fas fa-info-circle me-1"></i>Status <span
                                    class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="">Select Status</option>
                                <option value="dispatched">Dispatched</option>
                                <option value="in_transit">In Transit</option>
                                <option value="out_for_delivery">Out for Delivery</option>
                                <option value="delivered">Delivered</option>
                                <option value="delayed">Delayed</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label"><i class="fas fa-map-marker-alt me-1"></i>Current
                                Location</label>
                            <input type="text" name="location" class="form-control"
                                placeholder="e.g., Mumbai, Maharashtra">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label"><i class="fas fa-clock me-1"></i>Timestamp</label>
                            <input type="datetime-local" name="timestamp" class="form-control"
                                value="{{ now()->format('Y-m-d\TH:i') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-comment me-1"></i>Message <span
                                class="text-danger">*</span></label>
                        <textarea name="message" class="form-control" rows="2" required
                            placeholder="Add notes about the current status..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Tracking Update
                    </button>
                </form>
            </div>

            <!-- Insurance & Freight Tab -->
            <div class="tab-pane fade" id="extras" role="tabpanel">
                <div class="row">
                    <!-- Insurance Section -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3"><i class="fas fa-shield-alt me-2"></i>Insurance Details</h6>

                        @if ($traderOrder->has_insurance)
                            <div class="alert alert-success mb-3">
                                <strong>Insurance Active:</strong> {{ ucfirst($traderOrder->insurance_type) }}
                                <br><strong>Amount:</strong>
                                ₹{{ number_format($traderOrder->insurance_amount ?? 0, 2) }}
                                @if ($traderOrder->insurance_policy_number)
                                    <br><strong>Policy:</strong> {{ $traderOrder->insurance_policy_number }}
                                @endif
                            </div>
                        @endif

                        <form action="{{ route('trader.orders.shipping.insurance', $traderOrder->id) }}"
                            method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Insurance Type <span class="text-danger">*</span></label>
                                <select name="insurance_type" class="form-control" required>
                                    <option value="">Select Type</option>
                                    <option value="optional"
                                        {{ $traderOrder->insurance_type === 'optional' ? 'selected' : '' }}>Optional
                                    </option>
                                    <option value="included"
                                        {{ $traderOrder->insurance_type === 'included' ? 'selected' : '' }}>Included
                                    </option>
                                    <option value="extra"
                                        {{ $traderOrder->insurance_type === 'extra' ? 'selected' : '' }}>Extra Coverage
                                    </option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Insurance Charges (₹) <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="insurance_charges" class="form-control" step="0.01"
                                    value="{{ $traderOrder->insurance_charges }}" placeholder="0.00" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Insurance Provider</label>
                                <input type="text" name="insurance_provider" class="form-control"
                                    value="{{ $traderOrder->insurance_provider }}" placeholder="e.g., ICICI Lombard">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Policy Number</label>
                                <input type="text" name="insurance_policy_number" class="form-control"
                                    value="{{ $traderOrder->insurance_policy_number }}" placeholder="Policy number">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Insurance
                            </button>
                        </form>
                    </div>

                    <!-- Freight Section -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3"><i class="fas fa-dollar-sign me-2"></i>Freight Details</h6>

                        @if ($traderOrder->freight_charges)
                            <div class="alert alert-info mb-3">
                                <strong>Freight:</strong>
                                ₹{{ number_format((float) $traderOrder->freight_charges, 2) }}
                                <br><strong>Payment:</strong> {{ ucfirst($traderOrder->freight_payment_mode) }} by
                                {{ $traderOrder->freight_paid_by }}
                            </div>
                        @endif

                        <form action="{{ route('trader.orders.shipping.freight', $traderOrder->id) }}"
                            method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Freight Charges (₹)</label>
                                <input type="number" name="freight_charges" class="form-control" step="0.01"
                                    value="{{ $traderOrder->freight_charges }}" placeholder="0.00">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                                <select name="freight_payment_mode" class="form-control" required>
                                    <option value="">Select Mode</option>
                                    <option value="prepaid"
                                        {{ $traderOrder->freight_payment_mode === 'prepaid' ? 'selected' : '' }}>
                                        Prepaid
                                    </option>
                                    <option value="to_pay"
                                        {{ $traderOrder->freight_payment_mode === 'to_pay' ? 'selected' : '' }}>To Pay
                                    </option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Paid By <span class="text-danger">*</span></label>
                                <select name="freight_paid_by" class="form-control" required>
                                    <option value="">Select Payer</option>
                                    <option value="seller"
                                        {{ $traderOrder->freight_paid_by === 'seller' ? 'selected' : '' }}>Seller
                                    </option>
                                    <option value="buyer"
                                        {{ $traderOrder->freight_paid_by === 'buyer' ? 'selected' : '' }}>Buyer
                                    </option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Vehicle Type</label>
                                <select name="freight_vehicle_type" class="form-control">
                                    <option value="">Select Type</option>
                                    <option value="SPS"
                                        {{ $traderOrder->freight_vehicle_type === 'SPS' ? 'selected' : '' }}>SPS -
                                        Small
                                        Pickup</option>
                                    <option value="MPS"
                                        {{ $traderOrder->freight_vehicle_type === 'MPS' ? 'selected' : '' }}>MPS -
                                        Medium
                                        Pickup</option>
                                    <option value="LCV"
                                        {{ $traderOrder->freight_vehicle_type === 'LCV' ? 'selected' : '' }}>LCV -
                                        Light
                                        Commercial</option>
                                    <option value="MCV"
                                        {{ $traderOrder->freight_vehicle_type === 'MCV' ? 'selected' : '' }}>MCV -
                                        Medium
                                        Commercial</option>
                                    <option value="HCV"
                                        {{ $traderOrder->freight_vehicle_type === 'HCV' ? 'selected' : '' }}>HCV -
                                        Heavy
                                        Commercial</option>
                                    <option value="CON20"
                                        {{ $traderOrder->freight_vehicle_type === 'CON20' ? 'selected' : '' }}>CON20 -
                                        20ft Container</option>
                                    <option value="CON40"
                                        {{ $traderOrder->freight_vehicle_type === 'CON40' ? 'selected' : '' }}>CON40 -
                                        40ft Container</option>
                                    <option value="TANKER"
                                        {{ $traderOrder->freight_vehicle_type === 'TANKER' ? 'selected' : '' }}>TANKER
                                    </option>
                                    <option value="WHOLE_LOT"
                                        {{ $traderOrder->freight_vehicle_type === 'WHOLE_LOT' ? 'selected' : '' }}>
                                        WHOLE_LOT</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Freight Details
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Ensure tab buttons are visible on green/primary background */
    .card-header.bg-primary .nav-tabs .nav-link {
        color: white !important;
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .card-header.bg-primary .nav-tabs .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.2);
        color: white !important;
    }

    .card-header.bg-primary .nav-tabs .nav-link.active {
        background-color: #28a745 !important;
        color: white !important;
        border-color: #28a745;
    }

    .card-header.bg-primary .nav-tabs .nav-link i {
        color: white !important;
    }
</style>
