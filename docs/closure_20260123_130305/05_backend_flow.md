# Backend Processing Flows - Mahamandi Platform

## Order Processing Pipeline

### Step 1: Cart to Provisional PO Conversion

```mermaid
sequenceDiagram
    participant Buyer
    participant CartController
    participant Cart
    participant Inventory
    participant ProvisionalPO
    participant OrderService

    Buyer->>CartController: POST /checkout/create-provisional-po
    CartController->>Cart: Get active cart with items
    CartController->>Inventory: Validate stock for each item
    Inventory-->>CartController: Validation result
    alt Stock validation failed
        CartController-->>Buyer: Error - insufficient stock
    else Stock valid
        CartController->>OrderService: Create Provisional PO
        OrderService->>ProvisionalPO: Create with cart data
        OrderService->>ProvisionalPO: Generate PO number
        OrderService->>Cart: Mark cart as converted
        OrderService-->>CartController: Created PO
        CartController-->>Buyer: Redirect to payment page
    end
```

### Step 2: Payment Processing (Razorpay)

```mermaid
sequenceDiagram
    participant Buyer
    participant PaymentController
    participant RazorpayGateway
    participant PaymentTransaction
    participant ProvisionalPO
    participant OrderService

    Buyer->>PaymentController: GET /payment/initiate/{po_id}
    PaymentController->>ProvisionalPO: Validate ownership
    PaymentController->>PaymentTransaction: Check existing transaction
    alt Existing valid transaction
        PaymentController-->>Buyer: Show payment with existing order
    else No existing transaction
        PaymentController->>RazorpayGateway: Create order
        RazorpayGateway-->>PaymentController: Order details
        PaymentController->>PaymentTransaction: Save transaction
        PaymentController-->>Buyer: Show Razorpay checkout
    end

    Buyer->>RazorpayGateway: Complete payment
    RazorpayGateway->>PaymentController: POST /payment/callback
    PaymentController->>RazorpayGateway: Verify signature
    alt Signature valid
        PaymentController->>PaymentTransaction: Update status to success
        PaymentController->>ProvisionalPO: Mark as paid
        PaymentController->>OrderService: Convert to order
        PaymentController-->>Buyer: Success page
    else Signature invalid
        PaymentController-->>Buyer: Payment failed page
    end
```

### Step 3: Order Creation and Splitting

```mermaid
sequenceDiagram
    participant Admin
    participant AdminOrderController
    participant Order
    participant TraderOrder
    participant OrderItem
    participant User

    Admin->>AdminOrderController: POST /admin/orders/{id}/confirm
    AdminOrderController->>Order: Validate order
    Order->>OrderItem: Get all items with products
    Order->>Order: Group items by seller
    Order->>TraderOrder: Create TraderOrder for each seller
    loop For each seller group
        TraderOrder->>TraderOrder: Generate trader order number
        TraderOrder->>TraderOrder: Copy buyer details
        TraderOrder->>TraderOrder: Set commission amounts
        TraderOrder->>TraderOrder: Save
    end
    Order->>Order: Update parent order status
    Order->>Order: Set split_to_traders = true
    Order-->>AdminOrderController: Success
    AdminOrderController-->>Admin: Redirect with success
```

### Step 4: Dispatch Timeline Monitoring

```mermaid
flowchart TD
    A[Order Assigned to Seller] --> B{Seller Sets Committed Date?}
    B -->|Yes| C[Store committed_dispatch_date]
    B -->|No| D[Default = Order Date + 7 days]
    C --> E[Scheduled Command Runs Daily]
    D --> E
    E --> F[Check Overdue Orders]
    F --> G{Dispatch Date Passed?}
    G -->|No| H[Continue Monitoring]
    G -->|Yes| I[Mark dispatch_overdue = true]
    I --> J[Send Notification to Seller]
    J --> K[Log follow-up attempt]
    K --> L[Admin Dashboard Alert]
```

---

## Background Jobs & Queues

### Export Report Job

```mermaid
sequenceDiagram
    participant User
    participant ReportController
    participant ExportService
    participant ExportReportJob
    participant ExportService
    participant Storage

    User->>ReportController: Request report export
    ReportController->>ExportService: Prepare report data
    ExportService-->>ReportController: Data prepared
    ReportController-->>User: Export queued, will email

    loop Queue Processing
        ExportReportJob->>ExportService: Generate export file
        ExportService->>Storage: Save file
        ExportService->>ExportService: Send email notification
        Note over ExportReportJob: TODO: Email notification not implemented
    end
```

### Inventory Expiry Check

```mermaid
flowchart TD
    A[Scheduled Command: php artisan check:inventory-expiry] --> B[Query expired inventory]
    B --> C{Expired Items Found?}
    C -->|Yes| D[For each expired item]
    D --> E[Check if auto-hide enabled]
    E -->|Yes| F[Set is_active = false]
    E -->|No| G[Log only]
    F --> H[Trigger Low Stock Alert if applicable]
    H --> I[Send Expiry Notification]
    C -->|No| J[Log: No expired items]
    I --> K[Log: Expiry processed]
    J --> K
```

---

## Service Layer Architecture

### OrderService Methods

| Method | Purpose | Dependencies |
|--------|---------|--------------|
| createFromProvisionalPO | Convert PO to Order | ProvisionalPO, Order, OrderItem |
| splitToTraders | Distribute to sellers | TraderOrder, User |
| processReassignment | Change seller | OrderReassignment |
| handleCancellation | Cancel order | Refund, PaymentTransaction |
| calculateCommissions | Calculate L1/L2 | SubCategory, settings |

### Payment/RazorpayGatewayService Methods

| Method | Purpose |
|--------|---------|
| createOrder | Create Razorpay order entity |
| verifySignature | Verify payment signature |
| processRefund | Process refund via API |
| getGatewayDetails | Return key configuration |
| handleWebhook | Process webhook events |

### ProvisionalPOPdfService Methods

| Method | Purpose |
|--------|---------|
| generate | Create PDF for PO |
| download | Stream PDF to browser |
| getContent | Get PDF HTML content |

---

## Controller Request Flow

### TraderProductController - Store

```mermaid
flowchart TD
    A[POST /trader/products] --> B[Validate request]
    B --> C{Validation Pass?}
    C -->|No| D[Return validation errors]
    C -->|Yes| E[Create product with fillable data]
    E --> F[Generate slug and code]
    F --> G[Set default values]
    G --> H[Check auto-approval]
    H --> I{Admin product?}
    I -->|Yes| J[Auto-approve]
    I -->|No| K{Require trader approval?}
    K -->|No| L[Auto-approve]
    K -->|Yes| M[Set pending status]
    J --> N[Save]
    L --> N
    M --> N
    N --> O[Return response]
```

### CheckoutController - Create Provisional PO

```mermaid
flowchart TD
    A[POST /checkout/create-provisional-po] --> B[Get cart]
    B --> C[Validate cart has items]
    C --> D[Get buyer details]
    D --> E[Validate addresses]
    E --> F[Calculate totals]
    F --> G[Create ProvisionalPO]
    G --> H[Create PO items from cart]
    H --> I[Generate PO number]
    I --> J[Save all]
    J --> K[Clear cart]
    K --> L[Generate PDF]
    L --> M[Return PO]
```

---

## Database Transactions

### Multi-Step Transaction Examples

| Controller | Transaction Scope |
|------------|-------------------|
| CheckoutController::createProvisionalPO | Create PO + items + clear cart |
| CheckoutController::submitPaymentProof | Create transaction + update PO |
| AdminOrderController::confirm | Update order + create trader orders + items |
| TraderOrderController::cancel | Update status + trigger refund |

### Transaction Pattern

```php
DB::transaction(function () use ($order, $items) {
    $order->save();
    $order->items()->createMany($items);
    $order->traderOrders()->createMany($traderOrders);
    $this->updateInventory($items);
});
```

---

## Event-Driven Architecture

### Events Dispatched

| Event | Trigger | Listeners |
|-------|---------|-----------|
| OrderPlaced | Payment success | SendConfirmation |
| OrderConfirmed | Admin confirms | NotifySellers |
| OrderShipped | Seller marks shipped | UpdateTracking |
| OrderDelivered | Buyer confirms | CompleteOrder |
| LowStockAlert | Stock below threshold | NotifySeller |

### Listeners Implemented

| Listener | Handles | Status |
|----------|---------|--------|
| SendOrderConfirmation | Order placed email | TODO |
| NotifySellersForFulfillment | Order confirmed | TODO |
| UpdateTrackingInfo | Shipment update | Implemented |
| LowStockAlert | Stock alerts | Implemented |

---

## Scheduled Commands

### Daily Jobs

| Command | Schedule | Purpose |
|---------|----------|---------|
| `monitor:dispatch-commitments` | Daily 8 AM | Check overdue dispatches |
| `check:inventory-expiry` | Daily midnight | Expire old inventory |

### Command Implementations

```php
// MonitorDispatchCommitmentsCommand
protected function handle(): void
{
    $overdueOrders = TraderOrder::where('committed_dispatch_date', '<', today())
        ->where('fulfillment_status', 'pending')
        ->get();
    
    foreach ($overdueOrders as $order) {
        $this->notifySeller($order);
        $this->alertAdmin($order);
    }
}

// CheckInventoryExpiry
protected function handle(): void
{
    $expiredItems = ProductInventory::whereNotNull('validity_end')
        ->where('validity_end', '<', now())
        ->where('is_active', true)
        ->get();
    
    foreach ($expiredItems as $item) {
        if (setting('inventory.auto_hide_expired')) {
            $item->update(['is_active' => false]);
        }
    }
}
```

---

## Error Handling Patterns

### Global Exception Handler

| Exception Type | HTTP Code | Response |
|---------------|-----------|----------|
| AuthenticationException | 401 | Redirect to login |
| ValidationException | 422 | JSON with errors |
| ModelNotFoundException | 404 | 404 page |
| AuthorizationException | 403 | 403 page |
| PaymentException | 402 | Payment error page |

### Custom Error Responses

```php
// In CheckoutController
try {
    DB::transaction(function () use ($request) {
        // Order creation logic
    });
} catch (\Exception $e) {
    Log::error('Order creation failed', [
        'user_id' => auth()->id(),
        'error' => $e->getMessage(),
    ]);
    
    return redirect()
        ->back()
        ->with('error', 'Failed to create order. Please try again.');
}
```
