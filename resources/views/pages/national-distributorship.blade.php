@extends('layouts.app')

@section('title', 'National Distributorship - Partner with FarmTradeX')
@section('description',
    'Join FarmTradeX as a national distributor and build a profitable agricultural commodity trading
    business.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item active">National Distributorship</li>
@endsection

@section('content')
    <div class="container py-5">
        <!-- Hero Section -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold text-primary-custom mb-3">National Distributorship Program</h1>
                <p class="lead text-muted mb-4">Partner with India's leading agricultural commodity trading platform and
                    build a successful business</p>
                <div class="row justify-content-center">
                    <div class="col-lg-8 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('images/market.jpeg') }}" alt="Distributorship Opportunity"
                            class="img-fluid rounded shadow w-50">
                    </div>
                </div>
            </div>
        </div>

        <!-- Benefits Section -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="h3 mb-4 text-center">Why Partner with FarmTradeX?</h2>
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card h-100">
                            <div class="text-center mb-3">
                                <i class="bi bi-graph-up-arrow text-success fs-1"></i>
                            </div>
                            <h5>High Growth Potential</h5>
                            <p class="text-muted">Agricultural commodity trading is a multi-billion dollar market with
                                consistent growth opportunities.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card h-100">
                            <div class="text-center mb-3">
                                <i class="bi bi-shield-check text-primary-custom fs-1"></i>
                            </div>
                            <h5>Proven Business Model</h5>
                            <p class="text-muted">Established processes, verified suppliers, and reliable demand ensure
                                sustainable business growth.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card h-100">
                            <div class="text-center mb-3">
                                <i class="bi bi-people-fill text-info fs-1"></i>
                            </div>
                            <h5>Complete Support</h5>
                            <p class="text-muted">Training, marketing support, technology platform, and ongoing business
                                guidance.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card h-100">
                            <div class="text-center mb-3">
                                <i class="bi bi-gear-fill text-warning fs-1"></i>
                            </div>
                            <h5>Technology Platform</h5>
                            <p class="text-muted">Access to advanced trading platform, inventory management, and analytics
                                tools.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card h-100">
                            <div class="text-center mb-3">
                                <i class="bi bi-currency-rupee text-success fs-1"></i>
                            </div>
                            <h5>Attractive Margins</h5>
                            <p class="text-muted">Competitive commission structure with bonus incentives for high-performing
                                distributors.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card h-100">
                            <div class="text-center mb-3">
                                <i class="bi bi-award-fill text-danger fs-1"></i>
                            </div>
                            <h5>Brand Recognition</h5>
                            <p class="text-muted">Associate with a trusted brand in agricultural commodity trading with
                                nationwide presence.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Investment Details -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary-custom text-white text-center">
                        <h3 class="mb-0">Investment & Returns</h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="row text-center">
                            <div class="col-md-4 mb-3">
                                <div class="investment-item">
                                    <h4 class="text-primary-custom">₹5-10 Lakhs</h4>
                                    <p class="text-muted mb-0">Initial Investment</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="investment-item">
                                    <h4 class="text-success">15-25%</h4>
                                    <p class="text-muted mb-0">Annual ROI</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="investment-item">
                                    <h4 class="text-warning">6-12 Months</h4>
                                    <p class="text-muted mb-0">Payback Period</p>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Investment Includes:</h6>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Initial inventory</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Technology setup</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Training & certification</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Marketing materials</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Revenue Streams:</h6>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Trading commissions</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Volume bonuses</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Performance incentives</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Referral earnings</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Eligibility Criteria -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="h3 mb-4 text-center">Eligibility Criteria</h2>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <h6><i class="bi bi-person-check text-primary-custom me-2"></i>Experience</h6>
                                        <p class="text-muted mb-0">2+ years in agricultural business, trading, or related
                                            field</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <h6><i class="bi bi-currency-rupee text-primary-custom me-2"></i>Financial Capacity
                                        </h6>
                                        <p class="text-muted mb-0">Ability to invest ₹5-10 Lakhs and maintain working
                                            capital</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <h6><i class="bi bi-geo-alt text-primary-custom me-2"></i>Location</h6>
                                        <p class="text-muted mb-0">Strategic location with good connectivity and market
                                            access</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <h6><i class="bi bi-building text-primary-custom me-2"></i>Infrastructure</h6>
                                        <p class="text-muted mb-0">Office space, storage facility, and basic technology
                                            setup</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <h6><i class="bi bi-file-text text-primary-custom me-2"></i>Documentation</h6>
                                        <p class="text-muted mb-0">Valid business registration, GST, and other required
                                            licenses</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <h6><i class="bi bi-heart text-primary-custom me-2"></i>Commitment</h6>
                                        <p class="text-muted mb-0">Dedication to business growth and brand values</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Application Process -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="h3 mb-4 text-center">Application Process</h2>
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="process-step text-center">
                            <div class="step-number mb-3">1</div>
                            <h6>Submit Application</h6>
                            <p class="small text-muted">Fill out the distributorship application form</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="process-step text-center">
                            <div class="step-number mb-3">2</div>
                            <h6>Initial Screening</h6>
                            <p class="small text-muted">Our team reviews your application and eligibility</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="process-step text-center">
                            <div class="step-number mb-3">3</div>
                            <h6>Personal Interview</h6>
                            <p class="small text-muted">Face-to-face or virtual meeting with our team</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="process-step text-center">
                            <div class="step-number mb-3">4</div>
                            <h6>Agreement & Launch</h6>
                            <p class="small text-muted">Sign agreement and begin your journey</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Application Form -->
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary-custom text-white">
                        <h3 class="mb-0">Distributorship Application</h3>
                        <small>Start your journey as a FarmTradeX distributor today</small>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('national-distributorship.apply') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <!-- Personal Information -->
                            <h5 class="mb-3">Personal Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">First Name *</label>
                                    <input type="text" class="form-control" id="firstName" name="first_name"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">Last Name *</label>
                                    <input type="text" class="form-control" id="lastName" name="last_name" required>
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

                            <!-- Business Information -->
                            <h5 class="mb-3 mt-4">Business Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="businessName" class="form-label">Business/Company Name *</label>
                                    <input type="text" class="form-control" id="businessName" name="business_name"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="businessType" class="form-label">Business Type *</label>
                                    <select class="form-select" id="businessType" name="business_type" required>
                                        <option value="">Select business type</option>
                                        <option value="proprietorship">Sole Proprietorship</option>
                                        <option value="partnership">Partnership</option>
                                        <option value="private-limited">Private Limited</option>
                                        <option value="llp">LLP</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="gstNumber" class="form-label">GST Number</label>
                                    <input type="text" class="form-control" id="gstNumber" name="gst_number"
                                        placeholder="Enter 15-digit GST number">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="businessExperience" class="form-label">Years of Business Experience
                                        *</label>
                                    <select class="form-select" id="businessExperience" name="business_experience"
                                        required>
                                        <option value="">Select experience</option>
                                        <option value="0-2">0-2 years</option>
                                        <option value="2-5">2-5 years</option>
                                        <option value="5-10">5-10 years</option>
                                        <option value="10+">10+ years</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Location Information -->
                            <h5 class="mb-3 mt-4">Location Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="state" class="form-label">State *</label>
                                    <select class="form-select" id="state" name="state" required>
                                        <option value="">Select state</option>
                                        <option value="andhra-pradesh">Andhra Pradesh</option>
                                        <option value="bihar">Bihar</option>
                                        <option value="gujarat">Gujarat</option>
                                        <option value="haryana">Haryana</option>
                                        <option value="karnataka">Karnataka</option>
                                        <option value="madhya-pradesh">Madhya Pradesh</option>
                                        <option value="maharashtra">Maharashtra</option>
                                        <option value="punjab">Punjab</option>
                                        <option value="rajasthan">Rajasthan</option>
                                        <option value="tamil-nadu">Tamil Nadu</option>
                                        <option value="uttar-pradesh">Uttar Pradesh</option>
                                        <option value="west-bengal">West Bengal</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="city" class="form-label">City *</label>
                                    <input type="text" class="form-control" id="city" name="city" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Business Address *</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                            </div>

                            <!-- Investment & Financial Information -->
                            <h5 class="mb-3 mt-4">Investment Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="investmentCapacity" class="form-label">Investment Capacity *</label>
                                    <select class="form-select" id="investmentCapacity" name="investment_capacity"
                                        required>
                                        <option value="">Select investment range</option>
                                        <option value="5-8-lakh">₹5-8 Lakh</option>
                                        <option value="8-12-lakh">₹8-12 Lakh</option>
                                        <option value="12-20-lakh">₹12-20 Lakh</option>
                                        <option value="20+-lakh">₹20+ Lakh</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="preferredTerritory" class="form-label">Preferred Territory *</label>
                                    <select class="form-select" id="preferredTerritory" name="preferred_territory"
                                        required>
                                        <option value="">Select territory</option>
                                        <option value="district">District Level</option>
                                        <option value="state">State Level</option>
                                        <option value="regional">Regional</option>
                                        <option value="national">National</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div class="mb-3">
                                <label for="motivation" class="form-label">Why do you want to become a FarmTradeX
                                    distributor? *</label>
                                <textarea class="form-control" id="motivation" name="motivation" rows="3" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="additionalInfo" class="form-label">Additional Information</label>
                                <textarea class="form-control" id="additionalInfo" name="additional_info" rows="3"
                                    placeholder="Any other relevant information you'd like to share"></textarea>
                            </div>

                            <!-- Document Upload -->
                            <h5 class="mb-3 mt-4">Documents</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="businessProof" class="form-label">Business Registration Proof</label>
                                    <input type="file" class="form-control" id="businessProof" name="business_proof"
                                        accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">Upload business registration certificate</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="identityProof" class="form-label">Identity Proof</label>
                                    <input type="file" class="form-control" id="identityProof" name="identity_proof"
                                        accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">Upload Aadhar/PAN/Passport</small>
                                </div>
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="agreeTerms" name="agree_terms"
                                    required>
                                <label class="form-check-label" for="agreeTerms">
                                    I agree to the <a href="{{ route('terms.conditions') }}" target="_blank">Terms and
                                        Conditions</a> and
                                    <a href="{{ route('privacy.policy') }}" target="_blank">Privacy Policy</a>
                                </label>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary-custom btn-lg">Submit Application</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .benefit-card {
            padding: 2rem;
            text-align: center;
            border-radius: 10px;
            background: #f8f9fa;
            transition: transform 0.3s ease;
        }

        .benefit-card:hover {
            transform: translateY(-5px);
        }

        .investment-item {
            padding: 1rem;
            border-radius: 8px;
            background: rgba(var(--bs-primary-rgb), 0.05);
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
    </style>
@endsection
