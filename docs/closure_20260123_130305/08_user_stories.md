# User Stories - Mahamandi Platform

## Epic 1: User Registration & Authentication

### US-001: Trader Registration
**As a** new trader,
**I want to** register for an account with my business details,
**So that** I can access the Mahamandi platform.

**Acceptance Criteria:**
- Trader can register with email, phone, business name
- Password must meet security requirements
- Email verification link is sent
- Trader cannot login until email is verified
- Trader profile is marked as incomplete

**Technical Tasks:**
- Create RegistrationController
- Implement email verification workflow
- Create User model with profile fields
- Add registration routes

---

### US-002: Profile Completion
**As a** registered trader,
**I want to** complete my business profile,
**So that** I can start buying and selling on the platform.

**Acceptance Criteria:**
- Trader can enter personal details (name, phone)
- Trader can enter business details (company, GST, MSME)
- Trader can upload documents (PAN, Aadhaar, certificates)
- Trader can add bank accounts
- Trader must complete all required fields
- Access is blocked until profile is complete

**Technical Tasks:**
- Create ProfileCompletionController
- Create profile completion wizard views
- Implement document upload handling
- Add profile completion middleware
- Create BankDetail, StatutoryDetail, TraderDocument models

---

### US-003: Admin Trader Approval
**As an** admin,
**I want to** review and approve trader registrations,
**So that** only verified traders can operate on the platform.

**Acceptance Criteria:**
- Admin receives notification of new registration
- Admin can view trader details and documents
- Admin can approve or reject with comments
- Trader is notified of approval/rejection
- Approved traders can access full platform

**Technical Tasks:**
- Create TraderApprovalController
- Add approval workflow to admin panel
- Implement notification system
- Add status field to User model

---

## Epic 2: Product Management

### US-004: Create Product
**As a** seller (trader),
**I want to** list my agricultural products,
**So that** buyers can find and purchase them.

**Acceptance Criteria:**
- Seller can enter product name, description, code
- Seller can select category and subcategory
- Seller can set format type (regular/mandi)
- Seller can define dispatch location
- Seller can add multiple images
- Product is saved as draft initially
- Seller can submit for approval

**Technical Tasks:**
- Create TraderProductController
- Create product form with all fields
- Implement image upload
- Add product to database with status pending

---

### US-005: Add Product Inventory
**As a** seller,
**I want to** add inventory items with pricing,
**So that** buyers can purchase specific quantities.

**Acceptance Criteria:**
- Seller can add multiple inventory items
- Seller can define UOM, price, tax
- Seller can set min/max order quantities
- Seller can set validity period
- Inventory stock is tracked

**Technical Tasks:**
- Create ProductInventoryController
- Create inventory form
- Add inventory to database
- Implement stock tracking logic

---

### US-006: Product Approval
**As an** admin,
**I want to** review and approve products,
**So that** only quality products are listed.

**Acceptance Criteria:**
- Admin sees pending products in queue
- Admin can view full product details
- Admin can approve or reject with remarks
- Seller is notified of decision
- Approved products are visible to buyers

**Technical Tasks:**
- Create approval queue view
- Implement approve/reject actions
- Update product status
- Trigger notification (TODO)

---

## Epic 3: Shopping Experience

### US-007: Browse Products
**As a** buyer,
**I want to** search and browse products,
**So that** I can find items I want to purchase.

**Acceptance Criteria:**
- Products are displayed with images and prices
- Buyer can filter by category
- Buyer can search by product name
- Buyer can view product details
- Products show availability status

**Technical Tasks:**
- Create product listing views
- Implement search functionality
- Add category filtering
- Create product detail view

---

### US-008: Shopping Cart
**As a** buyer,
**I want to** add products to cart and manage them,
**So that** I can select items before purchasing.

**Acceptance Criteria:**
- Buyer can add items to cart
- Cart shows item details and quantities
- Buyer can update quantities
- Buyer can remove items
- Cart persists across sessions
- Stock is validated before adding

**Technical Tasks:**
- Create Cart and CartItem models
- Create CartController with API endpoints
- Implement mini cart with AJAX
- Add stock validation logic

---

### US-009: Checkout Process
**As a** buyer,
**I want to** complete checkout with my address,
**So that** I can place an order.

**Acceptance Criteria:**
- Buyer reviews cart items
- Buyer selects shipping address
- Buyer selects billing address
- Buyer reviews order summary
- Buyer submits order
- Provisional PO is created

**Technical Tasks:**
- Create CheckoutController
- Implement multi-step checkout
- Create address management
- Implement ProvisionalPO creation
- Generate PO PDF

---

## Epic 4: Order Processing

### US-010: Order Confirmation
**As an** admin,
**I want to** confirm buyer orders,
**So that** sellers can begin fulfillment.

**Acceptance Criteria:**
- Admin sees pending orders
- Admin reviews order details
- Admin confirms the order
- Order is split to respective sellers
- Sellers are notified

**Technical Tasks:**
- Create AdminOrderController
- Implement order splitting logic
- Create TraderOrder records
- Update order status

---

### US-011: Order Fulfillment
**As a** seller,
**I want to** fulfill orders assigned to me,
**So that** buyers receive their products.

**Acceptance Criteria:**
- Seller sees assigned orders
- Seller can upload transport documents
- Seller can add tracking information
- Seller can mark as shipped
- Timeline is updated

**Technical Tasks:**
- Create TraderOrderController
- Implement document upload
- Add tracking update functionality
- Implement shipment marking

---

### US-012: Delivery Confirmation
**As a** buyer,
**I want to** confirm when I receive my order,
**So that** the order is completed.

**Acceptance Criteria:**
- Buyer can view order status
- Buyer can confirm goods received
- Delivery date is recorded
- Seller is notified
- Order is marked complete

**Technical Tasks:**
- Add acknowledge delivery action
- Update TraderOrder status
- Trigger notification (TODO)

---

## Epic 5: Payments

### US-013: Online Payment
**As a** buyer,
**I want to** pay online via Razorpay,
**So that** I can complete my purchase.

**Acceptance Criteria:**
- Buyer can initiate payment
- Razorpay checkout is displayed
- Payment success updates order status
- Payment failure shows error
- Transaction is recorded

**Technical Tasks:**
- Create PaymentController
- Integrate Razorpay SDK
- Implement payment callback
- Handle webhook events
- Record transaction

---

### US-014: Offline Payment
**As a** buyer,
**I want to** upload bank payment proof,
**So that** I can pay via bank transfer.

**Acceptance Criteria:**
- Buyer can upload payment receipt
- Admin receives notification
- Admin can verify payment
- Order status is updated
- Rejection allows resubmission

**Technical Tasks:**
- Implement file upload
- Create payment receipt records
- Add admin verification workflow
- Implement rejection flow

---

## Epic 6: Reports & Analytics

### US-015: Sales Analytics
**As an** admin,
**I want to** view sales analytics,
**So that** I can understand business performance.

**Acceptance Criteria:**
- Dashboard shows sales metrics
- Charts display trends over time
- Top products are listed
- Category distribution is shown
- Data can be exported

**Technical Tasks:**
- Create SalesAnalyticsController
- Implement data aggregation
- Add Chart.js visualizations
- Implement export functionality

---

## Epic 7: Shipping & Logistics

### US-016: Dispatch Management
**As a** seller,
**I want to** enter dispatch details,
**So that** the buyer can track their shipment.

**Acceptance Criteria:**
- Seller can enter vehicle details
- Seller can upload LR/e-way bill
- Seller can add driver information
- Committed dispatch date is set
- Timeline is monitored

**Technical Tasks:**
- Create ShippingController
- Implement document upload
- Add dispatch date tracking
- Create monitoring command

---

## Technical Stories (Non-Functional)

### TS-001: Email Notifications
**As the** system,
**I want to** send email notifications,
**So that** users are informed of important events.

**Status:** TODO - 15+ notification points not implemented

**Technical Tasks:**
- Set up mail configuration
- Create mailables
- Implement notification queue
- Add email templates

---

### TS-002: Subscription System
**As the** platform,
**I want to** manage trader subscriptions,
**So that** we can monetize the platform.

**Status:** DISABLED - Routes commented out

**Technical Tasks:**
- Enable subscription routes
- Implement payment for subscriptions
- Add subscription status checks
- Create plan management UI

---

### TS-003: Test Coverage
**As the** development team,
**I want to** have comprehensive test coverage,
**So that** we can ensure code quality.

**Status:** INCOMPLETE - Only 10 test files

**Technical Tasks:**
- Add feature tests for all controllers
- Add unit tests for services
- Add integration tests for workflows
- Achieve 70%+ coverage

---

## Story Point Summary

| Epic | Stories | Total Points |
|------|---------|--------------|
| User Registration | 3 | 13 |
| Product Management | 3 | 13 |
| Shopping Experience | 3 | 13 |
| Order Processing | 3 | 13 |
| Payments | 2 | 8 |
| Reports & Analytics | 1 | 5 |
| Shipping & Logistics | 1 | 5 |
| Technical Stories | 3 | 21 |
| **Total** | **19** | **91** |

**Estimated Effort: 91 story points**
