# Implementation Plan

- [ ] 1. Enhance CheckoutController with saved address support
  - Modify `index()` method to load buyer's saved shipping and billing addresses
  - Load default shipping and billing addresses for pre-selection
  - Pass saved addresses to checkout view
  - Add route for AJAX address retrieval endpoint
  - _Requirements: 1.1, 3.2, 3.3, 4.1_

- [ ] 1.1 Add AJAX endpoint to retrieve address details
  - Create `getAddress($id)` method in CheckoutController
  - Validate that address belongs to authenticated user
  - Return address data as JSON response
  - _Requirements: 4.2, 7.5_

- [ ] 1.2 Modify review() method to handle saved addresses
  - Add validation for `saved_billing_address_id` and `saved_shipping_address_id` fields
  - Retrieve address from database when saved address ID is provided
  - Convert BuyerAddress model to array format for session storage
  - Maintain backward compatibility with manual address entry
  - _Requirements: 4.3, 4.5, 6.2, 6.3_

- [ ] 1.3 Add helper method to convert address model to array
  - Create `convertModelToArray(BuyerAddress $address)` protected method
  - Map BuyerAddress fields to provisional PO address format
  - Handle field name differences (pincode → zip_code)
  - _Requirements: 6.4, 5.2_

- [ ] 2. Update checkout view with address selector UI
  - Create address selector component for shipping addresses
  - Display saved addresses as selectable cards with labels and contact info
  - Add "Add New Address" card to show manual form
  - Include hidden input fields for selected address IDs
  - Show default address badge on default addresses
  - _Requirements: 4.1, 4.2, 5.1, 5.3, 5.4_

- [ ] 2.1 Implement address card styling
  - Add CSS for address card layout and hover effects
  - Style selected address card with border and background color
  - Style default address card with distinct border color
  - Add dashed border style for "Add New Address" card
  - Ensure cards are responsive for mobile devices
  - _Requirements: 5.3, 8.1, 8.3_

- [ ] 2.2 Add billing address selector
  - Create address selector component for billing addresses
  - Reuse address card styling from shipping selector
  - Handle "use billing as shipping" checkbox interaction
  - _Requirements: 3.3, 4.4_

- [ ] 2.3 Implement manual address form toggle
  - Hide manual address form by default when saved addresses exist
  - Show manual form when "Add New Address" is clicked
  - Clear selected address ID when switching to manual entry
  - _Requirements: 4.3_

- [ ] 3. Add JavaScript for address selection functionality
  - Implement `selectSavedAddress(addressId, type)` function
  - Add/remove 'selected' class on address cards
  - Set hidden input value with selected address ID
  - Hide manual form when saved address is selected
  - _Requirements: 4.2, 4.3_

- [ ] 3.1 Implement manual form display function
  - Create `showManualAddressForm(type)` function
  - Clear selected address ID
  - Remove selected class from all cards
  - Show and scroll to manual address form
  - _Requirements: 4.3_

- [ ] 3.2 Add auto-selection of default address on page load
  - Find default address card on DOM ready
  - Automatically select default address if exists
  - Trigger selection function to set hidden input
  - _Requirements: 3.2, 3.5_

- [ ] 3.3 Add optional AJAX address preview
  - Create `fetchAddressDetails(addressId, type)` function
  - Fetch address data via AJAX when address is selected
  - Display address preview in a designated section
  - _Requirements: 5.5_

- [ ] 4. Enhance ProfileController with set default functionality
  - Add `setDefaultAddress($id)` method to ProfileController
  - Validate address belongs to authenticated user
  - Call `setAsDefault()` on address model
  - Return JSON response for AJAX requests
  - Return redirect for non-AJAX requests
  - _Requirements: 2.2, 3.1_

- [ ] 4.1 Add route for set default address endpoint
  - Add POST route to `routes/web.php` for setting default address
  - Use route name `buyer.profile.addresses.set-default`
  - Apply authentication middleware
  - _Requirements: 3.1_

- [ ] 5. Update profile view with set default button
  - Add "Set as Default" button for non-default addresses
  - Hide button for addresses already marked as default
  - Add onclick handler to call JavaScript function
  - _Requirements: 3.1, 3.4_

- [ ] 5.1 Add JavaScript for set default functionality
  - Create `setAsDefault(addressId)` function
  - Show confirmation dialog before setting default
  - Send AJAX POST request to set default endpoint
  - Reload page on success to show updated default status
  - Show error message on failure
  - _Requirements: 3.1_

- [ ] 6. Update checkout review view to display selected address
  - Retrieve billing and shipping addresses from session
  - Display formatted address in review step
  - Show address with proper formatting and line breaks
  - _Requirements: 5.5, 6.3_

- [ ] 7. Add validation for address selection in checkout
  - Validate that either saved address ID or manual address is provided
  - Check that saved address ID exists in database
  - Verify saved address belongs to authenticated user
  - Display appropriate error messages for validation failures
  - _Requirements: 7.1, 7.2, 7.3, 7.4_

- [ ] 8. Handle edge case: no saved addresses
  - Check if user has any saved addresses in checkout controller
  - Show manual form by default if no saved addresses exist
  - Hide address selector section if no saved addresses
  - _Requirements: 4.1_

- [ ] 9. Add mobile responsive styling
  - Make address cards stack vertically on mobile devices
  - Ensure touch targets are at least 44x44 pixels
  - Test address selector on mobile viewport
  - Adjust modal forms for mobile display
  - Prevent horizontal scrolling on mobile
  - _Requirements: 8.1, 8.2, 8.3, 8.4, 8.5_

- [ ] 10. Add loading indicators for AJAX operations
  - Show spinner when fetching address details
  - Show loading state when setting default address
  - Disable buttons during AJAX requests
  - _Requirements: 4.2_

- [ ] 11. Verify User model relationships
  - Confirm `addresses()` relationship exists on User model
  - Confirm `defaultShippingAddress()` relationship exists
  - Confirm `defaultBillingAddress()` relationship exists
  - Test relationships return correct data
  - _Requirements: 1.1, 3.2, 3.3_

- [ ] 12. Test complete checkout flow with saved addresses
  - Test selecting saved shipping address
  - Test selecting saved billing address
  - Test "use billing as shipping" with saved addresses
  - Test proceeding to review with saved addresses
  - Test creating provisional PO with saved addresses
  - Verify address data is correctly stored in provisional PO
  - _Requirements: 4.1, 4.2, 4.4, 4.5, 6.1, 6.2, 6.3, 6.4_

- [ ] 13. Test checkout flow with manual address entry
  - Test clicking "Add New Address" shows manual form
  - Test entering address manually
  - Test proceeding to review with manual address
  - Test creating provisional PO with manual address
  - Verify backward compatibility is maintained
  - _Requirements: 4.3, 6.5_

- [ ] 14. Test profile address management
  - Test adding new address from profile
  - Test editing existing address
  - Test deleting address
  - Test setting address as default
  - Test that only one address per type can be default
  - _Requirements: 1.1, 1.2, 1.3, 1.4, 2.1, 2.2, 2.3, 3.1_

- [ ] 15. Test edge cases and error handling
  - Test checkout with no saved addresses
  - Test selecting address then switching to manual entry
  - Test deleting default address
  - Test selecting non-existent address ID
  - Test selecting address belonging to another user
  - Test session timeout during checkout
  - Test browser back button during checkout
  - _Requirements: 7.5_

- [ ] 16. Add comprehensive error messages
  - Add user-friendly error messages for validation failures
  - Add error messages for system failures
  - Add error messages for edge cases
  - Test all error scenarios display correct messages
  - _Requirements: 7.1, 7.2, 7.3, 7.4_

- [ ] 17. Performance optimization
  - Add eager loading for address relationships
  - Test query performance with multiple addresses
  - Add debouncing to address selection clicks
  - Optimize DOM manipulations in JavaScript
  - _Requirements: 4.2_

- [ ] 18. Security audit
  - Verify authorization checks on all address endpoints
  - Test CSRF protection on all forms
  - Test input sanitization for XSS prevention
  - Verify users cannot access other users' addresses
  - _Requirements: 7.5_
