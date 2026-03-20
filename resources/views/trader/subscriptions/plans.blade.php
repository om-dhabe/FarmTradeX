@extends('trader.layouts.app')

@section('title', 'Subscription Plans')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">WhatsApp Subscription Plans</h2>
                <p class="text-muted mb-0">Choose a plan to enable WhatsApp notifications and updates</p>
            </div>
            <div>
                <a href="{{ route('trader.subscriptions.status') }}" class="btn btn-outline-primary">
                    <i class="fas fa-history me-1"></i>My Subscription
                </a>
            </div>
        </div>

        <!-- Current Subscription Alert -->
        @if ($currentSubscription)
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Active Subscription:</strong> {{ $currentSubscription->plan->name }}
                - Expires on {{ $currentSubscription->expires_at->format('d M Y') }}
                ({{ $currentSubscription->daysRemaining() }} days remaining)
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Subscription Plans -->
        @if ($plans->count() > 0)
            <div class="row">
                @foreach ($plans as $plan)
                    <div class="col-md-4 mb-4">
                        <div
                            class="card h-100 {{ $currentSubscription && $currentSubscription->plan->id == $plan->id ? 'border-success' : 'border-primary' }}">
                            <div
                                class="card-header bg-{{ $currentSubscription && $currentSubscription->plan->id == $plan->id ? 'success' : 'primary' }} text-white text-center">
                                <h4 class="mb-0">{{ $plan->name }}</h4>
                                @if ($currentSubscription && $currentSubscription->plan->id == $plan->id)
                                    <small><i class="fas fa-check-circle"></i> Current Plan</small>
                                @endif
                            </div>
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <h2 class="text-primary mb-0">
                                        ₹{{ number_format($plan->price, 2) }}
                                    </h2>
                                    <small class="text-muted">for {{ $plan->duration_days }} days</small>
                                </div>

                                @if ($plan->description)
                                    <p class="text-muted mb-4">{{ $plan->description }}</p>
                                @endif

                                <!-- Features -->
                                @if ($plan->features && count($plan->features) > 0)
                                    <div class="text-start mb-4">
                                        <h6 class="mb-3">Features:</h6>
                                        <ul class="list-unstyled">
                                            @foreach ($plan->features as $feature)
                                                <li class="mb-2">
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    {{ $feature }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Action Button -->
                                @if ($currentSubscription && $currentSubscription->plan->id == $plan->id)
                                    <button class="btn btn-success w-100" disabled>
                                        <i class="fas fa-check-circle me-1"></i>Current Plan
                                    </button>
                                @elseif($currentSubscription)
                                    <a href="{{ route('trader.subscriptions.checkout', $plan->id) }}"
                                        class="btn btn-outline-primary w-100">
                                        <i class="fas fa-arrow-up me-1"></i>Upgrade Plan
                                    </a>
                                @else
                                    <a href="{{ route('trader.subscriptions.checkout', $plan->id) }}"
                                        class="btn btn-primary w-100">
                                        <i class="fas fa-credit-card me-1"></i>Subscribe Now
                                    </a>
                                @endif
                            </div>
                            <div class="card-footer text-center bg-light">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>{{ $plan->duration_days }} days validity
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No subscription plans available</h5>
                    <p class="text-muted">Please check back later for available subscription plans.</p>
                </div>
            </div>
        @endif

        <!-- Benefits Section -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-star me-2"></i>Why Subscribe?
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center mb-3">
                        <i class="fab fa-whatsapp fa-3x text-success mb-2"></i>
                        <h6>WhatsApp Alerts</h6>
                        <p class="text-muted small">Get instant order updates on WhatsApp</p>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <i class="fas fa-bell fa-3x text-primary mb-2"></i>
                        <h6>Real-time Notifications</h6>
                        <p class="text-muted small">Never miss important updates</p>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <i class="fas fa-chart-line fa-3x text-info mb-2"></i>
                        <h6>Sales Updates</h6>
                        <p class="text-muted small">Track your sales performance</p>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <i class="fas fa-headset fa-3x text-warning mb-2"></i>
                        <h6>Priority Support</h6>
                        <p class="text-muted small">Get faster customer support</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-question-circle me-2"></i>Frequently Asked Questions
                </h5>
            </div>
            <div class="card-body">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq1">
                                How do I activate my subscription?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Click on "Subscribe Now" for your preferred plan, complete the payment process, and your
                                subscription will be activated immediately for online payments. For offline payments, admin
                                verification is required.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq2">
                                Can I cancel my subscription?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, you can cancel your subscription anytime from the "My Subscription" page. The
                                subscription will remain active until the expiry date.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq3">
                                What happens when my subscription expires?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                WhatsApp notifications will stop after expiry. You can renew your subscription anytime to
                                continue receiving updates.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
