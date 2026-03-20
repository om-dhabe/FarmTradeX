<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel - FarmTradeX')</title>
    <meta name="description" content="@yield('description', 'FarmTradeX Admin Panel - Manage agricultural commodity trading platform operations.')">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    @vite(['resources/css/app.css'])

    <!-- Additional Styles -->
    @stack('styles')

    <style>
        :root {
            --primary-color: #3b82f6;
            --primary-dark: #1e40af;
            --secondary-color: #6b7280;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
            --sidebar-width: 260px;
            --navbar-height: 60px;
        }

        .admin-sidebar {
            width: var(--sidebar-width);
            height: calc(100vh - var(--navbar-height));
            position: fixed;
            top: var(--navbar-height);
            left: 0;
            background: linear-gradient(135deg, var(--dark-color) 0%, #374151 100%);
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .admin-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--navbar-height);
            min-height: 100vh;
            background-color: #f1f5f9;
            transition: all 0.3s ease;
        }

        .admin-navbar {
            height: var(--navbar-height);
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1001;
        }

        .admin-navbar .dropdown-menu {
            z-index: 9999 !important;
        }

        .sidebar-nav .nav-link {
            color: #d1d5db;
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

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .stats-card.success {
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
        }

        .stats-card.warning {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
        }

        .stats-card.danger {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        }

        .btn-primary-admin {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }

        .btn-primary-admin:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
        }

        .sidebar-collapsed .admin-sidebar {
            margin-left: -var(--sidebar-width);
        }

        .sidebar-collapsed .admin-content {
            margin-left: 0;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                margin-left: -var(--sidebar-width);
            }

            .admin-content {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }

            .admin-sidebar.show {
                margin-left: 0;
            }
        }

        .nav-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 1rem 0;
        }

        .nav-heading {
            color: #9ca3af;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 20px 0.5rem;
        }
    </style>
</head>

<body>
    <!-- Admin Navbar -->
    <nav class="admin-navbar navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <button class="btn btn-link sidebar-toggle d-md-none" type="button" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>

            <a class="navbar-brand fw-bold text-primary" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                FarmTradeX Admin
            </a>

            <div class="d-flex align-items-center gap-3">
                <!-- Notifications -->
                <div class="dropdown">
                    <button class="btn btn-link position-relative" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell text-muted"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size: 0.6rem;">
                            3
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                        <li>
                            <h6 class="dropdown-header">Notifications</h6>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-start gap-2" href="#">
                                <i class="bi bi-exclamation-triangle text-warning mt-1"></i>
                                <div>
                                    <div class="fw-semibold">New Trader Registration</div>
                                    <small class="text-muted">John Doe submitted documents for approval</small>
                                </div>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-center" href="{{ route('admin.notifications') }}">View All</a>
                        </li>
                    </ul>
                </div>

                <!-- User Menu -->
                <div class="dropdown">
                    <button class="btn btn-link d-flex align-items-center gap-2" type="button"
                        data-bs-toggle="dropdown">
                        <img src="{{ asset('images/admin-avatar.png') }}" alt="Admin" class="rounded-circle"
                            width="32" height="32">
                        <span class="text-dark">{{ Auth::user()->name }}</span>
                        <i class="bi bi-chevron-down text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.profile') }}">
                                <i class="bi bi-person me-2"></i>Profile
                            </a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.settings') }}">
                                <i class="bi bi-gear me-2"></i>Settings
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
    <nav class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-nav nav nav-pills flex-column">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <div class="d-flex flex-column">
                    <span>Dashboard</span>
                    <small class="text-muted" style="font-size: 0.75rem; margin-top: 2px;">Admin</small>
                </div>
            </a>

            <div class="nav-divider"></div>

            <!-- Trading Management -->
            <div class="nav-heading">Trading Management</div>

            <a href="{{ route('admin.orders.index') }}"
                class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-bag"></i>
                <span>Orders</span>
                @php
                    $pendingPOs = \App\Models\ProvisionalPO::where(
                        'status',
                        \App\Models\ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL,
                    )->count();
                @endphp
                @if ($pendingPOs > 0)
                    <span class="badge bg-warning ms-auto">{{ $pendingPOs }}</span>
                @endif
            </a>

            <a href="{{ route('admin.products.index') }}"
                class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box"></i>
                <span>Products</span>
            </a>

            <a href="{{ route('admin.categories.index') }}"
                class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                <span>Categories</span>
            </a>

            <div class="nav-divider"></div>

            <!-- User Management -->
            <div class="nav-heading">User Management</div>

            <a href="{{ route('admin.traders.index') }}"
                class="nav-link {{ request()->routeIs('admin.traders.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Traders</span>
            </a>

            <a href="{{ route('admin.approvals.index') }}"
                class="nav-link {{ request()->routeIs('admin.approvals.*') ? 'active' : '' }}">
                <i class="bi bi-check-circle"></i>
                <span>Approvals</span>
                @php
                    $pendingApprovals = \App\Models\Trader::where(
                        'profile_status',
                        \App\Models\Trader::PROFILE_UNDER_REVIEW,
                    )->count();
                @endphp
                @if ($pendingApprovals > 0)
                    <span class="badge bg-danger ms-auto">{{ $pendingApprovals }}</span>
                @endif
            </a>

            <a href="{{ route('admin.verifications.index') }}"
                class="nav-link {{ request()->routeIs('admin.verifications.*') ? 'active' : '' }}">
                <i class="bi bi-shield-check"></i>
                <span>Verifications</span>
            </a>

            <div class="nav-divider"></div>

            <!-- Financial Management -->
            <div class="nav-heading">Financial Management</div>

            <a href="{{ route('admin.payments.index') }}"
                class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i>
                <span>Payments</span>
            </a>

            <a href="{{ route('admin.transactions.index') }}"
                class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>
                <span>Transactions</span>
            </a>

            <a href="{{ route('admin.commissions.index') }}"
                class="nav-link {{ request()->routeIs('admin.commissions.*') ? 'active' : '' }}">
                <i class="bi bi-percent"></i>
                <span>Commissions</span>
            </a>

            <div class="nav-divider"></div>

            <!-- Reports & Analytics -->
            <div class="nav-heading">Reports & Analytics</div>

            <a href="{{ route('admin.reports.index') }}"
                class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-graph-up"></i>
                <span>Reports</span>
            </a>

            <a href="{{ route('admin.analytics.index') }}"
                class="nav-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i>
                <span>Analytics</span>
            </a>

            <div class="nav-divider"></div>

            <!-- System Management -->
            <div class="nav-heading">System Management</div>

            <a href="{{ route('admin.settings.index') }}"
                class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>

            <a href="{{ route('admin.logs.index') }}"
                class="nav-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                <span>System Logs</span>
            </a>

            <a href="{{ route('admin.backups.index') }}"
                class="nav-link {{ request()->routeIs('admin.backups.*') ? 'active' : '' }}">
                <i class="bi bi-cloud-download"></i>
                <span>Backups</span>
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="admin-content">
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

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-4 mt-3" role="alert">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-4 mt-3" role="alert">
                <i class="bi bi-exclamation-triangle"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mx-4 mt-3" role="alert">
                <i class="bi bi-exclamation-triangle"></i>
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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
            document.getElementById('adminSidebar').classList.toggle('show');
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
                fetch('{{ route('admin.dashboard') }}')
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
            const sidebar = document.getElementById('adminSidebar');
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
