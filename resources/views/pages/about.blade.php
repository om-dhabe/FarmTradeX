@extends('layouts.app')

@section('title', 'About Us - FarmTradeX')
@section('description',
    'Learn about FarmTradeX - Today Trans Secure Pvt. Ltd., India\'s leading agricultural commodity
    trading platform for B2B wholesale trading.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item active">About Us</li>
@endsection

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <h1 class="display-4 fw-bold text-center mb-5 text-primary-custom">About FarmTradeX</h1>
            </div>
        </div>

        <!-- Company Introduction -->
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto">
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body p-5">
                        <h2 class="h3 mb-4 text-primary-custom">Today Trans Secure Pvt. Ltd.</h2>
                        <p class="lead text-justify">
                            As Directors of Today Trans Secure Pvt. Ltd., Nilesh Pandurang Teli & Neha Nilesh Teli are firm
                            to translate their dream into reality. This company is an online business marketplace for the
                            trading of agricultural and agro processed commodities and deals into wholesale market for the
                            B2B segment. Due to having national distributorship within India, it can export and import
                            commodities from any country of the world with ease.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Services for Buyers and Suppliers -->
        <div class="row mb-5  justify-content-center">
            <div class="col-lg-5 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-list-check text-success fs-1 me-3"></i>
                            <h3 class="mb-0 text-success">For Buyers</h3>
                        </div>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Convenience of getting
                                connected with the sellers anytime, anywhere</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Wider market reach for
                                range of products and suppliers</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Safe payment options</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Safety and security in
                                all
                                respects</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Quality assurance and
                                verification</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-shop text-primary-custom fs-1 me-3"></i>
                            <h3 class="mb-0 text-primary-custom">For Suppliers</h3>
                        </div>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Improved business
                                visibility</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Access to large
                                number of buyer enquiries</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Increased
                                credibility for your brand</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Easy Lead
                                Management
                                System</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Instant payment
                                gateways</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Our Approach -->
        <div class="row mb-5  justify-content-center">
            <div class="col-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <h2 class="h3 mb-4 text-center text-primary-custom">Our Business Model</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="text-justify">
                                    Based in Goa, India, Today Trans Secure Pvt. Ltd. enjoys immense support of regional
                                    traders and especially farmer clusters to represent them in the national as well as
                                    international markets. Being a facilitator in this B2B segment, we charge 2% brokerage
                                    on sale in India, and only the seller of the commodity pays the brokerage.
                                </p>
                                <p class="text-justify">
                                    For international markets, brokerage percentage is 3%, which is minimum in the industry.
                                    We are just a facilitator of the transactions done. The whole responsibility of the
                                    quality of products and services lies with the supplier of the respective commodities.
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="text-justify">
                                    We take the entire funds under specific transactions for which an invoice is raised and
                                    the same is remitted to the seller's account on the successful fulfillment of orders. To
                                    ensure safety and security of buyer's money, we have undertaken confidence developing
                                    measure called <strong>TODAY TRANS SECURE</strong> and stick to that.
                                </p>
                                <p class="text-justify">
                                    Up-to-date inventory of commodities with fluctuating market prices will always attract
                                    every interested trader worldwide to our platform.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Our Promise -->
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto">
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body p-5">
                        <h2 class="h3 mb-4 text-center text-primary-custom">Our Promise</h2>
                        <p class="text-justify mb-3">
                            What we offer on our website is a free trading account to the traders for registration/inventory
                            of commodities and business profiles through providing them their individual independent
                            dashboard, collection of payment from the buyers, and remittance of payment to the sellers.
                        </p>
                        <p class="text-justify mb-3">
                            We are a one-stop platform for all trading communities. Transparency in the service makes us
                            popular amongst even competitors. Any commodity submitted by trader listing would have certain
                            time of validity and thereafter our system will remove such listings automatically until listed
                            again.
                        </p>
                        <p class="text-justify mb-0">
                            We hope this marketplace for online business to trade in the agricultural and agro processed
                            commodities in wholesale for B2B segment will be of interest to the trading community on a
                            larger scale. We promise to add more features on our website in order to streamline every aspect
                            of the business. Every trader associated with this platform will experience a unique as well as
                            comfortable environment.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leadership -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="h3 mb-4 text-center text-primary-custom">Leadership</h2>
                <div class="row justify-content-center">
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm text-center">
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <i class="bi bi-person-circle text-primary-custom" style="font-size: 4rem;"></i>
                                </div>
                                <h5 class="card-title">Nilesh Pandurang Teli</h5>
                                <p class="text-muted">Director</p>
                                <p class="card-text">Visionary leader driving the transformation of agricultural commodity
                                    trading in India.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm text-center">
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <i class="bi bi-person-circle text-primary-custom" style="font-size: 4rem;"></i>
                                </div>
                                <h5 class="card-title">Neha Nilesh Teli</h5>
                                <p class="text-muted">Director</p>
                                <p class="card-text">Strategic leader committed to building a transparent and secure trading
                                    ecosystem.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-primary-custom text-white">
                    <div class="card-body p-5 text-center">
                        <h2 class="h3 mb-3">Join the FarmTradeX Community</h2>
                        <p class="lead mb-4">Experience the future of agricultural commodity trading with our secure,
                            transparent, and efficient platform.</p>
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            @guest
                                <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                                    <i class="bi bi-person-plus me-2"></i>
                                    Register as Trader
                                </a>
                                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">
                                    <i class="bi bi-envelope me-2"></i>
                                    Contact Us
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">
                                    <i class="bi bi-speedometer2 me-2"></i>
                                    Go to Dashboard
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
