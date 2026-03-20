@extends('layouts.app')

@section('title', 'Terms and Conditions - FarmTradeX')
@section('description', 'Read the terms and conditions for using FarmTradeX agricultural commodity trading platform.')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">Terms and Conditions</li>
@endsection

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary-custom text-white">
                    <h1 class="h3 mb-0">Terms and Conditions</h1>
                    <small>Last updated: {{ date('F d, Y') }}</small>
                </div>
                <div class="card-body p-5">
                    <h3>1. Acceptance of Terms</h3>
                    <p>By accessing and using the FarmTradeX platform, you accept and agree to be bound by the terms and
                        provision of this agreement. These Terms and Conditions govern your use of this website and the
                        services provided by FarmTradeX.</p>

                    <h3>2. Description of Service</h3>
                    <p>FarmTradeX provides an online platform for agricultural commodity trading that connects farmers,
                        traders, and buyers. Our services include:</p>
                    <ul>
                        <li>Online marketplace for agricultural products</li>
                        <li>User verification and authentication services</li>
                        <li>Payment processing and secure transactions</li>
                        <li>Logistics and delivery coordination</li>
                        <li>Market information and price discovery</li>
                    </ul>

                    <h3>3. User Registration and Account</h3>
                    <p>To use our services, you must register for an account and provide accurate, complete, and current
                        information. You are responsible for maintaining the confidentiality of your account credentials
                        and for all activities that occur under your account.</p>

                    <h3>4. User Responsibilities</h3>
                    <p>As a user of FarmTradeX, you agree to:</p>
                    <ul>
                        <li>Provide accurate and truthful information about your products</li>
                        <li>Comply with all applicable laws and regulations</li>
                        <li>Maintain quality standards for products listed</li>
                        <li>Honor all confirmed transactions and agreements</li>
                        <li>Respect the rights of other users</li>
                    </ul>

                    <h3>5. Trading Rules</h3>
                    <p>All trading activities on the platform must comply with:</p>
                    <ul>
                        <li>Fair trading practices</li>
                        <li>Accurate product descriptions and pricing</li>
                        <li>Timely delivery and payment obligations</li>
                        <li>Quality assurance standards</li>
                        <li>Dispute resolution procedures</li>
                    </ul>

                    <h3>6. Payment Terms</h3>
                    <p>Payment processing is handled through secure, third-party payment gateways. All fees, taxes, and
                        charges are the responsibility of the respective parties as indicated during the transaction
                        process.</p>

                    <h3>7. Intellectual Property</h3>
                    <p>The FarmTradeX platform, including its content, features, and functionality, is owned by FarmTradeX
                        and is protected by international copyright, trademark, and other intellectual property laws.
                    </p>

                    <h3>8. Limitation of Liability</h3>
                    <p>FarmTradeX shall not be liable for any direct, indirect, incidental, special, consequential, or
                        punitive damages resulting from your use of or inability to use the service.</p>

                    <h3>9. Privacy Policy</h3>
                    <p>Your privacy is important to us. Please review our Privacy Policy, which also governs your use of
                        the service, to understand our practices.</p>

                    <h3>10. Termination</h3>
                    <p>We reserve the right to terminate or suspend your account and access to the service immediately,
                        without prior notice, for conduct that we believe violates these Terms and Conditions.</p>

                    <h3>11. Changes to Terms</h3>
                    <p>We reserve the right to modify these terms at any time. We will notify users of any material
                        changes via email or through the platform.</p>

                    <h3>12. Contact Information</h3>
                    <p>If you have any questions about these Terms and Conditions, please contact us at:</p>
                    <ul class="list-unstyled">
                        <li><strong>Email:</strong> legal@farmtradex.com</li>
                        <li><strong>Phone:</strong> +91 9876543210</li>
                        <li><strong>Address:</strong> Mumbai, Maharashtra, India</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection