# Mahamandi Platform - Master Feature Roadmap
## Pre-Launch Pending Features Implementation Plan

**Document Version**: 1.0  
**Date**: October 31, 2025  
**Status**: Ready for Implementation  
**Priority**: Production Launch Readiness

---

## Executive Summary

This document provides a comprehensive roadmap for implementing all pending features required to take the Mahamandi multi-vendor e-commerce platform live. The platform currently has a solid foundation with core order management, cart, checkout, and payment workflows implemented. This roadmap focuses on enhancing user-facing dashboards and completing essential buyer/seller features.

### Current Status Overview

**✅ COMPLETED (Production Ready)**
- ✅ Multi-vendor order splitting engine
- ✅ Cart management system
- ✅ Purchase order generation
- ✅ Provisional PO workflow
- ✅ Payment verification
- ✅ Supplier order management
- ✅ Order status tracking
- ✅ Admin approval workflows
- ✅ Product catalog management
- ✅ Inventory management with consignments
- ✅ Trader (Seller) dashboard (enhanced)
- ✅ Buyer dashboard (created)

**⚠️ PENDING (This Roadmap)**
- ⚠️ Seller order management views (Tasks 52-54)
- ⚠️ Seller catalogue management (Tasks 55-59)
- ⚠️ Seller profile & financial features (Tasks 60-65)
- ⚠️ Buyer order management views (Tasks 67-72)
- ⚠️ Buyer favorites & profile (Tasks 73-75)

---

## Feature Categories & Priority

### 🔴 CRITICAL PRIORITY (Must-Have for Launch)

#### Category A: Seller Order Management (Tasks 52-54)
- **Task 52**: Sales Orders List View
- **Task 53**: Proforma Invoices Management
- **Task 54**: Active vs Closed Orders

**Impact**: Core seller functionality
**Timeline**: 2-3 days
**Dependencies**: None (all backend ready)

#### Category B: Buyer Order Management (Tasks 67-72)
- **Task 67**: Active Orders View
- **Task 68**: Orders History View
- **Task 69**: Tentative Orders View
- **Task 70**: Payment Receipts View
- **Task 71**: Purchase Orders List
- **Task 72**: Goods Tracking Interface

**Impact**: Core buyer functionality
**Timeline**: 3-4 days
**Dependencies**: None (controllers ready, views needed)

---

### 🟡 HIGH PRIORITY (Important for User Experience)

#### Category C: Seller Catalogue Management (Tasks 55-59)
- **Task 55**: My Catalogue Overview
- **Task 56**: Product Catalogue Preview
- **Task 57**: Review & Revise Products
- **Task 58**: Remove/Suspend Products
- **Task 59**: Expired Products Management

**Impact**: Product lifecycle management
**Timeline**: 2-3 days
**Dependencies**: Product model already complete

#### Category D: Buyer Profile & Favorites (Tasks 73-75)
- **Task 73**: Favorites Management
- **Task 74**: Profile Management
- **Task 75**: Notices Widget

**Impact**: User engagement & personalization
**Timeline**: 2 days
**Dependencies**: None

---

### 🟢 MEDIUM PRIORITY (Enhanced Features)

#### Category E: Seller Profile & Financial (Tasks 60-65)
- **Task 60**: Seller Profile Management
- **Task 61**: Bank Account Management
- **Task 62**: Payment Receipts View
- **Task 63**: Commission Reports
- **Task 64**: Subscription Management
- **Task 65**: Notices Management

**Impact**: Financial transparency & seller tools
**Timeline**: 3-4 days
**Dependencies**: Payment system already implemented

---

## Implementation Phases

### Phase 1: Core Order Views (Week 1)
**Duration**: 5-7 days  
**Goal**: Complete all order management interfaces

**Tasks Included**:
- Task 52-54: Seller order views
- Task 67-72: Buyer order views

**Deliverables**:
- Fully functional seller order management interface
- Complete buyer order tracking system
- Payment receipts display
- Order history with filters
- Active/tentative order segregation

**Success Criteria**:
- Sellers can view and manage all their orders
- Buyers can track all orders end-to-end
- All order statuses display correctly
- Filters and search work properly

---

### Phase 2: Catalogue & Product Management (Week 2)
**Duration**: 3-4 days  
**Goal**: Complete product lifecycle management

**Tasks Included**:
- Task 55-59: Seller catalogue management

**Deliverables**:
- Catalogue overview dashboard
- Product preview functionality
- Bulk edit/update products
- Suspend/remove products
- Expired products alerts

**Success Criteria**:
- Sellers can manage complete product lifecycle
- Easy to find and update products
- Clear visibility of product approval status
- Expired products handled properly

---

### Phase 3: User Profiles & Engagement (Week 2)
**Duration**: 2-3 days  
**Goal**: Complete user experience features

**Tasks Included**:
- Task 73-75: Buyer favorites & profile
- Task 60: Seller profile management

**Deliverables**:
- Buyer favorites system
- Profile edit pages
- Notices/alerts widget
- Seller profile management

**Success Criteria**:
- Users can save favorite products
- Easy profile updates
- Real-time notices display
- Complete profile information

---

### Phase 4: Financial & Reporting (Week 3)
**Duration**: 3-4 days  
**Goal**: Complete financial transparency tools

**Tasks Included**:
- Task 61-65: Seller financial features

**Deliverables**:
- Bank account management
- Payment receipts listing
- Commission reports
- Subscription tracking
- Financial notices

**Success Criteria**:
- Sellers can view all financial transactions
- Commission calculations visible
- Payment history accessible
- Bank details manageable

---

## Technical Architecture

### Database Schema Status
**Status**: ✅ Complete - No structural changes needed

All required tables exist:
- `orders` - Parent buyer orders
- `trader_orders` - Seller-specific orders
- `order_items` - Line items with fulfillment tracking
- `provisional_pos` - Pre-payment purchase orders
- `buyer_payment_receipts` - Payment proofs
- `products` - Product catalog
- `product_inventory` - Consignment-based inventory
- `traders` - Seller accounts
- `users` - Buyer accounts

### API Endpoints Status
**Status**: ✅ Complete - All controllers ready

Existing Controllers:
- `TraderOrderController` - Seller order management
- `OrderController` - Buyer order management  
- `BuyerDashboardController` - Buyer dashboard & orders
- `TraderProductController` - Seller products & dashboard
- `ProvisionalPOController` - PO management

**New Controllers Needed**: NONE
**New Routes Needed**: MINIMAL (mostly view routes)

### Frontend Components
**Technology**: Laravel Blade + Bootstrap 5.3.2 + FontAwesome 6.4.0

**Status**: 
- ✅ Layouts ready (Admin, Trader, Buyer)
- ✅ Dashboard templates created
- ⚠️ Order list views needed
- ⚠️ Catalogue management views needed
- ⚠️ Profile management views needed

---

## Feature-by-Feature Breakdown

### Seller Features (Tasks 52-65)

#### TASK 52: Sales Orders List ✅ Backend Ready
**Controller**: `TraderOrderController@index()` ✅ COMPLETE  
**Route**: `trader.seller-orders.index` ✅ EXISTS  
**View**: `trader/seller-orders/index.blade.php` ✅ EXISTS  

**Current Implementation**: Full order listing with filters

**Enhancement Needed**:
- Improve UI/UX of existing view
- Add more filter options
- Add export functionality

**Estimated Effort**: 4 hours

---

#### TASK 53: Proforma Invoices Management ✅ Backend Ready
**Controller**: `ProvisionalPOController` ✅ COMPLETE  
**Route**: `trader.provisional-pos.index` ✅ EXISTS  
**View**: `trader/provisional-pos/index.blade.php` ✅ EXISTS  

**Current Implementation**: Buyer can view their own POs

**Enhancement Needed**:
- Seller view of proforma invoices created for them
- PDF download functionality
- Status filters

**Estimated Effort**: 6 hours

---

#### TASK 54: Active vs Closed Orders ✅ Backend Ready
**Controller**: Use existing `TraderOrderController`  
**Route**: Add filter parameter to existing route  
**View**: Enhance `trader/seller-orders/index.blade.php`  

**New Implementation Needed**:
- Tab-based filter (Active | Closed)
- Active: pending, confirmed, shipped
- Closed: delivered, cancelled, completed

**Estimated Effort**: 3 hours

---

#### TASK 55: My Catalogue Overview ⚠️ Needs New View
**Controller**: `TraderProductController@index()` ✅ EXISTS  
**Route**: `trader.products.index` ✅ EXISTS  
**View**: `trader/products/index.blade.php` ✅ EXISTS  

**Enhancement Needed**:
- Better statistics cards
- Approval status breakdown
- Quick action buttons
- Bulk operations

**Estimated Effort**: 6 hours

---

#### TASK 56: Product Catalogue Preview ⚠️ Needs Implementation
**Controller**: `TraderProductController@preview()` ❌ NEW METHOD NEEDED  
**Route**: `trader.products.preview` ❌ NEW ROUTE NEEDED  
**View**: `trader/products/preview.blade.php` ❌ NEW VIEW NEEDED  

**New Implementation Needed**:
- Public-facing product view
- "View as Buyer" functionality
- Show how product appears in marketplace

**Estimated Effort**: 5 hours

---

#### TASK 57: Review & Revise Products ✅ Backend Ready
**Controller**: `TraderProductController@edit()` ✅ EXISTS  
**Route**: `trader.products.edit` ✅ EXISTS  
**View**: `trader/products/edit.blade.php` ✅ EXISTS  

**Enhancement Needed**:
- Show admin rejection reasons
- Compare old vs new versions
- Resubmit for approval button

**Estimated Effort**: 4 hours

---

#### TASK 58: Remove/Suspend Products ✅ Backend Ready
**Controller**: `TraderProductController@toggleStatus()` ✅ EXISTS  
**Route**: `trader.products.toggle-status` ✅ EXISTS  

**Enhancement Needed**:
- Soft delete functionality
- Suspend (is_active=false) vs Delete
- Confirmation modals
- Bulk suspend/delete

**Estimated Effort**: 4 hours

---

#### TASK 59: Expired Products Management ✅ Backend Ready
**Controller**: `TraderProductController@dashboard()` already shows expiring  
**View**: Dashboard shows expiring products  

**Enhancement Needed**:
- Dedicated expired products page
- Extend expiry date functionality
- Remove expired products
- Bulk actions

**Estimated Effort**: 5 hours

---

#### TASK 60: Seller Profile Management ✅ Backend Ready
**Controller**: `TraderProfileController` ✅ EXISTS  
**Route**: `trader.profile.edit` ✅ EXISTS  
**View**: `trader/profile/edit.blade.php` ✅ EXISTS  

**Enhancement Needed**:
- Improve UI of existing form
- Add profile photo upload
- Company logo upload
- Better validation

**Estimated Effort**: 4 hours

---

#### TASK 61: Bank Account Management ⚠️ Needs Implementation
**Controller**: New `BankAccountController` ❌ NEEDED  
**Route**: `trader.bank-accounts.*` ❌ NEEDED  
**View**: `trader/bank-accounts/*` ❌ NEEDED  
**Model**: `BankDetail` ✅ EXISTS  

**New Implementation Needed**:
- List bank accounts
- Add/edit/delete accounts
- Set primary account
- Verify account details

**Estimated Effort**: 8 hours

---

#### TASK 62: Payment Receipts View ⚠️ Needs Implementation
**Controller**: New `SellerPaymentController` ❌ NEEDED  
**Route**: `trader.payments.receipts` ❌ NEEDED  
**View**: `trader/payments/receipts.blade.php` ❌ NEEDED  

**New Implementation Needed**:
- List of payments received from buyers
- Filter by date, order, status
- Download receipt PDFs
- Payment timeline

**Estimated Effort**: 6 hours

---

#### TASK 63: Commission Reports ⚠️ Needs Implementation
**Controller**: New `CommissionReportController` ❌ NEEDED  
**Route**: `trader.reports.commission` ❌ NEEDED  
**View**: `trader/reports/commission.blade.php` ❌ NEEDED  
**Model**: `CommissionVoucher` ✅ EXISTS  

**New Implementation Needed**:
- Commission summary by period
- Per-order commission breakdown
- Download commission statements
- Filter and export

**Estimated Effort**: 8 hours

---

#### TASK 64: Subscription Management ⚠️ Future Feature
**Status**: Not implemented yet - No subscription model in current system

**Required Implementation**:
- Subscription plans model
- Payment integration
- Plan features matrix
- Upgrade/downgrade logic

**Estimated Effort**: 16 hours (Complex - Can be Phase 2)

---

#### TASK 65: Notices Management ⚠️ Needs Implementation
**Controller**: New `NoticeController` ❌ NEEDED  
**Route**: `trader.notices.*` ❌ NEEDED  
**View**: Notices widget in layout ❌ NEEDED  

**New Implementation Needed**:
- Notification system
- Bell icon with badge count
- Notices dropdown
- Mark as read
- Types: Order updates, payments, approvals

**Estimated Effort**: 6 hours

---

### Buyer Features (Tasks 67-75)

#### TASK 67: Active Orders View ✅ Backend Ready
**Controller**: `BuyerDashboardController@activeOrders()` ✅ COMPLETE  
**Route**: `buyer.orders.active` ✅ EXISTS  
**View**: ❌ NEEDED `buyer/orders/active.blade.php`  

**Backend Complete**: Returns active orders (pending, processing, shipped)

**Frontend Needed**:
- Order cards/table layout
- Status badges
- Quick actions (view, track, cancel)
- Filters

**Estimated Effort**: 5 hours

---

#### TASK 68: Orders History View ✅ Backend Ready
**Controller**: `BuyerDashboardController@ordersHistory()` ✅ COMPLETE  
**Route**: `buyer.orders.history` ✅ EXISTS  
**View**: ❌ NEEDED `buyer/orders/history.blade.php`  

**Backend Complete**: Returns all orders with filters

**Frontend Needed**:
- Paginated order list
- Date range filters
- Status filters
- Search by order number
- Download invoices

**Estimated Effort**: 6 hours

---

#### TASK 69: Tentative Orders View ✅ Backend Ready
**Controller**: `BuyerDashboardController@tentativeOrders()` ✅ COMPLETE  
**Route**: `buyer.orders.tentative` ✅ EXISTS  
**View**: ❌ NEEDED `buyer/orders/tentative.blade.php`  

**Backend Complete**: Returns provisional POs pending payment

**Frontend Needed**:
- PO list with expiry countdown
- Payment submission button
- PO preview/download
- Cancel option

**Estimated Effort**: 5 hours

---

#### TASK 70: Payment Receipts View ⚠️ Needs Implementation
**Controller**: New `BuyerPaymentController` ❌ NEEDED  
**Route**: `buyer.payments.receipts` ❌ NEEDED  
**View**: `buyer/payments/receipts.blade.php` ❌ NEEDED  
**Model**: `BuyerPaymentReceipt` ✅ EXISTS  

**New Implementation Needed**:
- List all payment receipts
- Show payment status
- Download receipt/proof
- Payment timeline
- Filter by date/order

**Estimated Effort**: 6 hours

---

#### TASK 71: Purchase Orders List ✅ Backend Ready
**Controller**: `BuyerDashboardController@purchaseOrders()` ✅ COMPLETE  
**Route**: `buyer.orders.purchase-orders` ✅ EXISTS  
**View**: ❌ NEEDED `buyer/orders/purchase-orders.blade.php`  

**Backend Complete**: Returns all converted POs (actual orders)

**Frontend Needed**:
- PO list with order details
- Download PO PDF
- View associated order
- PO status tracking

**Estimated Effort**: 5 hours

---

#### TASK 72: Goods Tracking Interface ✅ Backend Partial
**Controller**: `BuyerShippingController` ✅ EXISTS  
**Route**: `buyer.shipping.tracking` ✅ EXISTS  
**View**: `buyer/shipping/tracking.blade.php` ✅ PARTIAL  

**Enhancement Needed**:
- Better tracking timeline UI
- Show all shipments for order
- Confirm goods received button
- Shipment documents view

**Estimated Effort**: 6 hours

---

#### TASK 73: Favorites Management ⚠️ Needs Complete Implementation
**Controller**: New `FavoritesController` ❌ NEEDED  
**Route**: `buyer.favorites.*` ❌ NEEDED  
**View**: `buyer/favorites/index.blade.php` ❌ NEEDED  
**Model**: New `Favorite` model ❌ NEEDED  

**New Implementation Needed**:
- Favorites table migration
- Add to favorites button on products
- Favorites list page
- Remove from favorites
- Add to cart from favorites

**Estimated Effort**: 8 hours

---

#### TASK 74: Profile Management ⚠️ Needs Implementation
**Controller**: `ProfileController` (existing) enhance for buyers  
**Route**: `buyer.profile.edit` ✅ EXISTS (stub)  
**View**: `buyer/profile/edit.blade.php` ❌ NEEDED  

**New Implementation Needed**:
- Complete profile edit form
- Address management
- Change password
- Email preferences
- Avatar upload

**Estimated Effort**: 6 hours

---

#### TASK 75: Notices Widget ⚠️ Needs Implementation
**Controller**: Shared with Task 65  
**Route**: `buyer.notices.*` ❌ NEEDED  
**View**: Widget in buyer layout ❌ NEEDED  

**New Implementation Needed**:
- Notification bell with badge
- Notices dropdown
- Types: Order updates, shipment, payment
- Mark as read
- View all notices page

**Estimated Effort**: 5 hours

---

## Risk Assessment & Mitigation

### Technical Risks

**Risk 1: Database Schema Changes**
- **Probability**: Low
- **Impact**: Medium
- **Mitigation**: All tables already exist, no structural changes needed

**Risk 2: Performance with Large Data**
- **Probability**: Medium
- **Impact**: Medium
- **Mitigation**: Add indexes, implement pagination, cache queries

**Risk 3: Third-Party Integration Issues**
- **Probability**: Low
- **Impact**: Low
- **Mitigation**: Payment gateway already integrated, shipping APIs optional

---

## Testing Strategy

### Unit Testing
- Test all new controller methods
- Test model relationships
- Test calculation logic

### Integration Testing
- Test complete order workflows
- Test payment flows
- Test product lifecycle

### User Acceptance Testing
- Seller workflow testing
- Buyer workflow testing
- Admin workflow testing

### Performance Testing
- Load testing with 1000+ products
- Concurrent user testing
- Database query optimization

---

## Deployment Plan

### Pre-Deployment Checklist
- [ ] All migrations run successfully
- [ ] All seeds populate test data
- [ ] All routes tested
- [ ] All views render correctly
- [ ] No console errors
- [ ] Mobile responsiveness verified
- [ ] Email notifications configured
- [ ] Payment gateway tested
- [ ] SSL certificate installed
- [ ] Backup strategy in place

### Launch Sequence
1. Deploy to staging environment
2. Run complete test suite
3. Perform UAT with test users
4. Fix any critical bugs
5. Deploy to production
6. Monitor for 24 hours
7. Announce launch

---

## Success Metrics

### Key Performance Indicators (KPIs)

**Seller Metrics**:
- Time to list first product < 10 minutes
- Product approval rate > 80%
- Order fulfillment time < 48 hours
- Seller satisfaction > 4/5

**Buyer Metrics**:
- Checkout completion rate > 70%
- Order tracking usage > 90%
- Repeat purchase rate > 30%
- Buyer satisfaction > 4/5

**Platform Metrics**:
- Order processing time < 2 hours
- Payment verification < 24 hours
- System uptime > 99%
- Page load time < 3 seconds

---

## Resource Requirements

### Development Team
- 1 Senior Laravel Developer (3 weeks)
- 1 Frontend Developer (2 weeks)
- 1 QA Engineer (1 week)
- 1 DevOps Engineer (part-time)

### Infrastructure
- Production server (already exists)
- Database backup system
- CDN for static assets
- Email service provider
- Payment gateway account

---

## Timeline Summary

| Phase | Duration | Features | Priority |
|-------|----------|----------|----------|
| Phase 1 | 5-7 days | Order Management Views | Critical |
| Phase 2 | 3-4 days | Catalogue Management | High |
| Phase 3 | 2-3 days | User Profiles | High |
| Phase 4 | 3-4 days | Financial Features | Medium |
| **Total** | **13-18 days** | **All Features** | - |

---

## Next Steps

1. **Review & Approve** this roadmap
2. **Assign** development resources
3. **Set up** project tracking (Jira/Trello)
4. **Begin** Phase 1 implementation
5. **Schedule** daily standups
6. **Plan** UAT sessions

---

## Document References

For detailed specifications of each feature, refer to:
- `/specs/seller-features/*.md` - Seller feature specs
- `/specs/buyer-features/*.md` - Buyer feature specs
- `/specs/testing/*.md` - Testing specifications

---

**Document Owner**: Development Team  
**Last Updated**: October 31, 2025  
**Next Review**: After Phase 1 Completion

