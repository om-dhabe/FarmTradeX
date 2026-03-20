# AGENTS.md - FarmTradeX Development Guide

This file provides essential information for agentic coding agents working on the FarmTradeX agricultural trading platform (Laravel 11 + Vite).

## Essential Commands

### Development Server
```bash
# Start all services (server, queue, logs, vite) - recommended
composer run dev

# Individual services
php artisan serve              # Laravel server
php artisan queue:listen --tries=1  # Queue worker
php artisan pail --timeout=0   # Real-time logs
npm run dev                    # Vite frontend
```

### Testing
```bash
# Run all tests
./vendor/bin/phpunit

# Run specific test suite
./vendor/bin/phpunit tests/Feature
./vendor/bin/phpunit tests/Unit

# Run single test file
./vendor/bin/phpunit tests/Feature/CartTest.php

# Run single test method
./vendor/bin/phpunit --filter test_user_can_create_product

# Run tests with coverage
./vendor/bin/phpunit --coverage-html coverage
```

### Code Quality
```bash
# Format code (Laravel Pint)
./vendor/bin/pint

# Check formatting without changes
./vendor/bin/pint --dry-run

# Build frontend for production
npm run build
```

### Database
```bash
# Run migrations
php artisan migrate

# Fresh migration with seeding
php artisan migrate:fresh --seed

# Create new migration
php artisan make:migration create_table_name
```

## Code Style Guidelines

### PHP (Laravel)
- **PSRs**: Follow PSR-4 autoloading, PSR-12 coding style
- **Imports**: Group imports - Laravel facades first, then Eloquent models, then others
- **Classes**: PascalCase (e.g., `ProductController`, `OrderService`)
- **Methods/Variables**: camelCase (e.g., `$product`, `getProducts()`)
- **Constants**: UPPER_SNAKE_CASE (e.g., `DEFAULT_STATUS`)
- **Type Hints**: Always use return types and parameter types
- **DocBlocks**: Document public methods with @param and @return

### Model Conventions
```php
protected $fillable = ['name', 'email', 'phone'];
protected $hidden = ['password', 'remember_token'];

protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'settings' => 'array',
    ];
}
```

### Controller Structure
```php
class ProductController extends Controller
{
    public function index() { /* list */ }
    public function create() { /* show form */ }
    public function store(Request $request) { /* save */ }
    public function show(Product $product) { /* single */ }
    public function edit(Product $product) { /* edit form */ }
    public function update(Request $request, Product $product) { /* update */ }
    public function destroy(Product $product) { /* delete */ }
}
```

### Validation & Error Handling
```php
$request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
]);

// Use DB transactions for multi-step operations
DB::transaction(function () use ($order, $items) {
    $order->save();
    $order->items()->createMany($items);
});
```

### JavaScript (Alpine.js)
- **Import Style**: ES6 modules with `import/export`
- **Global Objects**: Attach to `window` (e.g., `window.Alpine`, `window.Swal`)
- **Directives**: Use `@click`, `@submit`, `x-data`, etc.

### CSS (Tailwind + Bootstrap)
- **Primary**: Tailwind CSS utilities
- **Secondary**: Bootstrap components
- **Custom**: CSS variables for theme colors

### Blade Templates
- Use `@extends`, `@section`, `@include`
- Include `@csrf` in all forms
- Use `@if`, `@foreach` for conditionals/loops

## Security Best Practices
- Always validate user input
- Include `@csrf` in forms
- Use Eloquent ORM or parameterized queries (prevent SQL injection)
- Escape output with `{{ }}` (Laravel's Blade escapes by default)
- Implement proper authorization (gates/policies)

## Key Packages
- Laravel 11.x, Alpine.js 3.4, Tailwind 3.1
- Bootstrap 5.3, SweetAlert2 11.26
- Chart.js 4.5, Razorpay 2.9
- Laravel DOMPDF 3.1, Maatwebsite Excel 3.1

## Environment
- `DB_CONNECTION=sqlite` (default)
- `APP_TIMEZONE=Asia/Kolkata`
- Timezone set to Asia/Kolkata in `.env`

## File Organization
```
app/
├── Http/Controllers/   # Web controllers
├── Models/            # Eloquent models
├── Services/          # Business logic
├── Mail/              # Email classes
├── Notifications/     # Notification classes
├── Events/            # Event classes
├── Listeners/         # Event listeners
├── Enums/             # PHP enums
├── Helpers/           # Helper functions
└── Traits/            # Reusable traits
```
