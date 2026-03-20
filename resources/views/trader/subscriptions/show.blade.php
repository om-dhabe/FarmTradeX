@extends('trader.layouts.app')

@section('title', 'Subscription Details')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Subscription Details</h2>
                <p class="text-muted mb-0">View subscription information</p>
            </div>
            <div>
                <a href="{{ route('trader.subscriptions.status') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-file-invoice me-2"></i>Subscription Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Plan Name:</strong>
                                <p class="text-primary fs-5">{{ $subscription->plan->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Status:</strong>
                                <p>
                                    @if ($subscription->isActive())
                                        <span class="badge bg-success fs-6">Active</span>
                                    @elseif($subscription->status === 'pending')
                                        <span class="badge bg-warning fs-6">Pending</span>
                                    @elseif($subscription->status === 'cancelled')
                                        <span class="badge bg-danger fs-6">Cancelled</span>
                                    @else
                                        <span class="badge bg-secondary fs-6">Expired</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Start Date:</strong>
                                <p>{{ $subscription->starts_at->format('d M Y, h:i A') }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Expiry Date:</strong>
                                <p>{{ $subscription->expires_at->format('d M Y, h:i A') }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Duration:</strong>
                                <p>{{ $subscription->plan->duration_days }} days</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Amount Paid:</strong>
                                <p class="text-success fs-5">₹{{ number_format($subscription->amount_paid, 2) }}</p>
                            </div>
                        </div>

                        @if ($subscription->payment_reference)
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <strong>Payment Reference:</strong>
                                    <p>{{ $subscription->payment_reference }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($subscription->cancelled_at)
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="alert alert-danger">
                                        <strong><i class="fas fa-times-circle me-2"></i>Cancelled on
                                            {{ $subscription->cancelled_at->format('d M Y, h:i A') }}</strong>
                                        @if ($subscription->cancellation_reason)
                                            <p class="mb-0 mt-2"><strong>Reason:</strong>
                                                {{ $subscription->cancellation_reason }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($subscription->plan->description)
                            <div class="row">
                                <div class="col-md-12">
                                    <strong>Plan Description:</strong>
                                    <p>{{ $subscription->plan->description }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Features -->
                @if ($subscription->plan->features && count($subscription->plan->features) > 0)
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-list-check me-2"></i>Included Features
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                @foreach ($subscription->plan->features as $feature)
                                    <li class="mb-2">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>Quick Info
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>Subscription ID:</strong>
                            <p>#{{ $subscription->id }}</p>
                        </div>

                        <div class="mb-3">
                            <strong>Created:</strong>
                            <p>{{ $subscription->created_at->format('d M Y, h:i A') }}</p>
                        </div>

                        @if ($subscription->isActive())
                            <div class="mb-3">
                                <strong>Days Remaining:</strong>
                                <p><span class="badge bg-success">{{ $subscription->daysRemaining() }} days</span></p>
                            </div>
                        @endif

                        @if ($subscription->updated_at != $subscription->created_at)
                            <div class="mb-3">
                                <strong>Last Updated:</strong>
                                <p>{{ $subscription->updated_at->format('d M Y, h:i A') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
