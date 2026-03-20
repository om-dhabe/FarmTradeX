# Mahamandi - Quick Reference Guide

**For**: Development Team  
**Date**: October 31, 2025  
**Purpose**: Fast lookup for common tasks and information

---

## 📂 WHERE TO FIND WHAT

### Starting Point
👉 **New to project?** → `specs/README.md`  
👉 **Need roadmap?** → `specs/PENDING_FEATURES_MASTER.md`  
👉 **Implementation guide?** → `specs/IMPLEMENTATION_SUMMARY.md`

### Phase-Specific Specs
📁 `specs/phase-1-user-management/` - Registration & KYC  
📁 `specs/phase-2-payment-integration/` - Payment systems  
📁 `specs/phase-3-shipping-logistics/` - Delivery & tracking  
📁 `specs/phase-4-admin-dashboard/` - Admin tools  
📁 `specs/phase-5-notifications/` - Email, SMS, WhatsApp  
📁 `specs/phase-6-reports-analytics/` - Reporting  
📁 `specs/phase-7-integrations/` - Third-party APIs  

### Existing Documentation
📄 `COMPLETE_FEATURE_ANALYSIS.md` - Original feature list  
📄 `FEATURE_PROGRESS_TRACKER.md` - Current status  
📄 `TASKS_28_30_VERIFICATION_REPORT.md` - Recent completion  
📄 `docs/CART_ORDER_FEATURE_ANALYSIS.md` - Cart system  

---

## 🎯 CURRENT SPRINT (Sprint 1)

### This Week's Focus
**User Registration & KYC (SPEC-001)**

### Tasks
- [ ] Database migrations for traders table
- [ ] Create registration controllers
- [ ] Build guest registration UI
- [ ] Build buyer registration UI
- [ ] Build vendor registration UI
- [ ] Implement OTP system
- [ ] Create admin KYC verification interface

### Goal
Users can register, upload documents, and admins can approve.

---

## ⚡ QUICK COMMANDS

### Development
```bash
# Start dev server
php artisan serve

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Run tests
php artisan test
php artisan test --filter=UserRegistrationTest

# Generate files
php artisan make:controller UserController
php artisan make:model User
php artisan make:migration create_users_table
php artisan make:request UserRegistrationRequest
```

### Git Workflow
```bash
# Start new feature
git checkout -b feature/spec-001-user-registration

# Commit changes
git add .
git commit -m "feat: implement guest registration (SPEC-001)"

# Push and create PR
git push origin feature/spec-001-user-registration
```

---

## 📊 PROJECT STATUS AT A GLANCE

### ✅ Completed (41%)
- Product catalog management
- Consignment & inventory system
- Cart management
- Order processing core
- Multi-vendor order splitting

### 🔴 Critical (Next 4 Weeks)
- User registration & KYC
- Payment gateway integration
- Admin approval workflows
- Email notifications

### 🟡 High Priority (Weeks 5-12)
- Shipping & logistics
- Seller dashboard
- Buyer dashboard
- Admin tools

### 🟢 Medium Priority (Post-Launch)
- Advanced notifications
- Reports & analytics
- Third-party integrations

---

## 🗂️ DATABASE TABLES

### Existing Core Tables
- `traders` - User/trader accounts
- `products` - Product catalog
- `product_inventory` - Inventory with consignments
- `categories` - Product categories
- `sub_categories` - Product subcategories
- `consignments` - Packaging types
- `consignment_quantities` - Predefined quantities
- `carts` - Shopping carts
- `cart_items` - Cart line items
- `orders` - Main orders
- `order_items` - Order line items
- `provisional_pos` - Provisional purchase orders
- `trader_orders` - Supplier split orders

### To Be Created (Phase 1)
- `statutory_details` - GST, PAN, etc.
- `trader_documents` - Uploaded KYC docs
- `otp_verifications` - OTP tracking
- `bank_details` - Bank account info (exists, needs enhancement)

---

## 🔑 KEY CONSTANTS

### User Types
```php
const TYPE_GUEST = 1;
const TYPE_BUYER = 2;
const TYPE_SELLER = 3;
const TYPE_BOTH = 4;
```

### User Status
```php
const STATUS_PENDING = 0;
const STATUS_ACTIVE = 1;
const STATUS_SUSPENDED = 2;
const STATUS_REJECTED = 3;
```

### Order Status
```php
'pending', 'confirmed', 'processing', 
'shipped', 'delivered', 'cancelled'
```

### Payment Status
```php
'pending', 'paid', 'failed', 'refunded'
```

---

## 🌐 API ENDPOINTS QUICK REFERENCE

### Authentication
```
POST   /register/guest
POST   /register/buyer
POST   /register/vendor
POST   /api/send-otp
POST   /api/verify-otp
POST   /login
POST   /logout
```

### Cart
```
POST   /api/cart/add
PUT    /api/cart/update/{id}
DELETE /api/cart/remove/{id}
GET    /api/cart
GET    /api/cart/count
```

### Orders
```
GET    /orders
GET    /orders/{id}
POST   /checkout/place-order
POST   /orders/{id}/cancel
```

### Admin
```
GET    /admin/kyc/pending
POST   /admin/kyc/{id}/approve
POST   /admin/kyc/{id}/reject
```

---

## 🧪 TESTING CHECKLIST

### Before Committing
- [ ] All tests pass (`php artisan test`)
- [ ] Code follows PSR-12
- [ ] No debug statements left
- [ ] Variables properly named
- [ ] Functions documented
- [ ] No security vulnerabilities

### Before PR
- [ ] Feature tests written
- [ ] Unit tests written
- [ ] Manual testing done
- [ ] No breaking changes
- [ ] Migrations tested
- [ ] Documentation updated

---

## 📧 EMAIL TEMPLATES

### Registration Emails
1. **Registration Submitted** - To trader after form submission
2. **Registration Approved** - Welcome email with vendor ID
3. **Registration Rejected** - With reasons and resubmission steps
4. **OTP Verification** - OTP code for mobile verification

### Order Emails
1. **Order Placed** - Order confirmation
2. **Order Confirmed** - Trader accepted
3. **Order Shipped** - Tracking details
4. **Order Delivered** - Thank you

### Payment Emails
1. **Payment Received** - Receipt
2. **Payment Failed** - Retry instructions
3. **Refund Processed** - Refund confirmation

---

## 🔐 SECURITY REMINDERS

### Always
✅ Validate all inputs  
✅ Sanitize all outputs  
✅ Use CSRF tokens  
✅ Hash passwords (bcrypt)  
✅ Encrypt sensitive data  
✅ Rate limit APIs  
✅ Log security events  

### Never
❌ Store plain passwords  
❌ Trust user input  
❌ Expose sensitive data in URLs  
❌ Use GET for state changes  
❌ Hardcode credentials  
❌ Disable HTTPS  

---

## 📝 CODE STANDARDS

### Naming Conventions
```php
// Classes: PascalCase
class UserController {}

// Methods: camelCase
public function registerUser() {}

// Variables: snake_case
$user_name = 'John';

// Constants: UPPER_CASE
const MAX_ATTEMPTS = 3;
```

### Laravel Conventions
```php
// Route names
Route::get('/users', [UserController::class, 'index'])
     ->name('users.index');

// View names
return view('users.index');

// Model relationships
public function orders()
{
    return $this->hasMany(Order::class);
}
```

---

## 🐛 COMMON ISSUES & FIXES

### Issue: Migration Error
```bash
# Solution: Rollback and re-run
php artisan migrate:rollback
php artisan migrate
```

### Issue: Route Not Found
```bash
# Solution: Clear and cache
php artisan route:clear
php artisan route:cache
```

### Issue: Class Not Found
```bash
# Solution: Dump autoload
composer dump-autoload
```

### Issue: Permission Denied
```bash
# Solution: Fix permissions
chmod -R 775 storage bootstrap/cache
```

---

## 📞 WHO TO CONTACT

### Code Review
- Check Slack: #code-review
- Ping: @senior-dev

### Bug Reports
- Create issue in GitHub/Jira
- Tag: `bug`
- Include: Steps to reproduce

### Questions
- Daily standup (10:00 AM)
- Slack: #mahamandi-dev
- Email: dev@mahamandi.com

---

## 🚀 DEPLOYMENT

### Staging
```bash
git push staging main
# Auto-deploys via CI/CD
```

### Production
```bash
# Create release branch
git checkout -b release/v1.0.0

# Tag release
git tag -a v1.0.0 -m "Release version 1.0.0"
git push origin v1.0.0

# Requires manual approval
```

---

## 📊 METRICS TO TRACK

### Daily
- Tests passing
- Build status
- Error rate

### Weekly
- Sprint velocity
- Test coverage
- Code review time

### Monthly
- Feature completion rate
- Bug density
- User adoption

---

## 🎯 SUCCESS CRITERIA

### Sprint 1 Success
✅ Users can register (all types)  
✅ Documents can be uploaded  
✅ OTP system working  
✅ Admin can approve/reject  
✅ Emails being sent  
✅ Tests passing (80%+ coverage)  

---

## 📚 LEARNING RESOURCES

### Laravel
- [Laravel Docs](https://laravel.com/docs/11.x)
- [Laracasts](https://laracasts.com)

### Testing
- [PHPUnit Docs](https://phpunit.de)
- [Laravel Testing Docs](https://laravel.com/docs/11.x/testing)

### Frontend
- [Bootstrap 5](https://getbootstrap.com/docs/5.3/)
- [Alpine.js](https://alpinejs.dev)

---

## ⏰ IMPORTANT DEADLINES

- **Sprint 1 Demo**: Week 2 Friday
- **Phase 1 Complete**: Week 4
- **Payment Integration**: Week 7
- **MVP Launch**: Week 16-20

---

## 💡 TIPS FOR SUCCESS

1. **Read Specs First**: Don't start coding without reading the spec
2. **Test as You Go**: Write tests before/during development
3. **Ask Questions Early**: Don't waste time being stuck
4. **Follow Conventions**: Use Laravel/PHP standards
5. **Document Changes**: Update docs when you change code
6. **Review Others' Code**: Learn from peer reviews
7. **Keep PRs Small**: Easier to review, faster to merge

---

## 🎉 CELEBRATION MILESTONES

- ✅ First user registered
- ✅ First order completed
- ✅ First payment processed
- ✅ 100 users registered
- ✅ 100 orders completed
- ✅ Launch day! 🚀

---

**Keep this file bookmarked for quick reference!**

**Last Updated**: October 31, 2025  
**Maintained By**: Development Team
