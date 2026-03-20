@extends('layouts.app')

@section('title', 'Import Export Services - FarmTradeX')
@section('description', 'Professional import and export services for agricultural commodities. Connect with global
markets through FarmTradeX.')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">Import Export</li>
@endsection

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary-custom mb-3">Import Export Services</h1>
            <p class="lead text-muted mb-4">Connect Indian agriculture with global markets through our comprehensive
                import-export solutions</p>
        </div>
    </div>

    <!-- Services Overview -->
    <div class="row mb-5">
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-box-arrow-up-right text-primary-custom fs-1 me-3"></i>
                        <h3 class="mb-0">Export Services</h3>
                    </div>
                    <p class="text-muted mb-4">Help Indian farmers and traders reach international markets with premium
                        agricultural products.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Global market access</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Quality certification</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Documentation support</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Logistics coordination</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Payment facilitation</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-box-arrow-in-down text-success fs-1 me-3"></i>
                        <h3 class="mb-0">Import Services</h3>
                    </div>
                    <p class="text-muted mb-4">Source quality agricultural products from international markets for
                        Indian businesses.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Supplier verification</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Quality assurance</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Customs clearance</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Competitive pricing</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Timely delivery</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Categories -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="h3 mb-4 text-center">Product Categories</h2>
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="text-center">
                        <div class="category-icon mb-3">
                            <i class="bi bi-wheat text-warning fs-1"></i>
                        </div>
                        <h5>Grains & Cereals</h5>
                        <p class="text-muted small">Rice, Wheat, Corn, Barley, Millets</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="text-center">
                        <div class="category-icon mb-3">
                            <i class="bi bi-flower1 text-success fs-1"></i>
                        </div>
                        <h5>Pulses</h5>
                        <p class="text-muted small">Lentils, Chickpeas, Black Gram, Green Gram</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="text-center">
                        <div class="category-icon mb-3">
                            <i class="bi bi-droplet text-info fs-1"></i>
                        </div>
                        <h5>Spices & Oils</h5>
                        <p class="text-muted small">Turmeric, Cumin, Mustard Oil, Sesame Oil</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="text-center">
                        <div class="category-icon mb-3">
                            <i class="bi bi-apple text-danger fs-1"></i>
                        </div>
                        <h5>Fresh Produce</h5>
                        <p class="text-muted small">Fruits, Vegetables, Herbs, Fresh Items</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Process Steps -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="h3 mb-4 text-center">How It Works</h2>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-step text-center">
                        <div class="step-number mb-3">1</div>
                        <h5>Submit Inquiry</h5>
                        <p class="text-muted">Fill out our detailed inquiry form with your requirements</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-step text-center">
                        <div class="step-number mb-3">2</div>
                        <h5>Market Analysis</h5>
                        <p class="text-muted">Our experts analyze market opportunities and provide quotations</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-step text-center">
                        <div class="step-number mb-3">3</div>
                        <h5>Documentation</h5>
                        <p class="text-muted">Complete all necessary paperwork and compliance requirements</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-step text-center">
                        <div class="step-number mb-3">4</div>
                        <h5>Execution</h5>
                        <p class="text-muted">Handle logistics, quality checks, and delivery coordination</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inquiry Form -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary-custom text-white">
                    <h3 class="mb-0">Import/Export Inquiry</h3>
                    <small>Tell us about your requirements and we'll get back to you within 24 hours</small>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('import-export.inquiry') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="companyName" class="form-label">Company Name *</label>
                                <input type="text" class="form-control" id="companyName" name="company_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="contactPerson" class="form-label">Contact Person *</label>
                                <input type="text" class="form-control" id="contactPerson" name="contact_person"
                                    required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="serviceType" class="form-label">Service Type *</label>
                                <select class="form-select" id="serviceType" name="service_type" required>
                                    <option value="">Select service</option>
                                    <option value="export">Export</option>
                                    <option value="import">Import</option>
                                    <option value="both">Both Import & Export</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="productCategory" class="form-label">Product Category *</label>
                                <select class="form-select" id="productCategory" name="product_category" required>
                                    <option value="">Select category</option>
                                    <option value="grains-cereals">Grains & Cereals</option>
                                    <option value="pulses">Pulses</option>
                                    <option value="spices-oils">Spices & Oils</option>
                                    <option value="fresh-produce">Fresh Produce</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="productDetails" class="form-label">Product Details *</label>
                            <textarea class="form-control" id="productDetails" name="product_details" rows="3"
                                placeholder="Please specify the products you want to import/export" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label">Quantity Required</label>
                                <input type="text" class="form-control" id="quantity" name="quantity"
                                    placeholder="e.g., 100 MT, 50 containers">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="targetCountries" class="form-label">Target Countries</label>
                                <input type="text" class="form-control" id="targetCountries" name="target_countries"
                                    placeholder="e.g., USA, UAE, Bangladesh">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="timeline" class="form-label">Timeline</label>
                                <select class="form-select" id="timeline" name="timeline">
                                    <option value="">Select timeline</option>
                                    <option value="immediate">Immediate (within 1 month)</option>
                                    <option value="short-term">Short term (1-3 months)</option>
                                    <option value="medium-term">Medium term (3-6 months)</option>
                                    <option value="long-term">Long term (6+ months)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="budget" class="form-label">Budget Range</label>
                                <select class="form-select" id="budget" name="budget">
                                    <option value="">Select budget range</option>
                                    <option value="under-1-lakh">Under ₹1 Lakh</option>
                                    <option value="1-5-lakh">₹1-5 Lakh</option>
                                    <option value="5-10-lakh">₹5-10 Lakh</option>
                                    <option value="10-50-lakh">₹10-50 Lakh</option>
                                    <option value="above-50-lakh">Above ₹50 Lakh</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="additionalInfo" class="form-label">Additional Information</label>
                            <textarea class="form-control" id="additionalInfo" name="additional_info" rows="3"
                                placeholder="Any specific requirements, certifications needed, or other details"></textarea>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="agreeTerms" name="agree_terms" required>
                            <label class="form-check-label" for="agreeTerms">
                                I agree to the <a href="{{ route('terms.conditions') }}" target="_blank">Terms
                                    and
                                    Conditions</a> and
                                <a href="{{ route('privacy.policy') }}" target="_blank">Privacy Policy</a>
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary-custom btn-lg">Submit Inquiry</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .category-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(var(--bs-primary-rgb), 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .process-step .step-number {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: var(--primary-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: bold;
        margin: 0 auto;
    }

    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection