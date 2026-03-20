@extends('layouts.app')

@section('title', 'Disclaimer - FarmTradeX')
@section('description', 'Important disclaimer information regarding the use of FarmTradeX agricultural commodity trading
platform.')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">Disclaimer</li>
@endsection

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h1 class="h3 mb-0">Disclaimer</h1>
                    <small>Important information about the use of this platform</small>
                </div>
                <div class="card-body p-5">
                    <div class="alert alert-warning" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Important Notice:</strong> Please read this disclaimer carefully before using our
                        services.
                    </div>

                    <h3>General Information</h3>
                    <p>The information on this website is provided on an "as is" basis. To the fullest extent permitted
                        by law, FarmTradeX excludes all representations, warranties, conditions and other terms which,
                        but for this legal notice, might have effect in relation to our website.</p>

                    <h3>Trading Risks</h3>
                    <p>Agricultural commodity trading involves inherent risks, including but not limited to:</p>
                    <ul>
                        <li>Market price fluctuations</li>
                        <li>Quality variations in agricultural products</li>
                        <li>Weather and seasonal impacts</li>
                        <li>Transportation and logistics delays</li>
                        <li>Regulatory changes affecting trade</li>
                    </ul>
                    <p>Users are advised to conduct their own due diligence and risk assessment before engaging in any
                        trading activities.</p>

                    <h3>Platform Role</h3>
                    <p>FarmTradeX acts as an intermediary platform that facilitates connections between buyers and
                        sellers. We:</p>
                    <ul>
                        <li>Do not guarantee the quality of products listed by sellers</li>
                        <li>Are not responsible for disputes between buyers and sellers</li>
                        <li>Do not control the pricing of commodities</li>
                        <li>Cannot guarantee delivery timeframes</li>
                        <li>Are not liable for any losses incurred in trading activities</li>
                    </ul>

                    <h3>User Responsibility</h3>
                    <p>Users of the platform are responsible for:</p>
                    <ul>
                        <li>Verifying the credentials and reliability of trading partners</li>
                        <li>Conducting quality checks and inspections</li>
                        <li>Ensuring compliance with all applicable laws and regulations</li>
                        <li>Managing their own financial risks</li>
                        <li>Obtaining necessary licenses and permits for trading activities</li>
                    </ul>

                    <h3>Information Accuracy</h3>
                    <p>While we strive to provide accurate and up-to-date information, we do not warrant the accuracy,
                        completeness, or reliability of any information displayed on the platform. Market prices,
                        product specifications, and availability are subject to change without notice.</p>

                    <h3>Third-Party Services</h3>
                    <p>Our platform may integrate with third-party services including:</p>
                    <ul>
                        <li>Payment gateways</li>
                        <li>Logistics and shipping providers</li>
                        <li>Quality testing laboratories</li>
                        <li>Financial institutions</li>
                    </ul>
                    <p>We are not responsible for the performance or reliability of these third-party services.</p>

                    <h3>Market Data</h3>
                    <p>Market prices and trends displayed on our platform are for informational purposes only and should
                        not be considered as investment advice. Users should verify current market rates from multiple
                        sources before making trading decisions.</p>

                    <h3>Force Majeure</h3>
                    <p>FarmTradeX shall not be liable for any failure or delay in performance resulting from acts beyond
                        our reasonable control, including but not limited to:</p>
                    <ul>
                        <li>Natural disasters and extreme weather</li>
                        <li>Government actions and regulatory changes</li>
                        <li>Labor strikes and industrial disputes</li>
                        <li>Technical failures and cyber attacks</li>
                        <li>Pandemic and health emergencies</li>
                    </ul>

                    <h3>Limitation of Liability</h3>
                    <p>To the maximum extent permitted by applicable law, FarmTradeX shall not be liable for any direct,
                        indirect, incidental, special, consequential, or punitive damages, including but not limited to:
                    </p>
                    <ul>
                        <li>Loss of profits or revenue</li>
                        <li>Loss of business opportunities</li>
                        <li>Loss of data or information</li>
                        <li>Cost of substitute goods or services</li>
                        <li>Personal injury or property damage</li>
                    </ul>

                    <h3>Regulatory Compliance</h3>
                    <p>Users are responsible for ensuring compliance with all applicable laws, regulations, and trade
                        policies in their respective jurisdictions. This includes but is not limited to:</p>
                    <ul>
                        <li>Agricultural marketing regulations</li>
                        <li>Food safety standards</li>
                        <li>Import/export regulations</li>
                        <li>Tax obligations</li>
                        <li>Environmental regulations</li>
                    </ul>

                    <h3>Age Restriction</h3>
                    <p>Our services are intended for use by individuals who are at least 18 years of age and have the
                        legal capacity to enter into contracts. Minors should not use our platform without parental
                        consent.</p>

                    <h3>Modifications</h3>
                    <p>We reserve the right to modify this disclaimer at any time without prior notice. Users are
                        encouraged to review this disclaimer periodically for any changes.</p>

                    <h3>Contact Information</h3>
                    <p>If you have any questions about this disclaimer, please contact us at:</p>
                    <ul class="list-unstyled">
                        <li><strong>Email:</strong> legal@farmtradex.com</li>
                        <li><strong>Phone:</strong> +91 9876543210</li>
                        <li><strong>Address:</strong> Mumbai, Maharashtra, India</li>
                    </ul>

                    <div class="alert alert-info mt-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Last Updated:</strong> {{ date('F d, Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection