# UAT Package for Client - Mahamandi Platform

## 1. UAT Overview

### 1.1 Purpose
This document provides User Acceptance Testing (UAT) scripts for the Mahamandi Agricultural Trading Platform. Clients will use these scripts to verify that the platform meets all functional requirements.

### 1.2 Scope
- All user roles: Buyers, Sellers, Admin
- Core business workflows
- Payment processing flows
- Order management flows

### 1.3 Test Environment
| Item | Value |
|------|-------|
| URL | https://mahamandi-demo.example.com |
| Admin URL | https://mahamandi-demo.example.com/admin |
| Test Credentials | Provided separately |
| Browser Support | Chrome, Firefox, Safari, Edge |

---

## 2. UAT Test Scenarios

### Scenario 1: Complete Purchase Flow

**Objective**: Verify end-to-end buying experience

**Preconditions**:
- Buyer account created and approved
- Products available from sellers
- Test payment method configured

**Steps**:

| Step | Action | Expected Result |
|------|--------|-----------------|
| 1 | Login as buyer | Dashboard displayed |
| 2 | Browse products | Product listing visible |
| 3 | View product details | Product info displayed |
| 4 | Select inventory item | Price and UOM shown |
| 5 | Add to cart | Success message, cart updated |
| 6 | Continue shopping (optional) | Can add more items |
| 7 | View cart | All items listed, totals calculated |
| 8 | Click Checkout | Checkout page displayed |
| 9 | Select/Add shipping address | Address saved |
| 10 | Review order | Order summary displayed |
| 11 | Submit order | Provisional PO created |
| 12 | Complete payment | Payment processed |
| 13 | View order | Order details displayed |

**Expected Output**: Order created, confirmation shown, email received (if configured)

**Pass Criteria**: ☐ All steps complete without errors

---

### Scenario 2: Seller Product Management

**Objective**: Verify product listing and inventory management

**Preconditions**:
- Seller account created and approved
- Not a buyer-only account

**Steps**:

| Step | Action | Expected Result |
|------|--------|-----------------|
| 1 | Login as seller | Dashboard displayed |
| 2 | Navigate to Products | Product list displayed |
| 3 | Click Add Product | Product form displayed |
| 4 | Fill product details | All fields entered |
| 5 | Add inventory item | Inventory added |
| 6 | Upload images | Images uploaded |
| 7 | Submit for approval | Status: pending_approval |
| 8 | Logout and login as admin | Admin dashboard |
| 9 | Approve product | Product status: active |
| 10 | Login as buyer | Product visible |

**Expected Output**: Product approved and visible to buyers

**Pass Criteria**: ☐ Product approved and searchable

---

### Scenario 3: Admin Order Management

**Objective**: Verify order confirmation and splitting

**Preconditions**:
- Order created from paid PO
- Order contains items from multiple sellers

**Steps**:

| Step | Action | Expected Result |
|------|--------|-----------------|
| 1 | Login as admin | Admin dashboard |
| 2 | Navigate to Orders | Order list displayed |
| 3 | View pending order | Order details shown |
| 4 | Click Confirm | Order confirmed |
| 5 | View Trader Orders | Separate orders per seller |
| 6 | Verify commission | Commission calculated |

**Expected Output**: Order split to multiple TraderOrders

**Pass Criteria**: ☐ Order confirmed, TraderOrders created, commission calculated

---

### Scenario 4: Offline Payment Verification

**Objective**: Verify offline payment upload and admin verification

**Preconditions**:
- Order created, pending payment

**Steps**:

| Step | Action | Expected Result |
|------|--------|-----------------|
| 1 | Login as buyer | Dashboard |
| 2 | Navigate to pending order | Order details |
| 3 | Select Offline Payment | Form displayed |
| 4 | Upload payment receipt | File uploaded |
| 5 | Submit | Status: pending_verification |
| 6 | Login as admin | Admin dashboard |
| 7 | Navigate to Payments | Payment list |
| 8 | View receipt | Receipt image shown |
| 9 | Click Verify | Payment verified |
| 10 | Verify order status | Order paid |

**Expected Output**: Payment verified, order status updated

**Pass Criteria**: ☐ Payment verified, order created

---

### Scenario 5: Seller Fulfillment

**Objective**: Verify order fulfillment and tracking

**Preconditions**:
- TraderOrder assigned to seller

**Steps**:

| Step | Action | Expected Result |
|------|--------|-----------------|
| 1 | Login as seller | Dashboard |
| 2 | Navigate to Seller Orders | Order list |
| 3 | View assigned order | Order details |
| 4 | Upload transport document | Document saved |
| 5 | Enter dispatch details | Details saved |
| 6 | Mark as Shipped | Status: shipped |
| 7 | Add tracking number | Tracking saved |
| 8 | Login as buyer | Buyer dashboard |
| 9 | View order | Tracking info visible |
| 10 | Confirm Receipt | Status: delivered |

**Expected Output**: Order fulfilled, tracking visible, delivered

**Pass Criteria**: ☐ Order delivered, status updated

---

### Scenario 6: Admin Reports

**Objective**: Verify report generation and export

**Preconditions**:
- Admin user with reports permission
- Order data exists

**Steps**:

| Step | Action | Expected Result |
|------|--------|-----------------|
| 1 | Login as admin | Dashboard |
| 2 | Navigate to Reports | Report options |
| 3 | Select Sales Analytics | Dashboard displayed |
| 4 | Apply filters | Data filtered |
| 5 | Export to CSV | File downloaded |
| 6 | Select Custom Builder | Builder displayed |
| 7 | Create custom report | Report generated |
| 8 | Save report | Report saved |

**Expected Output**: Reports generated and exported

**Pass Criteria**: ☐ Reports generated, exports working

---

## 3. UAT Sign-Off Template

### Test Execution Log

| Scenario | Tester | Date | Status | Notes |
|----------|--------|------|--------|-------|
| 1. Complete Purchase Flow | | | ☐ Pass / ☐ Fail | |
| 2. Seller Product Management | | | ☐ Pass / ☐ Fail | |
| 3. Admin Order Management | | | ☐ Pass / ☐ Fail | |
| 4. Offline Payment | | | ☐ Pass / ☐ Fail | |
| 5. Seller Fulfillment | | | ☐ Pass / ☐ Fail | |
| 6. Admin Reports | | | ☐ Pass / ☐ Fail | |

---

### Defect Report Template

| Defect ID | Scenario | Step | Description | Severity | Status |
|-----------|----------|------|-------------|----------|--------|
| | | | | ☐ Critical / ☐ High / ☐ Medium / ☐ Low | Open / Fixed / Closed |

**Severity Levels**:
- **Critical**: System down, data loss, security breach
- **High**: Major feature broken, no workaround
- **Medium**: Feature broken, workaround exists
- **Low**: Cosmetic issue,不影响功能

---

### Sign-Off Declaration

I, _________________________, representing _________________________ (Client Organization), hereby declare that:

1. I have reviewed the UAT test scenarios and results
2. All critical and high-severity defects have been resolved
3. The system meets the functional requirements as specified
4. I authorize the system to proceed to production deployment

| Role | Name | Signature | Date |
|------|------|-----------|------|
| Client Representative | | | |
| Project Manager | | | |
| Technical Lead | | | |

---

## 4. Test Data for UAT

### Test Accounts

| Role | Email | Password | Purpose |
|------|-------|----------|---------|
| Admin | admin@mahamandi.test | (Provided separately) | Admin testing |
| Buyer | buyer@mahamandi.test | (Provided separately) | Buyer workflows |
| Seller | seller@mahamandi.test | (Provided separately) | Seller workflows |
| Buyer 2 | buyer2@mahamandi.test | (Provided separately) | Additional buyer |

### Test Products

| Product Name | Category | Price | Stock |
|--------------|----------|-------|-------|
| Premium Rice | Grains | ₹50/kg | 1000 kg |
| Organic Wheat | Grains | ₹45/kg | 500 kg |
| Turmeric Powder | Spices | ₹180/kg | 200 kg |
| Black Pepper | Spices | ₹220/kg | 150 kg |

### Test Cards (Razorpay Test Mode)

| Card Number | Expiry | CVV | Result |
|-------------|--------|-----|--------|
| 4111 1111 1111 1111 | Any future | Any 3 digits | Success |
| 4111 1111 1111 1112 | Any future | Any 3 digits | Failure |

---

## 5. Known Issues for UAT

| Issue ID | Description | Workaround | Expected Fix |
|----------|-------------|------------|--------------|
| UAT-001 | Email notifications not sent | Check order status in UI | After email config |
| UAT-002 | PDF generation incomplete | Use HTML print | After PDF fix |
| UAT-003 | Subscription disabled | Use commission model | After clarification |

---

## 6. Support During UAT

### Contact Information

| Role | Name | Email | Phone |
|------|------|-------|-------|
| Technical Lead | | | |
| QA Lead | | | |
| Project Manager | | | |

### Issue Reporting
- Create issue in project management tool
- Email: uat-support@mahamandi.com
- Include: Steps to reproduce, screenshots, expected vs actual

### Response SLA
| Severity | Response Time | Resolution Time |
|----------|---------------|-----------------|
| Critical | 1 hour | 4 hours |
| High | 4 hours | 24 hours |
| Medium | 8 hours | 48 hours |
| Low | 24 hours | 1 week |

---

## 7. UAT Completion Checklist

| Item | Status | Notes |
|------|--------|-------|
| All scenarios tested | ☐ | |
| Critical defects resolved | ☐ | 0 open critical |
| High defects resolved | ☐ | < 3 open high |
| Performance acceptable | ☐ | < 3s page load |
| Security verified | ☐ | No vulnerabilities |
| Documentation reviewed | ☐ | User guides approved |
| Sign-off obtained | ☐ | Client signature |
| Deployment approved | ☐ | Go-live authorized |

---

## 8. Post-UAT Steps

1. **Defect Retesting**: Verify all reported defects are fixed
2. **Regression Testing**: Run full test suite
3. **Performance Testing**: Load test with production data
4. **Security Scan**: Final security audit
5. **Backup Verification**: Confirm backups working
6. **Deployment Preparation**: Finalize deployment plan
7. **Go-Live Decision**: Authorize production deployment

---

## 9. Feedback Form

Please provide your feedback on the UAT process:

**Overall Experience**: ☐ Excellent / ☐ Good / ☐ Fair / ☐ Poor

**Areas of Improvement**:
1. _______________________________
2. _______________________________
3. _______________________________

**Additional Comments**:
_________________________________________________________________
_________________________________________________________________

**Would you recommend this system to others?** ☐ Yes / ☐ No

---

*UAT Package Version: 1.0*  
*Generated: January 23, 2026*  
*Mahamandi Agricultural Trading Platform*
