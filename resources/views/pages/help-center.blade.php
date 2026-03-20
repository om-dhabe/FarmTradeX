@extends('layouts.app')

@section('title', 'Help Center - FarmTradeX Support')
@section('description', 'Get help and support for using FarmTradeX agricultural commodity trading platform.')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">Help Center</li>
@endsection

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary-custom mb-3">Help Center</h1>
            <p class="lead text-muted mb-4">Find answers to your questions or get in touch with our support team</p>

            <!-- Search Box -->
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="input-group mb-4">
                        <input type="text" class="form-control form-control-lg" id="helpSearch"
                            placeholder="Search for help articles...">
                        <button class="btn btn-primary-custom" type="button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Help Categories -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="h3 mb-4 text-center">Popular Topics</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="help-category-card h-100">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-plus text-primary-custom fs-1"></i>
                        </div>
                        <h5>Account & Registration</h5>
                        <p class="text-muted mb-3">Learn how to create and manage your account</p>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-decoration-none">How to register as a trader</a></li>
                            <li><a href="#" class="text-decoration-none">Profile verification process</a></li>
                            <li><a href="#" class="text-decoration-none">Password reset</a></li>
                            <li><a href="#" class="text-decoration-none">Account settings</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="help-category-card h-100">
                        <div class="text-center mb-3">
                            <i class="bi bi-list-check text-success fs-1"></i>
                        </div>
                        <h5>Trading & Orders</h5>
                        <p class="text-muted mb-3">Everything about buying and selling commodities</p>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-decoration-none">How to place an order</a></li>
                            <li><a href="#" class="text-decoration-none">Order tracking</a></li>
                            <li><a href="#" class="text-decoration-none">Cancellation policy</a></li>
                            <li><a href="#" class="text-decoration-none">Quality assurance</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="help-category-card h-100">
                        <div class="text-center mb-3">
                            <i class="bi bi-credit-card text-warning fs-1"></i>
                        </div>
                        <h5>Payments & Billing</h5>
                        <p class="text-muted mb-3">Payment methods, invoices, and refunds</p>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-decoration-none">Payment methods</a></li>
                            <li><a href="#" class="text-decoration-none">Invoice download</a></li>
                            <li><a href="#" class="text-decoration-none">Refund process</a></li>
                            <li><a href="#" class="text-decoration-none">Transaction history</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="help-category-card h-100">
                        <div class="text-center mb-3">
                            <i class="bi bi-truck text-info fs-1"></i>
                        </div>
                        <h5>Shipping & Delivery</h5>
                        <p class="text-muted mb-3">Logistics, delivery tracking, and shipping policies</p>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-decoration-none">Delivery timeframes</a></li>
                            <li><a href="#" class="text-decoration-none">Shipping charges</a></li>
                            <li><a href="#" class="text-decoration-none">Track your shipment</a></li>
                            <li><a href="#" class="text-decoration-none">Delivery issues</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="help-category-card h-100">
                        <div class="text-center mb-3">
                            <i class="bi bi-shield-check text-danger fs-1"></i>
                        </div>
                        <h5>Security & Privacy</h5>
                        <p class="text-muted mb-3">Account security and data protection</p>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-decoration-none">Account security tips</a></li>
                            <li><a href="#" class="text-decoration-none">Privacy settings</a></li>
                            <li><a href="#" class="text-decoration-none">Report suspicious activity</a></li>
                            <li><a href="#" class="text-decoration-none">Data usage policy</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="help-category-card h-100">
                        <div class="text-center mb-3">
                            <i class="bi bi-tools text-secondary fs-1"></i>
                        </div>
                        <h5>Technical Support</h5>
                        <p class="text-muted mb-3">Platform issues and technical assistance</p>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-decoration-none">Browser compatibility</a></li>
                            <li><a href="#" class="text-decoration-none">Mobile app issues</a></li>
                            <li><a href="#" class="text-decoration-none">System requirements</a></li>
                            <li><a href="#" class="text-decoration-none">Report a bug</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Support -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body p-5 text-center">
                    <h3 class="mb-4">Still Need Help?</h3>
                    <p class="text-muted mb-4">Can't find what you're looking for? Our support team is here to help you.
                    </p>
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="contact-option">
                                <i class="bi bi-chat-dots text-primary-custom fs-2 mb-2"></i>
                                <h6>Live Chat</h6>
                                <p class="text-muted small mb-3">Get instant help from our support team</p>
                                <button class="btn btn-primary-custom btn-sm">Start Chat</button>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="contact-option">
                                <i class="bi bi-envelope text-success fs-2 mb-2"></i>
                                <h6>Email Support</h6>
                                <p class="text-muted small mb-3">Send us an email for detailed assistance</p>
                                <a href="mailto:support@farmtradex.com" class="btn btn-success btn-sm">Send Email</a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="contact-option">
                                <i class="bi bi-telephone text-warning fs-2 mb-2"></i>
                                <h6>Phone Support</h6>
                                <p class="text-muted small mb-3">Call us for urgent support needs</p>
                                <a href="tel:+919876543210" class="btn btn-warning btn-sm">Call Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Support Ticket Form -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary-custom text-white">
                    <h3 class="mb-0">Submit a Support Ticket</h3>
                    <small>Describe your issue and we'll get back to you soon</small>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('help-center.ticket') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">Issue Category *</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Select category</option>
                                    <option value="account">Account & Registration</option>
                                    <option value="trading">Trading & Orders</option>
                                    <option value="payment">Payments & Billing</option>
                                    <option value="shipping">Shipping & Delivery</option>
                                    <option value="technical">Technical Issues</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="priority" class="form-label">Priority *</label>
                                <select class="form-select" id="priority" name="priority" required>
                                    <option value="">Select priority</option>
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="orderNumber" class="form-label">Order Number (if applicable)</label>
                                <input type="text" class="form-control" id="orderNumber" name="order_number"
                                    placeholder="e.g., ORD123456">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject *</label>
                            <input type="text" class="form-control" id="subject" name="subject"
                                placeholder="Brief description of your issue" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Detailed Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="5"
                                placeholder="Please provide as much detail as possible about your issue"
                                required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="attachment" class="form-label">Attachment (Optional)</label>
                            <input type="file" class="form-control" id="attachment" name="attachment"
                                accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            <small class="form-text text-muted">Supported formats: JPG, PNG, PDF, DOC, DOCX (Max
                                5MB)</small>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary-custom btn-lg">Submit Ticket</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .help-category-card {
        padding: 2rem;
        border-radius: 10px;
        background: white;
        border: 1px solid #e9ecef;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .help-category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .help-category-card ul li {
        padding: 0.25rem 0;
    }

    .help-category-card ul li a {
        color: #6c757d;
        transition: color 0.3s ease;
    }

    .help-category-card ul li a:hover {
        color: var(--primary-color);
    }

    .contact-option {
        padding: 1.5rem;
        border-radius: 8px;
        background: white;
        border: 1px solid #e9ecef;
        transition: transform 0.3s ease;
    }

    .contact-option:hover {
        transform: translateY(-2px);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('helpSearch');

        searchInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    // Implement search functionality here
                    console.log('Searching for:', searchTerm);
                    // You could filter the help articles or redirect to a search results page
                }
            }
        });
    });
</script>
@endsection