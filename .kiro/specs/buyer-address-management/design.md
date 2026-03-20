# Design Document: Buyer Address Management

## Overview

This design document outlines the technical architecture and implementation approach for the buyer address management feature. The system will enhance the existing BuyerAddress model and ProfileController to provide a complete address management experience integrated with the checkout flow. The design focuses on minimal disruption to existing functionality while adding robust address selection capabilities during checkout.

## Architecture

### System Components

```
┌─────────────────────────────────────────────────────────────┐
│                     Buyer Interface Layer                    │
├─────────────────────────────────────────────────────────────┤
│  Profile Page          │  Checkout Page  │  Order Review    │
│  - Address List        │  - Address      │  - Selected      │
│  - Add/Edit/Delete     │    Selector     │    Address       │
│  - Set Default         │  - New Address  │    Display       │
└──────────┬─────────────┴────────┬────────┴──────────┬───────┘
           │                      │                    │
           ▼                      ▼                    ▼
┌─────────────────────────────────────────────────────────────┐
│                    Controller Layer                          │
├─────────────────────────────────────────────────────────────┤
│  ProfileController     │  CheckoutController                 │
│  - addAddress()        │  - index() [enhanced]               │
│  - updateAddress()     │  - review() [enhanced]              │
│  - deleteAddress()     │  - createProvisionalPO()            │
│  - setDefaultAddress() │  - selectAddress()                  │
└──────────┬─────────────┴─────────────────┬──────────────────┘
           │                               │
           ▼                               ▼
┌─────────────────────────────────────────────────────────────┐
│                      Model Layer                             │
├─────────────────────────────────────────────────────────────┤
│  BuyerAddress Model                                          │
│  - Relationships: belongsTo(User)                            │
│  - Scopes: shipping(), billing(), default()                  │
│  - Methods: setAsDefault(), getFullAddressAttribute()        │
│  - Accessors: formatted address display                      │
└──────────┬──────────────────────────────────────────────────┘
           │
           ▼
┌─────────────────────────────────────────────────────────────┐
│                    Database Layer                            │
├─────────────────────────────────────────────────────────────┤
│  buyer_addresses table (existing)                            │
│  - id, user_id, type, label, contact_name, phone            │
│  - address_line_1, address_line_2, city, state, pincode     │
│  - country, landmark, is_default, timestamps, soft_deletes   │
└─────────────────────────────────────────────────────────────┘
```

### Data Flow

#### Address Selection During Checkout
```
1. Buyer navigates to checkout
   ↓
2. CheckoutController::index() loads saved addresses
   ↓
3. View displays Address Selector with saved addresses
   ↓
4. Buyer selects an address (AJAX or form selection)
   ↓
5. Selected address ID stored in session
   ↓
6. Buyer proceeds to review
   ↓
7. CheckoutController::review() retrieves address from DB
   ↓
8. Address data stored in session for PO creation
   ↓
9. CheckoutController::createProvisionalPO() uses address data
```

## Components and Interfaces

### 1. Enhanced CheckoutController

**Purpose**: Integrate saved address selection into the checkout flow

**New/Modified Methods**:

```php
class CheckoutController extends Controller
{
    /**
     * Step 1: Show checkout page with saved addresses
     * MODIFIED: Load buyer's saved addresses
     */
    public function index()
    {
        $trader = Auth::guard('trader')->user();
        $cart = Cart::where('user_id', $trader->id)
            ->active()
            ->with(['items.product', 'items.inventory'])
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        // Load saved addresses
        $savedShippingAddresses = $trader->addresses()
            ->shipping()
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $savedBillingAddresses = $trader->addresses()
            ->billing()
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get default addresses
        $defaultShipping = $trader->defaultShippingAddress;
        $defaultBilling = $trader->defaultBillingAddress;

        // Prepare address data for form (empty or from session)
        $billingAddress = session('checkout.billing_address', []);
        $shippingAddress = session('checkout.shipping_address', []);
        
        return view('checkout.index', compact(
            'cart',
            'trader',
            'savedShippingAddresses',
            'savedBillingAddresses',
            'defaultShipping',
            'defaultBilling',
            'billingAddress',
            'shippingAddress'
        ));
    }

    /**
     * NEW: AJAX endpoint to get address details by ID
     */
    public function getAddress(Request $request, $id)
    {
        $trader = Auth::guard('trader')->user();
        $address = $trader->addresses()->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'address' => [
                'contact_name' => $address->contact_name,
                'phone' => $address->phone,
                'address_line_1' => $address->address_line_1,
                'address_line_2' => $address->address_line_2,
                'city' => $address->city,
                'state' => $address->state,
                'pincode' => $address->pincode,
                'country' => $address->country,
                'landmark' => $address->landmark,
            ]
        ]);
    }

    /**
     * Step 2: Review order
     * MODIFIED: Handle both saved address IDs and manual entry
     */
    public function review(Request $request)
    {
        $trader = Auth::guard('trader')->user();
        
        // Determine if using saved addresses or manual entry
        $usingSavedBilling = $request->filled('saved_billing_address_id');
        $usingSavedShipping = $request->filled('saved_shipping_address_id');
        
        $validationRules = [];
        
        // Validate based on input type
        if ($usingSavedBilling) {
            $validationRules['saved_billing_address_id'] = 'required|exists:buyer_addresses,id';
        } else {
            $validationRules = array_merge($validationRules, [
                'billing_address' => 'required|array',
                'billing_address.country' => 'required|string',
                'billing_address.state' => 'required|string',
                'billing_address.city' => 'required|string',
                'billing_address.pincode' => 'required|string',
                'billing_address.address_line_1' => 'required|string',
            ]);
        }
        
        $useBillingAsShipping = $request->boolean('use_billing_as_shipping');
        
        if (!$useBillingAsShipping) {
            if ($usingSavedShipping) {
                $validationRules['saved_shipping_address_id'] = 'required|exists:buyer_addresses,id';
            } else {
                $validationRules = array_merge($validationRules, [
                    'shipping_address' => 'required|array',
                    'shipping_address.country' => 'required|string',
                    'shipping_address.state' => 'required|string',
                    'shipping_address.city' => 'required|string',
                    'shipping_address.pincode' => 'required|string',
                    'shipping_address.address_line_1' => 'required|string',
                ]);
            }
        }
        
        $validator = Validator::make($request->all(), $validationRules);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please provide valid address information.');
        }
        
        // Retrieve or construct billing address
        if ($usingSavedBilling) {
            $billingAddressModel = $trader->addresses()->findOrFail($request->saved_billing_address_id);
            $billingAddress = $this->convertModelToArray($billingAddressModel);
        } else {
            $billingAddress = $request->billing_address;
        }
        
        // Retrieve or construct shipping address
        if ($useBillingAsShipping) {
            $shippingAddress = $billingAddress;
        } elseif ($usingSavedShipping) {
            $shippingAddressModel = $trader->addresses()->findOrFail($request->saved_shipping_address_id);
            $shippingAddress = $this->convertModelToArray($shippingAddressModel);
        } else {
            $shippingAddress = $request->shipping_address;
        }
        
        $cart = Cart::where('user_id', $trader->id)->active()->first();
        
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }
        
        $cart->load(['items.product.trader', 'items.inventory']);
        
        // Store addresses in session
        session([
            'checkout.billing_address' => $billingAddress,
            'checkout.shipping_address' => $shippingAddress,
        ]);
        
        return view('checkout.review', compact('cart', 'trader'));
    }
    
    /**
     * NEW: Convert BuyerAddress model to array format expected by PO
     */
    protected function convertModelToArray(BuyerAddress $address): array
    {
        return [
            'contact_name' => $address->contact_name,
            'phone' => $address->phone,
            'address_line_1' => $address->address_line_1,
            'address_line_2' => $address->address_line_2,
            'city' => $address->city,
            'state' => $address->state,
            'zip_code' => $address->pincode, // Map pincode to zip_code
            'country' => $address->country,
            'landmark' => $address->landmark,
            'building' => '', // Not in BuyerAddress model
            'street' => '', // Not in BuyerAddress model
        ];
    }
}
```

### 2. Enhanced ProfileController

**Purpose**: Add method to set default address via AJAX

**New Methods**:

```php
class ProfileController extends Controller
{
    /**
     * NEW: Set an address as default via AJAX
     */
    public function setDefaultAddress(Request $request, $id)
    {
        $buyer = Auth::user();
        $address = $buyer->addresses()->findOrFail($id);
        
        $address->setAsDefault();
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Default address updated successfully.'
            ]);
        }
        
        return redirect()->route('buyer.profile.edit')
            ->with('success', 'Default address updated successfully!');
    }
    
    /**
     * MODIFIED: Add option to save address during checkout
     */
    public function addAddress(Request $request)
    {
        $buyer = Auth::user();

        $validated = $request->validate([
            'type' => 'required|in:shipping,billing',
            'label' => 'nullable|string|max:255',
            'contact_name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'address_line_1' => 'required|string',
            'address_line_2' => 'nullable|string',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'country' => 'required|string|max:100',
            'landmark' => 'nullable|string',
            'is_default' => 'boolean',
        ]);

        $address = $buyer->addresses()->create($validated);

        if ($request->input('is_default')) {
            $address->setAsDefault();
        }
        
        // If called from checkout, return JSON
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Address saved successfully!',
                'address' => $address
            ]);
        }

        return redirect()->route('buyer.profile.edit')
            ->with('success', 'Address added successfully!');
    }
}
```

### 3. BuyerAddress Model (Existing - No Changes Needed)

The existing model already has all necessary functionality:
- `setAsDefault()` method
- `getFullAddressAttribute()` accessor
- Scopes for `shipping()`, `billing()`, `default()`
- Relationship with User model

### 4. User Model Enhancement

**Purpose**: Ensure relationships are properly defined

**Verify Existing Methods**:

```php
class User extends Authenticatable
{
    /**
     * Get all addresses for the user
     */
    public function addresses()
    {
        return $this->hasMany(BuyerAddress::class);
    }

    /**
     * Get default shipping address
     */
    public function defaultShippingAddress()
    {
        return $this->hasOne(BuyerAddress::class)
            ->where('type', 'shipping')
            ->where('is_default', true);
    }

    /**
     * Get default billing address
     */
    public function defaultBillingAddress()
    {
        return $this->hasOne(BuyerAddress::class)
            ->where('type', 'billing')
            ->where('is_default', true);
    }
}
```

## Data Models

### BuyerAddress Table Schema (Existing)

```sql
CREATE TABLE buyer_addresses (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    type ENUM('shipping', 'billing') DEFAULT 'shipping',
    label VARCHAR(255) NULL,
    contact_name VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address_line_1 TEXT NOT NULL,
    address_line_2 TEXT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    country VARCHAR(100) DEFAULT 'India',
    landmark VARCHAR(255) NULL,
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_type (user_id, type),
    INDEX idx_default (is_default)
);
```

## User Interface Design

### 1. Checkout Page - Address Selector

**Layout**: Two-column layout with address selector on left, order summary on right

**Address Selector Component**:

```html
<!-- Saved Addresses Section -->
<div class="saved-addresses-section mb-4">
    <h5>Select Shipping Address</h5>
    
    <!-- Address Cards Grid -->
    <div class="row g-3 mb-3">
        @foreach($savedShippingAddresses as $address)
        <div class="col-md-6">
            <div class="address-card {{ $address->is_default ? 'default-address' : '' }}" 
                 data-address-id="{{ $address->id }}"
                 onclick="selectSavedAddress({{ $address->id }}, 'shipping')">
                <div class="address-card-header">
                    <strong>{{ $address->label ?? 'Address ' . $loop->iteration }}</strong>
                    @if($address->is_default)
                        <span class="badge bg-primary">Default</span>
                    @endif
                </div>
                <div class="address-card-body">
                    <p class="mb-1"><strong>{{ $address->contact_name }}</strong></p>
                    <p class="mb-1 text-muted small">{{ $address->phone }}</p>
                    <p class="mb-0 text-muted small">{{ $address->fullAddress }}</p>
                </div>
                <div class="address-card-footer">
                    <button type="button" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-check-circle"></i> Select
                    </button>
                </div>
            </div>
        </div>
        @endforeach
        
        <!-- Add New Address Card -->
        <div class="col-md-6">
            <div class="address-card add-new-address" onclick="showManualAddressForm('shipping')">
                <div class="text-center py-4">
                    <i class="bi bi-plus-circle fs-1 text-primary"></i>
                    <p class="mb-0 mt-2">Add New Address</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Hidden input to store selected address ID -->
    <input type="hidden" name="saved_shipping_address_id" id="saved_shipping_address_id" value="">
    
    <!-- Manual Address Form (hidden by default if saved addresses exist) -->
    <div id="manual_shipping_form" style="display: none;">
        <!-- Existing address form fields -->
    </div>
</div>
```

**CSS Styling**:

```css
.address-card {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    height: 100%;
}

.address-card:hover {
    border-color: var(--primary-color);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.address-card.selected {
    border-color: var(--primary-color);
    background-color: rgba(40, 167, 69, 0.05);
}

.address-card.default-address {
    border-color: #0d6efd;
}

.add-new-address {
    border-style: dashed;
    display: flex;
    align-items: center;
    justify-content: center;
}

.add-new-address:hover {
    background-color: rgba(40, 167, 69, 0.05);
}

.address-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e9ecef;
}

.address-card-body {
    margin-bottom: 10px;
}

.address-card-footer {
    display: flex;
    justify-content: flex-end;
}
```

**JavaScript Functionality**:

```javascript
// Select saved address
function selectSavedAddress(addressId, type) {
    // Remove selected class from all cards
    document.querySelectorAll('.address-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Add selected class to clicked card
    event.currentTarget.classList.add('selected');
    
    // Set hidden input value
    document.getElementById(`saved_${type}_address_id`).value = addressId;
    
    // Hide manual form
    document.getElementById(`manual_${type}_form`).style.display = 'none';
    
    // Optional: Fetch and display address details via AJAX
    fetchAddressDetails(addressId, type);
}

// Show manual address form
function showManualAddressForm(type) {
    // Clear selected address
    document.getElementById(`saved_${type}_address_id`).value = '';
    
    // Remove selected class from all cards
    document.querySelectorAll('.address-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Show manual form
    document.getElementById(`manual_${type}_form`).style.display = 'block';
    
    // Scroll to form
    document.getElementById(`manual_${type}_form`).scrollIntoView({ 
        behavior: 'smooth', 
        block: 'start' 
    });
}

// Fetch address details via AJAX (optional - for preview)
function fetchAddressDetails(addressId, type) {
    fetch(`/buyer/addresses/${addressId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Optionally populate a preview section
                console.log('Address loaded:', data.address);
            }
        })
        .catch(error => console.error('Error:', error));
}

// Auto-select default address on page load
document.addEventListener('DOMContentLoaded', function() {
    const defaultShippingCard = document.querySelector('.address-card.default-address[data-address-id]');
    if (defaultShippingCard) {
        const addressId = defaultShippingCard.dataset.addressId;
        selectSavedAddress(addressId, 'shipping');
    }
});
```

### 2. Profile Page - Address Management

**Enhancement**: Add "Set as Default" button for non-default addresses

```html
<div class="border p-3 mb-2 rounded {{ $address->is_default ? 'bg-light' : '' }}">
    <div class="d-flex justify-content-between">
        <div>
            <strong>{{ $address->label ?? ucfirst($address->type) }}</strong>
            @if ($address->is_default)
                <span class="badge bg-primary ms-2">Default</span>
            @endif
            <p class="mb-0 mt-2 text-muted small">{{ $address->fullAddress }}</p>
            <p class="mb-0 text-muted small">Contact: {{ $address->contact_name }} - {{ $address->phone }}</p>
        </div>
        <div>
            @if (!$address->is_default)
                <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                        onclick="setAsDefault({{ $address->id }})">
                    <i class="fas fa-star"></i> Set Default
                </button>
            @endif
            <button type="button" class="btn btn-sm btn-outline-secondary me-1"
                    data-bs-toggle="modal" data-bs-target="#editAddressModal{{ $address->id }}">
                <i class="fas fa-edit"></i>
            </button>
            <form method="POST" action="{{ route('buyer.profile.addresses.delete', $address->id) }}"
                  class="d-inline" onsubmit="return confirm('Delete this address?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>
</div>
```

**JavaScript for Set Default**:

```javascript
function setAsDefault(addressId) {
    if (!confirm('Set this as your default address?')) {
        return;
    }
    
    fetch(`/buyer/profile/addresses/${addressId}/set-default`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reload page to show updated default status
            window.location.reload();
        } else {
            alert('Failed to update default address');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}
```

## Error Handling

### Validation Errors

1. **Missing Required Fields**: Display inline validation errors below each field
2. **Invalid Phone Number**: Show error message "Please enter a valid phone number (10-15 digits)"
3. **Invalid Pincode**: Show error message "Please enter a valid pincode"
4. **No Address Selected**: Show error message "Please select or enter a delivery address"

### System Errors

1. **Address Not Found**: Redirect to checkout with error message "Selected address not found. Please choose another address."
2. **Database Error**: Log error and show user-friendly message "Unable to save address. Please try again."
3. **Session Expired**: Redirect to checkout start with message "Your session expired. Please start checkout again."

### Edge Cases

1. **User Has No Saved Addresses**: Show only "Add New Address" option with manual form visible by default
2. **Deleted Address Selected**: Validate address exists before proceeding to review
3. **Default Address Deleted**: System allows deletion; next address is not auto-promoted to default
4. **Concurrent Updates**: Use optimistic locking or last-write-wins strategy

## Testing Strategy

### Unit Tests

1. **BuyerAddress Model Tests**
   - Test `setAsDefault()` method removes default from other addresses
   - Test `getFullAddressAttribute()` formats address correctly
   - Test scopes: `shipping()`, `billing()`, `default()`

2. **Controller Tests**
   - Test `CheckoutController::index()` loads saved addresses
   - Test `CheckoutController::review()` handles saved address IDs
   - Test `CheckoutController::review()` handles manual address entry
   - Test `ProfileController::setDefaultAddress()` updates default correctly

### Integration Tests

1. **Checkout Flow Tests**
   - Test complete checkout with saved address selection
   - Test complete checkout with manual address entry
   - Test checkout with mixed saved/manual addresses
   - Test "use billing as shipping" with saved addresses

2. **Address Management Tests**
   - Test adding new address from profile
   - Test editing existing address
   - Test deleting address
   - Test setting default address

### Manual Testing Checklist

1. **Profile Address Management**
   - [ ] Add new shipping address
   - [ ] Add new billing address
   - [ ] Edit existing address
   - [ ] Delete address
   - [ ] Set address as default
   - [ ] Verify default badge displays correctly

2. **Checkout Flow**
   - [ ] View saved addresses in checkout
   - [ ] Select saved shipping address
   - [ ] Select saved billing address
   - [ ] Add new address during checkout
   - [ ] Use billing as shipping with saved addresses
   - [ ] Verify selected address in review step
   - [ ] Complete order with saved address
   - [ ] Verify address in created provisional PO

3. **Edge Cases**
   - [ ] Checkout with no saved addresses
   - [ ] Delete default address
   - [ ] Select address then switch to manual entry
   - [ ] Browser back button during checkout
   - [ ] Session timeout during checkout

4. **Mobile Responsiveness**
   - [ ] Address cards display correctly on mobile
   - [ ] Modal forms work on mobile
   - [ ] Touch interactions work smoothly
   - [ ] No horizontal scrolling

## Performance Considerations

1. **Database Queries**
   - Use eager loading for address relationships: `$user->load('addresses')`
   - Index on `user_id` and `type` columns (already exists)
   - Index on `is_default` column (already exists)

2. **Caching**
   - Consider caching user's addresses in session during checkout
   - Clear cache when addresses are modified

3. **AJAX Requests**
   - Debounce address selection clicks to prevent duplicate requests
   - Use loading indicators for async operations

4. **Frontend Optimization**
   - Lazy load address cards if user has many addresses (>20)
   - Use CSS transitions for smooth interactions
   - Minimize DOM manipulations

## Security Considerations

1. **Authorization**
   - Verify user owns address before allowing access/modification
   - Use Laravel's policy or middleware for authorization checks

2. **Input Validation**
   - Sanitize all address inputs to prevent XSS
   - Validate address ID exists and belongs to authenticated user
   - Use Laravel's validation rules for all inputs

3. **CSRF Protection**
   - Ensure all forms include CSRF token
   - Verify CSRF token on all POST/PUT/DELETE requests

4. **Data Privacy**
   - Use soft deletes to maintain order history
   - Don't expose other users' addresses
   - Log address access for audit trail

## Migration Path

### Phase 1: Backend Enhancement (No UI Changes)
1. Add `setDefaultAddress()` method to ProfileController
2. Add `getAddress()` AJAX endpoint to CheckoutController
3. Add `convertModelToArray()` helper method
4. Test backend functionality

### Phase 2: Checkout Integration
1. Modify `CheckoutController::index()` to load saved addresses
2. Modify `CheckoutController::review()` to handle saved address IDs
3. Update checkout view with address selector
4. Add JavaScript for address selection
5. Test checkout flow end-to-end

### Phase 3: Profile Enhancement
1. Add "Set as Default" button to profile page
2. Add JavaScript for AJAX default setting
3. Test profile address management

### Phase 4: Polish and Testing
1. Add loading indicators
2. Improve error messages
3. Add mobile responsiveness
4. Conduct thorough testing
5. Fix bugs and edge cases

## Rollback Plan

If issues arise, the feature can be rolled back by:
1. Reverting checkout view changes (address selector)
2. Reverting CheckoutController modifications
3. System will fall back to manual address entry (existing behavior)
4. No database changes needed (schema already exists)
5. No data loss (addresses remain in database)
