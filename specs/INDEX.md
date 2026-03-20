# Specification Documents Index
## Mahamandi Platform - Feature Implementation Guide

**Version**: 1.0  
**Date**: October 31, 2025

---

## Document Structure

This folder contains detailed implementation specifications for all pending features required to launch the Mahamandi platform.

### How to Use These Documents

Each specification document contains:
- Feature description and user stories
- Current implementation status
- Technical specifications (controller methods, routes, views)
- Database requirements
- UI/UX mockups (in Blade template format)
- Acceptance criteria
- Testing scenarios
- Implementation checklist

### Implementation Order

Follow the documents in sequence within each priority category:

**🔴 CRITICAL PRIORITY** (Must implement first)
- SPEC-01: Seller Order Management (Tasks 52-54)
- SPEC-05: Buyer Order Management (Tasks 67-72)

**🟡 HIGH PRIORITY** (Implement next)
- SPEC-02: Seller Catalogue Management (Tasks 55-59)
- SPEC-06: Buyer Favorites & Profile (Tasks 73-75)

**🟢 MEDIUM PRIORITY** (Implement last)
- SPEC-03: Seller Profile Management (Task 60)
- SPEC-04: Seller Financial Features (Tasks 61-65)

---

## Seller Features

### SPEC-01: Order Management (Tasks 52-54)
**File**: `seller-features/SPEC-01-ORDER-MANAGEMENT.md`
**Estimated Effort**: 13-15 hours
**Status**: Complete specification

**Includes**:
- Task 52: Sales Orders List View
- Task 53: Proforma Invoices Management
- Task 54: Active vs Closed Orders

**Backend Status**: ✅ Complete (Controllers ready)
**Frontend Status**: ⚠️ Needs enhancement

---

### SPEC-02: Catalogue Management (Tasks 55-59)
**File**: `seller-features/SPEC-02-CATALOGUE-MANAGEMENT.md`
**Estimated Effort**: 15-17 hours
**Status**: Ready for implementation

**Includes**:
- Task 55: My Catalogue Overview
- Task 56: Product Catalogue Preview
- Task 57: Review & Revise Products
- Task 58: Remove/Suspend Products
- Task 59: Expired Products Management

**Backend Status**: ✅ Mostly complete
**Frontend Status**: ⚠️ Needs new views

---

### SPEC-03: Profile Management (Task 60)
**File**: `seller-features/SPEC-03-PROFILE-MANAGEMENT.md`
**Estimated Effort**: 4-6 hours
**Status**: Ready for implementation

**Includes**:
- Task 60: Seller Profile Edit
- Company information
- Contact details
- Business documents
- Photo uploads

**Backend Status**: ✅ Complete
**Frontend Status**: ⚠️ Needs enhancement

---

### SPEC-04: Financial Features (Tasks 61-65)
**File**: `seller-features/SPEC-04-FINANCIAL-FEATURES.md`
**Estimated Effort**: 22-26 hours
**Status**: Ready for implementation

**Includes**:
- Task 61: Bank Account Management
- Task 62: Payment Receipts View
- Task 63: Commission Reports
- Task 64: Subscription Management (Future)
- Task 65: Notices Management

**Backend Status**: ⚠️ Partial (Models exist, controllers needed)
**Frontend Status**: ❌ All new views needed

---

## Buyer Features

### SPEC-05: Order Management (Tasks 67-72)
**File**: `buyer-features/SPEC-05-ORDER-MANAGEMENT.md`
**Estimated Effort**: 18-22 hours
**Status**: Ready for implementation

**Includes**:
- Task 67: Active Orders View
- Task 68: Orders History View
- Task 69: Tentative Orders View
- Task 70: Payment Receipts View
- Task 71: Purchase Orders List
- Task 72: Goods Tracking Interface

**Backend Status**: ✅ Controllers complete
**Frontend Status**: ❌ All views needed

---

### SPEC-06: Favorites & Profile (Tasks 73-75)
**File**: `buyer-features/SPEC-06-FAVORITES-PROFILE.md`
**Estimated Effort**: 12-15 hours
**Status**: Ready for implementation

**Includes**:
- Task 73: Favorites Management
- Task 74: Profile Management
- Task 75: Notices Widget

**Backend Status**: ❌ New implementation needed
**Frontend Status**: ❌ All new views needed

---

## Testing Specifications

### TEST-01: Seller Features Testing
**File**: `testing/TEST-01-SELLER-FEATURES.md`
**Includes**:
- Test cases for all seller features
- Manual testing guide
- Automated test scenarios
- Performance testing requirements

### TEST-02: Buyer Features Testing
**File**: `testing/TEST-02-BUYER-FEATURES.md`
**Includes**:
- Test cases for all buyer features
- User acceptance testing scenarios
- Cross-browser testing
- Mobile responsiveness testing

### TEST-03: Integration Testing
**File**: `testing/TEST-03-INTEGRATION-TESTING.md`
**Includes**:
- End-to-end workflow testing
- Payment integration testing
- Order lifecycle testing
- Multi-user scenarios

---

## Quick Reference

### Already Implemented (No Action Needed)
✅ Task 21: Multi-Vendor Order Splitting
✅ Task 22: Cart Management
✅ Task 23: Purchase Order Generation
✅ Task 24: Supplier Order Management
✅ Task 25: Tentative Orders
✅ Task 26: Order Cancellation
✅ Task 27: Order Status Tracking
✅ Task 51: Seller Dashboard (Enhanced)
✅ Task 66: Buyer Dashboard (Created)

### Pending Implementation (This Folder)
⚠️ Tasks 52-54: Seller Order Management Views
⚠️ Tasks 55-59: Seller Catalogue Management
⚠️ Task 60: Seller Profile Management
⚠️ Tasks 61-65: Seller Financial Features
⚠️ Tasks 67-72: Buyer Order Management Views
⚠️ Tasks 73-75: Buyer Favorites & Profile

---

## Implementation Timeline

### Week 1: Core Order Views
**Days 1-3**: Seller Order Management (SPEC-01)
**Days 4-7**: Buyer Order Management (SPEC-05)

### Week 2: Catalogue & Profile
**Days 1-3**: Seller Catalogue Management (SPEC-02)
**Days 4-5**: Buyer Favorites & Profile (SPEC-06)
**Days 6-7**: Seller Profile Management (SPEC-03)

### Week 3: Financial & Testing
**Days 1-4**: Seller Financial Features (SPEC-04)
**Days 5-7**: Complete Testing & Bug Fixes

---

## Technical Prerequisites

### Development Environment
- PHP 8.1+
- Laravel 11
- MySQL 8.0+
- Node.js 18+ (for assets)
- Composer 2.x

### Frontend Stack
- Blade Templates
- Bootstrap 5.3.2
- FontAwesome 6.4.0
- jQuery 3.6.0
- Axios for AJAX

### Testing Tools
- PHPUnit for unit tests
- Laravel Dusk for browser tests
- Postman for API testing

---

## Database Schema Status

### Existing Tables (All Ready)
✅ `orders` - Parent buyer orders
✅ `trader_orders` - Seller-specific orders
✅ `order_items` - Line items
✅ `provisional_pos` - Proforma invoices
✅ `buyer_payment_receipts` - Payment proofs
✅ `products` - Product catalog
✅ `product_inventory` - Consignment inventory
✅ `traders` - Seller accounts
✅ `users` - Buyer accounts
✅ `bank_details` - Bank accounts
✅ `commission_vouchers` - Commission tracking

### New Tables Needed
❌ `favorites` - Buyer favorites (Task 73)
❌ `notifications` - System notices (Tasks 65, 75)

---

## Coding Standards

### Laravel Best Practices
- Follow PSR-12 coding standards
- Use resource controllers
- Implement form requests for validation
- Use Eloquent relationships
- Cache frequently accessed data

### Frontend Guidelines
- Mobile-first responsive design
- Accessibility (WCAG 2.1 Level AA)
- Progressive enhancement
- SEO-friendly markup

### Security Requirements
- CSRF protection on all forms
- Input validation and sanitization
- Authorization checks (policies)
- Rate limiting on APIs
- SQL injection prevention

---

## Support & Contact

For questions or clarifications on any specification:
1. Review the detailed spec document
2. Check the Master Roadmap (`00-MASTER-ROADMAP.md`)
3. Review existing implementation in codebase
4. Document any blocking issues

---

## Version History

| Version | Date | Changes |
|---------|------|---------|
| 1.0 | Oct 31, 2025 | Initial specification set created |

---

**Next Steps**:
1. Review this index
2. Read SPEC-01 for detailed example
3. Begin implementation in priority order
4. Track progress in project management tool
5. Update status as features complete

