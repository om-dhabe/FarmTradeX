@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Shipping Analytics Dashboard</h2>
                <p class="text-muted mb-0">Overview of shipping operations and performance metrics</p>
            </div>
            <div>
                <a href="{{ route('admin.shipping.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-list"></i> View All Shipments
                </a>
            </div>
        </div>

        @php
            use App\Models\TraderOrder;

            // Get all shipped orders
            $shippedOrders = TraderOrder::where('fulfillment_status', 'shipped')
                ->orWhere('fulfillment_status', 'delivered')
                ->get();

            // Calculate metrics
            $totalShipments = $shippedOrders->count();
            $activeShipments = TraderOrder::where('fulfillment_status', 'shipped')
                ->where('goods_received_confirmed', false)
                ->count();
            $deliveredShipments = TraderOrder::where('fulfillment_status', 'delivered')
                ->orWhere('goods_received_confirmed', true)
                ->count();
            $overdueShipments = TraderOrder::where('fulfillment_status', 'shipped')
                ->where('goods_received_confirmed', false)
                ->where('shipped_at', '<', now()->subDays(7))
                ->count();

            // On-time delivery rate
            $onTimeDeliveries = TraderOrder::where('goods_received_confirmed', true)
                ->whereNotNull('expected_delivery_date')
                ->whereNotNull('goods_received_at')
                ->whereRaw('DATE(goods_received_at) <= DATE(expected_delivery_date)')
                ->count();
            $totalDeliveries = TraderOrder::where('goods_received_confirmed', true)
                ->whereNotNull('expected_delivery_date')
                ->count();
            $onTimeRate = $totalDeliveries > 0 ? round(($onTimeDeliveries / $totalDeliveries) * 100, 1) : 0;

            // Average delivery time
            $avgDeliveryTime = TraderOrder::where('goods_received_confirmed', true)
                ->whereNotNull('shipped_at')
                ->whereNotNull('goods_received_at')
                ->get()
                ->avg(function ($order) {
                    return \Carbon\Carbon::parse($order->shipped_at)->diffInDays(
                        \Carbon\Carbon::parse($order->goods_received_at),
                    );
                });
            $avgDeliveryTime = $avgDeliveryTime ? round($avgDeliveryTime, 1) : 0;

            // Transport mode distribution
            $transportModes = \App\Models\TraderOrder::whereNotNull('transport_mode')
                ->where('fulfillment_status', '!=', 'pending')
                ->selectRaw('transport_mode, COUNT(*) as count')
                ->groupBy('transport_mode')
                ->get();

            // Monthly trend (last 6 months)
            $monthlyData = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $monthlyData[] = [
                    'month' => $month->format('M'),
                    'shipped' => \App\Models\TraderOrder::whereYear('shipped_at', $month->year)
                        ->whereMonth('shipped_at', $month->month)
                        ->count(),
                    'delivered' => \App\Models\TraderOrder::where('goods_received_confirmed', true)
                        ->whereYear('goods_received_at', $month->year)
                        ->whereMonth('goods_received_at', $month->month)
                        ->count(),
                ];
            }

            // Recent overdue shipments
            $recentOverdue = \App\Models\TraderOrder::where('fulfillment_status', 'shipped')
                ->where('goods_received_confirmed', false)
                ->where('shipped_at', '<', now()->subDays(7))
                ->with(['trader', 'buyer'])
                ->latest('shipped_at')
                ->take(5)
                ->get();
        @endphp

        <!-- Key Metrics -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-1">Total Shipments</p>
                                <h3 class="mb-0">{{ $totalShipments }}</h3>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-shipping-fast fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-1">Active Shipments</p>
                                <h3 class="mb-0">{{ $activeShipments }}</h3>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-truck fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-1">Delivered</p>
                                <h3 class="mb-0">{{ $deliveredShipments }}</h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-1">Overdue</p>
                                <h3 class="mb-0 text-danger">{{ $overdueShipments }}</h3>
                            </div>
                            <div class="bg-danger bg-opacity-10 p-3 rounded">
                                <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Metrics -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-4"><i class="fas fa-chart-line text-success"></i> Delivery Performance</h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="text-center p-3 bg-light rounded">
                                    <h2 class="mb-1 text-success">{{ $onTimeRate }}%</h2>
                                    <p class="mb-0 text-muted">On-Time Rate</p>
                                    <small class="text-muted">{{ $onTimeDeliveries }}/{{ $totalDeliveries }} orders</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center p-3 bg-light rounded">
                                    <h2 class="mb-1 text-primary">{{ $avgDeliveryTime }}</h2>
                                    <p class="mb-0 text-muted">Avg. Days</p>
                                    <small class="text-muted">Delivery time</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-4"><i class="fas fa-truck-moving text-info"></i> Transport Mode
                            Distribution</h5>
                        @if ($transportModes->count() > 0)
                            <div class="transport-modes">
                                @foreach ($transportModes as $mode)
                                    @php
                                        $percentage =
                                            $totalShipments > 0 ? round(($mode->count / $totalShipments) * 100, 1) : 0;
                                        $iconMap = [
                                            'road' => 'truck',
                                            'rail' => 'train',
                                            'air' => 'plane',
                                            'sea' => 'ship',
                                            'courier' => 'box',
                                        ];
                                        $icon = $iconMap[$mode->transport_mode] ?? 'truck';
                                    @endphp
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span>
                                                <i class="fas fa-{{ $icon }} me-2"></i>
                                                {{ ucfirst($mode->transport_mode) }}
                                            </span>
                                            <span class="fw-bold">{{ $mode->count }} ({{ $percentage }}%)</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-info" role="progressbar"
                                                style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted text-center py-3">No transport data available</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Trend -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4"><i class="fas fa-chart-bar text-primary"></i> Monthly Shipment Trend
                            (Last 6 Months)</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th class="text-end">Shipped</th>
                                        <th class="text-end">Delivered</th>
                                        <th class="text-end">Delivery Rate</th>
                                        <th width="40%">Visual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($monthlyData as $data)
                                        @php
                                            $deliveryRate =
                                                $data['shipped'] > 0
                                                    ? round(($data['delivered'] / $data['shipped']) * 100, 1)
                                                    : 0;
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $data['month'] }}</strong></td>
                                            <td class="text-end">{{ $data['shipped'] }}</td>
                                            <td class="text-end">{{ $data['delivered'] }}</td>
                                            <td class="text-end">
                                                <span
                                                    class="badge {{ $deliveryRate >= 80 ? 'bg-success' : ($deliveryRate >= 60 ? 'bg-warning' : 'bg-danger') }}">
                                                    {{ $deliveryRate }}%
                                                </span>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    @if ($data['shipped'] > 0)
                                                        <div class="progress-bar bg-info"
                                                            style="width: {{ ($data['shipped'] / max(array_column($monthlyData, 'shipped'))) * 100 }}%">
                                                            {{ $data['shipped'] }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Overdue Shipments -->
        @if ($recentOverdue->count() > 0)
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm border-start border-4 border-warning">
                        <div class="card-header bg-warning bg-opacity-10">
                            <h5 class="mb-0"><i class="fas fa-exclamation-triangle text-warning"></i> Recent Overdue
                                Shipments</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Trader</th>
                                            <th>Buyer</th>
                                            <th>Shipped Date</th>
                                            <th>Days Overdue</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($recentOverdue as $order)
                                            @php
                                                $daysOverdue = \Carbon\Carbon::parse($order->shipped_at)->diffInDays(
                                                    now(),
                                                );
                                            @endphp
                                            <tr>
                                                <td>
                                                    <a href="{{ route('admin.shipping.show', $order->id) }}"
                                                        class="text-decoration-none fw-bold">
                                                        {{ $order->order_number }}
                                                    </a>
                                                </td>
                                                <td>{{ $order->trader->business_name ?? 'N/A' }}</td>
                                                <td>{{ $order->buyer->name ?? 'N/A' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($order->shipped_at)->format('d M Y') }}</td>
                                                <td>
                                                    <span class="badge bg-danger">{{ $daysOverdue }} days</span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-warning"
                                                        onclick="sendFollowUp({{ $order->id }})">
                                                        <i class="fas fa-paper-plane"></i> Follow-up
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center mt-3">
                                <a href="{{ route('admin.shipping.needs-follow-up') }}" class="btn btn-outline-warning">
                                    View All Overdue Shipments ({{ $overdueShipments }})
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-success" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Great!</strong> No overdue shipments at the moment.
            </div>
        @endif
    </div>

    <script>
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
    </script>
@endsection
