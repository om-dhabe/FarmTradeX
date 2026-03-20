<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Trader Panel - FarmTradeX')</title>
    <meta name="description" content="@yield('description', 'FarmTradeX Trader Panel - Manage your agricultural commodity products and orders.')">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    @vite(['resources/css/app.css'])

    <!-- Additional Styles -->
    @stack('styles')

    <style>
        :root {
            --primary-color: #16a34a;
            --primary-dark: #15803d;
            --secondary-color: #6b7280;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
            --sidebar-width: 260px;
            --navbar-height: 60px;
        }

        .trader-sidebar {
            width: var(--sidebar-width);
            height: calc(100vh - var(--navbar-height));
            position: fixed;
            top: var(--navbar-height);
            left: 0;
            background: linear-gradient(135deg, #15803d 0%, #166534 100%);
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .trader-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--navbar-height);
            min-height: 100vh;
            background-color: #f1f5f9;
            transition: all 0.3s ease;
        }

        .trader-navbar {
            height: var(--navbar-height);
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1001;
        }

        .trader-navbar .dropdown-menu {
            z-index: 9999 !important;
        }

        .sidebar-nav .nav-link {
            color: #d1fae5;
            padding: 12px 20px;
            border-radius: 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(4px);
        }

        .sidebar-nav .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }

        .sidebar-nav .nav-link i {
            width: 20px;
            text-align: center;
        }

        .sidebar-toggle {
            display: none;
        }

        .content-wrapper {
            padding: 2rem;
        }

        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border-radius: 0.75rem;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border-bottom: none;
            font-weight: 600;
            border-radius: 0.75rem 0.75rem 0 0 !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(22, 163, 74, 0.3);
        }

        .sidebar-collapsed .trader-sidebar {
            margin-left: -var(--sidebar-width);
        }

        .sidebar-collapsed .trader-content {
            margin-left: 0;
        }

        @media (max-width: 768px) {
            .trader-sidebar {
                margin-left: -var(--sidebar-width);
            }

            .trader-content {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }

            .trader-sidebar.show {
                margin-left: 0;
            }
        }

        .nav-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 1rem 0;
        }

        .nav-heading {
            color: #86efac;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 20px 0.5rem;
        }

        .border-left-primary {
            border-left: 0.25rem solid #16a34a !important;
        }

        .border-left-success {
            border-left: 0.25rem solid #10b981 !important;
        }

        .border-left-warning {
            border-left: 0.25rem solid #f59e0b !important;
        }

        .border-left-danger {
            border-left: 0.25rem solid #ef4444 !important;
        }
    </style>
</head>

<body>
    <!-- Trader Navbar -->
    <nav class="trader-navbar navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <button class="btn btn-link sidebar-toggle d-md-none" type="button" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>

            <a class="navbar-brand fw-bold text-success" href="{{ route('trader.products.index') }}">
                <i class="bi bi-shop"></i>
                FarmTradeX Trader
            </a>

            <div class="d-flex align-items-center gap-3">
                <!-- Back to Website Link -->
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-house-door me-1"></i>
                    <span class="d-none d-md-inline">Back to Website</span>
                </a>

                <!-- Preference List -->
                <a href="{{ route('cart.index') }}" class="btn btn-link position-relative">
                    <i class="bi bi-list-check text-muted"></i>
                    <span
                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success cart-count"
                        style="font-size: 0.6rem;">
                        0
                    </span>
                </a>

                <!-- Notifications -->
                <div class="dropdown">
                    <button class="btn btn-link position-relative" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell text-muted"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size: 0.6rem;">
                            {{ Auth::guard('trader')->user()->unread_notifications_count ?? 0 }}
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                        <li>
                            <h6 class="dropdown-header">Notifications</h6>
                        </li>
                        <li>
                        <li><a class="dropdown-item text-center text-muted" href="#">No new notifications</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-center" href="#">View All</a>
                        </li>
                    </ul>
                </div>

                <!-- User Menu -->
                <div class="dropdown">
                    <button class="btn btn-link d-flex align-items-center gap-2" type="button"
                        data-bs-toggle="dropdown">
                        <img src="{{ Auth::guard('trader')->user()->profile_image ? asset('storage/' . Auth::guard('trader')->user()->profile_image) : 'https://via.placeholder.com/32x32/16a34a/ffffff?text=T' }}"
                            alt="Trader" class="rounded-circle" width="32" height="32">
                        <span class="text-dark">{{ Auth::guard('trader')->user()->business_name ?? 'Trader' }}</span>
                        <i class="bi bi-chevron-down text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('trader.profile.edit') }}">
                                <i class="bi bi-person me-2"></i>Profile
                            </a></li>
                        <li><a class="dropdown-item" href="{{ route('trader.documents.index') }}">
                                <i class="bi bi-file-earmark-text me-2"></i>Documents
                            </a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <nav class="trader-sidebar" id="traderSidebar">
        <div class="sidebar-nav nav nav-pills flex-column">
            <!-- Dashboard -->
            <a href="{{ route('trader.dashboard') }}"
                class="nav-link {{ request()->routeIs('trader.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <div class="d-flex flex-column">
                    <span>Dashboard</span>
                    <small class="text-muted"
                        style="font-size: 0.75rem; margin-top: 2px;">{{ Auth::guard('trader')->user()->user_type_name ?? 'Trader' }}</small>
                </div>
            </a>

            <div class="nav-divider"></div>

            <!-- Product Management -->
            <div class="nav-heading">Product Management</div>

            <a href="{{ route('trader.products.index') }}"
                class="nav-link {{ request()->routeIs('trader.products.index') || request()->routeIs('trader.products.show') || request()->routeIs('trader.products.edit') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>My Products</span>
            </a>

            <a href="{{ route('trader.products.create') }}"
                class="nav-link {{ request()->routeIs('trader.products.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i>
                <span>Add New Product</span>
            </a>

            <a href="{{ route('trader.products.index') }}?view=inventory"
                class="nav-link {{ request()->fullUrlIs(route('trader.products.index') . '?view=inventory') ? 'active' : '' }}">
                <i class="bi bi-boxes"></i>
                <span>Manage Inventory</span>
            </a>

            <a href="{{ route('trader.products.expired') }}"
                class="nav-link {{ request()->routeIs('trader.products.expired') ? 'active' : '' }}">
                <i class="bi bi-calendar-x"></i>
                <span>Expired Products</span>
                @php
                    $expiredCount = \App\Models\Product::where('trader_id', Auth::guard('trader')->id())
                        ->expired()
                        ->count();
                @endphp
                @if ($expiredCount > 0)
                    <span class="badge bg-danger rounded-pill ms-auto">{{ $expiredCount }}</span>
                @endif
            </a>

            <div class="nav-divider"></div>

            <!-- Order Management -->
            <div class="nav-heading">Order Management</div>

            <a href="{{ route('trader.orders.index') }}"
                class="nav-link {{ request()->routeIs('trader.orders.*') ? 'active' : '' }}">
                <i class="bi bi-bag-check"></i>
                <span>My Orders</span>
            </a>

            <a href="{{ route('trader.provisional-pos.index') }}"
                class="nav-link {{ request()->routeIs('trader.provisional-pos.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i>
                <span>Provisional POs</span>
                @php
                    $newPOs = \App\Models\ProvisionalPO::where('buyer_id', Auth::guard('trader')->id())
                        ->whereIn('status', [
                            \App\Models\ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT,
                            \App\Models\ProvisionalPO::STATUS_PAYMENT_SUBMITTED,
                        ])
                        ->count();
                @endphp
                @if ($newPOs > 0)
                    <span class="badge bg-success ms-auto">{{ $newPOs }}</span>
                @endif
            </a>

            <a href="{{ route('cart.index') }}" class="nav-link">
                <i class="bi bi-list-check"></i>
                <span>PREFERENCE LIST</span>
            </a>

            <div class="nav-divider"></div>

            <!-- Financial Management -->
            <div class="nav-heading">Financial</div>

            <a href="{{ route('trader.bank-accounts.index') }}"
                class="nav-link {{ request()->routeIs('trader.bank-accounts.*') ? 'active' : '' }}">
                <i class="bi bi-bank"></i>
                <span>Bank Accounts</span>
            </a>
            <!-- Nav Item - Transport Challans -->
            <a class="nav-link {{ request()->routeIs('trader.proforma-invoices.*') ? 'active' : '' }}" href="{{ route('trader.proforma-invoices.index') }}">
                <i class="fas fa-fw fa-file-invoice"></i>
                <span>Transport Challans</span>
            </a>

            <a href="{{ route('trader.payments.receipts.index') }}"
                class="nav-link {{ request()->routeIs('trader.payments.receipts.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Payment Receipts</span>
            </a>

            <a href="{{ route('trader.commissions.index') }}"
                class="nav-link {{ request()->routeIs('trader.commissions.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Commission Reports</span>
            </a>

            <a href="#" class="nav-link disabled">
                <i class="bi bi-credit-card"></i>
                <span>Payments</span>
            </a>

            <div class="nav-divider"></div>

            <!-- Account Management -->
            <div class="nav-heading">Account</div>

            <a href="{{ route('trader.profile.edit') }}"
                class="nav-link {{ request()->routeIs('trader.profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i>
                <span>Profile</span>
            </a>

            <a href="{{ route('trader.documents.index') }}"
                class="nav-link {{ request()->routeIs('trader.documents.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-check"></i>
                <span>Documents</span>
            </a>

            {{-- Subscription Management - Temporarily Disabled
            <a href="{{ route('trader.subscriptions.status') }}"
                class="nav-link {{ request()->routeIs('trader.subscriptions.*') ? 'active' : '' }}">
                <i class="bi bi-whatsapp"></i>
                <span>Subscriptions</span>
            </a>
            --}}

            <a href="{{ route('trader.notices.index') }}"
                class="nav-link {{ request()->routeIs('trader.notices.*') ? 'active' : '' }}">
                <i class="bi bi-bell"></i>
                <span>Notices</span>
                @php
                    $unreadCount = App\Models\Notice::where(function ($query) {
                        $trader = Auth::guard('trader')->user();
                        $query->where('type', 'general')->orWhere(function ($q) use ($trader) {
                            $q->where('type', 'individual')->where('trader_id', $trader->id);
                        });
                    })
                        ->active()
                        ->published()
                        ->whereDoesntHave('reads', function ($query) {
                            $query->where('trader_id', Auth::guard('trader')->id());
                        })
                        ->count();
                @endphp
                @if ($unreadCount > 0)
                    <span class="badge bg-danger ms-auto notice-count-badge">{{ $unreadCount }}</span>
                @endif
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="trader-content">
        <!-- Breadcrumb -->
        @hasSection('breadcrumb')
            <nav aria-label="breadcrumb" class="bg-white border-bottom">
                <div class="content-wrapper py-3">
                    <ol class="breadcrumb mb-0">
                        @yield('breadcrumb')
                    </ol>
                </div>
            </nav>
        @endif

        <!-- Flash Messages -->
        @if (session('success') || session('error') || session('warning') || session('info'))
            <div class="px-3 pt-3">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                @endif

                @if (session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                @endif
            </div>
        @endif

        <!-- Page Content -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/js/app.js'])

    <!-- Additional Scripts -->
    @stack('scripts')

    <script>
        // Sidebar toggle for mobile
        function toggleSidebar() {
            document.getElementById('traderSidebar').classList.toggle('show');
        }

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });

            // Auto-refresh CSRF token every 60 minutes to prevent 419 errors
            setInterval(function() {
                fetch('{{ route('home') }}')
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newToken = doc.querySelector('meta[name="csrf-token"]');
                        if (newToken) {
                            document.querySelector('meta[name="csrf-token"]').setAttribute('content',
                                newToken.content);
                            // Update all CSRF input fields
                            document.querySelectorAll('input[name="_token"]').forEach(input => {
                                input.value = newToken.content;
                            });
                            console.log('CSRF token refreshed');
                        }
                    })
                    .catch(error => console.error('Failed to refresh CSRF token:', error));
            }, 60 * 60 * 1000); // Refresh every 60 minutes
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('traderSidebar');
            const toggleBtn = document.querySelector('.sidebar-toggle');

            if (window.innerWidth <= 768 && sidebar.classList.contains('show')) {
                if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    </script>
</body>

</html>
