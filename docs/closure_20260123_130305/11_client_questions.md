# Client Clarification Questions - Mahamandi Platform

## 1. Business Model Clarifications

### Q-001: Subscription Revenue Model
**Question:** The subscription system is currently disabled. What is the intended revenue model?
- Commission-only (percentage per transaction)?
- Subscription plans (monthly/annual)?
- Hybrid model (reduced commission + subscription)?

**Impact:** HIGH - Affects entire payment flow and trader billing

---

### Q-002: Platform Fee Structure
**Question:** How should platform commission be displayed to users?
- Visible fee shown separately?
- Hidden in product pricing?
- Different rates for different categories?

**Impact:** MEDIUM - Affects order calculation and UI

---

### Q-003: Default Payment Method
**Question:** Should online payment be mandatory or optional?
- Default to online with offline as fallback?
- Allow buyer to choose per order?
- Mandate online for orders above threshold?

**Impact:** MEDIUM - Affects checkout flow

---

## 2. Approval Workflow Clarifications

### Q-004: Auto-Approval Rules
**Question:** Should certain products be auto-approved?
- Products from verified sellers?
- Products below certain price?
- Products in certain categories?

**Impact:** MEDIUM - Affects product approval workflow

---

### Q-005: Rejection Communication
**Question:** How should product rejection reasons be communicated?
- Free-form text only?
- Pre-defined rejection reasons?
- Require seller to request clarification?

**Impact:** LOW - Affects admin UI and notifications

---

### Q-006: Trader Approval SLA
**Question:** What is the expected turnaround time for trader approval?
- Same day?
- 24 hours?
- 48 hours?
- Varies by document completeness?

**Impact:** LOW - Affects SLA tracking

---

## 3. Order Management Clarifications

### Q-007: Partial Order Cancellation
**Question:** Should buyers be able to cancel only part of an order?
- Full order cancellation only?
- Cancel specific items if seller hasn't shipped?
- Cancel entire TraderOrder only?

**Impact:** MEDIUM - Affects order cancellation flow

---

### Q-008: Seller Reassignment Policy
**Question:** Can sellers reject assigned orders?
- Yes, with admin approval?
- Yes, with penalty?
- No, must fulfill or pay penalty?

**Impact:** MEDIUM - Affects TraderOrder workflow

---

### Q-009: Order Expiration
**Question:** What happens if a buyer doesn't confirm receipt?
- Auto-confirm after N days?
- Manual confirmation required?
- Reminder notifications?

**Impact:** MEDIUM - Affects order completion logic

---

## 4. Inventory & Stock Clarifications

### Q-010: Reserved Stock Timeout
**Question:** How long should stock be reserved in cart?
- 15 minutes (current)?
- 30 minutes?
- Until checkout completion?
- Per seller configurable?

**Impact:** HIGH - Affects stock availability

---

### Q-011: Low Stock Alerts
**Question:** Who should receive low stock alerts?
- Seller only?
- Admin also?
- Threshold configurable per seller?

**Impact:** LOW - Affects notification system

---

### Q-012: Out of Stock Display
**Question:** Should out-of-stock products be hidden or shown?
- Hide completely?
- Show with "Out of Stock" badge?
- Show with "Notify Me" option?

**Impact:** LOW - Affects product listing UI

---

## 5. Shipping & Logistics Clarifications

### Q-013: Delivery SLA
**Question:** What is the expected delivery time?
- 3 days?
- 5 days?
- 7 days?
- Based on distance?

**Impact:** MEDIUM - Affects delivery tracking

---

### Q-014: Failed Delivery Policy
**Question:** What happens if delivery fails?
- Auto-cancel and refund?
- Attempt re-delivery?
- Seller penalty?

**Impact:** MEDIUM - Affects order completion

---

### Q-015: Freight Payment
**Question:** Who pays freight charges?
- Always buyer?
- Always seller?
- Per agreement?
- Split based on distance?

**Impact:** MEDIUM - Affects order calculations

---

## 6. Payment Clarifications

### Q-016: Refund Timeline
**Question:** What is the expected refund timeline?
- Immediate (Razorpay)?
- 3-5 business days?
- Weekly batch processing?

**Impact:** MEDIUM - Affects refund notifications

---

### Q-017: Payment Failure Handling
**Question:** How should repeated payment failures be handled?
- Lock order after 3 attempts?
- Notify admin?
- Cancel order automatically?

**Impact:** HIGH - Affects payment flow

---

### Q-018: Partial Payment
**Question:** Can orders be partially paid?
- No, full payment required?
- Yes, with additional charges later?
- Split payments between methods?

**Impact:** HIGH - Affects payment logic

---

## 7. Notification Preferences

### Q-019: Notification Channels
**Question:** Which notification channels should be active?
- Email only (current implementation)?
- SMS for urgent notifications?
- Push notifications?
- In-app notifications only?

**Impact:** HIGH - Affects notification system

---

### Q-020: Opt-Out Options
**Question:** Can users opt out of notifications?
- All notifications?
- Marketing only?
- Transactional only?

**Impact:** LOW - Affects notification preferences

---

## 8. Data & Privacy Clarifications

### Q-021: Data Retention
**Question:** How long should order data be retained?
- 1 year?
- 3 years (tax requirement)?
- 5 years?
- Indefinite?

**Impact:** LOW - Affects data archival

---

### Q-022: Data Export
**Question:** Should users be able to export their data?
- Yes, GDPR requirement?
- No restriction?
- Admin approval required?

**Impact:** LOW - Affects user rights

---

## 9. Reporting Clarifications

### Q-023: Report Access
**Question:** Who can access reports?
- Admin only?
- Sellers see their own reports?
- Buyers see their own reports?

**Impact:** MEDIUM - Affects report permissions

---

### Q-024: Report Scheduling
**Question:** Should reports be schedulable?
- Daily summary emails?
- Weekly reports?
- On-demand only?

**Impact:** LOW - Affects report system

---

## 10. Integration Clarifications

### Q-025: Accounting Integration
**Question:** Is integration with accounting software needed?
- Tally?
- QuickBooks?
- Zoho Books?
- None?

**Impact:** MEDIUM - Affects financial reports

---

### Q-026: Logistics Integration
**Question:** Is integration with logistics providers needed?
- Shiprocket?
- Delhivery?
- Direct API with couriers?
- Manual entry only?

**Impact:** MEDIUM - Affects shipping flow

---

## Priority Summary

| Priority | Count | Questions |
|----------|-------|-----------|
| Critical | 2 | Q-001, Q-017 |
| High | 5 | Q-010, Q-018, Q-019, Q-025, Q-026 |
| Medium | 14 | Q-002 through Q-009, Q-013, Q-015, Q-016, Q-023 |
| Low | 5 | Q-011, Q-012, Q-020, Q-021, Q-022 |

---

## Immediate Actions Required

1. **Q-001 (Subscription)**: Blocked - Cannot finalize billing without this
2. **Q-010 (Stock Timeout)**: High risk - Stock overbooking potential
3. **Q-017 (Payment Failure)**: Blocked - Need retry policy
4. **Q-018 (Partial Payment)**: Blocked - Need to finalize payment rules
5. **Q-019 (Notification Channels)**: Blocked - Email not implemented
