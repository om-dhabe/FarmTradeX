<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - FarmTradeX</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #28a745;
            --secondary-color: #6c757d;
            --success-color: #20c997;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--success-color) 100%);
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .sidebar .nav-link i {
            margin-right: 0.5rem;
            width: 20px;
        }

        .nav-heading {
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 1rem 1rem 0.5rem 1rem;
            margin-top: 0.5rem;
        }

        .nav-divider {
            height: 1px;
            background-color: rgba(255, 255, 255, 0.1);
            margin: 0.5rem 1rem;
        }

        .main-content {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 1rem;
            padding: 0;
            overflow: hidden;
        }

        .top-navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 1rem 2rem;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--success-color) 100%);
            color: white;
            padding: 2rem;
            margin-bottom: 0;
        }

        .page-content {
            padding: 2rem;
        }

        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--success-color) 100%);
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #218838 0%, #1a9e88 100%);
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead th {
            background-color: var(--light-color);
            border: none;
            font-weight: 600;
            color: var(--dark-color);
        }

        .badge {
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .alert {
            border: none;
            border-radius: 10px;
        }

        .form-control,
        .form-select {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            transition: border-color 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--primary-color);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -250px;
                width: 250px;
                z-index: 1000;
                transition: left 0.3s ease;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }
        }

        @media (min-width: 769px) {
            .sidebar {
                position: relative;
                left: auto;
                width: auto;
            }
        }

        /* Pagination Styles */
        .pagination {
            margin: 0;
        }

        .pagination .page-link {
            color: var(--primary-color);
            border: 1px solid #dee2e6;
            border-radius: 6px;
            margin: 0 3px;
            padding: 0.5rem 0.75rem;
            transition: all 0.3s ease;
        }

        .pagination .page-link:hover {
            color: white;
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
        }

        /* Gap utility fix for older browsers */
        .gap-2 {
            gap: 0.5rem !important;
        }

        .gap-3 {
            gap: 1rem !important;
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar" id="sidebar">
                <div class="position-sticky pt-3">
                    <!-- Logo -->
                    <div class="text-center mb-4">
                        <h4 class="text-white fw-bold">
                            <i class="fas fa-leaf me-2"></i>
                            FarmTradeX
                        </h4>
                        <small class="text-white-50">Admin Panel</small>
                    </div>

                    <!-- Navigation -->
                    <ul class="nav flex-column">
                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                        </li>

                        <div class="nav-divider"></div>

                        <!-- TRADERS & USERS Section -->
                        <div class="nav-heading">Traders & Users</div>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.approvals.traders.*') ? 'active' : '' }}"
                                href="{{ route('admin.approvals.traders.index') }}">
                                <i class="fas fa-user-check"></i>
                                Trader Approvals
                                @php
                                    $pendingApprovalsCount = \App\Models\Trader::where(
                                        'profile_status',
                                        \App\Models\Trader::PROFILE_UNDER_REVIEW,
                                    )->count();
                                @endphp
                                @if ($pendingApprovalsCount > 0)
                                    <span class="badge bg-warning text-dark ms-2">{{ $pendingApprovalsCount }}</span>
                                @endif
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.traders.*') ? 'active' : '' }}"
                                href="{{ route('admin.traders.index') }}">
                                <i class="fas fa-user-tie"></i>
                                Traders Management
                            </a>
                        </li>

                        @if (auth('admin')->user()->hasPermission('users'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                                    href="{{ route('admin.users.index') }}">
                                    <i class="fas fa-users-cog"></i>
                                    Admin Users
                                </a>
                            </li>
                        @endif
                        <div class="nav-divider"></div>

                        <!-- PRODUCTS & CATALOG Section -->
                        <div class="nav-heading">Products & Catalog</div>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.products.index') || request()->routeIs('admin.products.show') || request()->routeIs('admin.products.edit') || request()->routeIs('admin.products.create') ? 'active' : '' }}"
                                href="{{ route('admin.products.index') }}">
                                <i class="fas fa-box"></i>
                                Products
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.products.approval.*') ? 'active' : '' }}"
                                href="{{ route('admin.products.approval.queue') }}">
                                <i class="fas fa-clipboard-check"></i>
                                Product Approvals
                                @php
                                    $pendingProductsCount = \App\Models\Product::where('approval_status', 0)
                                        ->where('created_by_type', 'trader')
                                        ->count();
                                @endphp
                                @if ($pendingProductsCount > 0)
                                    <span class="badge bg-warning text-dark ms-2">{{ $pendingProductsCount }}</span>
                                @endif
                            </a>
                        </li>

                        @if (auth('admin')->user()->hasPermission('masters'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                                    href="{{ route('admin.categories.index') }}">
                                    <i class="fas fa-tags"></i>
                                    Categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.subcategories.*') ? 'active' : '' }}"
                                    href="{{ route('admin.subcategories.index') }}">
                                    <i class="fas fa-list"></i>
                                    Sub Categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.parameters.*') ? 'active' : '' }}"
                                    href="{{ route('admin.parameters.index') }}">
                                    <i class="fas fa-sliders-h"></i>
                                    Parameters
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.uom.*') ? 'active' : '' }}"
                                    href="{{ route('admin.uom.index') }}">
                                    <i class="fas fa-balance-scale"></i>
                                    Units of Measure
                                </a>
                            </li>
                        @endif

                        <div class="nav-divider"></div>

                        <!-- ORDERS & TRANSACTIONS Section -->
                        <div class="nav-heading">Orders & Transactions</div>

                        @if (auth('admin')->user()->hasPermission('approval'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.orders.*') && request('admin_confirmed') == 'no' ? 'active' : '' }}"
                                    href="{{ route('admin.orders.index', ['admin_confirmed' => 'no']) }}">
                                    <i class="fas fa-check-circle"></i>
                                    Order Approvals
                                    @php
                                        // Count orders that need admin confirmation
                                        // Exclude cancelled, delivered, and returned orders
                                        $pendingOrdersCount = \App\Models\Order::where('admin_confirmed', 0)
                                            ->whereNotIn('order_status', ['cancelled', 'delivered', 'returned'])
                                            ->count();
                                        
                                        // Count provisional POs that need admin approval
                                        $pendingPOsCount = \App\Models\ProvisionalPO::where('status', \App\Models\ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL)
                                            ->count();
                                        
                                        // Total pending approvals
                                        $pendingOrderApprovalsCount = $pendingOrdersCount + $pendingPOsCount;
                                    @endphp
                                    @if ($pendingOrderApprovalsCount > 0)
                                        <span class="badge bg-warning text-dark ms-2">{{ $pendingOrderApprovalsCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.orders.*') && !request('admin_confirmed') ? 'active' : '' }}"
                                href="{{ route('admin.orders.index') }}">
                                <i class="fas fa-shopping-cart"></i>
                                Orders
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.orders.trader-orders.*') ? 'active' : '' }}"
                                href="{{ route('admin.orders.trader-orders.index') }}">
                                <i class="fas fa-truck"></i>
                                Trader Orders
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}"
                                href="{{ route('admin.shipping.index') }}">
                                <i class="fas fa-shipping-fast"></i>
                                Shipping & Logistics
                                @php
                                    $overdueShipmentsCount = \App\Models\TraderOrder::where(
                                        'fulfillment_status',
                                        'shipped',
                                    )
                                        ->where('goods_received_confirmed', false)
                                        ->where('shipped_at', '<', now()->subDays(7))
                                        ->count();
                                @endphp
                                @if ($overdueShipmentsCount > 0)
                                    <span class="badge bg-danger ms-2">{{ $overdueShipmentsCount }}</span>
                                @endif
                            </a>
                        </li>

                        @if (auth('admin')->user()->hasPermission('approval'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.verifications.*') ? 'active' : '' }}"
                                    href="{{ route('admin.verifications.index') }}">
                                    <i class="fas fa-certificate"></i>
                                    Verifications
                                </a>
                            </li>
                        @endif

                        <div class="nav-divider"></div>

                        <!-- FINANCIAL Section -->
                        <div class="nav-heading">Financial</div>

                        @if (auth('admin')->user()->hasPermission('payments'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"
                                    href="{{ route('admin.payments.index') }}">
                                    <i class="fas fa-credit-card"></i>
                                    Payments
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}"
                                    href="{{ route('admin.transactions.index') }}">
                                    <i class="fas fa-exchange-alt"></i>
                                    Transactions
                                </a>
                            </li>
                        @endif

                        <div class="nav-divider"></div>

                        <!-- REPORTS & ANALYTICS Section -->
                        <div class="nav-heading">Reports & Analytics</div>

                        @if (auth('admin')->user()->hasPermission('reports'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.index') }}">
                                    <i class="fas fa-chart-bar"></i>
                                    Dashboard
                                </a>
                            </li>
                            
                            <!-- Reports Submenu -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.inventory') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.inventory') }}">
                                    <i class="fas fa-boxes"></i>
                                    Inventory Status
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.shipments*') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.shipments') }}">
                                    <i class="fas fa-shipping-fast"></i>
                                    Shipment Reports
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.customers*') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.customers') }}">
                                    <i class="fas fa-users"></i>
                                    Customer Analytics
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.sales-analytics*') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.sales-analytics') }}">
                                    <i class="fas fa-chart-line"></i>
                                    Sales Analytics
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.sellers*') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.sellers') }}">
                                    <i class="fas fa-store"></i>
                                    Seller Performance
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.buyers*') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.buyers') }}">
                                    <i class="fas fa-user-friends"></i>
                                    Buyer Activity
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.products*') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.products') }}">
                                    <i class="fas fa-box-open"></i>
                                    Product Performance
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.financial*') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.financial') }}">
                                    <i class="fas fa-dollar-sign"></i>
                                    Financial Reports
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.approvals*') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.approvals') }}">
                                    <i class="fas fa-clock"></i>
                                    Approval Analytics
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.custom-builder*') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.custom-builder') }}">
                                    <i class="fas fa-tools"></i>
                                    Custom Report Builder
                                </a>
                            </li>
                        @endif

                        <div class="nav-divider"></div>

                        <!-- SYSTEM Section -->
                        <div class="nav-heading">System</div>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
                                href="{{ route('admin.settings.index') }}">
                                <i class="fas fa-cog"></i>
                                Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-0">
                <!-- Top Navbar -->
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <button class="btn btn-link d-md-none" type="button" onclick="toggleSidebar()">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h5 class="mb-0 ms-2">@yield('page-title', 'Dashboard')</h5>
                    </div>

                    <div class="dropdown">
                        <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#"
                            role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar me-2">
                                {{ substr(auth('admin')->user()->name, 0, 2) }}
                            </div>
                            <div class="d-none d-sm-block">
                                <div class="fw-semibold">{{ auth('admin')->user()->name }}</div>
                                <small class="text-muted">{{ auth('admin')->user()->email }}</small>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.profile') }}">
                                    <i class="fas fa-user me-2"></i>
                                    Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.change-password') }}">
                                    <i class="fas fa-key me-2"></i>
                                    Change Password
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i>
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Page Content -->
                <div class="main-content">
                    @hasSection('page-header')
                        <div class="page-header">
                            @yield('page-header')
                        </div>
                    @endif

                    <div class="page-content">
                        <!-- Flash Messages -->
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('warning'))
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                {{ session('warning') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('info'))
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <i class="fas fa-info-circle me-2"></i>
                                {{ session('info') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // CSRF token setup for AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Initialize DataTables
        $(document).ready(function() {
            $('.data-table').DataTable({
                responsive: true,
                pageLength: 15,
                lengthMenu: [
                    [10, 15, 25, 50, -1],
                    [10, 15, 25, 50, "All"]
                ],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });

            // Initialize Select2
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);
        });

        // Confirm delete actions
        function confirmDelete(message = 'Are you sure you want to delete this item?') {
            return confirm(message);
        }

        // Bulk action confirmation
        function confirmBulkAction(action, count) {
            const actionText = action.charAt(0).toUpperCase() + action.slice(1);
            return confirm(`Are you sure you want to ${action} ${count} selected items?`);
        }

        // Sidebar toggle function
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }
    </script>

    @stack('scripts')
</body>

</html>
