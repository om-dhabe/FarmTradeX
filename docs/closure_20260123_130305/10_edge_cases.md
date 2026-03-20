# Edge Case Matrix - Mahamandi Platform

## 1. Data Validation Failures

| Edge Case | Description | Current Handling | Risk Level | Fix Priority |
|-----------|-------------|------------------|------------|--------------|
| Invalid inventory ID | User manipulates inventory ID in request | 404 response | Medium | Low |
| Negative quantities | User submits negative quantity | Validation rule fails | Medium | Low |
| Quantity exceeds stock | User tries to order more than available | Validation error shown | Medium | Low |
| Expired inventory | Inventory validity period has passed | Stock validation | High | Medium |
| Deleted product in cart | Product deleted after adding to cart | Cart validation on checkout | High | Medium |
| Deleted inventory item | Inventory deleted after adding to cart | Cart validation on checkout | High | Medium |
| Invalid email format | User submits invalid email | Laravel validation | Low | Low |
| Invalid phone format | User submits invalid phone | Laravel validation | Low | Low |
| Duplicate order submission | User double-clicks submit | Transaction handling | Medium | Low |
| Concurrent cart updates | Two users add same inventory | Stock validation | High | High |

---

## 2. Race Conditions

| Edge Case | Description | Current Handling | Risk Level | Fix Priority |
|-----------|-------------|------------------|------------|--------------|
| Stock overbooking | Multiple users order same stock simultaneously | Optimistic locking not implemented | **Critical** | High |
| Payment duplication | User attempts to pay twice for same PO | Reuses existing transaction < 15 min | Medium | Low |
| Order split conflicts | Admin splits order while payment pending | Order status check | Medium | Low |
| Profile completion race | User updates profile while session expires | Auth middleware | Low | Low |
| Product approval race | Admin approves product while seller edits | Version locking not implemented | Low | Low |
| Commission calculation | Concurrent commission calculations | Database transactions | Low | Low |

---

## 3. Permission Issues

| Edge Case | Description | Current Handling | Risk Level | Fix Priority |
|-----------|-------------|------------------|------------|--------------|
| Unauthorized order access | User tries to view another user's order | Authorization checks | Medium | Low |
| Buyer creating products | Buyer attempts to create product | Middleware: prevent.buyer.products | High | Low |
| Incomplete profile access | User with incomplete profile accesses protected routes | Middleware: profile.completion | High | Low |
| Unapproved trader access | Trader tries to access before approval | is_approved check | Medium | Low |
| Admin permission bypass | User tries to access admin routes without permission | admin.auth middleware | Medium | Low |
| Seller accessing buyer routes | Seller tries to access buyer-only features | Guard-based routing | Medium | Low |
| Document access | User accesses another user's documents | Policy checks | Medium | Low |

---

## 4. UI State Inconsistencies

| Edge Case | Description | Current Handling | Risk Level | Fix Priority |
|-----------|-------------|------------------|------------|--------------|
| Cart item price changed | Price changes after adding to cart | Checkout shows current price | Medium | Low |
| Cart item out of stock | Item goes out of stock while in cart | Checkout validation | Medium | Low |
| Order status stale | User views order after status changed | Auto-refresh not implemented | Low | Low |
| Mini cart stale | Mini cart not updated after AJAX | Manual refresh needed | Low | Low |
| Saved address deleted | Saved address deleted while in checkout | Validation on select | Low | Low |
| Category deleted | Category deleted with products | Product still accessible | Medium | Low |
| UOM deleted | UOM deleted while in use | Validation fails | Medium | Low |

---

## 5. Network / API Failure Modes

| Edge Case | Description | Current Handling | Risk Level | Fix Priority |
|-----------|-------------|------------------|------------|--------------|
| Payment gateway timeout | Razorpay callback not received | Transaction status check | High | Medium |
| Webhook processing failure | Webhook fails to process | Logging only | Medium | Medium |
| Image upload failure | Large image upload fails | File size validation | Medium | Low |
| PDF generation failure | PDF generation error | Error page | Low | Low |
| Export job failure | Report export fails | Error notification | Low | Low |
| Session timeout | Session expires during checkout | Redirect to login | Medium | Low |
| AJAX request timeout | Long-running request times out | Timeout configuration | Low | Low |

---

## 6. Payment Processing Edge Cases

| Edge Case | Description | Current Handling | Risk Level | Fix Priority |
|-----------|-------------|------------------|------------|--------------|
| Partial payment | User pays less than order amount | Validation before order creation | High | Low |
| Currency mismatch | Gateway returns different currency | Currency validation | Medium | Low |
| Duplicate transaction ID | Razorpay returns duplicate ID | Transaction check | Medium | Low |
| Refund failure | Refund API call fails | Error logging | Medium | Medium |
| Payment after expiry | User pays after PO expired | Expiry date check | High | Low |
| Gateway maintenance | Razorpay under maintenance | Error page | Medium | Low |
| Invalid payment signature | Signature verification fails | Reject payment | High | Low |
| Zero-value payment | Order with zero amount | Skip payment flow | Low | Low |

---

## 7. Order Management Edge Cases

| Edge Case | Description | Current Handling | Risk Level | Fix Priority |
|-----------|-------------|------------------|------------|--------------|
| Split order with single seller | Order split to same seller multiple times | Logic handles single seller | Low | Low |
| Order with no items | Empty order created | Validation prevents | Low | Low |
| Cancel shipped order | User tries to cancel after shipping | CanBeCancelled check | High | Low |
| Partial cancel | Cancel only some items | Full cancel only | Medium | Medium |
| Order reassignment conflict | Order reassigned while in progress | Status check | Medium | Low |
| Seller with no inventory | Seller assigned but no inventory | Validation on assignment | Medium | Low |
| Multi-seller cancellation | One seller cancels, others remain | Partial cancellation | Medium | Medium |

---

## 8. Inventory Edge Cases

| Edge Case | Description | Current Handling | Risk Level | Fix Priority |
|-----------|-------------|------------------|------------|--------------|
| Negative stock after reduction | Stock goes below zero | Logic prevents | Medium | Low |
| Reserved stock timeout | Reserved items not purchased | No auto-release implemented | High | High |
| Inventory with no product | Orphaned inventory records | Cascade delete | Low | Low |
| Multiple UOM for same product | User adds conflicting UOMs | Validation | Low | Low |
| Expired inventory display | Expired items shown in search | Scope filter | Medium | Low |
| Inventory below threshold | Low stock not alerting | Check implemented | Medium | Low |
| Bulk inventory update failure | Partial update success | Transaction rollback | Medium | Low |

---

## 9. File Upload Edge Cases

| Edge Case | Description | Current Handling | Risk Level | Fix Priority |
|-----------|-------------|------------------|------------|--------------|
| Malicious file type | User uploads executable | MIME type validation | High | Low |
| Large file upload | File exceeds server limits | Size validation | Medium | Low |
| Corrupted file | Uploaded file is corrupted | No validation | Medium | Medium |
| Storage quota exceeded | User exceeds storage limit | Not implemented | Low | Low |
| Concurrent uploads | Multiple large uploads | No rate limiting | Low | Low |
| File deletion while in use | Document deleted while referenced | No soft delete | Medium | Low |

---

## 10. Session & Authentication Edge Cases

| Edge Case | Description | Current Handling | Risk Level | Fix Priority |
|-----------|-------------|------------------|------------|--------------|
| Session hijacking | User session stolen | HTTPS only in prod | Medium | Low |
| Concurrent login | User logged in multiple devices | No restriction | Low | Low |
| Remember token expiry | Remember me token expires | Re-authentication | Low | Low |
| Password change while logged in | User changes password mid-session | Session invalidation | Medium | Low |
| Account suspension | Suspended user continues session | Logout on next request | Medium | Low |
| Token refresh failure | Refresh token invalid | Redirect to login | Medium | Low |

---

## Critical Issues Summary

| Priority | Count | Issues |
|----------|-------|--------|
| Critical | 1 | Stock overbooking race condition |
| High | 6 | Payment after expiry, Document access, etc. |
| Medium | 15 | Various validation and handling issues |
| Low | 20 | Minor UI/UX issues |

---

## Recommended Actions

### Critical (Fix Before Production)
1. **Stock Overbooking**: Implement optimistic locking or queue-based inventory management
2. **Reserved Stock Timeout**: Add automatic release of reserved stock after timeout period

### High Priority (Fix Within 2 Sprints)
1. Refund failure handling and retry mechanism
2. Webhook processing with idempotency
3. Partial order cancellation support
4. Rate limiting for cart operations

### Medium Priority (Fix Within 4 Sprints)
1. File upload validation and virus scanning
2. Session management improvements
3. Real-time stock updates (WebSocket)
4. Concurrent export job handling

### Low Priority (Backlog)
1. UI state management improvements
2. Better error messages for users
3. Auto-refresh for status pages
4. Demo mode for testing
