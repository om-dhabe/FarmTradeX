# Test Cases - Mahamandi Platform

---

## Authentication Tests

### TC-AUTH-001: Successful Trader Registration
| Field | Value |
|-------|-------|
| ID | TC-AUTH-001 |
| Module | Authentication |
| Priority | High |
| Precondition | User not registered |
| Steps | 1. Navigate to /register<br>2. Fill registration form<br>3. Submit form |
| Expected Result | Registration successful, email verification sent |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-AUTH-002: Registration with Duplicate Email
| Field | Value |
|-------|-------|
| ID | TC-AUTH-002 |
| Module | Authentication |
| Priority | High |
| Precondition | Email already registered |
| Steps | 1. Navigate to /register<br>2. Enter registered email<br>3. Submit form |
| Expected Result | Error message "Email already registered" |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-AUTH-003: Email Verification
| Field | Value |
|-------|-------|
| ID | TC-AUTH-003 |
| Module | Authentication |
| Priority | High |
| Precondition | Registration completed, email sent |
| Steps | 1. Click verification link in email<br>2. Redirect to login |
| Expected Result | Email verified, can login |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-AUTH-004: Successful Login
| Field | Value |
|-------|-------|
| ID | TC-AUTH-004 |
| Module | Authentication |
| Priority | High |
| Precondition | User registered and verified |
| Steps | 1. Navigate to /login<br>2. Enter credentials<br>3. Submit form |
| Expected Result | Redirected to dashboard or profile completion |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-AUTH-005: Login with Invalid Password
| Field | Value |
|-------|-------|
| ID | TC-AUTH-005 |
| Module | Authentication |
| Priority | High |
| Precondition | User registered |
| Steps | 1. Navigate to /login<br>2. Enter wrong password<br>3. Submit form |
| Expected Result | Error message "Invalid credentials" |
| Actual Result | |
| Status | ☐ To Test |

---

## Cart Tests

### TC-CART-001: Add Product to Cart
| Field | Value |
|-------|-------|
| ID | TC-CART-001 |
| Module | Cart |
| Priority | High |
| Precondition | User logged in, product available |
| Steps | 1. View product<br>2. Select inventory<br>3. Enter quantity<br>4. Click "Add to Cart" |
| Expected Result | Cart item created, success message, mini cart updated |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-CART-002: Add Out of Stock Product
| Field | Value |
|-------|-------|
| ID | TC-CART-002 |
| Module | Cart |
| Priority | High |
| Precondition | Product inventory is 0 |
| Steps | 1. View product<br>2. Click "Add to Cart" |
| Expected Result | Error message "Out of stock" |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-CART-003: Update Cart Quantity
| Field | Value |
|-------|-------|
| ID | TC-CART-003 |
| Module | Cart |
| Priority | High |
| Precondition | Item in cart |
| Steps | 1. View cart<br>2. Change quantity<br>3. Submit |
| Expected Result | Cart updated, totals recalculated |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-CART-004: Remove Item from Cart
| Field | Value |
|-------|-------|
| ID | TC-CART-004 |
| Module | Cart |
| Priority | High |
| Precondition | Item in cart |
| Steps | 1. View cart<br>2. Click remove button |
| Expected Result | Item removed from cart |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-CART-005: Validate Stock on Add
| Field | Value |
|-------|-------|
| ID | TC-CART-005 |
| Module | Cart |
| Priority | High |
| Precondition | Limited stock available |
| Steps | 1. Add more than available quantity<br>2. Submit |
| Expected Result | Error showing available quantity |
| Actual Result | |
| Status | ☐ To Test |

---

## Checkout Tests

### TC-CHECKOUT-001: Empty Cart Checkout
| Field | Value |
|-------|-------|
| ID | TC-CHECKOUT-001 |
| Module | Checkout |
| Priority | High |
| Precondition | Cart is empty |
| Steps | 1. Navigate to /checkout |
| Expected Result | Redirect to cart with message |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-CHECKOUT-002: Create Provisional PO
| Field | Value |
|-------|-------|
| ID | TC-CHECKOUT-002 |
| Module | Checkout |
| Priority | High |
| Precondition | Items in cart |
| Steps | 1. Complete address selection<br>2. Review order<br>3. Submit |
| Expected Result | Provisional PO created, redirect to payment |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-CHECKOUT-003: Incomplete Profile Redirect
| Field | Value |
|-------|-------|
| ID | TC-CHECKOUT-003 |
| Module | Checkout |
| Priority | High |
| Precondition | Profile incomplete |
| Steps | 1. Navigate to /checkout |
| Expected Result | Redirect to profile completion |
| Actual Result | |
| Status | ☐ To Test |

---

## Order Tests

### TC-ORDER-001: Order Creation from Paid PO
| Field | Value |
|-------|-------|
| ID | TC-ORDER-001 |
| Module | Orders |
| Priority | High |
| Precondition | PO is paid |
| Steps | 1. Admin confirms order |
| Expected Result | Order created, TraderOrders generated |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-ORDER-002: Order Split to Multiple Sellers
| Field | Value |
|-------|-------|
| ID | TC-ORDER-002 |
| Module | Orders |
| Priority | High |
| Precondition | PO with items from multiple sellers |
| Steps | 1. Admin confirms order |
| Expected Result | Separate TraderOrders for each seller |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-ORDER-003: Cancel Pending Order
| Field | Value |
|-------|-------|
| ID | TC-ORDER-003 |
| Module | Orders |
| Priority | High |
| Precondition | Order is pending |
| Steps | 1. Admin cancels order |
| Expected Result | Order cancelled, refund initiated if paid |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-ORDER-004: Cannot Cancel Shipped Order
| Field | Value |
|-------|-------|
| ID | TC-ORDER-004 |
| Module | Orders |
| Priority | High |
| Precondition | Order is shipped |
| Steps | 1. Attempt to cancel order |
| Expected Result | Error message, cancellation not allowed |
| Actual Result | |
| Status | ☐ To Test |

---

## Payment Tests

### TC-PAYMENT-001: Initiate Online Payment
| Field | Value |
|-------|-------|
| ID | TC-PAYMENT-001 |
| Module | Payments |
| Priority | High |
| Precondition | Provisional PO created, not paid |
| Steps | 1. Click "Pay Now"<br>2. Select online payment |
| Expected Result | Razorpay checkout displayed |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-PAYMENT-002: Successful Payment
| Field | Value |
|-------|-------|
| ID | TC-PAYMENT-002 |
| Module | Payments |
| Priority | High |
| Precondition | Payment initiated |
| Steps | 1. Complete Razorpay payment |
| Expected Result | PO marked paid, order created |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-PAYMENT-003: Failed Payment
| Field | Value |
|-------|-------|
| ID | TC-PAYMENT-003 |
| Module | Payments |
| Priority | High |
| Precondition | Payment initiated |
| Steps | 1. Fail payment at gateway |
| Expected Result | Payment failed message, retry option |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-PAYMENT-004: Offline Payment Upload
| Field | Value |
|-------|-------|
| ID | TC-PAYMENT-004 |
| Module | Payments |
| Priority | Medium |
| Precondition | Provisional PO created |
| Steps | 1. Select offline payment<br>2. Upload receipt<br>3. Submit |
| Expected Result | Receipt uploaded, pending verification |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-PAYMENT-005: Admin Verify Offline Payment
| Field | Value |
|-------|-------|
| ID | TC-PAYMENT-005 |
| Module | Payments |
| Priority | High |
| Precondition | Offline payment submitted |
| Steps | 1. Admin views payment<br>2. Admin verifies |
| Expected Result | PO marked paid, order created |
| Actual Result | |
| Status | ☐ To Test |

---

## Product Tests

### TC-PRODUCT-001: Create Product
| Field | Value |
|-------|-------|
| ID | TC-PRODUCT-001 |
| Module | Products |
| Priority | High |
| Precondition | User is approved seller |
| Steps | 1. Navigate to add product<br>2. Fill details<br>3. Submit |
| Expected Result | Product created with pending status |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-PRODUCT-002: Buyer Cannot Create Product
| Field | Value |
|-------|-------|
| ID | TC-PRODUCT-002 |
| Module | Products |
| Priority | High |
| Precondition | User is buyer-only |
| Steps | 1. Navigate to add product |
| Expected Result | 403 Forbidden or redirect |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-PRODUCT-003: Admin Approve Product
| Field | Value |
|-------|-------|
| ID | TC-PRODUCT-003 |
| Module | Products |
| Priority | High |
| Precondition | Product pending approval |
| Steps | 1. Admin views product<br>2. Admin approves |
| Expected Result | Product active, visible to buyers |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-PRODUCT-004: Admin Reject Product
| Field | Value |
|-------|-------|
| ID | TC-PRODUCT-004 |
| Module | Products |
| Priority | High |
| Precondition | Product pending approval |
| Steps | 1. Admin views product<br>2. Admin rejects with reason |
| Expected Result | Product rejected, seller notified |
| Actual Result | |
| Status | ☐ To Test |

---

## Seller Fulfillment Tests

### TC-SELLER-001: Mark Order as Shipped
| Field | Value |
|-------|-------|
| ID | TC-SELLER-001 |
| Module | Seller |
| Priority | High |
| Precondition | TraderOrder assigned |
| Steps | 1. Seller views order<br>2. Enters dispatch details<br>3. Marks as shipped |
| Expected Result | Status updated to shipped |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-SELLER-002: Upload Transport Document
| Field | Value |
|-------|-------|
| ID | TC-SELLER-002 |
| Module | Seller |
| Priority | Medium |
| Precondition | TraderOrder assigned |
| Steps | 1. Upload LR document<br>2. Submit |
| Expected Result | Document saved, linked to order |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-SELLER-003: Add Tracking Number
| Field | Value |
|-------|-------|
| ID | TC-SELLER-003 |
| Module | Seller |
| Priority | Medium |
| Precondition | Order shipped |
| Steps | 1. Enter tracking number<br>2. Enter courier name<br>3. Save |
| Expected Result | Tracking info added, buyer can track |
| Actual Result | |
| Status | ☐ To Test |

---

## Admin Tests

### TC-ADMIN-001: Approve Trader Registration
| Field | Value |
|-------|-------|
| ID | TC-ADMIN-001 |
| Module | Admin |
| Priority | High |
| Precondition | Trader pending approval |
| Steps | 1. Admin views trader<br>2. Approves trader |
| Expected Result | Trader active, can access platform |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-ADMIN-002: Bulk Approve Products
| Field | Value |
|-------|-------|
| ID | TC-ADMIN-002 |
| Module | Admin |
| Priority | Medium |
| Precondition | Multiple products pending |
| Steps | 1. Select multiple products<br>2. Click bulk approve |
| Expected Result | All selected products approved |
| Actual Result | |
| Status | ☐ To Test |

---

### TC-ADMIN-003: Access Without Permission
| Field | Value |
|-------|-------|
| ID | TC-ADMIN-003 |
| Module | Admin |
| Priority | High |
| Precondition | Admin without reports permission |
| Steps | 1. Navigate to reports |
| Expected Result | 403 Forbidden |
| Actual Result | |
| Status | ☐ To Test |

---

## Summary

| Category | Total Test Cases | Priority High |
|----------|------------------|---------------|
| Authentication | 5 | 5 |
| Cart | 5 | 5 |
| Checkout | 3 | 3 |
| Orders | 4 | 4 |
| Payments | 5 | 4 |
| Products | 4 | 4 |
| Seller | 3 | 2 |
| Admin | 3 | 3 |
| **Total** | **32** | **30** |
