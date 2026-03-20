<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Buyer Panel - FarmTradeX')</title>
    <meta name="description" content="@yield('description', 'FarmTradeX Buyer Panel - Manage your orders and deliveries.')">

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
            --primary-color: #0ea5e9;
            --primary-dark: #0284c7;
            --secondary-color: #6b7280;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
            --sidebar-width: 260px;
            --navbar-height: 60px;
        }

        .buyer-sidebar {
            width: var(--sidebar-width);
            height: calc(100vh - var(--navbar-height));
            position: fixed;
            top: var(--navbar-height);
            left: 0;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .buyer-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--navbar-height);
            min-height: 100vh;
            background-color: #f1f5f9;
            transition: all 0.3s ease;
        }

        .buyer-navbar {
            height: var(--navbar-height);
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1001;
        }

        .sidebar-nav .nav-link {
            color: #dbeafe;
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

        .nav-divider {
            height: 1px;
            background-color: rgba(255, 255, 255, 0.2);
            margin: 0.5rem 1rem;
        }

        .badge-notify {
            position: relative;
            top: -2px;
        }
    </style>
</head>

<body>
    <!-- Top Navbar -->
    <nav class="buyer-navbar navbar navbar-expand-lg navbar-light">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('buyer.dashboard') }}">
                <img src="{{ asset('images/logo.png') }}" alt="FarmTradeX" height="40" class="me-2">
                <span class="fw-bold text-primary">FarmTradeX</span>
                <span class="badge bg-info ms-2">Buyer</span>
            </a>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                        data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle fa-lg text-primary"></i>
                        <span class="ms-2">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="{{ route('buyer.profile') }}"><i
                                    class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('buyer.settings') }}"><i
                                    class="fas fa-cog me-2"></i>Settings</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="buyer-sidebar">
        <nav class="sidebar-nav nav flex-column mt-3">
            <a class="nav-link {{ request()->routeIs('buyer.dashboard') ? 'active' : '' }}"
                href="{{ route('buyer.dashboard') }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>

            <a class="nav-link {{ request()->routeIs('buyer.orders.active') ? 'active' : '' }}"
                href="{{ route('buyer.orders.active') }}">
                <i class="fas fa-shopping-bag"></i>
                <span>Active Orders</span>
            </a>

            <a class="nav-link {{ request()->routeIs('buyer.orders.history') ? 'active' : '' }}"
                href="{{ route('buyer.orders.history') }}">
                <i class="fas fa-history"></i>
                <span>Order History</span>
            </a>

            <a class="nav-link {{ request()->routeIs('buyer.orders.tentative') ? 'active' : '' }}"
                href="{{ route('buyer.orders.tentative') }}">
                <i class="fas fa-clock"></i>
                <span>Tentative Orders</span>
                @php
                    $pendingPayments = \App\Models\Order::where('buyer_id', Auth::id())
                        ->where('payment_status', 'pending')
                        ->where('order_status', 'pending')
                        ->count();
                @endphp
                @if ($pendingPayments > 0)
                    <span class="badge bg-warning ms-auto">{{ $pendingPayments }}</span>
                @endif
            </a>

            <a class="nav-link {{ request()->routeIs('buyer.orders.purchase-orders') ? 'active' : '' }}"
                href="{{ route('buyer.orders.purchase-orders') }}">
                <i class="fas fa-file-invoice"></i>
                <span>Purchase Orders</span>
            </a>

            <a class="nav-link {{ request()->routeIs('buyer.shipping.pending-receipts') ? 'active' : '' }}"
                href="{{ route('buyer.shipping.pending-receipts') }}">
                <i class="fas fa-truck"></i>
                <span>Pending Receipts</span>
                @php
                    $pendingReceipts = \App\Models\TraderOrder::whereHas('parentOrder', function ($q) {
                        $q->where('buyer_id', Auth::id());
                    })
                        ->where('fulfillment_status', 'shipped')
                        ->where('goods_received_confirmed', false)
                        ->count();
                @endphp
                @if ($pendingReceipts > 0)
                    <span class="badge bg-danger ms-auto">{{ $pendingReceipts }}</span>
                @endif
            </a>

            <a class="nav-link {{ request()->routeIs('buyer.shipping.tracking') ? 'active' : '' }}"
                href="{{ route('buyer.shipping.tracking', ['orderId' => 'latest']) }}">
                <i class="fas fa-map-marker-alt"></i>
                <span>Track Shipment</span>
            </a>

            <div class="nav-divider my-3"></div>

            <a class="nav-link {{ request()->routeIs('buyer.payments.*') ? 'active' : '' }}"
                href="{{ route('buyer.payments.receipts') }}">
                <i class="fas fa-receipt"></i>
                <span>Payment Receipts</span>
            </a>

            <a class="nav-link {{ request()->routeIs('buyer.favorites.*') ? 'active' : '' }}"
                href="{{ route('buyer.favorites.index') }}">
                <i class="fas fa-heart text-danger"></i>
                <span>Favorites</span>
            </a>

            <a class="nav-link {{ request()->routeIs('buyer.notices.*') ? 'active' : '' }}"
                href="{{ route('buyer.notices.index') }}">
                <i class="fas fa-bullhorn"></i>
                <span>Notices</span>
            </a>

            <a class="nav-link {{ request()->routeIs('buyer.profile.*') ? 'active' : '' }}"
                href="{{ route('buyer.profile.edit') }}">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>

            <a class="nav-link" href="{{ route('home') }}">
                <i class="fas fa-store"></i>
                <span>Browse Products</span>
            </a>
        </nav>
    </div>
    <span>My Orders</span>
    </a>

    <a class="nav-link {{ request()->routeIs('buyer.shipping.*') ? 'active' : '' }}"
        href="{{ route('buyer.shipping.pending-receipts') }}">
        <i class="fas fa-box"></i>
        <span>Pending Receipts</span>
        @php
            $pendingCount = \App\Models\TraderOrder::whereHas('order', function ($q) {
                $q->where('buyer_id', auth()->id());
            })
                ->where('fulfillment_status', 'shipped')
                ->where('goods_received_confirmed', false)
                ->count();
        @endphp
        @if ($pendingCount > 0)
            <span class="badge bg-warning badge-notify ms-auto">{{ $pendingCount }}</span>
        @endif
    </a>

    <a class="nav-link {{ request()->routeIs('buyer.payments.*') ? 'active' : '' }}"
        href="{{ route('buyer.payments.index') }}">
        <i class="fas fa-credit-card"></i>
        <span>Payments</span>
    </a>

    <a class="nav-link {{ request()->routeIs('buyer.profile') ? 'active' : '' }}"
        href="{{ route('buyer.profile') }}">
        <i class="fas fa-user"></i>
        <span>Profile</span>
    </a>
    </nav>
    </div>

    <!-- Main Content -->
    <div class="buyer-content">
        <div class="container-fluid py-4">
            @yield('content')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/js/app.js'])

    <!-- Additional Scripts -->
    @stack('scripts')
</body>

</html>
