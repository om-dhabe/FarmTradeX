# Technical Specification - Mahamandi Platform

## Architecture Overview

```
┌─────────────────────────────────────────────────────────────────────┐
│                         Client Layer                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌────────────┐ │
│  │   Browser   │  │   Mobile    │  │    API      │  │  Admin UI  │ │
│  │  (Blade)    │  │  (Responsive│  │  (REST)     │  │  (Blade)   │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └────────────┘ │
└─────────────────────────────────────────────────────────────────────┘
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────────┐
│                      Laravel Application                             │
│  ┌───────────────────────────────────────────────────────────────┐ │
│  │                    HTTP Kernel                                 │ │
│  │  Middleware: Auth, Profile Completion, Role Checks            │ │
│  └───────────────────────────────────────────────────────────────┘ │
│  ┌───────────────────────────────────────────────────────────────┐ │
│  │                  Service Layer                                 │ │
│  │  OrderService, PaymentService, ReportService, ExportService   │ │
│  └───────────────────────────────────────────────────────────────┘ │
│  ┌───────────────────────────────────────────────────────────────┐ │
│  │                   Controllers (MVC)                            │ │
│  │  Admin/*, Trader/*, Buyer/*, Auth/*, Website/*                │ │
│  └───────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────┘
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────────┐
│                        Data Layer                                    │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌────────────┐ │
│  │  Eloquent   │  │  Migrations │  │   Seeders   │  │   Cache    │ │
│  │    ORM      │  │  (83 files) │  │  (31 files) │  │  (Redis)   │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └────────────┘ │
│  ┌─────────────┐  ┌─────────────┐  ┌────────────────────────────┐  │
│  │   Queue     │  │    Jobs     │  │  Console Commands          │  │
│  │  (Database) │  │  (Async)    │  │  (Scheduled)               │  │
│  └─────────────┘  └─────────────┘  └────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────────┘
```

## Technology Stack

### Backend
| Component | Technology | Version |
|-----------|------------|---------|
| Runtime | PHP | ^8.2 |
| Framework | Laravel | 11.x |
| Database | SQLite (dev) / MySQL (prod) | 8.0+ |
| Queue Driver | Database | - |
| Cache Driver | Redis / Database | - |
| Search | MySQL LIKE / Full-Text | - |

### Frontend
| Component | Technology | Version |
|-----------|------------|---------|
| Build Tool | Vite | ^6.0 |
| CSS Framework | Tailwind CSS | ^3.1 |
| UI Components | Bootstrap | 5.3 |
| JavaScript | Alpine.js | 3.4 |
| HTTP Client | Axios | ^1.7 |
| Charts | Chart.js | 4.5 |
| Alerts | SweetAlert2 | 11.26 |

### External Integrations
| Service | Purpose | Status |
|---------|---------|--------|
| Razorpay | Payment Gateway | ✅ Complete |
| Laravel DOMPDF | PDF Generation | ✅ Installed |
| Maatwebsite Excel | Export to Excel | ✅ Installed |
| Laravel Snappy | PDF Generation | ✅ Installed |

## Authentication System

### Guards
| Guard | Provider | Model | Purpose |
|-------|----------|-------|---------|
| web | eloquent | User (Trader) | Frontend trader authentication |
| admin | eloquent | AdminUser | Admin panel authentication |

### Middleware Stack
```php
// Public routes
- web (session, cookies)

// Trader routes (auth:trader)
// Additional: profile.completion (blocks incomplete profiles)
// Additional: prevent.buyer.products (prevents buyers from creating products)

// Admin routes (admin.auth)
// Additional: admin.auth:{permission} (role-based: users, masters, approvals, payments, reports)
```

## Project Structure

```
mahamandi/
├── app/
│   ├── Console/
│   │   └── Commands/           # Artisan commands (10+ commands)
│   ├── Events/                 # Event classes
│   ├── Exceptions/             # Custom exceptions
│   ├── Helpers/                # Helper functions (SettingsHelper.php)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # 25+ admin controllers
│   │   │   ├── Auth/           # 8 auth controllers
│   │   │   ├── Buyer/          # 6 buyer controllers
│   │   │   ├── Trader/         # 13 trader controllers
│   │   │   └── Website/        # Public website controller
│   │   └── Middleware/         # Custom middleware
│   ├── Jobs/                   # Queue jobs
│   ├── Listeners/              # Event listeners
│   ├── Mail/                   # Mailables
│   ├── Models/                 # 50+ Eloquent models
│   ├── Notifications/          # Notification classes
│   ├── Observers/              # Model observers
│   ├── Providers/              # Service providers
│   ├── Rules/                  # Validation rules
│   ├── Services/               # Business logic services (8 services)
│   └── Traits/                 # Reusable traits
├── bootstrap/                  # Laravel bootstrap
├── config/                     # Configuration files
├── database/
│   ├── factories/              # Model factories
│   ├── migrations/             # 83 migration files
│   └── seeders/                # 31 seeder files
├── resources/
│   ├── css/                    # Stylesheets
│   ├── js/                     # JavaScript files
│   └── views/                  # 150+ Blade templates
├── routes/
│   ├── web.php                 # Main routes (570+ lines)
│   ├── api.php                 # API routes
│   └── console.php             # Console routes
├── storage/
│   ├── app/                    # Application files
│   ├── framework/              # Framework cache
│   └── logs/                   # Application logs
└── tests/                      # 10 test files
```

## Key Services

### OrderService
- Handles order creation from provisional PO
- Manages order splitting to multiple traders
- Processes order reassignments
- Handles cancellations and refunds

### Payment/RazorpayGatewayService
- Creates Razorpay orders
- Processes payment callbacks
- Handles webhooks
- Manages refunds

### ProvisionalPOPdfService
- Generates PDF for provisional purchase orders
- Custom PDF templates with company branding

### TraderOrderPdfService
- Generates PDF for trader orders
- Packing slips
- Invoice generation

### ReportService
- Generates reports with filters
- Export functionality (CSV, PDF, Excel)

### ExportService
- Excel export using Maatwebsite
- CSV generation
- Report formatting

### ChartService
- Dashboard charts
- Analytics visualizations

### ReportAuditService
- Audit logging for report access
- Statistics tracking

## API Contracts

### Public API Endpoints

| Method | Endpoint | Purpose |
|--------|----------|---------|
| GET | /api/cart/count | Get cart item count |
| GET | /api/cart/mini | Get mini cart |
| POST | /api/cart/add | Add item to cart |
| PUT | /api/cart/update/{itemId} | Update cart item |
| DELETE | /api/cart/remove/{itemId} | Remove cart item |
| GET | /api/products/search | Search products |
| POST | /api/payment/razorpay/webhook | Payment webhook |

### Internal API Endpoints

| Method | Endpoint | Purpose |
|--------|----------|---------|
| GET | /trader/api/consignments/{id}/quantities | Get consignment quantities |
| GET | /admin/categories/{id}/subcategories | Get subcategories |
| GET | /admin/states/{id}/cities | Get cities |
| GET | /admin/uom/by-type | Get UOM by type |

## Database Schema

### Primary Tables

| Table | Purpose | Relations |
|-------|---------|-----------|
| users (traders) | Trader accounts | 1:N addresses, orders, products, documents |
| admin_users | Admin accounts | 1:N order_confirmations |
| products | Product listings | BelongsTo trader, category, subcategory |
| product_inventory | Inventory items | BelongsTo product, consignment |
| carts | Shopping carts | BelongsTo user, 1:N cart_items |
| cart_items | Cart items | BelongsTo cart, product, inventory |
| orders | Parent orders | BelongsTo buyer, 1:N order_items, trader_orders |
| order_items | Order line items | BelongsTo order, product, inventory |
| trader_orders | Split orders | BelongsTo parent order, trader |
| provisional_pos | Purchase orders | BelongsTo buyer, 1:N order_items |
| payment_transactions | Payment records | BelongsTo provisional_po, gateway |
| buyer_payment_receipts | Payment receipts | BelongsTo buyer, order |

### Supporting Tables

| Table | Purpose |
|-------|---------|
| categories | Product categories |
| sub_categories | Product subcategories |
| parameters | Dynamic product parameters |
| unit_of_measures | Units of measurement |
| package_types | Shipping package types |
| countries, states, cities | Location data |
| trader_documents | Uploaded documents |
| bank_details, trader_bank_accounts | Bank information |
| statutory_details | Tax information |
| buyer_addresses, trader_addresses | Addresses |
| notices, notice_reads | Notifications |
| subscriptions, subscription_plans | Subscription system |
| commissions_vouchers | Commission tracking |
| refunds | Refund records |
| penalties | Penalty records |
| consignments, consignment_quantities | Shipping |
| settings | Configuration |
| report_audit_logs | Audit trail |

## Deployment Assumptions

### Environment Variables Required
```env
APP_NAME=Mahamandi
APP_ENV=local/production
APP_DEBUG=true/false
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mahamandi
DB_USERNAME=root
DB_PASSWORD=

CACHE_DRIVER=redis
QUEUE_CONNECTION=database
SESSION_DRIVER=database

RAZORPAY_KEY_ID=
RAZORPAY_KEY_SECRET=

MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
```

### Production Requirements
- PHP 8.2+ with extensions: mbstring, xml, bcmath, curl, json
- MySQL 8.0+ or MariaDB 10.4+
- Redis 6.0+ for caching and queues
- Node.js 18+ for Vite build
- Storage for uploaded files (S3 recommended)
- SSL certificate for HTTPS

### Scheduled Commands
```bash
# Monitor dispatch commitments
php artisan monitor:dispatch-commitments

# Check inventory expiry
php artisan check:inventory-expiry

# Process reports
php artisan reports:generate
```

## Infrastructure Dependencies

| Service | Type | Purpose |
|---------|------|---------|
| Web Server | Nginx/Apache | HTTP serving |
| Database | MySQL | Primary data store |
| Cache | Redis | Session, cache, queues |
| Storage | Local/S3 | File uploads |
| Queue Worker | Supervisor | Background jobs |
| Scheduler | Cron | Scheduled tasks |

## Security Measures

| Measure | Implementation |
|---------|----------------|
| CSRF Protection | @csrf in all forms, VerifyCsrfToken middleware |
| SQL Injection | Eloquent ORM, parameter binding |
| XSS Protection | Blade escaping {{ }} |
| Auth Guards | Separate guards for trader and admin |
| Role Middleware | Permission-based access control |
| File Validation | MIME type checking, size limits |
| Password Hashing | bcrypt/argon2 |
| Session Security | Secure, http-only cookies |
