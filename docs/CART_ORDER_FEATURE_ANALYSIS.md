# Cart & Order Management System - Complete Feature Analysis

## Document Overview

**Project**: Mahamandi - Modern Laravel 11 Trading Platform
**Module**: Cart, Checkout, Orders & Provisional Purchase Orders
**Date**: October 16, 2025
**Status**: Feature Analysis & Implementation Planning

---

## 1. EXECUTIVE SUMMARY

### Business Context

Mahamandi is an agricultural commodity trading platform connecting traders (sellers) with buyers. The cart and order system must handle:

-   Complex pricing structures (Regular & Mandi formats)
-   Multiple inventory options per product (different consignments/packaging)
-   Provisional Purchase Orders (PO) requiring trader approval
-   Multi-trader orders (cart can contain items from different traders)
-   B2B transaction flows with formal documentation

### Key Differentiators from Standard E-commerce

1. **Provisional PO System**: Buyers create purchase orders that require trader approval before becoming confirmed orders
2. **Multi-Supplier Orders**: Each trader's items become separate supplier orders
3. **Complex Pricing**: Mandi format includes sorting, packing, handling, loading charges, commissions
4. **Inventory Tracking**: Reserved quantities separate from available stock
5. **Business Documentation**: PDF PO/invoices, formal approval workflows

---

## 2. LEGACY SYSTEM ANALYSIS

### Existing Database Structure (from mahamandi_web)

#### **cart_items** Table

```sql
- id
- item_id (product)
- buyer_id
- po_id (0 = in cart, >0 = ordered)
- quantity
- consignment_item_quantity_id (links to specific inventory/pricing)
- shipment_flag (status: pending/shipped/received)
- shipment_date
- received_date
- timestamps
- soft_deletes
```

#### **purchase_order** Table (Buyer's Main PO)

```sql
- id
- buyer_id
- po_number (generated: DDMMYYYY-sequence)
- po_date
- po_amount (total)
- billing_address (FK)
- shipping_address (FK)
- bank_details (FK)
- reference_document
- remarks
- status (1=active, 2=payment_done, 3=payment_received, 4=closed)
- timestamps
- soft_deletes
```

#### **supplier_order** Table (Trader/Supplier Sub-Orders)

```sql
- id
- po_id (FK to purchase_order)
- supplier_id (trader)
- supplier_po_number
- po_amount
- reference_document
- remarks
- status
- timestamps
- soft_deletes
```

### Legacy Business Flow

1. **Add to Cart**

    - Items added with `po_id = 0` (not yet ordered)
    - Links to specific `consignment_item_quantity_id` (inventory option)

2. **Generate PO**

    - User reviews cart, selects billing/shipping address, bank details
    - System generates PO number: DDMMYYYY-sequence
    - Creates `purchase_order` record
    - Updates `cart_items.po_id` to link items to PO
    - Groups items by supplier to create `supplier_order` records

3. **PO PDF Generation**

    - Generates professional PDF with all item details
    - Includes pricing breakdown (format-specific)
    - Buyer/trader details, addresses

4. **Order Fulfillment**
    - Traders update `shipment_flag` on individual items
    - Payment tracking via separate `buyer_payment` table
    - Status transitions through workflow

### Key Insights from Legacy Code

**Strengths to Retain:**

-   ✅ Provisional PO concept (buyer creates, waits for confirmation)
-   ✅ Multi-supplier order splitting
-   ✅ PDF generation for formal documentation
-   ✅ Shipment tracking per item
-   ✅ Flexible address/bank details selection

**Pain Points to Fix:**

-   ❌ No proper cart session management (only DB)
-   ❌ Status management spread across multiple fields
-   ❌ No proper order state machine
-   ❌ Limited payment integration
-   ❌ No inventory reservation system
-   ❌ Complex join queries for order views

---

## 3. MODERN SYSTEM REQUIREMENTS

### 3.1 Functional Requirements

#### **Cart Management**

-   **FR-C1**: Guest cart support (session-based, converts on login)
-   **FR-C2**: Add product to cart with specific inventory option
-   **FR-C3**: Update quantity with real-time stock validation
-   **FR-C4**: Remove individual items
-   **FR-C5**: Clear entire cart
-   **FR-C6**: Cart persistence across sessions (logged-in users)
-   **FR-C7**: Mini cart display (navbar dropdown with count)
-   **FR-C8**: Cart page with item details, subtotals, totals
-   **FR-C9**: Price locked at time of addition (price_at_addition)
-   **FR-C10**: Multi-trader cart support with grouped display

#### **Checkout Process**

-   **FR-CH1**: Multi-step checkout (Address → Review → Payment → Confirmation)
-   **FR-CH2**: Delivery address selection/creation
-   **FR-CH3**: Order review with full breakdown
-   **FR-CH4**: Payment method selection (COD, Bank Transfer, Online Gateway)
-   **FR-CH5**: Order notes/remarks field
-   **FR-CH6**: Terms & conditions acceptance
-   **FR-CH7**: Inventory validation before order placement
-   **FR-CH8**: Order confirmation page with order number

#### **Order Management**

-   **FR-O1**: Order creation from cart
-   **FR-O2**: Unique order number generation (format: MM-YYYYMMDD-XXXXX)
-   **FR-O3**: Order status tracking (pending → confirmed → processing → shipped → delivered → completed)
-   **FR-O4**: Cancellation workflow (before confirmed)
-   **FR-O5**: Order history with filters (status, date, trader)
-   **FR-O6**: Order detail view with timeline
-   **FR-O7**: Order search by number, product name, date range
-   **FR-O8**: Download invoice (PDF)
-   **FR-O9**: Reorder functionality

#### **Provisional PO System**

-   **FR-PO1**: Create provisional PO from cart (requires trader approval)
-   **FR-PO2**: Unique PO number generation
-   **FR-PO3**: PO validity period (expiration date)
-   **FR-PO4**: Trader approval/rejection workflow
-   **FR-PO5**: Rejection with remarks/reasons
-   **FR-PO6**: Auto-conversion to order on approval
-   **FR-PO7**: PO PDF generation and download
-   **FR-PO8**: Email notification on PO creation/approval/rejection
-   **FR-PO9**: PO expiry handling
-   **FR-PO10**: View PO history (buyer & trader perspectives)

#### **Trader Order Management**

-   **FR-TO1**: Receive order notifications
-   **FR-TO2**: View received orders dashboard
-   **FR-TO3**: Accept/Reject orders (provisional POs)
-   **FR-TO4**: Update order status (processing, shipped)
-   **FR-TO5**: Add shipping details (courier, tracking number)
-   **FR-TO6**: Mark items as dispatched
-   **FR-TO7**: Generate packing slips
-   **FR-TO8**: View order history and statistics

#### **Inventory Management**

-   **FR-IM1**: Reserve stock on order placement
-   **FR-IM2**: Release reserved stock on cancellation
-   **FR-IM3**: Adjust available vs reserved quantities
-   **FR-IM4**: Low stock alerts
-   **FR-IM5**: Stock validation before cart addition
-   **FR-IM6**: Out-of-stock prevention

### 3.2 Non-Functional Requirements

-   **NFR-1**: Page load time < 2 seconds
-   **NFR-2**: Cart operations via AJAX (no full page reload)
-   **NFR-3**: Real-time stock validation
-   **NFR-4**: Secure payment processing (PCI compliance)
-   **NFR-5**: PDF generation < 3 seconds
-   **NFR-6**: Email delivery < 30 seconds
-   **NFR-7**: Mobile-responsive design
-   **NFR-8**: Accessibility (WCAG 2.1 Level AA)

---

## 4. DATABASE SCHEMA DESIGN

### 4.1 Carts Table

```sql
CREATE TABLE carts (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NULL, -- NULL for guests
    session_id VARCHAR(255) NULL, -- For guest carts
    merged_at TIMESTAMP NULL, -- When guest cart was merged to user
    expires_at TIMESTAMP NULL, -- Cart expiry for cleanup
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_user_id (user_id),
    INDEX idx_session_id (session_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

**Design Decisions:**

-   Support both authenticated and guest users
-   `session_id` for guest cart tracking
-   `expires_at` for automatic cleanup (e.g., 30 days)
-   Single cart per user/session

### 4.2 Cart Items Table

```sql
CREATE TABLE cart_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    cart_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    inventory_id BIGINT UNSIGNED NOT NULL, -- Specific inventory option
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    price_at_addition DECIMAL(12,2) NOT NULL, -- Lock price
    notes TEXT NULL, -- Special instructions
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_cart_id (cart_id),
    INDEX idx_product_id (product_id),
    INDEX idx_inventory_id (inventory_id),
    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (inventory_id) REFERENCES product_inventories(id) ON DELETE CASCADE,

    UNIQUE KEY unique_cart_item (cart_id, inventory_id) -- One entry per inventory option
);
```

**Design Decisions:**

-   Link to specific `inventory_id` (consignment/packaging option)
-   `price_at_addition` locks pricing to prevent disputes
-   Unique constraint prevents duplicate entries
-   Cascade delete when cart is deleted

### 4.3 Orders Table

```sql
CREATE TABLE orders (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL, -- MM-YYYYMMDD-XXXXX

    -- Buyer Information
    buyer_id BIGINT UNSIGNED NOT NULL,
    buyer_name VARCHAR(255) NOT NULL, -- Snapshot at order time
    buyer_email VARCHAR(255) NOT NULL,
    buyer_phone VARCHAR(20) NOT NULL,

    -- Trader Information (if single-trader order)
    trader_id BIGINT UNSIGNED NULL,

    -- Financial
    subtotal DECIMAL(12,2) NOT NULL,
    tax_amount DECIMAL(12,2) DEFAULT 0,
    shipping_charges DECIMAL(12,2) DEFAULT 0,
    discount_amount DECIMAL(12,2) DEFAULT 0,
    total_amount DECIMAL(12,2) NOT NULL,

    -- Status Management
    order_status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    payment_method ENUM('cod', 'bank_transfer', 'online', 'credit_terms') NULL,

    -- Delivery Information
    delivery_address_id BIGINT UNSIGNED NULL,
    delivery_name VARCHAR(255) NOT NULL,
    delivery_phone VARCHAR(20) NOT NULL,
    delivery_address_line1 VARCHAR(255) NOT NULL,
    delivery_address_line2 VARCHAR(255) NULL,
    delivery_city VARCHAR(100) NOT NULL,
    delivery_state VARCHAR(100) NOT NULL,
    delivery_pincode VARCHAR(20) NOT NULL,
    delivery_country VARCHAR(100) DEFAULT 'India',

    -- Billing Information (if different from delivery)
    billing_address_id BIGINT UNSIGNED NULL,

    -- Additional Information
    customer_notes TEXT NULL,
    admin_notes TEXT NULL,
    internal_notes TEXT NULL, -- Admin/staff only

    -- Tracking
    confirmed_at TIMESTAMP NULL,
    shipped_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    cancelled_at TIMESTAMP NULL,
    cancellation_reason TEXT NULL,

    -- Timestamps
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    deleted_at TIMESTAMP NULL,

    INDEX idx_order_number (order_number),
    INDEX idx_buyer_id (buyer_id),
    INDEX idx_trader_id (trader_id),
    INDEX idx_order_status (order_status),
    INDEX idx_payment_status (payment_status),
    INDEX idx_created_at (created_at),

    FOREIGN KEY (buyer_id) REFERENCES users(id),
    FOREIGN KEY (trader_id) REFERENCES traders(id),
    FOREIGN KEY (delivery_address_id) REFERENCES addresses(id),
    FOREIGN KEY (billing_address_id) REFERENCES addresses(id)
);
```

**Design Decisions:**

-   **Snapshot approach**: Store buyer/delivery info directly (not just FKs) to preserve historical data
-   **Multi-status tracking**: Separate order_status and payment_status
-   **Flexible payment**: Multiple payment methods supported
-   **Audit trail**: Timestamp fields for each status transition
-   **Soft deletes**: Preserve order history

### 4.4 Order Items Table

```sql
CREATE TABLE order_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,

    -- Product Information (snapshot)
    product_id BIGINT UNSIGNED NOT NULL,
    inventory_id BIGINT UNSIGNED NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_code VARCHAR(100) NOT NULL,
    sku_code VARCHAR(100) NULL,

    -- Trader Information
    trader_id BIGINT UNSIGNED NOT NULL,
    trader_name VARCHAR(255) NOT NULL,

    -- Consignment Details
    consignment_name VARCHAR(100) NULL,
    uom VARCHAR(50) NOT NULL,
    net_weight DECIMAL(10,2) NULL,

    -- Pricing (snapshot at order time)
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL, -- Base price

    -- Charge Breakdown (JSON for flexibility)
    charges_breakdown JSON NULL, -- {sorting: 5, packing: 8, handling: 10, etc.}

    -- Totals
    subtotal DECIMAL(12,2) NOT NULL, -- unit_price * quantity
    tax_amount DECIMAL(12,2) DEFAULT 0,
    total_price DECIMAL(12,2) NOT NULL, -- Final line item total

    -- Item Status
    item_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',

    -- Shipping Details (per item)
    shipped_at TIMESTAMP NULL,
    courier_name VARCHAR(100) NULL,
    tracking_number VARCHAR(100) NULL,

    -- Notes
    item_notes TEXT NULL,

    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id),
    INDEX idx_trader_id (trader_id),
    INDEX idx_item_status (item_status),

    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (inventory_id) REFERENCES product_inventories(id),
    FOREIGN KEY (trader_id) REFERENCES traders(id)
);
```

**Design Decisions:**

-   **Snapshot everything**: Product name, trader name, pricing - all preserved at order time
-   **JSON for charges**: Flexible storage for different pricing formats (regular vs mandi)
-   **Per-item shipping**: Each item can have different shipping details
-   **Trader tracking**: Know which trader fulfills each item

### 4.5 Provisional POs Table

```sql
CREATE TABLE provisional_pos (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    po_number VARCHAR(50) UNIQUE NOT NULL, -- PO-MM-YYYYMMDD-XXXXX

    -- Parties
    buyer_id BIGINT UNSIGNED NOT NULL,
    trader_id BIGINT UNSIGNED NOT NULL, -- Single trader per PO

    -- Status
    status ENUM('draft', 'submitted', 'approved', 'rejected', 'expired', 'converted') DEFAULT 'draft',
    approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',

    -- Financial
    subtotal DECIMAL(12,2) NOT NULL,
    tax_amount DECIMAL(12,2) DEFAULT 0,
    total_amount DECIMAL(12,2) NOT NULL,

    -- Delivery Information (from buyer)
    delivery_address_id BIGINT UNSIGNED NULL,
    delivery_address_snapshot JSON NULL, -- Store full address as JSON

    -- Terms & Validity
    payment_terms TEXT NULL,
    delivery_terms TEXT NULL,
    valid_until DATE NOT NULL, -- PO expiration date
    terms_conditions TEXT NULL,

    -- Approval Workflow
    submitted_at TIMESTAMP NULL,
    reviewed_at TIMESTAMP NULL,
    reviewed_by BIGINT UNSIGNED NULL, -- Trader user who approved/rejected
    approval_remarks TEXT NULL,
    rejection_reason TEXT NULL,

    -- Conversion
    converted_to_order_id BIGINT UNSIGNED NULL,
    converted_at TIMESTAMP NULL,

    -- Notes
    buyer_notes TEXT NULL,
    trader_notes TEXT NULL,

    -- Timestamps
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    deleted_at TIMESTAMP NULL,

    INDEX idx_po_number (po_number),
    INDEX idx_buyer_id (buyer_id),
    INDEX idx_trader_id (trader_id),
    INDEX idx_status (status),
    INDEX idx_approval_status (approval_status),
    INDEX idx_valid_until (valid_until),

    FOREIGN KEY (buyer_id) REFERENCES users(id),
    FOREIGN KEY (trader_id) REFERENCES traders(id),
    FOREIGN KEY (delivery_address_id) REFERENCES addresses(id),
    FOREIGN KEY (reviewed_by) REFERENCES users(id),
    FOREIGN KEY (converted_to_order_id) REFERENCES orders(id)
);
```

**Design Decisions:**

-   **Single trader**: Each PO is for one trader only (multi-trader carts split into multiple POs)
-   **Validity period**: POexpires after certain date (e.g., 7-30 days)
-   **Approval workflow**: Track who approved, when, with remarks
-   **Conversion tracking**: Link to order created from this PO
-   **Terms storage**: Payment/delivery terms agreed upon

### 4.6 Provisional PO Items Table

```sql
CREATE TABLE provisional_po_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    po_id BIGINT UNSIGNED NOT NULL,

    -- Product Information
    product_id BIGINT UNSIGNED NOT NULL,
    inventory_id BIGINT UNSIGNED NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_code VARCHAR(100) NOT NULL,

    -- Consignment Details
    consignment_name VARCHAR(100) NULL,
    uom VARCHAR(50) NOT NULL,
    net_weight DECIMAL(10,2) NULL,

    -- Pricing
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    charges_breakdown JSON NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    tax_amount DECIMAL(12,2) DEFAULT 0,
    total_price DECIMAL(12,2) NOT NULL,

    -- Notes
    item_notes TEXT NULL,

    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_po_id (po_id),
    INDEX idx_product_id (product_id),
    INDEX idx_inventory_id (inventory_id),

    FOREIGN KEY (po_id) REFERENCES provisional_pos(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (inventory_id) REFERENCES product_inventories(id)
);
```

---

## 5. USER FLOWS

### 5.1 Guest User Flow

```
1. Browse Products
   ↓
2. Add to Cart (creates session cart)
   ↓
3. View Cart
   ↓
4. Proceed to Checkout
   ↓
5. **Required to Login/Register**
   ↓
6. [After Login] Cart merged to user account
   ↓
7. Complete Checkout
```

### 5.2 Buyer Order Flow (Direct Order)

```
1. Login
   ↓
2. Add products to cart
   ↓
3. View Cart (can edit quantities, remove items)
   ↓
4. Proceed to Checkout
   ↓
5. Step 1: Delivery Address
   - Select existing address OR
   - Add new address
   ↓
6. Step 2: Order Review
   - Review items, quantities, prices
   - View multi-trader breakdown (if applicable)
   - Add order notes
   ↓
7. Step 3: Payment Method
   - Select: COD / Bank Transfer / Online Payment
   ↓
8. Place Order
   - System creates order(s)
   - Reserves inventory
   - Sends email notifications
   ↓
9. Order Confirmation
   - Display order number
   - Show order summary
   - Download invoice option
```

### 5.3 Buyer Provisional PO Flow

```
1. Login & Add to Cart
   ↓
2. View Cart
   ↓
3. Choose "Create Provisional PO" (instead of direct order)
   ↓
4. Enter PO Details
   - Delivery address
   - Payment terms
   - Delivery timeline
   - Validity period
   - Special instructions
   ↓
5. Submit PO for Approval
   - System splits multi-trader cart into separate POs
   - Sends notification to trader(s)
   - PO status: 'submitted'
   ↓
6. Wait for Trader Approval
   - Can view PO status in "My POs" dashboard
   - Receives email on approval/rejection
   ↓
7a. **If Approved**
   - Auto-converts to Order
   - Reserves inventory
   - Proceeds to payment
   ↓
7b. **If Rejected**
   - Receives rejection reason
   - Can modify and resubmit
   OR
   - Can place direct order instead
```

### 5.4 Trader Order Management Flow

```
1. Receive Order Notification (email)
   ↓
2. View Order Dashboard
   - See all received orders
   - Filter by status
   ↓
3. View Order Details
   - Customer information
   - Items ordered
   - Delivery address
   - Payment details
   ↓
4. Accept Order
   - Mark as "Processing"
   ↓
5. Prepare Items
   - Update item status
   - Generate packing slip
   ↓
6. Ship Order
   - Add shipping details (courier, tracking)
   - Mark as "Shipped"
   - System sends notification to buyer
   ↓
7. Complete Order
   - Mark as "Delivered" (or auto-mark after X days)
```

### 5.5 Trader Provisional PO Approval Flow

```
1. Receive PO Notification
   ↓
2. View PO Dashboard
   - See all pending POs
   ↓
3. Review PO Details
   - Items, quantities, pricing
   - Buyer information
   - Delivery requirements
   - Payment terms
   ↓
4a. **Approve PO**
   - Add approval notes
   - System converts to order
   - Buyer notified
   - Payment process initiated
   ↓
4b. **Reject PO**
   - Select rejection reason
   - Add remarks/explanation
   - Suggest modifications (optional)
   - System notifies buyer
```

---

## 6. STATUS WORKFLOWS

### 6.1 Order Status State Machine

```
                    ┌─────────────┐
                    │   pending   │ ← Order created
                    └──────┬──────┘
                           │
                    ┌──────▼──────┐
                    │  confirmed  │ ← Trader accepts
                    └──────┬──────┘
                           │
                    ┌──────▼──────┐
                    │ processing  │ ← Preparing items
                    └──────┬──────┘
                           │
                    ┌──────▼──────┐
                    │   shipped   │ ← Dispatched with tracking
                    └──────┬──────┘
                           │
                    ┌──────▼──────┐
                    │  delivered  │ ← Received by buyer
                    └──────┬──────┘
                           │
                    ┌──────▼──────┐
                    │  completed  │ ← Final status
                    └─────────────┘

                    ┌─────────────┐
                    │  cancelled  │ ← Can cancel before confirmed
                    └─────────────┘
```

**Allowed Transitions:**

-   pending → confirmed (trader accepts)
-   pending → cancelled (buyer/admin cancels)
-   confirmed → processing (trader starts preparing)
-   confirmed → cancelled (with approval/reason)
-   processing → shipped (items dispatched)
-   shipped → delivered (items received)
-   delivered → completed (order finalized)

### 6.2 Provisional PO Status Workflow

```
                    ┌─────────────┐
                    │    draft    │ ← PO being created
                    └──────┬──────┘
                           │
                    ┌──────▼──────┐
                    │  submitted  │ ← Sent to trader
                    └──────┬──────┘
                           │
              ┌────────────┼────────────┐
              │                         │
       ┌──────▼──────┐          ┌──────▼──────┐
       │   approved  │          │  rejected   │
       └──────┬──────┘          └─────────────┘
              │
       ┌──────▼──────┐
       │  converted  │ ← Auto-converted to Order
       └─────────────┘

                    ┌─────────────┐
                    │   expired   │ ← Valid_until date passed
                    └─────────────┘
```

### 6.3 Payment Status Workflow

```
                    ┌─────────────┐
                    │   pending   │ ← Payment not initiated
                    └──────┬──────┘
                           │
              ┌────────────┼────────────┐
              │                         │
       ┌──────▼──────┐          ┌──────▼──────┐
       │    paid     │          │   failed    │
       └─────────────┘          └──────┬──────┘
                                       │
                                ┌──────▼──────┐
                                │   pending   │ (retry)
                                └─────────────┘

                    ┌─────────────┐
                    │  refunded   │ ← After cancellation
                    └─────────────┘
```

---

## 7. API ENDPOINTS

### 7.1 Cart APIs (AJAX)

```php
POST   /api/cart/add                    // Add item to cart
PUT    /api/cart/update/{itemId}        // Update quantity
DELETE /api/cart/remove/{itemId}        // Remove item
DELETE /api/cart/clear                  // Clear cart
GET    /api/cart                        // Get cart data
GET    /api/cart/count                  // Get item count
POST   /api/cart/validate               // Validate stock availability
```

### 7.2 Public Cart & Checkout Routes

```php
GET    /cart                            // View cart page
GET    /checkout                        // Checkout step 1 (address)
POST   /checkout/address                // Save address
GET    /checkout/review                 // Checkout step 2 (review)
GET    /checkout/payment                // Checkout step 3 (payment)
POST   /checkout/place-order            // Place order
GET    /checkout/confirmation/{order}   // Order confirmation
```

### 7.3 Order Routes (Buyer)

```php
GET    /orders                          // My orders list
GET    /orders/{orderId}                // Order details
POST   /orders/{orderId}/cancel         // Cancel order
GET    /orders/{orderId}/invoice        // Download invoice PDF
POST   /orders/{orderId}/reorder        // Reorder items
```

### 7.4 Provisional PO Routes

```php
// Buyer
GET    /provisional-pos                      // My POs list
GET    /provisional-pos/create               // Create PO form
POST   /provisional-pos                      // Submit PO
GET    /provisional-pos/{poId}               // View PO details
PUT    /provisional-pos/{poId}               // Update PO (if draft)
GET    /provisional-pos/{poId}/pdf           // Download PO PDF

// Trader
GET    /trader/provisional-pos                // Received POs list
GET    /trader/provisional-pos/{poId}         // View PO details
POST   /trader/provisional-pos/{poId}/approve // Approve PO
POST   /trader/provisional-pos/{poId}/reject  // Reject PO
```

### 7.5 Trader Order Routes

```php
GET    /trader/orders                        // Received orders
GET    /trader/orders/{orderId}              // Order details
POST   /trader/orders/{orderId}/accept       // Accept order
POST   /trader/orders/{orderId}/reject       // Reject order
PUT    /trader/orders/{orderId}/status       // Update status
POST   /trader/orders/{orderId}/ship         // Add shipping info
GET    /trader/orders/{orderId}/packing-slip // Download packing slip
```

### 7.6 Admin Order Routes

```php
GET    /admin/orders                         // All orders
GET    /admin/orders/{orderId}               // Order details
PUT    /admin/orders/{orderId}/status        // Update status
POST   /admin/orders/{orderId}/cancel        // Cancel order
GET    /admin/orders/export                  // Export orders (Excel)
```

---

## 8. BUSINESS RULES

### 8.1 Cart Rules

-   **CR-1**: Maximum 50 items in cart
-   **CR-2**: Quantity must be >= product's min_order_quantity
-   **CR-3**: Quantity must be <= available stock
-   **CR-4**: Same inventory option can only appear once in cart
-   **CR-5**: Guest cart expires after 30 days
-   **CR-6**: User cart persists indefinitely
-   **CR-7**: Price locked at addition time (no dynamic updates)
-   **CR-8**: Cart cleared after successful order placement

### 8.2 Order Rules

-   **OR-1**: Order number format: MM-YYYYMMDD-{5-digit-sequence}
-   **OR-2**: Multi-trader cart creates single order with multiple traders
-   **OR-3**: Orders cannot be edited after placement
-   **OR-4**: Cancellation allowed only if status = 'pending' or 'confirmed'
-   **OR-5**: Inventory reserved on order placement
-   **OR-6**: Inventory released on cancellation
-   **OR-7**: Order auto-completes 7 days after delivery
-   **OR-8**: COD orders max value: ₹50,000

### 8.3 Provisional PO Rules

-   **PR-1**: PO number format: PO-MM-YYYYMMDD-{5-digit-sequence}
-   **PR-2**: Each PO is for single trader only
-   **PR-3**: Multi-trader cart splits into multiple POs
-   **PR-4**: Default validity: 15 days from creation
-   **PR-5**: PO auto-expires if not approved before valid_until date
-   **PR-6**: Approved PO auto-converts to order
-   **PR-7**: Rejected PO can be edited and resubmitted
-   **PR-8**: Inventory NOT reserved for pending PO (only after approval)
-   **PR-9**: Buyer can withdraw PO before trader approval
-   **PR-10**: Trader must respond within validity period

### 8.4 Payment Rules

-   **PAY-1**: COD available only for orders < ₹50,000
-   **PAY-2**: Bank transfer requires proof upload
-   **PAY-3**: Online payment via Razorpay/Stripe
-   **PAY-4**: Payment terms negotiable in provisional PO
-   **PAY-5**: Refund processed within 7 business days

---

## 9. EMAIL NOTIFICATIONS

### 9.1 Cart & Order Emails

| Event           | To     | Subject                                  | Content                                    |
| --------------- | ------ | ---------------------------------------- | ------------------------------------------ |
| Order Placed    | Buyer  | Order Confirmed #{order_number}          | Order details, payment info, tracking link |
| Order Placed    | Trader | New Order Received #{order_number}       | Order details, buyer info, items list      |
| Order Placed    | Admin  | New Order #{order_number}                | Order summary for monitoring               |
| Order Confirmed | Buyer  | Your Order is Confirmed #{order_number}  | Trader accepted, estimated delivery        |
| Order Shipped   | Buyer  | Your Order is Shipped #{order_number}    | Tracking details, courier info             |
| Order Delivered | Buyer  | Your Order is Delivered #{order_number}  | Thank you, request feedback                |
| Order Cancelled | Buyer  | Order Cancelled #{order_number}          | Cancellation reason, refund info           |
| Order Cancelled | Trader | Order Cancelled by Buyer #{order_number} | Cancellation notification                  |

### 9.2 Provisional PO Emails

| Event       | To     | Subject                                          | Content                               |
| ----------- | ------ | ------------------------------------------------ | ------------------------------------- |
| PO Created  | Trader | New Purchase Order #{po_number}                  | PO details, approval link, expires on |
| PO Created  | Buyer  | PO Submitted #{po_number}                        | Confirmation of submission, validity  |
| PO Approved | Buyer  | PO Approved #{po_number} → Order #{order_number} | Conversion to order, payment link     |
| PO Rejected | Buyer  | PO Rejected #{po_number}                         | Rejection reason, option to revise    |
| PO Expiring | Trader | PO Expiring Soon #{po_number}                    | Reminder (2 days before expiry)       |
| PO Expired  | Buyer  | PO Expired #{po_number}                          | Expiry notification, create new PO    |

---

## 10. UI/UX WIREFRAMES

### 10.1 Cart Page Layout

```
┌────────────────────────────────────────────────────────────┐
│  🛒 Shopping Cart (3 items)                    Clear Cart   │
├────────────────────────────────────────────────────────────┤
│                                                              │
│  🌾 Items from Trader A                                     │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ [Image] Product Name                      ₹180.00     │  │
│  │         Sack • 50 kg • Mandi Format                    │  │
│  │         Qty: [-][2][+]                      ₹360.00 🗑️ │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  🌾 Items from Trader B                                     │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ [Image] Product Name                       ₹95.00     │  │
│  │         Bag • 25 kg • Regular Format                   │  │
│  │         Qty: [-][1][+]                       ₹95.00 🗑️ │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  Subtotal:                              ₹455.00      │   │
│  │  Tax (12%):                              ₹54.60      │   │
│  │  ─────────────────────────────────────────────────   │   │
│  │  Total:                                 ₹509.60      │   │
│  │                                                       │   │
│  │  [Continue Shopping]  [Proceed to Checkout ➜]       │   │
│  │            OR                                        │   │
│  │           [Create Provisional PO]                    │   │
│  └─────────────────────────────────────────────────────┘   │
└────────────────────────────────────────────────────────────┘
```

### 10.2 Checkout Flow

```
Step 1: Delivery Address
┌────────────────────────────────────────────┐
│  📍 Delivery Address                       │
│  ○ Use existing address                    │
│     [Dropdown: Select Address]             │
│  ○ Add new address                         │
│     [Address Form]                         │
│                                            │
│  [Back to Cart]      [Continue ➜]         │
└────────────────────────────────────────────┘

Step 2: Review Order
┌────────────────────────────────────────────┐
│  📦 Order Summary                          │
│  • 3 items from 2 traders                 │
│  [Item List with prices]                   │
│                                            │
│  📝 Order Notes (optional)                 │
│  [Text Area]                               │
│                                            │
│  [← Back]      [Continue to Payment ➜]    │
└────────────────────────────────────────────┘

Step 3: Payment
┌────────────────────────────────────────────┐
│  💳 Payment Method                         │
│  ○ Cash on Delivery (COD)                  │
│  ○ Bank Transfer                           │
│  ○ Pay Online (Razorpay)                   │
│                                            │
│  ☑ I agree to Terms & Conditions           │
│                                            │
│  Total: ₹509.60                            │
│  [← Back]      [Place Order 🎉]           │
└────────────────────────────────────────────┘
```

### 10.3 Order Details Page

```
┌────────────────────────────────────────────────────────────┐
│  Order #MM-20251016-00001                🔄 Processing      │
│  Placed on Oct 16, 2025 at 2:30 PM                        │
│  ──────────────────────────────────────────────────────    │
│                                                             │
│  📍 Delivery Address                                        │
│     John Doe                                                │
│     123 Main Street, City, State - 123456                  │
│     Phone: +91 9876543210                                  │
│                                                             │
│  ──────────────────────────────────────────────────────    │
│                                                             │
│  📦 Order Items                                             │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ [Image] Product 1                      ₹180.00 x 2   │  │
│  │         Trader: ABC Traders                           │  │
│  │         Status: 🚚 Shipped                            │  │
│  │         Tracking: ABCD1234 (BlueDart)                 │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                             │
│  ──────────────────────────────────────────────────────    │
│                                                             │
│  📅 Order Timeline                                          │
│  ✓ Order Placed      - Oct 16, 2:30 PM                    │
│  ✓ Order Confirmed   - Oct 16, 3:15 PM                    │
│  ● Processing        - Oct 16, 4:00 PM (Current)          │
│  ○ Shipped           - Pending                             │
│  ○ Delivered         - Pending                             │
│                                                             │
│  ──────────────────────────────────────────────────────    │
│                                                             │
│  💰 Payment Summary                                         │
│      Subtotal:               ₹455.00                       │
│      Tax:                     ₹54.60                       │
│      Total:                  ₹509.60                       │
│      Payment: Cash on Delivery                             │
│                                                             │
│  [Download Invoice]  [Cancel Order]  [Need Help?]         │
└────────────────────────────────────────────────────────────┘
```

---

## 11. IMPLEMENTATION PHASES

### Phase 1: Cart System (Days 1-3)

-   ✅ Cart & CartItem migrations
-   ✅ Cart & CartItem models
-   ✅ CartController with AJAX APIs
-   ✅ Cart page view
-   ✅ Mini cart component
-   ✅ JavaScript for cart operations
-   ✅ Guest cart + session handling
-   ✅ Cart merge on login

### Phase 2: Checkout & Orders (Days 4-7)

-   ✅ Orders & OrderItems migrations
-   ✅ Order & OrderItem models
-   ✅ CheckoutController (multi-step)
-   ✅ Checkout views (3 steps)
-   ✅ Order placement logic
-   ✅ Inventory reservation
-   ✅ Order number generation
-   ✅ Order confirmation page

### Phase 3: Order Management (Days 8-10)

-   ✅ Order listing (buyer view)
-   ✅ Order details view
-   ✅ Order status updates
-   ✅ Order cancellation
-   ✅ Order search & filters
-   ✅ Trader order dashboard
-   ✅ Trader order management
-   ✅ Status workflow implementation

### Phase 4: Provisional PO System (Days 11-14)

-   ✅ ProvisionalPO & ProvisionalPOItem migrations
-   ✅ ProvisionalPO model & business logic
-   ✅ PO creation from cart
-   ✅ PO approval workflow
-   ✅ PO to order conversion
-   ✅ PO PDF generation
-   ✅ Trader PO management views
-   ✅ PO expiry handling

### Phase 5: Notifications & Documentation (Days 15-17)

-   ✅ Email Mailable classes (8-10 types)
-   ✅ Order emails (placed, confirmed, shipped, etc.)
-   ✅ PO emails (created, approved, rejected, expired)
-   ✅ Invoice PDF template
-   ✅ PO PDF template
-   ✅ Packing slip template

### Phase 6: Admin & Analytics (Days 18-20)

-   ✅ Admin order dashboard
-   ✅ Order statistics
-   ✅ Order export (Excel)
-   ✅ Admin order management
-   ✅ Bulk operations
-   ✅ Reports & analytics

### Phase 7: Testing & Refinement (Days 21-24)

-   ✅ Unit tests for models
-   ✅ Feature tests for workflows
-   ✅ Integration tests for payment
-   ✅ UI/UX testing
-   ✅ Performance optimization
-   ✅ Bug fixes
-   ✅ Documentation

---

## 12. TECHNICAL CONSIDERATIONS

### 12.1 Performance Optimization

-   **Caching**: Cache cart count, frequently accessed orders
-   **Eager Loading**: Avoid N+1 queries with `with()` for relationships
-   **Database Indexing**: Index all foreign keys, status fields, dates
-   **Queue Jobs**: Send emails asynchronously via queue
-   **PDF Generation**: Generate PDFs asynchronously for large orders
-   **Asset Optimization**: Minify JS/CSS, lazy load images

### 12.2 Security

-   **CSRF Protection**: All forms protected with `@csrf`
-   **Authorization**: Policies for order access (only owner can view)
-   **SQL Injection**: Use Eloquent ORM, parameter binding
-   **XSS Prevention**: Escape all user inputs with `{{ }}`
-   **Payment Security**: Never store card details, use gateway tokens
-   **API Rate Limiting**: Limit cart API calls to prevent abuse

### 12.3 Scalability

-   **Database Sharding**: Consider partitioning orders by date
-   **Read Replicas**: Separate read/write databases
-   **CDN**: Serve static assets via CDN
-   **Load Balancing**: Multiple app servers behind load balancer
-   **Microservices**: Consider separating payment, inventory services

### 12.4 Error Handling

-   **Validation**: Comprehensive validation at every step
-   **Graceful Failures**: Handle payment failures, email failures
-   **Logging**: Log all errors, API calls, status changes
-   **User Feedback**: Clear error messages, actionable steps
-   **Rollback**: Transaction rollbacks on failures

---

## 13. TESTING STRATEGY

### 13.1 Unit Tests

```php
// CartTest
- testAddItemToCart()
- testUpdateQuantity()
- testRemoveItem()
- testClearCart()
- testCalculateTotal()
- testMergeGuestCart()

// OrderTest
- testOrderCreation()
- testOrderNumberGeneration()
- testStatusTransitions()
- testInventoryReservation()
- testOrderCancellation()

// ProvisionalPOTest
- testPOCreation()
- testPOApproval()
- testPORejection()
- testPOExpiry()
- testPOToOrderConversion()
```

### 13.2 Feature Tests

```php
// CheckoutFlowTest
- testGuestCannotCheckout()
- testUserCanCheckout()
- testOrderPlacement()
- testOrderConfirmation()
- testInventoryUpdatedAfterOrder()

// CartFlowTest
- testAddToCart()
- testUpdateCartQuantity()
- testRemoveFromCart()
- testStockValidation()
- testPriceLockedAtAddition()

// ProvisionalPOFlowTest
- testCreatePO()
- testSubmitPO()
- testTraderApprovesPO()
- testTraderRejectsPO()
- testPOAutoExpiry()
```

### 13.3 Integration Tests

```php
// PaymentIntegrationTest
- testRazorpayPayment()
- testBankTransferFlow()
- testCODOrder()

// EmailIntegrationTest
- testOrderPlacedEmail()
- testOrderShippedEmail()
- testPOApprovedEmail()

// PDFGenerationTest
- testInvoicePDFGeneration()
- testPOPDFGeneration()
```

---

## 14. DEPENDENCIES & LIBRARIES

### 14.1 Required Packages

```json
{
    "require": {
        "laravel/framework": "^11.0",
        "barryvdh/laravel-dompdf": "^2.0", // PDF generation
        "maatwebsite/excel": "^3.1", // Excel export
        "razorpay/razorpay": "^2.8", // Payment gateway
        "spatie/laravel-permission": "^6.0", // Roles & permissions
        "intervention/image": "^3.0" // Image processing
    },
    "require-dev": {
        "phpunit/phpunit": "^11.0",
        "mockery/mockery": "^1.6"
    }
}
```

### 14.2 Frontend Dependencies

```json
{
    "dependencies": {
        "bootstrap": "^5.3",
        "bootstrap-icons": "^1.11",
        "sweetalert2": "^11.0", // Alerts
        "axios": "^1.6", // AJAX requests
        "lodash": "^4.17" // Utility functions
    }
}
```

---

## 15. FUTURE ENHANCEMENTS

### 15.1 Phase 2 Features (Post-Launch)

-   **Wishlist**: Save products for later
-   **Compare Products**: Side-by-side comparison
-   **Order Tracking**: Real-time GPS tracking
-   **Loyalty Points**: Reward repeat customers
-   **Referral Program**: Earn credits for referrals
-   **Bulk Orders**: Upload CSV for large orders
-   **Subscription Orders**: Recurring orders
-   **Advance Payment**: Partial payment options

### 15.2 Phase 3 Features (6 months+)

-   **Mobile App**: Native iOS/Android apps
-   **Chat System**: In-app buyer-trader chat
-   **Video Calls**: Product inspection via video
-   **Blockchain**: Supply chain transparency
-   **AI Recommendations**: Personalized product suggestions
-   **Multi-Currency**: International trading support
-   **Multi-Language**: Regional language support

---

## 16. SUCCESS METRICS

### 16.1 Key Performance Indicators (KPIs)

-   **Cart Conversion Rate**: % of carts that become orders (Target: >40%)
-   **Average Order Value (AOV)**: ₹ per order (Target: ₹25,000+)
-   **Order Fulfillment Time**: Days from order to delivery (Target: <7 days)
-   **PO Approval Rate**: % of POs approved (Target: >70%)
-   **Customer Satisfaction**: Rating out of 5 (Target: >4.2)
-   **Repeat Order Rate**: % of buyers ordering again (Target: >50%)

### 16.2 Technical Metrics

-   **Page Load Time**: Seconds (Target: <2s)
-   **API Response Time**: Milliseconds (Target: <200ms)
-   **Error Rate**: % of failed transactions (Target: <1%)
-   **Uptime**: % availability (Target: 99.9%)

---

## 17. GLOSSARY

-   **PO (Purchase Order)**: Formal document buyer sends to trader requesting products
-   **Provisional PO**: Pending PO awaiting trader approval
-   **Consignment**: Packaging/load type (e.g., Sack, Bag, Truck)
-   **UOM (Unit of Measure)**: Unit for quantity (kg, ton, quintal)
-   **Mandi Format**: Pricing with market charges (sorting, packing, etc.)
-   **Regular Format**: Standard pricing with freight, insurance
-   **Inventory Reservation**: Locking stock for pending order
-   **Order Item**: Individual line item in an order
-   **Multi-Trader Order**: Order containing items from multiple traders
-   **COD (Cash on Delivery)**: Payment collected upon delivery

---

## END OF DOCUMENT

**Document Version**: 1.0
**Last Updated**: October 16, 2025
**Status**: Ready for Implementation
**Next Steps**: Begin Phase 1 - Cart System Implementation
