@extends('trader.layouts.app')

@section('title', 'My Subscription')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">My Subscription</h2>
                <p class="text-muted mb-0">Manage your WhatsApp subscription</p>
            </div>
            <div>
                <a href="{{ route('trader.subscriptions.plans') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>View Plans
                </a>
            </div>
        </div>

        <!-- Current Subscription -->
        @if ($currentSubscription)
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card border-{{ $currentSubscription->isActive() ? 'success' : 'warning' }}">
                        <div
                            class="card-header bg-{{ $currentSubscription->isActive() ? 'success' : 'warning' }} text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-crown me-2"></i>Current Subscription
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="text-primary mb-3">{{ $currentSubscription->plan->name }}</h4>

                                    @if ($currentSubscription->plan->description)
                                        <p class="text-muted">{{ $currentSubscription->plan->description }}</p>
                                    @endif

                                    <div class="mb-2">
                                        <strong>Status:</strong>
                                        @if ($currentSubscription->isActive())
                                            <span class="badge bg-success">Active</span>
                                        @elseif($currentSubscription->status === 'pending')
                                            <span class="badge bg-warning">Pending Payment Verification</span>
                                        @elseif($currentSubscription->status === 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary">Expired</span>
                                        @endif
                                    </div>

                                    <div class="mb-2">
                                        <strong>Started:</strong> {{ $currentSubscription->starts_at->format('d M Y') }}
                                    </div>
                                    <div class="mb-2">
                                        <strong>Expires:</strong> {{ $currentSubscription->expires_at->format('d M Y') }}
                                    </div>

                                    @if ($currentSubscription->isActive())
                                        <div class="mb-3">
                                            <strong>Days Remaining:</strong>
                                            <span class="badge bg-info">{{ $currentSubscription->daysRemaining() }}
                                                days</span>
                                        </div>
                                    @endif

                                    @if ($currentSubscription->payment_reference)
                                        <div class="mb-2">
                                            <strong>Payment Reference:</strong>
                                            {{ $currentSubscription->payment_reference }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <!-- Progress Bar -->
                                    @if ($currentSubscription->isActive())
                                        @php
                                            $totalDays = $currentSubscription->starts_at->diffInDays(
                                                $currentSubscription->expires_at,
                                            );
                                            $daysElapsed = $currentSubscription->starts_at->diffInDays(now());
                                            $progress = $totalDays > 0 ? ($daysElapsed / $totalDays) * 100 : 0;
                                        @endphp
                                        <div class="mb-3">
                                            <label class="form-label">Subscription Progress</label>
                                            <div class="progress" style="height: 25px;">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    style="width: {{ $progress }}%">
                                                    {{ number_format($progress, 0) }}%
                                                </div>
                                            </div>
                                            <small class="text-muted">{{ $daysElapsed }} of {{ $totalDays }} days
                                                used</small>
                                        </div>
                                    @endif

                                    <!-- Features -->
                                    @if ($currentSubscription->plan->features && count($currentSubscription->plan->features) > 0)
                                        <div class="mb-3">
                                            <strong class="d-block mb-2">Included Features:</strong>
                                            <ul class="list-unstyled">
                                                @foreach ($currentSubscription->plan->features as $feature)
                                                    <li class="mb-1">
                                                        <i class="fas fa-check-circle text-success me-2"></i>
                                                        <small>{{ $feature }}</small>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <!-- Actions -->
                                    <div class="d-grid gap-2">
                                        @if ($currentSubscription->isActive())
                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#cancelModal">
                                                <i class="fas fa-times-circle me-1"></i>Cancel Subscription
                                            </button>
                                        @elseif($currentSubscription->isExpired())
                                            <form action="{{ route('trader.subscriptions.renew') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="fas fa-redo me-1"></i>Renew Subscription
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-alt fa-3x text-primary mb-2"></i>
                            <h6>Subscription Period</h6>
                            <h4 class="text-primary">{{ $currentSubscription->plan->duration_days }} Days</h4>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-body text-center">
                            <i class="fas fa-rupee-sign fa-3x text-success mb-2"></i>
                            <h6>Amount Paid</h6>
                            <h4 class="text-success">₹{{ number_format($currentSubscription->amount_paid, 2) }}</h4>
                        </div>
                    </div>

                    @if ($currentSubscription->isActive())
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-3x text-info mb-2"></i>
                                <h6>Days Remaining</h6>
                                <h4 class="text-info">{{ $currentSubscription->daysRemaining() }}</h4>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <!-- No Subscription -->
            <div class="card mb-4">
                <div class="card-body text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Active Subscription</h5>
                    <p class="text-muted mb-4">Subscribe to enable WhatsApp notifications and updates</p>
                    <a href="{{ route('trader.subscriptions.plans') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>View Subscription Plans
                    </a>
                </div>
            </div>
        @endif

        <!-- Subscription History -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>Subscription History
                </h5>
            </div>
            <div class="card-body">
                @if ($subscriptionHistory->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Plan</th>
                                    <th>Start Date</th>
                                    <th>Expiry Date</th>
                                    <th>Duration</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subscriptionHistory as $subscription)
                                    <tr>
                                        <td><strong>{{ $subscription->plan->name }}</strong></td>
                                        <td>{{ $subscription->starts_at->format('d M Y') }}</td>
                                        <td>{{ $subscription->expires_at->format('d M Y') }}</td>
                                        <td>{{ $subscription->plan->duration_days }} days</td>
                                        <td>₹{{ number_format($subscription->amount_paid, 2) }}</td>
                                        <td>
                                            @if ($subscription->isActive())
                                                <span class="badge bg-success">Active</span>
                                            @elseif($subscription->status === 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($subscription->status === 'cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                            @else
                                                <span class="badge bg-secondary">Expired</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('trader.subscriptions.show', $subscription->id) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $subscriptionHistory->links() }}
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">No subscription history</h6>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Cancel Subscription Modal -->
    @if ($currentSubscription && $currentSubscription->isActive())
        <div class="modal fade" id="cancelModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('trader.subscriptions.cancel') }}" method="POST">
                        @csrf
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Cancel Subscription</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Warning:</strong> Your subscription will be cancelled and you will lose access to
                                WhatsApp notifications.
                            </div>

                            <div class="mb-3">
                                <label for="cancellation_reason" class="form-label">Reason for Cancellation <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" rows="3" required
                                    placeholder="Please tell us why you're cancelling..."></textarea>
                            </div>

                            <p class="text-muted small mb-0">
                                Your subscription will remain active until
                                {{ $currentSubscription->expires_at->format('d M Y') }}.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep
                                Subscription</button>
                            <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if (session('success'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast show" role="alert">
                <div class="toast-header bg-success text-white">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong class="me-auto">Success</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">{{ session('success') }}</div>
            </div>
        </div>
    @endif

    @if (session('info'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast show" role="alert">
                <div class="toast-header bg-info text-white">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong class="me-auto">Info</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">{{ session('info') }}</div>
            </div>
        </div>
    @endif
@endsection
