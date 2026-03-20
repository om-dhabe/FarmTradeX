@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1"><i class="fas fa-exclamation-triangle text-warning"></i> Shipments Needing Follow-up</h2>
                <p class="text-muted mb-0">Overdue shipments requiring attention ({{ $shipments->total() }} total)</p>
            </div>
            <div>
                <a href="{{ route('admin.shipping.dashboard') }}" class="btn btn-outline-primary me-2">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
                <a href="{{ route('admin.shipping.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-list"></i> All Shipments
                </a>
            </div>
        </div>

        <!-- Alert Summary -->
        <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-info-circle fa-2x me-3"></i>
            <div>
                <h5 class="alert-heading mb-1">Attention Required</h5>
                <p class="mb-0">These shipments have been in transit for more than 7 days without goods receipt
                    confirmation. Please follow up with traders and buyers.</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.shipping.needs-follow-up') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Transport Mode</label>
                        <select name="transport_mode" class="form-select">
                            <option value="">All Modes</option>
                            <option value="road" {{ request('transport_mode') == 'road' ? 'selected' : '' }}>Road</option>
                            <option value="rail" {{ request('transport_mode') == 'rail' ? 'selected' : '' }}>Rail</option>
                            <option value="air" {{ request('transport_mode') == 'air' ? 'selected' : '' }}>Air</option>
                            <option value="sea" {{ request('transport_mode') == 'sea' ? 'selected' : '' }}>Sea</option>
                            <option value="courier" {{ request('transport_mode') == 'courier' ? 'selected' : '' }}>Courier
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Days Overdue</label>
                        <select name="days_overdue" class="form-select">
                            <option value="">All</option>
                            <option value="7-14" {{ request('days_overdue') == '7-14' ? 'selected' : '' }}>7-14 days
                            </option>
                            <option value="15-30" {{ request('days_overdue') == '15-30' ? 'selected' : '' }}>15-30 days
                            </option>
                            <option value="30+" {{ request('days_overdue') == '30+' ? 'selected' : '' }}>30+ days
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Order #, Trader, Buyer..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Overdue Shipments Table -->
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Overdue Shipments</h5>
                    @if ($shipments->count() > 0)
                        <button type="button" class="btn btn-sm btn-warning" onclick="sendBulkFollowUp()">
                            <i class="fas fa-paper-plane"></i> Send Follow-up to All
                        </button>
                    @endif
                </div>
            </div>
            <div class="card-body p-0">
                @if ($shipments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)">
                                    </th>
                                    <th>Order #</th>
                                    <th>Trader</th>
                                    <th>Buyer</th>
                                    <th>Transport</th>
                                    <th>Shipped Date</th>
                                    <th>Expected</th>
                                    <th>Days Overdue</th>
                                    <th>Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($shipments as $order)
                                    @php
                                        $daysOverdue = \Carbon\Carbon::parse($order->shipped_at)->diffInDays(now());
                                        $severityClass =
                                            $daysOverdue > 30
                                                ? 'table-danger'
                                                : ($daysOverdue > 14
                                                    ? 'table-warning'
                                                    : '');
                                    @endphp
                                    <tr class="{{ $severityClass }}">
                                        <td>
                                            <input type="checkbox" class="order-checkbox" value="{{ $order->id }}">
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.shipping.show', $order->id) }}"
                                                class="text-decoration-none fw-bold">
                                                {{ $order->order_number }}
                                            </a>
                                        </td>
                                        <td>
                                            <div>{{ $order->trader->business_name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $order->trader->phone ?? '' }}</small>
                                        </td>
                                        <td>
                                            <div>{{ $order->buyer->name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $order->buyer->phone ?? '' }}</small>
                                        </td>
                                        <td>
                                            @if ($order->transport_mode)
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($order->transport_mode) }}
                                                </span>
                                            @else
                                                <span class="text-muted">Not set</span>
                                            @endif
                                            @if ($order->vehicle_number)
                                                <br><small class="text-muted">{{ $order->vehicle_number }}</small>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($order->shipped_at)->format('d M Y') }}</td>
                                        <td>
                                            @if ($order->expected_delivery_date)
                                                {{ \Carbon\Carbon::parse($order->expected_delivery_date)->format('d M Y') }}
                                            @else
                                                <span class="text-muted">Not set</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge
                                            @if ($daysOverdue > 30) bg-danger
                                            @elseif($daysOverdue > 14) bg-warning
                                            @else bg-info @endif
                                        ">
                                                {{ $daysOverdue }} days
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            ₹{{ number_format($order->total_amount, 2) }}
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.shipping.show', $order->id) }}"
                                                    class="btn btn-outline-primary" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-warning"
                                                    onclick="sendFollowUp({{ $order->id }})" title="Send Follow-up">
                                                    <i class="fas fa-paper-plane"></i>
                                                </button>
                                                <a href="mailto:{{ $order->trader->email }}?cc={{ $order->buyer->email }}&subject=Follow-up: Order {{ $order->order_number }}"
                                                    class="btn btn-outline-secondary" title="Send Email">
                                                    <i class="fas fa-envelope"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                Showing {{ $shipments->firstItem() }} to {{ $shipments->lastItem() }} of
                                {{ $shipments->total() }} overdue shipments
                            </div>
                            <div>
                                {{ $shipments->links() }}
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                        <h4>No Overdue Shipments!</h4>
                        <p class="text-muted">All shipments are on track or have been delivered.</p>
                        <a href="{{ route('admin.shipping.index') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-list"></i> View All Shipments
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function toggleSelectAll(checkbox) {
            const checkboxes = document.querySelectorAll('.order-checkbox');
            checkboxes.forEach(cb => cb.checked = checkbox.checked);
        }

        function sendFollowUp(orderId) {
            if (!confirm('Send follow-up notification for this shipment?')) {
                return;
            }

            fetch(`/admin/shipping/${orderId}/follow-up`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Follow-up sent successfully!');
                        location.reload();
                    } else {
                        alert('Error sending follow-up: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    alert('Error sending follow-up: ' + error.message);
                });
        }

        function sendBulkFollowUp() {
            const selectedOrders = Array.from(document.querySelectorAll('.order-checkbox:checked'))
                .map(cb => cb.value);

            if (selectedOrders.length === 0) {
                alert('Please select at least one shipment');
                return;
            }

            if (!confirm(`Send follow-up notifications for ${selectedOrders.length} shipment(s)?`)) {
                return;
            }

            fetch('/admin/shipping/bulk-follow-up', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        order_ids: selectedOrders
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Follow-ups sent successfully for ${data.count} shipment(s)!`);
                        location.reload();
                    } else {
                        alert('Error sending follow-ups: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    alert('Error sending follow-ups: ' + error.message);
                });
        }
    </script>
@endsection
