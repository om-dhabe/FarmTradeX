@extends('layouts.app')

@section('title', 'Login - FarmTradeX')
@section('description', 'Login to your FarmTradeX account to access agricultural commodity trading platform.')

@push('styles')
<style>
    .login-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 0;
    }

    .login-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        max-width: 900px;
        width: 100%;
    }

    .login-left {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .login-right {
        padding: 3rem;
    }

    .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, 0.25);
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .btn-login {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border: none;
        border-radius: 0.5rem;
        padding: 0.75rem 2rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(34, 197, 94, 0.3);
    }

    .divider {
        position: relative;
        text-align: center;
        margin: 2rem 0;
        color: #6b7280;
    }

    .divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: #e5e7eb;
        z-index: 1;
    }

    .divider span {
        background: white;
        padding: 0 1rem;
        position: relative;
        z-index: 2;
    }

    .social-login {
        display: flex;
        gap: 1rem;
        justify-content: center;
    }

    .btn-social {
        flex: 1;
        border: 2px solid #e5e7eb;
        background: white;
        border-radius: 0.5rem;
        padding: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none;
        color: #374151;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-social:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        transform: translateY(-1px);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
    }

    @media (max-width: 768px) {
        .login-left {
            display: none;
        }

        .login-card {
            margin: 1rem;
        }

        .login-right {
            padding: 2rem;
        }
    }
</style>
@endpush

@section('content')
<div class="login-container">
    <div class="container">
        <div class="login-card row g-0">
            <!-- Left Side - Brand Info -->
            <div class="col-lg-6 login-left">
                <div>
                    <div class="feature-icon">
                        <i class="bi bi-shop"></i>
                    </div>
                    <h2 class="mb-4">Welcome to FarmTradeX</h2>
                    <p class="mb-4">India's premier agricultural commodity trading platform connecting farmers, traders,
                        and buyers for transparent and efficient agricultural commerce.</p>

                    <div class="row text-center">
                        <div class="col-4">
                            <div class="feature-icon mb-2">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <small>Secure Trading</small>
                        </div>
                        <div class="col-4">
                            <div class="feature-icon mb-2">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <small>Real-time Prices</small>
                        </div>
                        <div class="col-4">
                            <div class="feature-icon mb-2">
                                <i class="bi bi-people"></i>
                            </div>
                            <small>Trusted Network</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="col-lg-6 login-right">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark">Sign In</h3>
                    <p class="text-muted">Enter your credentials to access your account</p>
                </div>

                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    <!-- Email/Mobile -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email or Mobile Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 @error('email') is-invalid @enderror"
                                id="email" name="email" value="{{ old('email') }}"
                                placeholder="Enter your email or mobile number" required autocomplete="username">
                        </div>
                        @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password"
                                class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror"
                                id="password" name="password" placeholder="Enter your password" required
                                autocomplete="current-password">
                            <button class="btn btn-outline-secondary border-start-0" type="button"
                                onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{
                                old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-decoration-none text-primary">
                            Forgot password?
                        </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn btn-login text-white w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Sign In
                    </button>

                    <!-- Divider -->
                    <div class="divider">
                        <span>or continue with</span>
                    </div>

                    <!-- Social Login -->
                    <div class="social-login mb-4">
                        <a href="#" class="btn-social">
                            <i class="bi bi-google"></i>
                            Google
                        </a>
                        <a href="#" class="btn-social">
                            <i class="bi bi-facebook"></i>
                            Facebook
                        </a>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center">
                        <p class="mb-0">Don't have an account?
                            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold text-primary">
                                Create Account
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.className = 'bi bi-eye-slash';
        } else {
            passwordInput.type = 'password';
            toggleIcon.className = 'bi bi-eye';
        }
    }

    // Form validation
    document.getElementById('loginForm').addEventListener('submit', function (e) {
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value.trim();

        if (!email || !password) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return false;
        }

        // Email or mobile validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const mobileRegex = /^[6-9]\d{9}$/;

        if (!emailRegex.test(email) && !mobileRegex.test(email)) {
            e.preventDefault();
            alert('Please enter a valid email address or 10-digit mobile number.');
            return false;
        }
    });

    // Auto-focus on first empty field
    document.addEventListener('DOMContentLoaded', function () {
        const emailField = document.getElementById('email');
        const passwordField = document.getElementById('password');

        if (!emailField.value) {
            emailField.focus();
        } else if (!passwordField.value) {
            passwordField.focus();
        }
    });
</script>
@endpush