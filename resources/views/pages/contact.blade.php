@extends('layouts.app')

@section('title', 'Contact Us - FarmTradeX')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold text-center mb-5 text-primary-custom">Contact Us</h1>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title text-primary-custom">Get in Touch</h5>
                                <form>
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea class="form-control" id="message" rows="4" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary-custom">Send Message</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title text-primary-custom">Contact Information</h5>
                                <div class="mb-3">
                                    <i class="bi bi-geo-alt text-primary-custom me-2"></i>
                                    <strong>Address:</strong><br>
                                    Mumbai, Maharashtra, India
                                </div>
                                <div class="mb-3">
                                    <i class="bi bi-telephone text-primary-custom me-2"></i>
                                    <strong>Phone:</strong><br>
                                    +91 9876543210
                                </div>
                                <div class="mb-3">
                                    <i class="bi bi-envelope text-primary-custom me-2"></i>
                                    <strong>Email:</strong><br>
                                    info@farmtradex.com
                                </div>
                                <div class="mb-3">
                                    <i class="bi bi-clock text-primary-custom me-2"></i>
                                    <strong>Business Hours:</strong><br>
                                    Monday - Friday: 9:00 AM - 6:00 PM<br>
                                    Saturday: 9:00 AM - 2:00 PM
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
