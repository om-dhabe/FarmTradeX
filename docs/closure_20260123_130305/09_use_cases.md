# Use Case Documents - Mahamandi Platform

---

## Use Case UC-001: Trader Registration

| Field | Value |
|-------|-------|
| **ID** | UC-001 |
| **Name** | Trader Registration |
| **Actor** | Prospective Trader |
| **Preconditions** | User is not registered |
| **Trigger** | User clicks "Register" on homepage |
| **Main Flow** | 1. User enters email, phone, business name<br>2. User sets password<br>3. User submits registration<br>4. System sends verification email<br>5. User clicks verification link<br>6. Account is activated<br>7. User redirected to profile completion |
| **Postconditions** | User account created with incomplete profile |
| **Alternate Flow** | A1: Invalid email - Show error message<br>A2: Weak password - Show validation error<br>A3: Email already exists - Show error |
| **Exception Flow** | E1: Email sending fails - Show error, allow retry |
| **Priority** | High |

---

## Use Case UC-002: Profile Completion

| Field | Value |
|-------|-------|
| **ID** | UC-002 |
| **Name** | Profile Completion |
| **Actor** | Registered Trader |
| **Preconditions** | User has completed registration, profile incomplete |
| **Trigger** | User logs in with incomplete profile |
| **Main Flow** | 1. System redirects to profile completion<br>2. User enters personal details<br>3. User enters business details<br>4. User uploads documents<br>5. User enters statutory details<br>6. User adds bank accounts<br>7. User submits for approval<br>8. Admin receives notification |
| **Postconditions** | Profile marked as complete, pending approval |
| **Alternate Flow** | A1: User saves progress - Data is saved as draft |
| **Priority** | High |

---

## Use Case UC-003: Product Creation

| Field | Value |
|-------|-------|
| **ID** | UC-003 |
| **Name** | Create Product |
| **Actor** | Approved Seller |
| **Preconditions** | User is approved trader, not a buyer-only account |
| **Trigger** | Seller clicks "Add Product" |
| **Main Flow** | 1. Seller enters product details<br>2. Seller selects category/subcategory<br>3. Seller sets format type<br>4. Seller adds dispatch location<br>5. Seller adds parameters (grade, variety)<br>6. Seller uploads images<br>7. Seller saves as draft<br>8. Seller submits for approval |
| **Postconditions** | Product created with pending_approval status |
| **Alternate Flow** | A1: Save as draft - Product not submitted |
| **Priority** | High |

---

## Use Case UC-004: Product Approval

| Field | Value |
|-------|-------|
| **ID** | UC-004 |
| **Name** | Product Approval |
| **Actor** | Admin |
| **Preconditions** | Product has pending_approval status |
| **Trigger** | Admin navigates to approval queue |
| **Main Flow** | 1. Admin views pending products<br>2. Admin selects product<br>3. Admin reviews details<br>4. Admin clicks Approve or Reject<br>5. Admin enters remarks (if reject)<br>6. System updates status<br>7. Seller is notified |
| **Postconditions** | Product is approved or rejected |
| **Alternate Flow** | A1: Bulk approve - Select multiple, approve all<br>A2: Request info - Send message to seller |
| **Priority** | High |

---

## Use Case UC-005: Add to Cart

| Field | Value |
|-------|-------|
| **ID** | UC-005 |
| **Name** | Add to Cart |
| **Actor** | Buyer |
| **Preconditions** | User is logged in, product is active |
| **Trigger** | Buyer clicks "Add to Cart" |
| **Main Flow** | 1. Buyer selects inventory item<br>2. Buyer enters quantity<br>3. Buyer clicks add<br>4. System validates stock<br>5. System adds to cart<br>6. Mini cart updates<br>7. Success message shown |
| **Postconditions** | Cart item created/updated |
| **Alternate Flow** | A1: Out of stock - Show error, disable button<br>A2: Exceeds max qty - Show warning<br>A3: Insufficient stock - Show available qty |
| **Exception Flow** | E1: Cart add fails - Show error, log issue |
| **Priority** | High |

---

## Use Case UC-006: Checkout

| Field | Value |
|-------|-------|
| **ID** | UC-006 |
| **Name** | Checkout Process |
| **Actor** | Buyer |
| **Preconditions** | User has items in cart |
| **Trigger** | Buyer clicks "Checkout" |
| **Main Flow** | 1. Buyer reviews cart items<br>2. Buyer selects or adds address<br>3. Buyer reviews totals<br>4. Buyer submits order<br>5. System creates Provisional PO<br>6. System clears cart<br>7. Redirect to payment |
| **Postconditions** | Provisional PO created, pending payment |
| **Alternate Flow** | A1: Empty cart - Redirect to cart with message<br>A2: Profile incomplete - Redirect to completion |
| **Priority** | High |

---

## Use Case UC-007: Online Payment

| Field | Value |
|-------|-------|
| **ID** | UC-007 |
| **Name** | Online Payment via Razorpay |
| **Actor** | Buyer |
| **Preconditions** | Provisional PO created, not paid |
| **Trigger** | Buyer clicks "Pay Now" |
| **Main Flow** | 1. System creates Razorpay order<br>2. Razorpay checkout displayed<br>3. Buyer completes payment<br>4. Razorpay returns callback<br>5. System verifies signature<br>6. System updates PO to paid<br>7. System creates Order<br>8. Success page shown |
| **Postconditions** | Order created, PO marked paid |
| **Alternate Flow** | A1: Payment fails - Show error, allow retry<br>A2: Timeout - Reuse existing transaction<br>A3: Signature verification fails - Show error |
| **Priority** | High |

---

## Use Case UC-008: Order Confirmation

| Field | Value |
|-------|-------|
| **ID** | UC-008 |
| **Name** | Order Confirmation by Admin |
| **Actor** | Admin |
| **Preconditions** | Order created from paid PO |
| **Trigger** | Admin views pending confirmations |
| **Main Flow** | 1. Admin selects order<br>2. Admin reviews details<br>3. Admin confirms order<br>4. System splits order to sellers<br>5. System creates TraderOrders<br>6. Sellers are notified |
| **Postconditions** | Order confirmed, TraderOrders created |
| **Alternate Flow** | A1: Cancel order - Order cancelled, refund initiated |
| **Priority** | High |

---

## Use Case UC-009: Seller Fulfillment

| Field | Value |
|-------|-------|
| **ID** | UC-009 |
| **Name** | Seller Fulfills Order |
| **Actor** | Seller |
| **Preconditions** | TraderOrder assigned, status pending |
| **Trigger** | Seller views assigned orders |
| **Main Flow** | 1. Seller selects order<br>2. Seller uploads transport documents<br>3. Seller enters dispatch details<br>4. Seller sets committed date<br>5. Seller marks as shipped<br>6. Tracking is added<br>7. Buyer is notified |
| **Postconditions** | TraderOrder status updated to shipped |
| **Alternate Flow** | A1: Reject order - Return to admin<br>A2: Partial fulfillment - Mark some items shipped |
| **Priority** | High |

---

## Use Case UC-010: Offline Payment Upload

| Field | Value |
|-------|-------|
| **ID** | UC-010 |
| **Name** | Offline Payment Upload |
| **Actor** | Buyer |
| **Preconditions** | Provisional PO created, not paid |
| **Trigger** | Buyer selects "Offline Payment" |
| **Main Flow** | 1. Buyer fills payment details<br>2. Buyer uploads receipt image<br>3. Buyer submits<br>4. System creates receipt record<br>5. Admin receives notification<br>6. Admin reviews and verifies<br>7. PO marked paid (if verified) |
| **Postconditions** | Payment receipt submitted for verification |
| **Alternate Flow** | A1: Admin rejects - Buyer can resubmit |
| **Priority** | Medium |

---

## Use Case UC-011: Delivery Confirmation

| Field | Value |
|-------|-------|
| **ID** | UC-011 |
| **Name** | Goods Received Confirmation |
| **Actor** | Buyer |
| **Preconditions** | TraderOrder status is shipped or delivered |
| **Trigger** | Buyer clicks "Confirm Receipt" |
| **Main Flow** | 1. Buyer confirms goods received<br>2. Buyer optionally adds notes<br>3. System updates status<br>4. Seller is notified<br>5. Commission is calculated |
| **Postconditions** | TraderOrder marked as delivered |
| **Alternate Flow** | A1: Issue reported - Create support ticket |
| **Priority** | Medium |

---

## Use Case UC-012: Order Cancellation

| Field | Value |
|-------|-------|
| **ID** | UC-012 |
| **Name** | Order Cancellation |
| **Actor** | Admin or Buyer |
| **Preconditions** | Order status is pending or confirmed |
| **Trigger** | Actor requests cancellation |
| **Main Flow** | 1. Actor confirms cancellation<br>2. System checks if refund needed<br>3. If paid, refund is initiated<br>4. Order status updated to cancelled<br>5. TraderOrders are cancelled<br>6. Inventory is restored<br>7. Parties are notified |
| **Postconditions** | Order cancelled, inventory restored |
| **Alternate Flow** | A1: Already shipped - Cannot cancel<br>A2: Partial cancellation - Cancel specific items |
| **Priority** | Medium |

---

## Use Case UC-013: Report Generation

| Field | Value |
|-------|-------|
| **ID** | UC-013 |
| **Name** | Generate Reports |
| **Actor** | Admin |
| **Preconditions** | Admin has reports permission |
| **Trigger** | Admin selects report type |
| **Main Flow** | 1. Admin selects report type<br>2. Admin applies filters<br>3. Admin clicks generate<br>4. System aggregates data<br>5. Results displayed<br>6. Admin exports if needed |
| **Postconditions** | Report generated and displayed |
| **Alternate Flow** | A1: Save report - Save for later<br>A2: Schedule report - Queue for later |
| **Priority** | Medium |

---

## Use Case UC-014: Dispatch Timeline Monitoring

| Field | Value |
|-------|-------|
| **ID** | UC-014 |
| **Name** | Dispatch Monitoring |
| **Actor** | System (Scheduled Command) |
| **Preconditions** | TraderOrder has committed dispatch date |
| **Trigger** | Daily scheduled command runs |
| **Main Flow** | 1. Command queries overdue orders<br>2. For each overdue order:<br>   - Mark as dispatch_overdue<br>   - Send notification to seller<br>   - Log follow-up attempt<br>   - Alert admin dashboard |
| **Postconditions** | Overdue orders flagged and notified |
| **Priority** | Medium |

---

## Use Case UC-015: Seller Order Reassignment

| Field | Value |
|-------|-------|
| **ID** | UC-015 |
| **Name** | Reassign Order to Alternate Seller |
| **Actor** | Admin |
| **Preconditions** | Original seller unable to fulfill |
| **Trigger** | Admin decides to reassign |
| **Main Flow** | 1. Admin selects order<br>2. Admin selects alternate seller<br>3. Admin confirms reassignment<br>4. New TraderOrder created<br>5. Original TraderOrder cancelled<br>6. Both sellers notified |
| **Postconditions** | Order reassigned to new seller |
| **Alternate Flow** | A1: Seller refuses - Select different seller |
| **Priority** | Low |

---

## Summary Table

| UC | Name | Actor | Priority | Status |
|----|------|-------|----------|--------|
| UC-001 | Trader Registration | Prospective Trader | High | ✅ |
| UC-002 | Profile Completion | Registered Trader | High | ✅ |
| UC-003 | Create Product | Seller | High | ✅ |
| UC-004 | Product Approval | Admin | High | ✅ |
| UC-005 | Add to Cart | Buyer | High | ✅ |
| UC-006 | Checkout | Buyer | High | ✅ |
| UC-007 | Online Payment | Buyer | High | ✅ |
| UC-008 | Order Confirmation | Admin | High | ✅ |
| UC-009 | Seller Fulfillment | Seller | High | ✅ |
| UC-010 | Offline Payment Upload | Buyer | Medium | ✅ |
| UC-011 | Delivery Confirmation | Buyer | Medium | ✅ |
| UC-012 | Order Cancellation | Admin/Buyer | Medium | ✅ |
| UC-013 | Report Generation | Admin | Medium | ✅ |
| UC-014 | Dispatch Monitoring | System | Medium | ✅ |
| UC-015 | Seller Reassignment | Admin | Low | ✅ |
