@extends('layouts.app')

@section('title', 'Privacy Policy - FarmTradeX')
@section('description', 'Learn how FarmTradeX protects your personal information and respects your privacy.')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">Privacy Policy</li>
@endsection

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary-custom text-white">
                    <h1 class="h3 mb-0">Privacy Policy</h1>
                    <small>Last updated: {{ date('F d, Y') }}</small>
                </div>
                <div class="card-body p-5">
                    <h3>1. Information We Collect</h3>
                    <p>We collect information you provide directly to us, such as when you create an account, make a
                        purchase, or contact us for support. This includes:</p>
                    <ul>
                        <li><strong>Personal Information:</strong> Name, email address, phone number, business details
                        </li>
                        <li><strong>Business Information:</strong> Company name, registration details, tax information
                        </li>
                        <li><strong>Financial Information:</strong> Payment methods, billing address, transaction
                            history</li>
                        <li><strong>Product Information:</strong> Listings, descriptions, images, inventory details</li>
                    </ul>

                    <h3>2. How We Use Your Information</h3>
                    <p>We use the information we collect to:</p>
                    <ul>
                        <li>Provide and maintain our services</li>
                        <li>Process transactions and payments</li>
                        <li>Verify user identity and prevent fraud</li>
                        <li>Communicate with you about your account and transactions</li>
                        <li>Improve our platform and develop new features</li>
                        <li>Comply with legal obligations</li>
                    </ul>

                    <h3>3. Information Sharing</h3>
                    <p>We may share your information in the following circumstances:</p>
                    <ul>
                        <li><strong>With Other Users:</strong> Profile information and product listings are visible to
                            other platform users</li>
                        <li><strong>Service Providers:</strong> We share information with third-party service providers
                            who perform services on our behalf</li>
                        <li><strong>Legal Requirements:</strong> We may disclose information if required by law or to
                            protect our rights</li>
                        <li><strong>Business Transfers:</strong> Information may be transferred as part of a merger or
                            acquisition</li>
                    </ul>

                    <h3>4. Data Security</h3>
                    <p>We implement appropriate technical and organizational measures to protect your personal
                        information against unauthorized access, alteration, disclosure, or destruction. These measures
                        include:</p>
                    <ul>
                        <li>Encryption of data in transit and at rest</li>
                        <li>Regular security assessments and updates</li>
                        <li>Access controls and authentication mechanisms</li>
                        <li>Secure payment processing systems</li>
                    </ul>

                    <h3>5. Data Retention</h3>
                    <p>We retain your personal information for as long as necessary to provide our services and comply
                        with our legal obligations. Transaction records are typically retained for at least 7 years for
                        tax and regulatory purposes.</p>

                    <h3>6. Your Rights</h3>
                    <p>Depending on your location, you may have the following rights regarding your personal
                        information:</p>
                    <ul>
                        <li><strong>Access:</strong> Request access to your personal information</li>
                        <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                        <li><strong>Deletion:</strong> Request deletion of your personal information</li>
                        <li><strong>Portability:</strong> Request a copy of your data in a structured format</li>
                        <li><strong>Objection:</strong> Object to certain processing activities</li>
                    </ul>

                    <h3>7. Cookies and Tracking</h3>
                    <p>We use cookies and similar tracking technologies to:</p>
                    <ul>
                        <li>Remember your preferences and settings</li>
                        <li>Analyze platform usage and performance</li>
                        <li>Provide personalized content and recommendations</li>
                        <li>Prevent fraud and enhance security</li>
                    </ul>

                    <h3>8. Third-Party Links</h3>
                    <p>Our platform may contain links to third-party websites. We are not responsible for the privacy
                        practices of these external sites. We encourage you to read their privacy policies.</p>

                    <h3>9. Children's Privacy</h3>
                    <p>Our services are not intended for children under 18 years of age. We do not knowingly collect
                        personal information from children under 18.</p>

                    <h3>10. International Data Transfers</h3>
                    <p>Your information may be transferred to and processed in countries other than your own. We ensure
                        appropriate safeguards are in place for such transfers.</p>

                    <h3>11. Changes to This Policy</h3>
                    <p>We may update this Privacy Policy from time to time. We will notify you of any material changes
                        by posting the new policy on this page and updating the "Last updated" date.</p>

                    <h3>12. Contact Us</h3>
                    <p>If you have any questions about this Privacy Policy or our data practices, please contact us at:
                    </p>
                    <ul class="list-unstyled">
                        <li><strong>Email:</strong> privacy@farmtradex.com</li>
                        <li><strong>Phone:</strong> +91 9876543210</li>
                        <li><strong>Address:</strong> Mumbai, Maharashtra, India</li>
                    </ul>

                    <div class="alert alert-info mt-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Data Protection Officer:</strong> For specific privacy concerns, you can contact our
                        Data Protection Officer at dpo@farmtradex.com
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection