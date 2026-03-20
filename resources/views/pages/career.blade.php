@extends('layouts.app')

@section('title', 'Careers - Join Our Team at FarmTradeX')
@section('description', 'Explore career opportunities at FarmTradeX and join us in revolutionizing agricultural commodity
trading.')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">Careers</li>
@endsection

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary-custom mb-3">Join Our Mission</h1>
            <p class="lead text-muted mb-4">Help us revolutionize agricultural commodity trading and empower farmers
                across India</p>
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <i class="bi bi-people-fill text-primary-custom fs-1 mb-3"></i>
                        <h4>Diverse Team</h4>
                        <p>Work with talented professionals from various backgrounds</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <i class="bi bi-graph-up-arrow text-success fs-1 mb-3"></i>
                        <h4>Growth Opportunity</h4>
                        <p>Accelerate your career in a fast-growing agritech company</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <i class="bi bi-heart-fill text-danger fs-1 mb-3"></i>
                        <h4>Purpose-Driven</h4>
                        <p>Make a meaningful impact on millions of farmers' lives</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Openings -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="h3 mb-4">Current Openings</h2>
            <div class="row">
                <!-- Software Developer -->
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Full Stack Developer</h5>
                            <p class="text-muted mb-2">
                                <i class="bi bi-geo-alt me-1"></i>Mumbai, Maharashtra
                                <span class="ms-3"><i class="bi bi-clock me-1"></i>Full-time</span>
                            </p>
                            <p class="card-text">Join our engineering team to build scalable solutions for agricultural
                                commodity trading platform.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle text-success me-2"></i>Laravel, PHP, JavaScript</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>3+ years experience</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>API development</li>
                            </ul>
                            <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#applyModal"
                                data-position="Full Stack Developer">Apply Now</button>
                        </div>
                    </div>
                </div>

                <!-- Product Manager -->
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Product Manager</h5>
                            <p class="text-muted mb-2">
                                <i class="bi bi-geo-alt me-1"></i>Mumbai, Maharashtra
                                <span class="ms-3"><i class="bi bi-clock me-1"></i>Full-time</span>
                            </p>
                            <p class="card-text">Lead product strategy and development for our agricultural trading
                                platform.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle text-success me-2"></i>Product management experience
                                </li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Agritech background preferred
                                </li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Data-driven approach</li>
                            </ul>
                            <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#applyModal"
                                data-position="Product Manager">Apply Now</button>
                        </div>
                    </div>
                </div>

                <!-- Sales Executive -->
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Sales Executive</h5>
                            <p class="text-muted mb-2">
                                <i class="bi bi-geo-alt me-1"></i>Multiple Locations
                                <span class="ms-3"><i class="bi bi-clock me-1"></i>Full-time</span>
                            </p>
                            <p class="card-text">Drive business growth by onboarding farmers and traders to our
                                platform.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle text-success me-2"></i>B2B sales experience</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Regional language skills</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Field work flexibility</li>
                            </ul>
                            <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#applyModal"
                                data-position="Sales Executive">Apply Now</button>
                        </div>
                    </div>
                </div>

                <!-- Marketing Specialist -->
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Digital Marketing Specialist</h5>
                            <p class="text-muted mb-2">
                                <i class="bi bi-geo-alt me-1"></i>Mumbai, Maharashtra
                                <span class="ms-3"><i class="bi bi-clock me-1"></i>Full-time</span>
                            </p>
                            <p class="card-text">Create and execute digital marketing strategies to reach farmers and
                                traders.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle text-success me-2"></i>Digital marketing expertise</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Social media management</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Content creation skills</li>
                            </ul>
                            <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#applyModal"
                                data-position="Digital Marketing Specialist">Apply Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Company Culture -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="h3 mb-4">Why Work With Us?</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="d-flex">
                        <i class="bi bi-trophy text-warning fs-3 me-3"></i>
                        <div>
                            <h5>Competitive Benefits</h5>
                            <p>Comprehensive health insurance, performance bonuses, and employee stock options.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="d-flex">
                        <i class="bi bi-mortarboard text-info fs-3 me-3"></i>
                        <div>
                            <h5>Learning & Development</h5>
                            <p>Regular training, conference attendance, and skill development programs.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="d-flex">
                        <i class="bi bi-house text-success fs-3 me-3"></i>
                        <div>
                            <h5>Work-Life Balance</h5>
                            <p>Flexible working hours, remote work options, and generous vacation policy.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="d-flex">
                        <i class="bi bi-globe text-primary fs-3 me-3"></i>
                        <div>
                            <h5>Global Impact</h5>
                            <p>Work on technology that improves livelihoods of farmers across India.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Application Process -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4">Application Process</h3>
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <div class="process-step">
                                <div class="step-number">1</div>
                                <h6>Apply Online</h6>
                                <p class="small text-muted">Submit your application through our portal</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="process-step">
                                <div class="step-number">2</div>
                                <h6>Initial Screening</h6>
                                <p class="small text-muted">HR team reviews your profile</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="process-step">
                                <div class="step-number">3</div>
                                <h6>Interviews</h6>
                                <p class="small text-muted">Technical and cultural fit assessment</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="process-step">
                                <div class="step-number">4</div>
                                <h6>Welcome Aboard</h6>
                                <p class="small text-muted">Join our mission to transform agriculture</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Application Modal -->
<div class="modal fade" id="applyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Apply for Position</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('career.apply') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="position" id="applicationPosition">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="firstName" class="form-label">First Name *</label>
                            <input type="text" class="form-control" id="firstName" name="first_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="lastName" class="form-label">Last Name *</label>
                            <input type="text" class="form-control" id="lastName" name="last_name" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="experience" class="form-label">Years of Experience *</label>
                        <select class="form-select" id="experience" name="experience" required>
                            <option value="">Select experience</option>
                            <option value="0-1">0-1 years</option>
                            <option value="2-3">2-3 years</option>
                            <option value="4-5">4-5 years</option>
                            <option value="6-10">6-10 years</option>
                            <option value="10+">10+ years</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="resume" class="form-label">Resume (PDF only) *</label>
                        <input type="file" class="form-control" id="resume" name="resume" accept=".pdf" required>
                    </div>

                    <div class="mb-3">
                        <label for="coverLetter" class="form-label">Cover Letter</label>
                        <textarea class="form-control" id="coverLetter" name="cover_letter" rows="4"
                            placeholder="Tell us why you're interested in this position..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="linkedinProfile" class="form-label">LinkedIn Profile</label>
                        <input type="url" class="form-control" id="linkedinProfile" name="linkedin_profile"
                            placeholder="https://linkedin.com/in/yourprofile">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .feature-card {
        padding: 2rem;
        text-align: center;
        border-radius: 10px;
        transition: transform 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-5px);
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
        margin: 0 auto 1rem;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const applyModal = document.getElementById('applyModal');
        const positionInput = document.getElementById('applicationPosition');

        applyModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const position = button.getAttribute('data-position');
            positionInput.value = position;

            const modalTitle = applyModal.querySelector('.modal-title');
            modalTitle.textContent = `Apply for ${position}`;
        });
    });
</script>
@endsection