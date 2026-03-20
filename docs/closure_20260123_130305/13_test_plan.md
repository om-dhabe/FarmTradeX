# Test Plan - Mahamandi Platform

## 1. Test Objectives

### 1.1 Primary Objectives
- Verify all functional requirements are implemented
- Ensure data integrity across all transactions
- Validate security controls
- Confirm performance meets requirements
- Achieve minimum 70% code coverage

### 1.2 Scope
| Type | Coverage |
|------|----------|
| Unit Tests | Models, Services, Helpers |
| Feature Tests | Controllers, Routes, Middleware |
| Integration Tests | End-to-end workflows |
| UI Tests | Forms, validations, user flows |

---

## 2. Test Environment

### 2.1 Environment Configuration
```
Environment: Testing (phpunit.xml)
Database: SQLite in-memory
Cache: Array driver
Queue: Sync driver
Mail: Log driver
Session: Array driver
```

### 2.2 Test Data
- Seeded data from database/seeders
- Factory-generated test data
- Factories for: User, Product, Cart, Order

---

## 3. Test Types

### 3.1 Unit Tests

| Module | Coverage Target | Files |
|--------|-----------------|-------|
| Models | 80% | All model classes |
| Services | 90% | OrderService, PaymentService |
| Helpers | 100% | SettingsHelper |
| Traits | 100% | All traits |

**Key Unit Test Areas:**
- Model relationships
- Attribute casting
- Accessors/mutators
- Scopes
- Validation rules
- Helper functions

---

### 3.2 Feature Tests

| Module | Coverage Target | Description |
|--------|-----------------|-------------|
| Authentication | 100% | Login, logout, registration, password reset |
| Cart | 95% | Add, update, remove, validate |
| Checkout | 90% | Address, review, PO creation |
| Orders | 90% | Create, cancel, status updates |
| Payments | 95% | Online, offline, verification |
| Admin | 85% | CRUD operations, approvals |
| Products | 90% | CRUD, approval workflow |

---

### 3.3 Integration Tests

| Workflow | Priority | Description |
|----------|----------|-------------|
| Complete Purchase Flow | HIGH | Cart → Checkout → Payment → Order |
| Order Fulfillment | HIGH | Order → Split → Seller → Ship → Deliver |
| Product Approval | MEDIUM | Create → Submit → Admin Approve → Live |
| Payment Processing | HIGH | Online → Callback → Order Creation |
| Refund Flow | MEDIUM | Cancel → Refund → Transaction Record |

---

## 4. Test Schedule

### Phase 1: Core Tests (Week 1)
| Day | Focus Area | Tasks |
|-----|------------|-------|
| 1-2 | Authentication | Login, logout, registration tests |
| 3 | Cart Operations | Add, update, remove, validate |
| 4 | Checkout Flow | Address, review, PO creation |
| 5 | Payment Initiation | Razorpay integration |

### Phase 2: Business Logic (Week 2)
| Day | Focus Area | Tasks |
|-----|------------|-------|
| 1-2 | Order Management | Create, split, status updates |
| 3 | Seller Fulfillment | Ship, track, deliver |
| 4 | Admin Operations | Approvals, reports |
| 5 | Refund Processing | Cancellation, refunds |

### Phase 3: Edge Cases (Week 3)
| Day | Focus Area | Tasks |
|-----|------------|-------|
| 1-2 | Error Handling | 404, 500, validation errors |
| 3 | Permissions | Role-based access |
| 4 | Data Integrity | Transactions, race conditions |
| 5 | Performance | Load testing |

---

## 5. Test Data Strategy

### 5.1 Factories Required
```php
// Existing factories
UserFactory::new()
ProductFactory::new()
CartFactory::new()
OrderFactory::new()

// Need to create
ProductInventoryFactory::new()
TraderOrderFactory::new()
ProvisionalPOFactory::new()
PaymentTransactionFactory::new()
```

### 5.2 Seeded Data
- Categories and subcategories
- Parameters (grades, varieties)
- Units of measure
- Package types
- Admin users

---

## 6. Test Tools & Configuration

### 6.1 Configuration Files
- `phpunit.xml` - Test configuration
- `phpunit.xml.dist` - Distribution config
- `.env.testing` - Test environment

### 6.2 Testing Libraries
- PHPUnit 11.x
- Mockery for mocking
- Faker for test data
- Laravel dusk (if needed for browser tests)

---

## 7. Pass/Fail Criteria

### 7.1 Success Criteria
- All tests pass (0 failures)
- Code coverage >= 70%
- No security vulnerabilities
- All critical bugs fixed

### 7.2 Test Execution
```bash
# Run all tests
./vendor/bin/phpunit

# Run with coverage
./vendor/bin/phpunit --coverage-html coverage

# Run specific test suite
./vendor/bin/phpunit tests/Feature
./vendor/bin/phpunit tests/Unit

# Run single test
./vendor/bin/phpunit --filter test_user_can_register

# Run with verbose output
./vendor/bin/phpunit --verbose
```

---

## 8. Test Reporting

### 8.1 Reports Generated
- HTML Coverage Report
- JUnit XML Report
- Test Summary Report

### 8.2 Metrics Tracked
| Metric | Target |
|--------|--------|
| Test Count | 200+ |
| Assertions | 1000+ |
| Code Coverage | 70% |
| Pass Rate | 100% |
| Avg Test Duration | < 500ms |

---

## 9. Defect Management

### 9.1 Defect Severity
| Level | Description | Action |
|-------|-------------|--------|
| Critical | Data loss, security breach | Fix immediately |
| High | Major feature broken | Fix before release |
| Medium | Minor issue | Fix in current sprint |
| Low | Cosmetic issue | Backlog |

### 9.2 Defect Tracking
- Log in project management tool
- Include steps to reproduce
- Attach screenshots/logs
- Track fix verification
