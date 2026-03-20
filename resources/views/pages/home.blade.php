@extends('layouts.app')

@section('title', 'FarmTradeX - Agricultural Trading Platform')
@section('description',
    'Welcome to FarmTradeX, India\'s premier agricultural commodity trading platform connecting
    farmers, traders, and buyers for transparent and efficient agricultural commerce.')

    @push('styles')
        <style>
            .hero-section {
                background: linear-gradient(135deg, rgba(34, 197, 94, 0.9) 0%, rgba(22, 163, 74, 0.9) 100%),
                    url('https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
                background-size: cover;
                background-position: center;
                color: white;
                padding: 8rem 0 6rem;
                text-align: center;
            }

            .feature-card {
                border: none;
                border-radius: 1rem;
                padding: 2rem;
                text-align: center;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                height: 100%;
            }

            .feature-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .feature-icon {
                width: 80px;
                height: 80px;
                background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1.5rem;
                font-size: 2rem;
                color: white;
            }

            .stats-section {
                background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
                padding: 4rem 0;
            }

            .stat-item {
                text-align: center;
                padding: 2rem;
            }

            .stat-number {
                font-size: 3rem;
                font-weight: 700;
                color: var(--primary-color);
                display: block;
            }

            .stat-label {
                color: #64748b;
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                font-size: 0.9rem;
            }

            .cta-section {
                background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
                color: white;
                padding: 6rem 0;
                text-align: center;
            }

            .btn-cta {
                background: white;
                color: var(--primary-color);
                border: none;
                border-radius: 0.5rem;
                padding: 1rem 2rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                transition: all 0.3s ease;
                margin: 0 0.5rem;
            }

            .btn-cta:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
                color: var(--primary-color);
            }

            .category-item {
                background: white;
                border-radius: 1rem;
                padding: 1.5rem;
                text-align: center;
                border: 2px solid #f1f5f9;
                transition: all 0.3s ease;
                text-decoration: none;
                color: inherit;
                display: block;
            }

            .category-item:hover {
                border-color: var(--primary-color);
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(34, 197, 94, 0.1);
                color: inherit;
                text-decoration: none;
            }

            .category-icon {
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1rem;
                font-size: 1.5rem;
                color: white;
            }

            /* Mobile Responsive Styles */
            @media (max-width: 768px) {
                .hero-section {
                    padding: 4rem 0 3rem;
                }

                .hero-section h1 {
                    font-size: 2.5rem;
                }

                .hero-section .lead {
                    font-size: 1.1rem;
                }

                .feature-card {
                    padding: 1.5rem;
                    margin-bottom: 1rem;
                }

                .feature-icon {
                    width: 60px;
                    height: 60px;
                    font-size: 1.5rem;
                    margin-bottom: 1rem;
                }

                .stats-section {
                    padding: 2rem 0;
                }

                .stat-item {
                    padding: 1rem;
                }

                .stat-number {
                    font-size: 2rem;
                }

                .cta-section {
                    padding: 3rem 0;
                }

                .btn-cta {
                    padding: 0.75rem 1.5rem;
                    font-size: 0.9rem;
                    margin: 0.25rem;
                }

                .category-item {
                    padding: 1rem;
                    margin-bottom: 1rem;
                }

                .category-icon {
                    width: 50px;
                    height: 50px;
                    font-size: 1.25rem;
                }
            }

            @media (max-width: 576px) {
                .hero-section {
                    padding: 3rem 0 2rem;
                }

                .hero-section h1 {
                    font-size: 2rem;
                }

                .hero-section .lead {
                    font-size: 1rem;
                }

                .display-5 {
                    font-size: 2rem;
                }

                .stat-number {
                    font-size: 1.5rem;
                }

                .btn-cta {
                    width: 100%;
                    margin: 0.5rem 0;
                }
            }
        </style>
    @endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Welcome to FarmTradeX</h1>
                    <p class="lead mb-5">India's premier agricultural commodity trading platform connecting farmers,
                        traders, and buyers for transparent and efficient agricultural commerce.</p>

                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-cta">
                                <i class="bi bi-person-plus me-2"></i>
                                Start Trading
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Sign In
                            </a>
                        @else
                            <a href="{{ route('trader.dashboard') }}" class="btn btn-cta">
                                <i class="bi bi-speedometer2 me-2"></i>
                                Go to Trader Panel
                            </a>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-light">
                                <i class="bi bi-box me-2"></i>
                                Browse Products
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold mb-3">Why Choose FarmTradeX?</h2>
                    <p class="lead text-muted">Experience the future of agricultural trading with our comprehensive platform
                        designed for modern commerce.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Secure Trading</h4>
                        <p class="text-muted">End-to-end encrypted transactions with secure payment gateways and verified
                            trader profiles for safe trading experience.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Real-time Prices</h4>
                        <p class="text-muted">Get live market prices and trends for all agricultural commodities with
                            detailed analytics and price forecasting.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Trusted Network</h4>
                        <p class="text-muted">Connect with verified farmers, traders, and buyers across India in a trusted
                            and transparent marketplace.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Logistics Support</h4>
                        <p class="text-muted">Integrated logistics and transportation solutions to ensure timely delivery of
                            your agricultural commodities.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-credit-card"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Easy Payments</h4>
                        <p class="text-muted">Multiple payment options including UPI, bank transfers, and digital wallets
                            for convenient transactions.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h4 class="fw-bold mb-3">24/7 Support</h4>
                        <p class="text-muted">Round-the-clock customer support to assist you with all your trading needs and
                            queries.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">10,000+</span>
                        <span class="stat-label">Registered Traders</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">50,000+</span>
                        <span class="stat-label">Successful Trades</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Products Available</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">28</span>
                        <span class="stat-label">States Covered</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold mb-3">Popular Categories</h2>
                    <p class="lead text-muted">Explore our wide range of agricultural commodities available for trading.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <a href="#" class="category-item">
                        <div class="category-icon">
                            <i class="bi bi-moisture"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Grains & Cereals</h5>
                        <p class="text-muted mb-0">Rice, Wheat, Corn, Barley</p>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6">
                    <a href="#" class="category-item">
                        <div class="category-icon">
                            <i class="bi bi-egg"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Pulses & Legumes</h5>
                        <p class="text-muted mb-0">Lentils, Chickpeas, Beans</p>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6">
                    <a href="#" class="category-item">
                        <div class="category-icon">
                            <i class="bi bi-flower1"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Spices</h5>
                        <p class="text-muted mb-0">Turmeric, Chili, Coriander</p>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6">
                    <a href="#" class="category-item">
                        <div class="category-icon">
                            <i class="bi bi-tree"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Vegetables</h5>
                        <p class="text-muted mb-0">Onions, Potatoes, Tomatoes</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="display-5 fw-bold mb-4">Ready to Start Trading?</h2>
                    <p class="lead mb-5">Join thousands of farmers, traders, and buyers who trust FarmTradeX for their
                        agricultural commodity trading needs.</p>

                    @guest
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="{{ route('register') }}" class="btn btn-cta">
                                <i class="bi bi-person-plus me-2"></i>
                                Register Now
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Sign In
                            </a>
                        </div>
                    @else
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="{{ route('products.index') }}" class="btn btn-cta">
                                <i class="bi bi-box me-2"></i>
                                Browse Products
                            </a>
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-light">
                                <i class="bi bi-tags me-2"></i>
                                View Categories
                            </a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Counter animation for stats
        document.addEventListener('DOMContentLoaded', function() {
            const stats = document.querySelectorAll('.stat-number');

            const animateCounter = (element) => {
                const target = parseInt(element.textContent.replace(/\D/g, ''));
                const increment = target / 50;
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }

                    const suffix = element.textContent.includes('+') ? '+' : '';
                    element.textContent = Math.floor(current).toLocaleString() + suffix;
                }, 40);
            };

            // Intersection Observer for triggering animation
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            });

            stats.forEach(stat => observer.observe(stat));
        });
    </script>
@endpush
