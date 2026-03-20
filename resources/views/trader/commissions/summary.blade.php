@extends('trader.layouts.app')

@section('title', 'Commission Earnings Summary')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Commission Earnings Summary</h2>
                <p class="text-muted mb-0">Track your commission earnings and payment history</p>
            </div>
            <div>
                <a href="{{ route('trader.commissions.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-list me-1"></i>View All Vouchers
                </a>
            </div>
        </div>

        <!-- Overview Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-primary h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="text-muted mb-1">Total Commission Earned</h6>
                                <h3 class="mb-0 text-primary">₹{{ number_format($stats['total_commission'], 2) }}</h3>
                            </div>
                            <div class="text-primary">
                                <i class="fas fa-money-bill-wave fa-2x"></i>
                            </div>
                        </div>
                        <small class="text-muted">Lifetime earnings</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-success h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="text-muted mb-1">This Month</h6>
                                <h3 class="mb-0 text-success">₹{{ number_format($stats['current_month_commission'], 2) }}
                                </h3>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-calendar-check fa-2x"></i>
                            </div>
                        </div>
                        @if ($stats['last_month_commission'] > 0)
                            @php
                                $change =
                                    (($stats['current_month_commission'] - $stats['last_month_commission']) /
                                        $stats['last_month_commission']) *
                                    100;
                            @endphp
                            <small class="text-{{ $change >= 0 ? 'success' : 'danger' }}">
                                <i class="fas fa-arrow-{{ $change >= 0 ? 'up' : 'down' }}"></i>
                                {{ number_format(abs($change), 1) }}% vs last month
                            </small>
                        @else
                            <small class="text-muted">Current month earnings</small>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-info h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="text-muted mb-1">Total Vouchers</h6>
                                <h3 class="mb-0 text-info">{{ $stats['total_vouchers'] }}</h3>
                            </div>
                            <div class="text-info">
                                <i class="fas fa-file-invoice fa-2x"></i>
                            </div>
                        </div>
                        <small class="text-muted">
                            {{ $stats['acknowledged_count'] }} acknowledged
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-warning h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="text-muted mb-1">Pending Acknowledgement</h6>
                                <h3 class="mb-0 text-warning">{{ $stats['pending_acknowledgement'] }}</h3>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                        <small class="text-muted">Requires your action</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Earnings Chart -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>Monthly Commission Trend
                </h5>
            </div>
            <div class="card-body">
                @if (count($monthlyData) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th class="text-end">Vouchers</th>
                                    <th class="text-end">Order Subtotal</th>
                                    <th class="text-end">Commission</th>
                                    <th class="text-end">GST (18%)</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($monthlyData as $data)
                                    <tr>
                                        <td>
                                            <strong>{{ $data['month_name'] }}</strong>
                                        </td>
                                        <td class="text-end">{{ $data['voucher_count'] }}</td>
                                        <td class="text-end">₹{{ number_format($data['order_subtotal'], 2) }}</td>
                                        <td class="text-end text-primary">
                                            ₹{{ number_format($data['commission_amount'], 2) }}</td>
                                        <td class="text-end">₹{{ number_format($data['gst_amount'], 2) }}</td>
                                        <td class="text-end">
                                            <strong
                                                class="text-success">₹{{ number_format($data['total_commission'], 2) }}</strong>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th>Total (Last 12 Months)</th>
                                    <th class="text-end">{{ array_sum(array_column($monthlyData, 'voucher_count')) }}</th>
                                    <th class="text-end">
                                        ₹{{ number_format(array_sum(array_column($monthlyData, 'order_subtotal')), 2) }}
                                    </th>
                                    <th class="text-end">
                                        ₹{{ number_format(array_sum(array_column($monthlyData, 'commission_amount')), 2) }}
                                    </th>
                                    <th class="text-end">
                                        ₹{{ number_format(array_sum(array_column($monthlyData, 'gst_amount')), 2) }}</th>
                                    <th class="text-end">
                                        <strong>₹{{ number_format(array_sum(array_column($monthlyData, 'total_commission')), 2) }}</strong>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Simple Bar Chart Visualization -->
                    <div class="mt-4">
                        <canvas id="commissionChart" height="80"></canvas>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No commission data available</h5>
                        <p class="text-muted">Commission data will appear here once orders are completed.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Payment Correlation -->
        @if (isset($paymentStats))
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>Payment vs Commission Analysis
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Total Commission Earned</h6>
                            <h3 class="text-primary">₹{{ number_format($stats['total_commission'], 2) }}</h3>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Total Payments Received</h6>
                            <h3 class="text-success">₹{{ number_format($paymentStats['total_paid'], 2) }}</h3>
                        </div>
                    </div>
                    @php
                        $remaining = $stats['total_commission'] - $paymentStats['total_paid'];
                    @endphp
                    @if ($remaining > 0)
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Outstanding commission: <strong>₹{{ number_format($remaining, 2) }}</strong>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Recent Vouchers -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-file-invoice me-2"></i>Recent Commission Vouchers
                </h5>
            </div>
            <div class="card-body">
                @if ($recentVouchers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Voucher Number</th>
                                    <th>Order Reference</th>
                                    <th class="text-end">Commission</th>
                                    <th class="text-end">Total</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentVouchers as $voucher)
                                    <tr>
                                        <td>{{ $voucher->voucher_date->format('d M Y') }}</td>
                                        <td>
                                            <strong class="text-primary">{{ $voucher->voucher_number }}</strong>
                                        </td>
                                        <td>
                                            @if ($voucher->order)
                                                {{ $voucher->order->order_number }}
                                            @endif
                                        </td>
                                        <td class="text-end">₹{{ number_format($voucher->commission_amount, 2) }}</td>
                                        <td class="text-end">
                                            <strong>₹{{ number_format($voucher->total_commission, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $voucher->status_badge }}">
                                                {{ $voucher->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('trader.commissions.show', $voucher->id) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 text-center">
                        <a href="{{ route('trader.commissions.index') }}" class="btn btn-outline-primary">
                            View All Vouchers <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No recent vouchers</h5>
                        <p class="text-muted">Your recent commission vouchers will appear here.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                @if (count($monthlyData) > 0)
                    const ctx = document.getElementById('commissionChart');
                    if (ctx) {
                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: {!! json_encode(array_column($monthlyData, 'month_name')) !!},
                                datasets: [{
                                    label: 'Commission Amount',
                                    data: {!! json_encode(array_column($monthlyData, 'commission_amount')) !!},
                                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                                    borderColor: 'rgba(54, 162, 235, 1)',
                                    borderWidth: 1
                                }, {
                                    label: 'GST',
                                    data: {!! json_encode(array_column($monthlyData, 'gst_amount')) !!},
                                    backgroundColor: 'rgba(255, 206, 86, 0.5)',
                                    borderColor: 'rgba(255, 206, 86, 1)',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            callback: function(value) {
                                                return '₹' + value.toLocaleString();
                                            }
                                        }
                                    }
                                },
                                plugins: {
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                return context.dataset.label + ': ₹' + context.parsed.y
                                                    .toLocaleString();
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    }
                @endif
            });
        </script>
    @endpush
@endsection
