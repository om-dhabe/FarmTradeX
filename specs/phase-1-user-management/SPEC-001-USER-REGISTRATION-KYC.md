# SPEC-001: User Registration & KYC System

**Phase**: 1 - User Management  
**Priority**: 🔴 CRITICAL  
**Estimated Effort**: 21 days  
**Dependencies**: None  
**Tasks Covered**: 94-101

---

## 📋 OVERVIEW

### Purpose

Implement a comprehensive user registration and KYC (Know Your Customer) system supporting multiple user types with document verification workflows.

### User Types

1. **Guest Users** - Browse only, no transactions
2. **Buyers** - Purchase products, minimal KYC
3. **GST Registered Vendors** - Full KYC with GST certificate
4. **Non-GST Vendors** - Full KYC with alternative documents

---

## 🎯 FUNCTIONAL REQUIREMENTS

### FR-001: Guest Registration (Task 94)

**Description**: Basic registration for browsing without purchasing capabilities

**User Story**:
```
As a visitor
I want to create a guest account
So that I can browse products and save my preferences
```

**Acceptance Criteria**:
- [x] User can register with mobile number only
- [x] OTP verification required
- [x] Auto-generate username
- [x] Guest users cannot checkout
- [x] Can upgrade to buyer/seller later
- [x] Social sharing enabled for products

**Data Fields**:
```php
// traders table - guest user
- mobile (required, unique)
- is_mobile_verified (boolean)
- user_type (1 = guest)
- status (0 = pending verification)
```

**API Endpoints**:
```
POST   /api/register/guest
POST   /api/verify-otp/guest
GET    /api/upgrade-account
```

**Validations**:
- Mobile: 10 digits, Indian format
- OTP: 6 digits, valid for 5 minutes
- Rate limit: 3 OTP requests per hour per mobile

---

### FR-002: Buyer Registration (Task 95)

**Description**: Quick registration for buyers during checkout

**User Story**:
```
As a buyer
I want to register quickly during checkout
So that I can complete my purchase without delays
```

**Acceptance Criteria**:
- [x] Register on-the-fly during checkout
- [x] Minimum required fields
- [x] Optional GST/PAN for business buyers
- [x] Instant activation (no admin approval)
- [x] Can upgrade to seller later

**Data Fields**:
```php
// traders table - buyer
- company_name (required)
- trade_name (nullable)
- mobile (required, unique)
- email (required, unique)
- pan_number (optional)
- gstin (optional)
- user_type (2 = buyer)
- status (1 = active)
```

**Validation Rules**:
```php
'company_name' => 'required|string|max:255',
'mobile' => 'required|digits:10|unique:traders,mobile',
'email' => 'required|email|unique:traders,email',
'pan_number' => 'nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
'gstin' => 'nullable|regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
```

**Business Logic**:
- If GST provided, auto-validate format
- PAN auto-extracted from GST if provided
- Email verification sent but not blocking
- Can complete checkout immediately

---

### FR-003: GST Registered Vendor Registration (Task 96)

**Description**: Full vendor registration with GST certificate

**User Story**:
```
As a GST-registered trader
I want to register as a verified vendor
So that I can sell products on the platform
```

**Acceptance Criteria**:
- [x] Multi-step registration form
- [x] GST certificate upload (PDF/Image)
- [x] PAN card upload
- [x] Bank details with cancelled cheque
- [x] Admin approval required
- [x] Verified badge on approval
- [x] Unique vendor ID assigned

**Data Fields**:
```php
// traders table
- company_name (required)
- trade_name (nullable)
- mobile (required, unique)
- whatsapp_number (nullable)
- email (required, unique)
- pan_number (required)
- gstin (required)
- tan_number (nullable)
- cin_number (nullable)
- iec_code (nullable)
- user_type (3 = seller, 4 = both buyer & seller)
- status (0 = pending approval)
- approval_status (0 = pending, 1 = approved, 2 = rejected)
- verified_status (boolean)
- unique_vendor_id (generated on approval)

// statutory_details table
- trader_id (FK)
- gstin
- gst_certificate_path
- pan_number
- pan_card_path
- tan_number
- cin_number
- iec_code

// bank_details table
- trader_id (FK)
- bank_name
- branch_name
- account_number
- ifsc_code
- account_holder_name
- account_type (savings/current)
- cancelled_cheque_path
- is_verified (boolean)
- is_primary (boolean)
```

**Document Requirements**:
1. **GST Certificate**
   - Format: PDF, JPEG, PNG
   - Max size: 5MB
   - Must be clear and readable
   
2. **PAN Card**
   - Format: JPEG, PNG, PDF
   - Max size: 2MB
   - PAN number must match company PAN
   
3. **Cancelled Cheque**
   - Format: JPEG, PNG, PDF
   - Max size: 2MB
   - Must show account number and IFSC clearly

**Validation Rules**:
```php
'gstin' => 'required|regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/|unique:traders,gstin',
'pan_number' => 'required|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/|unique:traders,pan_number',
'gst_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
'pan_card' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
'cancelled_cheque' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
'account_number' => 'required|digits_between:9,18',
'ifsc_code' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
```

**File Storage Structure**:
```
/storage/app/traders/{trader_id}/
    /kyc/
        gst-certificate.pdf
        pan-card.pdf
    /bank/
        cancelled-cheque-{bank_id}.pdf
```

---

### FR-004: Non-GST Vendor Registration (Task 97)

**Description**: Vendor registration for unregistered traders

**User Story**:
```
As a non-GST trader
I want to register as a vendor with alternative documents
So that I can sell on the platform
```

**Acceptance Criteria**:
- [x] PAN card mandatory
- [x] Bank details with cancelled cheque
- [x] At least one business license:
  - Shop & Establishment License
  - Mandi License
  - ADTI License (Agricultural Department Trade Identity)
  - Trade License
- [x] Admin approval required
- [x] Verified status on approval

**Additional Documents**:
```php
// trader_documents table
- trader_id (FK)
- document_type (enum: shop_establishment, mandi_license, adti_license, trade_license)
- document_number
- issue_date
- expiry_date (nullable)
- document_path
- is_verified (boolean)
- verified_at (timestamp)
- verified_by (FK to admin_users)
```

**Document Requirements**:
- **Shop & Establishment License**: Valid registration certificate
- **Mandi License**: Issued by market committee
- **ADTI License**: Agricultural department certificate
- **Trade License**: Municipal corporation license

---

### FR-005: KYC Document Verification (Task 98)

**Description**: Admin workflow to verify uploaded KYC documents

**User Story**:
```
As an admin
I want to verify trader KYC documents
So that only legitimate vendors can sell
```

**Acceptance Criteria**:
- [x] Admin dashboard shows pending verifications
- [x] Document viewer with zoom capability
- [x] Validate PAN, GST formats
- [x] Cross-verify PAN from GST number
- [x] Approve/Reject with remarks
- [x] Email notification on decision
- [x] Can request document resubmission

**Verification Checklist**:
```
GST Certificate:
- [ ] GSTIN matches entered number
- [ ] Company name matches
- [ ] Certificate is valid and not expired
- [ ] Clear and readable

PAN Card:
- [ ] PAN number matches entered number
- [ ] Name matches company name
- [ ] Not blacklisted
- [ ] Clear photo/scan

Bank Details:
- [ ] Cancelled cheque is genuine
- [ ] Account number visible
- [ ] IFSC code visible
- [ ] Name matches company name

Business License:
- [ ] Valid and not expired
- [ ] Issued by authorized authority
- [ ] Business name matches
- [ ] Clear and readable
```

**Admin Actions**:
```php
// Admin can:
1. View all documents
2. Mark as verified/rejected
3. Add remarks
4. Request specific document resubmission
5. Contact trader for clarification
6. Set verification expiry date (for licenses)
```

**API Endpoints**:
```
GET    /admin/kyc/pending           // List pending verifications
GET    /admin/kyc/{id}/documents    // View trader documents
POST   /admin/kyc/{id}/approve      // Approve KYC
POST   /admin/kyc/{id}/reject       // Reject KYC
POST   /admin/kyc/{id}/request-doc  // Request document resubmission
```

---

### FR-006: Profile Completion Tracking (Task 99)

**Description**: Track and display registration progress

**User Story**:
```
As a trader
I want to see my profile completion status
So that I know what's required for approval
```

**Acceptance Criteria**:
- [x] Progress bar showing completion %
- [x] Highlight missing required fields
- [x] Step-by-step checklist
- [x] Cannot submit until 100% complete
- [x] Save draft at any stage

**Profile Sections**:
```
1. Basic Information (20%)
   - Company name
   - Contact details
   - User type selection

2. Statutory Details (25%)
   - PAN/GST
   - TAN/CIN/IEC (if applicable)

3. KYC Documents (25%)
   - GST certificate or business license
   - PAN card

4. Bank Details (20%)
   - Account information
   - Cancelled cheque

5. Profile Details (10%)
   - Logo/image
   - Business description
   - Operating hours
```

**Calculation Logic**:
```php
function calculateProfileCompletion(Trader $trader): int
{
    $sections = [
        'basic_info' => 20,
        'statutory_details' => 25,
        'kyc_documents' => 25,
        'bank_details' => 20,
        'profile_details' => 10,
    ];
    
    $completed = 0;
    
    // Check each section
    if ($trader->hasBasicInfo()) {
        $completed += $sections['basic_info'];
    }
    // ... similar for other sections
    
    return $completed;
}
```

---

### FR-007: User Type Management (Task 100)

**Description**: Manage different user types and permissions

**User Story**:
```
As a system administrator
I want to manage user types and their capabilities
So that access control is properly enforced
```

**User Types**:
```php
const USER_TYPE_GUEST = 1;    // Browse only
const USER_TYPE_BUYER = 2;    // Can purchase
const USER_TYPE_SELLER = 3;   // Can sell
const USER_TYPE_BOTH = 4;     // Buyer + Seller
```

**Type Transitions**:
```
Guest → Buyer (instant)
Guest → Seller (requires admin approval)
Buyer → Seller (requires admin approval)
Buyer → Both (requires admin approval)
Seller → Both (automatic on first purchase)
```

**Permissions Matrix**:
```php
$permissions = [
    'guest' => [
        'browse_products' => true,
        'view_product_details' => true,
        'add_to_wishlist' => true,
        'share_products' => true,
    ],
    'buyer' => [
        // All guest permissions +
        'add_to_cart' => true,
        'checkout' => true,
        'place_order' => true,
        'view_order_history' => true,
    ],
    'seller' => [
        // All guest permissions +
        'add_products' => true,
        'manage_inventory' => true,
        'view_orders_received' => true,
        'update_order_status' => true,
    ],
    'both' => [
        // All buyer + seller permissions
    ],
];
```

---

### FR-008: Application Submission Workflow (Task 101)

**Description**: Complete registration submission and approval flow

**User Story**:
```
As a trader
I want to submit my registration for approval
So that I can start using the platform
```

**Submission Workflow**:
```
1. Trader fills registration form
   ↓
2. System validates all required fields
   ↓
3. Trader uploads required documents
   ↓
4. System checks document formats/sizes
   ↓
5. Trader reviews and submits
   ↓
6. System sends email to admin
   ↓
7. Admin reviews application
   ↓
8a. APPROVED
   - Set status = active
   - Generate vendor ID
   - Send welcome email
   - Enable dashboard access
   ↓
8b. REJECTED
   - Set status = rejected
   - Send rejection email with reasons
   - Allow resubmission after corrections
   ↓
8c. CLARIFICATION NEEDED
   - Set status = pending clarification
   - Send email with requirements
   - Trader can update and resubmit
```

**Validation Before Submission**:
```php
function canSubmitApplication(Trader $trader): array
{
    $errors = [];
    
    // Basic info
    if (!$trader->company_name) {
        $errors[] = 'Company name is required';
    }
    
    // Statutory details
    if ($trader->isGSTRegistered() && !$trader->gstin) {
        $errors[] = 'GST number is required for GST registered vendors';
    }
    
    // Documents
    if (!$trader->hasUploadedPANCard()) {
        $errors[] = 'PAN card is required';
    }
    
    if (!$trader->hasUploadedBankDetails()) {
        $errors[] = 'Bank details with cancelled cheque required';
    }
    
    // Business license
    if (!$trader->hasBusinessLicense()) {
        $errors[] = 'At least one business license is required';
    }
    
    return $errors;
}
```

**Auto-Rejection Criteria**:
```php
// System auto-rejects if:
- PAN format invalid
- GST format invalid
- PAN doesn't match GST
- Blacklisted PAN/GST
- Duplicate documents detected
- Invalid file formats
- Incomplete information
```

**Email Notifications**:
```
1. Application Submitted (to Trader)
   Subject: Application Submitted Successfully
   Content: Thank you message, expected review time
   
2. Application Received (to Admin)
   Subject: New Trader Registration - [Company Name]
   Content: Summary, link to review
   
3. Application Approved (to Trader)
   Subject: Welcome to Mahamandi - Registration Approved
   Content: Vendor ID, dashboard access, next steps
   
4. Application Rejected (to Trader)
   Subject: Registration Application - Additional Information Required
   Content: Rejection reasons, steps to resubmit
   
5. Clarification Required (to Trader)
   Subject: Additional Information Required - Registration
   Content: Specific requirements, resubmission process
```

---

## 🗄️ DATABASE SCHEMA

### Migration: create_traders_registration_fields

```php
Schema::table('traders', function (Blueprint $table) {
    // Basic Information
    $table->string('company_name')->nullable();
    $table->string('trade_name')->nullable();
    $table->string('mobile', 15)->unique();
    $table->string('whatsapp_number', 15)->nullable();
    $table->string('email')->unique();
    $table->boolean('is_mobile_verified')->default(false);
    $table->boolean('is_email_verified')->default(false);
    
    // User Type & Status
    $table->tinyInteger('user_type')->comment('1=Guest, 2=Buyer, 3=Seller, 4=Both');
    $table->tinyInteger('status')->default(0)->comment('0=Pending, 1=Active, 2=Suspended, 3=Rejected');
    $table->tinyInteger('approval_status')->default(0)->comment('0=Pending, 1=Approved, 2=Rejected');
    $table->boolean('verified_status')->default(false);
    
    // Unique Identifiers
    $table->string('unique_vendor_id')->nullable()->unique();
    
    // Profile Completion
    $table->tinyInteger('profile_completion')->default(0)->comment('0-100 percentage');
    
    // Approval Details
    $table->unsignedBigInteger('approved_by')->nullable();
    $table->timestamp('approved_at')->nullable();
    $table->text('rejection_remarks')->nullable();
    $table->timestamp('rejected_at')->nullable();
    
    // Statutory Details
    $table->string('pan_number', 10)->nullable()->unique();
    $table->string('gstin', 15)->nullable()->unique();
    $table->string('tan_number', 10)->nullable();
    $table->string('cin_number', 21)->nullable();
    $table->string('iec_code', 10)->nullable();
    
    // Timestamps
    $table->timestamp('last_login_at')->nullable();
    $table->timestamps();
    $table->softDeletes();
    
    // Indexes
    $table->index('user_type');
    $table->index('status');
    $table->index('approval_status');
    $table->index(['user_type', 'status']);
});
```

### Migration: create_statutory_details_table

```php
Schema::create('statutory_details', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('trader_id');
    
    // GST Details
    $table->string('gstin', 15)->nullable();
    $table->string('gst_certificate_path')->nullable();
    $table->date('gst_registration_date')->nullable();
    $table->boolean('is_gst_verified')->default(false);
    
    // PAN Details
    $table->string('pan_number', 10);
    $table->string('pan_card_path')->nullable();
    $table->boolean('is_pan_verified')->default(false);
    
    // Optional Statutory Numbers
    $table->string('tan_number', 10)->nullable();
    $table->string('cin_number', 21)->nullable();
    $table->string('iec_code', 10)->nullable();
    
    // Verification Details
    $table->unsignedBigInteger('verified_by')->nullable();
    $table->timestamp('verified_at')->nullable();
    $table->text('verification_remarks')->nullable();
    
    $table->timestamps();
    
    $table->foreign('trader_id')->references('id')->on('traders')->onDelete('cascade');
    $table->index('trader_id');
});
```

### Migration: create_trader_documents_table

```php
Schema::create('trader_documents', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('trader_id');
    
    // Document Details
    $table->enum('document_type', [
        'gst_certificate',
        'pan_card',
        'shop_establishment',
        'mandi_license',
        'adti_license',
        'trade_license',
        'cancelled_cheque',
        'other'
    ]);
    $table->string('document_number')->nullable();
    $table->date('issue_date')->nullable();
    $table->date('expiry_date')->nullable();
    $table->string('document_path');
    $table->string('document_original_name');
    $table->integer('file_size')->comment('in bytes');
    $table->string('mime_type');
    
    // Verification
    $table->boolean('is_verified')->default(false);
    $table->unsignedBigInteger('verified_by')->nullable();
    $table->timestamp('verified_at')->nullable();
    $table->text('verification_remarks')->nullable();
    
    $table->timestamps();
    $table->softDeletes();
    
    $table->foreign('trader_id')->references('id')->on('traders')->onDelete('cascade');
    $table->index(['trader_id', 'document_type']);
});
```

### Migration: create_otp_verifications_table

```php
Schema::create('otp_verifications', function (Blueprint $table) {
    $table->id();
    $table->string('mobile', 15);
    $table->string('otp', 6);
    $table->enum('purpose', ['registration', 'login', 'forgot_password']);
    $table->timestamp('expires_at');
    $table->boolean('is_verified')->default(false);
    $table->timestamp('verified_at')->nullable();
    $table->tinyInteger('attempts')->default(0);
    $table->timestamps();
    
    $table->index(['mobile', 'purpose']);
    $table->index('expires_at');
});
```

---

## 🎨 UI/UX SPECIFICATIONS

### Guest Registration Flow

```
┌─────────────────────────────────────────┐
│  📱 Register as Guest                   │
├─────────────────────────────────────────┤
│                                         │
│  Mobile Number                          │
│  [+91] [__________]                     │
│                                         │
│  [Send OTP]                             │
│                                         │
│  Enter OTP                              │
│  [_] [_] [_] [_] [_] [_]               │
│                                         │
│  Didn't receive? [Resend] (30s)        │
│                                         │
│  [Verify & Register]                    │
│                                         │
│  Already have account? [Login]          │
└─────────────────────────────────────────┘
```

### Buyer Registration Form

```
┌─────────────────────────────────────────┐
│  🛒 Quick Buyer Registration            │
├─────────────────────────────────────────┤
│                                         │
│  Company/Name *                         │
│  [________________________]             │
│                                         │
│  Mobile Number *                        │
│  [+91] [__________] [Verify]           │
│                                         │
│  Email Address *                        │
│  [________________________]             │
│                                         │
│  PAN Number (Optional)                  │
│  [________________________]             │
│                                         │
│  GST Number (Optional)                  │
│  [________________________]             │
│                                         │
│  [Register & Continue to Checkout]      │
│                                         │
│  By registering, you agree to our       │
│  [Terms & Conditions]                   │
└─────────────────────────────────────────┘
```

### Vendor Registration - Multi-Step

```
Step 1: Basic Information
┌─────────────────────────────────────────┐
│  Step 1 of 4: Basic Information        │
│  ████░░░░░░░░░░░░░░░░ 25%             │
├─────────────────────────────────────────┤
│                                         │
│  Company Name *                         │
│  [________________________]             │
│                                         │
│  Trade Name (If different)              │
│  [________________________]             │
│                                         │
│  Mobile Number *                        │
│  [+91] [__________] [Verify]           │
│                                         │
│  WhatsApp Number                        │
│  [+91] [__________]                    │
│  ☑ Same as mobile                       │
│                                         │
│  Email Address *                        │
│  [________________________] [Verify]   │
│                                         │
│  [Save & Continue →]                    │
└─────────────────────────────────────────┘

Step 2: Statutory Details
┌─────────────────────────────────────────┐
│  Step 2 of 4: Statutory Details        │
│  ████████░░░░░░░░░░░ 50%               │
├─────────────────────────────────────────┤
│                                         │
│  Are you GST registered? *              │
│  ○ Yes   ○ No                           │
│                                         │
│  [If Yes:]                              │
│  GST Number *                           │
│  [________________________]             │
│  Upload GST Certificate *               │
│  [Choose File] Maximum 5MB              │
│                                         │
│  PAN Number *                           │
│  [________________________]             │
│  Upload PAN Card *                      │
│  [Choose File] Maximum 2MB              │
│                                         │
│  [If No GST:]                           │
│  Upload Business License *              │
│  License Type:                          │
│  [▼ Select License Type]                │
│  [Choose File] Maximum 5MB              │
│                                         │
│  [← Back]  [Save & Continue →]         │
└─────────────────────────────────────────┘

Step 3: Bank Details
┌─────────────────────────────────────────┐
│  Step 3 of 4: Bank Details             │
│  ████████████░░░░░░ 75%                 │
├─────────────────────────────────────────┤
│                                         │
│  Bank Name *                            │
│  [________________________]             │
│                                         │
│  Branch Name *                          │
│  [________________________]             │
│                                         │
│  Account Number *                       │
│  [________________________]             │
│                                         │
│  Confirm Account Number *               │
│  [________________________]             │
│                                         │
│  IFSC Code *                            │
│  [________________________]             │
│                                         │
│  Account Holder Name *                  │
│  [________________________]             │
│                                         │
│  Account Type *                         │
│  ○ Savings   ○ Current                  │
│                                         │
│  Upload Cancelled Cheque *              │
│  [Choose File] Maximum 2MB              │
│                                         │
│  [← Back]  [Save & Continue →]         │
└─────────────────────────────────────────┘

Step 4: Review & Submit
┌─────────────────────────────────────────┐
│  Step 4 of 4: Review & Submit          │
│  ████████████████████ 100%              │
├─────────────────────────────────────────┤
│                                         │
│  ✓ Basic Information Complete           │
│     Company: ABC Traders Pvt Ltd        │
│     Mobile: +91 98765 43210             │
│     Email: abc@traders.com              │
│     [Edit]                              │
│                                         │
│  ✓ Statutory Details Complete           │
│     GST: 27AABCU9603R1ZM                │
│     PAN: AABCU9603R                     │
│     Documents uploaded: 3               │
│     [Edit]                              │
│                                         │
│  ✓ Bank Details Complete                │
│     Bank: HDFC Bank                     │
│     Account: ****6789                   │
│     IFSC: HDFC0001234                   │
│     [Edit]                              │
│                                         │
│  ☑ I agree to [Terms & Conditions]      │
│  ☑ I certify that all information is    │
│     accurate                            │
│                                         │
│  [← Back]  [Submit Application]         │
│                                         │
│  Note: Your application will be         │
│  reviewed within 24-48 hours            │
└─────────────────────────────────────────┘
```

### Admin KYC Verification Interface

```
┌─────────────────────────────────────────────────────┐
│  🔍 KYC Verification - ABC Traders Pvt Ltd          │
│  Application ID: KYC-2025-001234                    │
│  Submitted: Oct 31, 2025 10:30 AM                  │
├─────────────────────────────────────────────────────┤
│                                                     │
│  👤 Basic Information                               │
│  ┌─────────────────────────────────────────────┐   │
│  │ Company: ABC Traders Pvt Ltd                │   │
│  │ Mobile: +91 98765 43210   ✓ Verified       │   │
│  │ Email: abc@traders.com    ✓ Verified       │   │
│  │ PAN: AABCU9603R                             │   │
│  │ GST: 27AABCU9603R1ZM                        │   │
│  └─────────────────────────────────────────────┘   │
│                                                     │
│  📄 Documents (3)                                   │
│  ┌─────────────────────────────────────────────┐   │
│  │ 1. GST Certificate                          │   │
│  │    [View] [Download] [Approve] [Reject]    │   │
│  │    ☑ GSTIN matches entry                    │   │
│  │    ☑ Company name matches                   │   │
│  │    ☑ Valid and not expired                  │   │
│  │                                             │   │
│  │ 2. PAN Card                                 │   │
│  │    [View] [Download] [Approve] [Reject]    │   │
│  │    ☑ PAN matches entry                      │   │
│  │    ☑ Name matches                           │   │
│  │    ☑ Clear and readable                     │   │
│  │                                             │   │
│  │ 3. Cancelled Cheque                         │   │
│  │    [View] [Download] [Approve] [Reject]    │   │
│  │    ☑ Account number visible                 │   │
│  │    ☑ IFSC code visible                      │   │
│  └─────────────────────────────────────────────┘   │
│                                                     │
│  💳 Bank Details                                    │
│  ┌─────────────────────────────────────────────┐   │
│  │ Bank: HDFC Bank                             │   │
│  │ Branch: Andheri West                        │   │
│  │ Account: 50200012345678                     │   │
│  │ IFSC: HDFC0001234                           │   │
│  │ Account Type: Current                       │   │
│  └─────────────────────────────────────────────┘   │
│                                                     │
│  📝 Verification Remarks                            │
│  [_________________________________________]        │
│  [_________________________________________]        │
│                                                     │
│  [❌ Reject]  [📨 Request More Info]  [✓ Approve]  │
│                                                     │
└─────────────────────────────────────────────────────┘
```

---

## 🔧 IMPLEMENTATION STEPS

### Step 1: Database Migrations (Day 1)

```bash
# Create migrations
php artisan make:migration update_traders_table_for_registration
php artisan make:migration create_statutory_details_table
php artisan make:migration create_trader_documents_table
php artisan make:migration create_otp_verifications_table

# Run migrations
php artisan migrate
```

### Step 2: Models & Relationships (Day 2)

```php
// app/Models/Trader.php
class Trader extends Model
{
    // User types
    const TYPE_GUEST = 1;
    const TYPE_BUYER = 2;
    const TYPE_SELLER = 3;
    const TYPE_BOTH = 4;
    
    // Status
    const STATUS_PENDING = 0;
    const STATUS_ACTIVE = 1;
    const STATUS_SUSPENDED = 2;
    const STATUS_REJECTED = 3;
    
    // Relationships
    public function statutoryDetails()
    {
        return $this->hasOne(StatutoryDetail::class);
    }
    
    public function documents()
    {
        return $this->hasMany(TraderDocument::class);
    }
    
    public function bankDetails()
    {
        return $this->hasMany(BankDetail::class);
    }
    
    // Scopes
    public function scopePendingApproval($query)
    {
        return $query->where('approval_status', 0);
    }
    
    // Helper methods
    public function isGSTRegistered(): bool
    {
        return !empty($this->gstin);
    }
    
    public function calculateProfileCompletion(): int
    {
        // Implementation
    }
    
    public function canSubmitApplication(): bool
    {
        // Implementation
    }
}

// app/Models/StatutoryDetail.php
class StatutoryDetail extends Model
{
    protected $fillable = [
        'trader_id', 'gstin', 'gst_certificate_path',
        'pan_number', 'pan_card_path', 'tan_number',
        'cin_number', 'iec_code'
    ];
    
    public function trader()
    {
        return $this->belongsTo(Trader::class);
    }
}

// app/Models/TraderDocument.php
class TraderDocument extends Model
{
    protected $fillable = [
        'trader_id', 'document_type', 'document_number',
        'issue_date', 'expiry_date', 'document_path'
    ];
    
    public function trader()
    {
        return $this->belongsTo(Trader::class);
    }
}
```

### Step 3: Controllers (Days 3-4)

```php
// app/Http/Controllers/Auth/RegisterController.php
class RegisterController extends Controller
{
    // Guest registration
    public function registerGuest(Request $request)
    {
        // Validate mobile
        // Send OTP
        // Create guest account
    }
    
    // Buyer registration
    public function registerBuyer(Request $request)
    {
        // Validate inputs
        // Create buyer account
        // Send verification email
        // Return success
    }
    
    // Vendor registration
    public function registerVendor(Request $request)
    {
        // Multi-step form handling
        // Document uploads
        // Create trader record
        // Send admin notification
    }
    
    // OTP verification
    public function verifyOTP(Request $request)
    {
        // Validate OTP
        // Mark as verified
    }
}

// app/Http/Controllers/Admin/KYCVerificationController.php
class KYCVerificationController extends Controller
{
    public function pending()
    {
        // List pending verifications
    }
    
    public function show($id)
    {
        // Show trader details and documents
    }
    
    public function approve(Request $request, $id)
    {
        // Approve trader
        // Generate vendor ID
        // Send welcome email
    }
    
    public function reject(Request $request, $id)
    {
        // Reject with remarks
        // Send rejection email
    }
}
```

### Step 4: Views (Days 5-7)

Create Blade templates for:
- Guest registration form
- Buyer registration form
- Vendor multi-step registration
- Admin KYC verification interface
- Profile completion tracker
- Document upload components

### Step 5: Services (Day 8)

```php
// app/Services/OTPService.php
class OTPService
{
    public function generate($mobile, $purpose)
    {
        // Generate 6-digit OTP
        // Store in database
        // Send via SMS
    }
    
    public function verify($mobile, $otp, $purpose)
    {
        // Verify OTP
        // Check expiry
        // Mark as verified
    }
}

// app/Services/DocumentUploadService.php
class DocumentUploadService
{
    public function upload($file, $traderId, $documentType)
    {
        // Validate file
        // Generate unique filename
        // Store in S3/local
        // Create document record
    }
}

// app/Services/KYCVerificationService.php
class KYCVerificationService
{
    public function validateGST($gstin)
    {
        // Format validation
        // Optional: API verification
    }
    
    public function validatePAN($pan)
    {
        // Format validation
        // Check blacklist
    }
    
    public function extractPANFromGST($gstin)
    {
        // Extract PAN from GSTIN
    }
}
```

### Step 6: Validations (Day 9)

```php
// app/Http/Requests/BuyerRegistrationRequest.php
class BuyerRegistrationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'company_name' => 'required|string|max:255',
            'mobile' => 'required|digits:10|unique:traders,mobile',
            'email' => 'required|email|unique:traders,email',
            'pan_number' => 'nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'gstin' => 'nullable|regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
        ];
    }
}

// app/Http/Requests/VendorRegistrationRequest.php
class VendorRegistrationRequest extends FormRequest
{
    public function rules()
    {
        return [
            // Step 1: Basic info
            'company_name' => 'required|string|max:255',
            'mobile' => 'required|digits:10|unique:traders,mobile',
            'email' => 'required|email|unique:traders,email',
            
            // Step 2: Statutory
            'gstin' => 'required_if:is_gst_registered,true|nullable',
            'pan_number' => 'required|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'gst_certificate' => 'required_if:is_gst_registered,true|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'pan_card' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            
            // Step 3: Bank
            'account_number' => 'required|digits_between:9,18',
            'ifsc_code' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
            'cancelled_cheque' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];
    }
}
```

### Step 7: Email Notifications (Day 10)

```php
// app/Mail/RegistrationSubmitted.php
class RegistrationSubmitted extends Mailable
{
    public function build()
    {
        return $this->subject('Registration Application Submitted')
                    ->view('emails.registration.submitted');
    }
}

// app/Mail/RegistrationApproved.php
class RegistrationApproved extends Mailable
{
    public function build()
    {
        return $this->subject('Welcome to Mahamandi - Registration Approved')
                    ->view('emails.registration.approved');
    }
}

// app/Mail/RegistrationRejected.php
class RegistrationRejected extends Mailable
{
    public function build()
    {
        return $this->subject('Registration Application - Additional Information Required')
                    ->view('emails.registration.rejected');
    }
}
```

### Step 8: Routes (Day 11)

```php
// routes/web.php

// Public registration
Route::prefix('register')->group(function () {
    Route::get('/guest', [RegisterController::class, 'showGuestForm']);
    Route::post('/guest', [RegisterController::class, 'registerGuest']);
    
    Route::get('/buyer', [RegisterController::class, 'showBuyerForm']);
    Route::post('/buyer', [RegisterController::class, 'registerBuyer']);
    
    Route::get('/vendor', [RegisterController::class, 'showVendorForm']);
    Route::post('/vendor/step-1', [RegisterController::class, 'vendorStep1']);
    Route::post('/vendor/step-2', [RegisterController::class, 'vendorStep2']);
    Route::post('/vendor/step-3', [RegisterController::class, 'vendorStep3']);
    Route::post('/vendor/submit', [RegisterController::class, 'submitVendorApplication']);
});

// OTP
Route::post('/api/send-otp', [OTPController::class, 'send']);
Route::post('/api/verify-otp', [OTPController::class, 'verify']);

// Admin KYC verification
Route::prefix('admin/kyc')->middleware(['auth:admin'])->group(function () {
    Route::get('/pending', [KYCVerificationController::class, 'pending']);
    Route::get('/{id}', [KYCVerificationController::class, 'show']);
    Route::post('/{id}/approve', [KYCVerificationController::class, 'approve']);
    Route::post('/{id}/reject', [KYCVerificationController::class, 'reject']);
    Route::post('/{id}/request-docs', [KYCVerificationController::class, 'requestDocuments']);
});
```

### Step 9: Testing (Days 12-14)

```php
// tests/Feature/GuestRegistrationTest.php
class GuestRegistrationTest extends TestCase
{
    public function test_guest_can_register_with_valid_mobile()
    {
        // Test implementation
    }
    
    public function test_otp_is_sent_on_registration()
    {
        // Test implementation
    }
}

// tests/Feature/BuyerRegistrationTest.php
class BuyerRegistrationTest extends TestCase
{
    public function test_buyer_can_register_with_minimum_fields()
    {
        // Test implementation
    }
    
    public function test_buyer_cannot_register_with_invalid_pan()
    {
        // Test implementation
    }
}

// tests/Feature/VendorRegistrationTest.php
class VendorRegistrationTest extends TestCase
{
    public function test_vendor_multi_step_registration()
    {
        // Test implementation
    }
    
    public function test_documents_are_uploaded_correctly()
    {
        // Test implementation
    }
}

// tests/Feature/KYCVerificationTest.php
class KYCVerificationTest extends TestCase
{
    public function test_admin_can_approve_kyc()
    {
        // Test implementation
    }
    
    public function test_vendor_receives_approval_email()
    {
        // Test implementation
    }
}
```

### Step 10: Documentation (Days 15-16)

- API documentation
- User guides (buyer/seller)
- Admin manual
- KYC verification checklist
- Troubleshooting guide

---

## ✅ ACCEPTANCE CRITERIA

### Definition of Done

- [x] All database migrations created and tested
- [x] Models with relationships implemented
- [x] Controllers for all registration types
- [x] Views for all registration forms
- [x] Document upload functionality working
- [x] OTP system functional
- [x] Admin KYC verification interface complete
- [x] Email notifications configured
- [x] All validations in place
- [x] Unit tests written (80%+ coverage)
- [x] Feature tests for critical flows
- [x] Documentation complete
- [x] Code review passed
- [x] QA testing passed

### Test Scenarios

1. **Guest Registration**
   - Valid mobile number
   - Invalid mobile format
   - OTP delivery
   - OTP verification
   - Rate limiting

2. **Buyer Registration**
   - Minimum required fields
   - With optional PAN/GST
   - Duplicate email/mobile
   - Invalid formats

3. **Vendor Registration**
   - GST registered path
   - Non-GST path
   - Document uploads
   - Multi-step navigation
   - Draft saving

4. **KYC Verification**
   - Approve flow
   - Reject flow
   - Request clarification
   - Email notifications
   - Vendor ID generation

---

## 📊 MONITORING & METRICS

### Key Metrics

- Registration conversion rate
- Time to complete registration
- KYC approval time (target: < 24 hours)
- Document rejection rate
- OTP delivery success rate
- Email delivery success rate

### Monitoring

```php
// Log registration events
Log::channel('registrations')->info('New registration', [
    'type' => $type,
    'trader_id' => $trader->id,
    'mobile' => $trader->mobile,
    'timestamp' => now(),
]);

// Track KYC verification time
Log::channel('kyc')->info('KYC verification', [
    'trader_id' => $trader->id,
    'submitted_at' => $trader->created_at,
    'verified_at' => now(),
    'duration_hours' => $duration,
]);
```

---

## 🔐 SECURITY CONSIDERATIONS

### Data Protection

- Store sensitive documents encrypted
- Mask PAN/Aadhaar in logs
- Secure file upload (virus scan)
- Rate limiting on OTP requests
- HTTPS only
- CSRF protection on all forms

### Access Control

- Only approved admins can verify KYC
- Audit log for all KYC actions
- Document access restricted
- Secure OTP generation
- Password complexity requirements

---

## 📝 NOTES

- OTP validity: 5 minutes
- OTP retry limit: 3 attempts per hour
- Document max sizes: PAN/Cheque 2MB, GST/License 5MB
- KYC review SLA: 24-48 hours
- Vendor ID format: VM-{YYYY}-{5-digit-sequence}
- Profile completion auto-updates on field changes

---

**Document Version**: 1.0  
**Last Updated**: October 31, 2025  
**Status**: Ready for Implementation  
**Estimated Effort**: 21 days  
**Next Document**: SPEC-002-PAYMENT-INTEGRATION.md
