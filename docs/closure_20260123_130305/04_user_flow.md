# User Flows Documentation - Mahamandi Platform

## Buyer Purchase Flow

```mermaid
flowchart TD
    A[Browse Products] --> B{Add to Cart}
    B -->|Continue Shopping| A
    B -->|Proceed to Checkout| C[Review Cart]
    C --> D[Select Shipping Address]
    D --> E[Select Billing Address]
    E --> F[Review Order]
    F --> G[Create Provisional PO]
    G --> H{Payment Method}
    H -->|Online Payment| I[Razorpay Payment]
    H -->|Offline Payment| J[Upload Payment Proof]
    I --> K{Payment Success?}
    J --> L[Wait for Admin Verification]
    K -->|Yes| M[Convert to Order]
    K -->|No| N[Payment Failed]
    L -->|Verified| M
    L -->|Rejected| O[Reject Payment - Retry]
    M --> P[Order Created & Split]
    P --> Q[Traders Fulfill Orders]
    Q --> R[Seller Ships]
    R --> S[Tracking Updates]
    S --> T[Delivery & Confirmation]
```

### Buyer Flow Steps

| Step | Description | Screen/Action |
|------|-------------|---------------|
| 1 | Browse products | /products, /categories/{id}, search |
| 2 | View product details | /products/{id}/{slug} |
| 3 | Select inventory/pricing | Choose UOM, quantity |
| 4 | Add to cart | POST /api/cart/add |
| 5 | Manage cart | /cart, update quantities, remove items |
| 6 | Mini cart | Quick view from header |
| 7 | Checkout | /checkout |
| 8 | Address selection | Select saved or add new |
| 9 | Order review | View all items, totals |
| 10 | Submit order | Create Provisional PO |
| 11 | Payment | Online via Razorpay or offline upload |
| 12 | Confirmation | Success page, order details |

---

## Seller Order Fulfillment Flow

```mermaid
flowchart TD
    A[Receive Order Notification] --> B[View Seller Order]
    B --> C[Review Items & Requirements]
    C --> D{Accept Order?}
    D -->|Yes| E[Prepare Shipment]
    D -->|No| F[Reject with Reason]
    E --> G[Upload Transport Documents]
    G --> H[Enter Dispatch Details]
    H --> I[Schedule Pickup / Arrange Transport]
    I --> J[Mark as Shipped]
    J --> K[Add Tracking Info]
    K --> L[Update Timeline]
    L --> M{Delivery Confirmed?}
    M -->|Yes| N[Complete Order]
    M -->|No| O[Follow Up / Support]
    N --> P[Commission Recorded]
```

### Seller Flow Steps

| Step | Description | Route |
|------|-------------|-------|
| 1 | View orders | /trader/seller-orders |
| 2 | View order details | /trader/seller-orders/{id} |
| 3 | Acknowledge delivery | POST /trader/orders/{order}/acknowledge-delivery/{item} |
| 4 | Upload dispatch docs | /trader/orders/{order}/shipping/document |
| 5 | Add tracking | /trader/orders/{order}/shipping/tracking |
| 6 | Schedule pickup | /trader/orders/{order}/shipping/pickup/schedule |
| 7 | Set freight details | /trader/orders/{order}/shipping/freight |
| 8 | Add insurance | /trader/orders/{order}/shipping/insurance |
| 9 | Download PDF | /trader/seller-orders/{id}/download-pdf |

---

## Admin Order Management Flow

```mermaid
flowchart TD
    A[New Provisional PO Submitted] --> B[Review PO Details]
    B --> C{Approve PO?}
    C -->|Yes| D[Send Payment Request to Buyer]
    C -->|No| E[Reject with Reason]
    D --> F[Buyer Makes Payment]
    F --> G{Verify Payment?}
    G -->|Yes| H[Convert to Order]
    G -->|No| I[Reject Payment - Request Resubmission]
    H --> I[Split Order to Traders]
    J[Seller Fulfills] --> K[Admin Monitors]
    K --> L{All Items Delivered?}
    L -->|Yes| M[Close Order]
    L -->|No| N[Follow Up with Seller]
    M --> O[Commission Processed]
```

### Admin Flow Steps

| Step | Description | Route |
|------|-------------|-------|
| 1 | View provisional POs | /admin/provisional-pos |
| 2 | Approve/reject PO | /admin/provisional-pos/{id}/approve |
| 3 | View payments | /admin/payments/receipts |
| 4 | Verify payment | /admin/payments/receipts/{id}/verify |
| 5 | Confirm order | /admin/orders/{id}/confirm |
| 6 | Split order | /admin/orders/{id}/split |
| 7 | View trader orders | /admin/orders/trader-orders/list |
| 8 | Monitor shipping | /admin/shipping |
| 9 | Supplier payments | /admin/supplier-payments |

---

## Trader Registration Flow

```mermaid
flowchart TD
    A[Register Account] --> B[Verify Email]
    B --> C[Login]
    C --> D{Profile Complete?}
    D -->|No| E[Profile Completion Wizard]
    E --> F[Personal Details]
    F --> G[Business Details]
    G --> H[Address Details]
    H --> I[Document Upload]
    I --> J[Statutory Details]
    J --> K[Bank Account Details]
    K --> L{All Required Fields?}
    L -->|Yes| M[Submit for Approval]
    L -->|No| E
    M --> N[Admin Reviews]
    N --> O{Approve?}
    O -->|Yes| P[Active Trader]
    O -->|No| Q[Rejected - Resubmit]
```

### Registration Steps

| Step | Description | Route |
|------|-------------|-------|
| 1 | Registration form | /register |
| 2 | Email verification | /email/verify |
| 3 | Login | /login |
| 4 | Profile completion | /trader/profile-completion |
| 5 | Personal info | Step 1 |
| 6 | Business info | Step 2 |
| 7 | Address | Step 3 |
| 8 | Documents | Step 4 |
| 9 | Statutory | Step 5 |
| 10 | Bank accounts | Step 6 |
| 11 | Submit for approval | Auto on completion |
| 12 | Admin approval | /admin/approvals/traders |

---

## Product Approval Flow

```mermaid
flowchart TD
    A[Trader Creates Product] --> B{Draft?}
    B -->|Yes| C[Save as Draft]
    B -->|No| D[Submit for Approval]
    D --> E[Admin Notification]
    E --> F[Admin Reviews]
    F --> G{Approve?}
    G -->|Yes| H[Product Live]
    G -->|No| I[Reject with Comments]
    I --> J[Trader Receives Notification]
    J --> K{Edit & Resubmit?}
    K -->|Yes| L[Edit Product]
    K -->|No| M[Keep Rejected]
```

### Product Approval Steps

| Step | Description | Route |
|------|-------------|-------|
| 1 | Create product | /trader/products/create |
| 2 | Add inventory | /trader/products/{product}/inventory/create |
| 3 | Submit for approval | Auto on publish |
| 4 | Admin queue | /admin/products/approval/queue |
| 5 | Approve product | /admin/products/{product}/approve |
| 6 | Reject product | /admin/products/{product}/reject |
| 7 | Bulk operations | /admin/products/bulk-approve |

---

## Payment Processing Flow

```mermaid
flowchart TD
    A[Provisional PO Created] --> B[Select Payment Method]
    B --> C{Online/Offline}
    C -->|Online| D[Initiate Razorpay]
    D --> E[Customer Pays]
    E --> F[Razorpay Callback]
    F --> G{Verify Signature}
    G -->|Success| H[Update Payment Status]
    G -->|Fail| I[Payment Failed]
    H --> J[Convert to Order]
    C -->|Offline| K[Upload Receipt]
    K --> L[Admin Verification]
    L --> M{Verify?}
    M -->|Yes| H
    M -->|No| N[Reject Payment]
```

---

## Cart Operations Flow

```mermaid
flowchart TD
    A[View Product] --> B{Valid Inventory?}
    B -->|No| C[Show Out of Stock]
    B -->|Yes| D[Select Quantity]
    D --> E[Add to Cart]
    E --> F{Mini Cart / Full Cart}
    F -->|Mini Cart| G[Quick Actions]
    F -->|Full Cart| H[Manage Items]
    G --> I[Remove Item]
    G --> J[Update Quantity]
    H --> I
    H --> J
    H --> K[Clear Cart]
    H --> L[Proceed to Checkout]
```

---

## Shipping & Logistics Flow

```mermaid
flowchart TD
    A[Order Assigned to Seller] --> B[View Shipping Details]
    B --> C[Prepare Shipment]
    C --> D[Upload Documents LR/E-way]
    D --> E[Enter Dispatch Info]
    E --> F[Vehicle/Driver Details]
    F --> G[Schedule Pickup]
    G --> H{Schedule Confirmed?}
    H -->|Yes| I[Update Timeline]
    H -->|No| J[Manual Transport]
    I --> K[Mark Shipped]
    K --> L[Add Tracking Number]
    L --> M[Tracking Updates]
    M --> N[Buyer Receives]
    N --> O[Goods Received Confirmation]
    O --> P[Order Complete]
```

---

## Report Generation Flow

```mermaid
flowchart TD
    A[Select Report Type] --> B[Apply Filters]
    B --> C[Generate Data]
    C --> D{Export Format}
    D -->|View| E[Display on Screen]
    D -->|PDF| F[Generate PDF]
    D -->|CSV| G[Generate CSV]
    D -->|Excel| H[Generate Excel]
    F --> I[Download]
    G --> I
    H --> I
    E --> J[Save Report]
    J --> K[Access Saved Later]
```

---

## Error Paths and Dead Ends

| Flow | Error Condition | Handling |
|------|-----------------|----------|
| Cart Add | Invalid inventory ID | Error message, item not added |
| Cart Add | Out of stock | Show error, disable add button |
| Cart Add | Insufficient quantity | Validate against available |
| Checkout | Empty cart | Redirect to cart with message |
| Checkout | Profile incomplete | Redirect to completion wizard |
| Payment | Payment timeout | Show error, retry option |
| Payment | Invalid signature | Log error, show failure message |
| Payment | Duplicate transaction | Reuse existing transaction |
| Order Split | No sellers for items | Error, manual intervention |
| Seller Fulfillment | Past committed date | Follow-up, potential penalty |
| Admin Approval | Missing information | Request clarification |
