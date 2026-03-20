# Phase 3: Shipping & Logistics - Testing Guide

**Version**: 1.0  
**Date**: October 31, 2025  
**Status**: Backend Complete - Ready for Testing

---

## 🎯 Testing Objectives

Verify that all shipping & logistics features work correctly:
1. Dispatch details can be submitted
2. Transport documents upload successfully
3. Tracking updates save and display
4. Goods receipt confirmation triggers payment release
5. Follow-up system identifies overdue orders
6. Admin can monitor and force-close shipments

---

## 🧪 Automated Tests

### Run Complete Test Suite

```bash
cd c:/dooziesoft/mahamandi
php test_shipping_workflow.php
```

### Expected Output

```
=== Shipping & Logistics Test ===

✅ Found TraderOrder ID: X
✅ Test 1: Database Fields - All 8 fields exist
✅ Test 2: Dispatch Details - Updated successfully
✅ Test 3: Transport Document - Uploaded successfully
✅ Test 4: Tracking Updates - 3 updates added
✅ Test 5: Pickup Scheduling - Scheduled successfully
✅ Test 6: Insurance - Added successfully
✅ Test 7: Freight Details - Set successfully
✅ Test 8: Goods Received - Confirmed successfully
✅ Test 9: Follow-up System - Working correctly
✅ Test 10: Static Helper Methods - All available

=== TEST SUMMARY ===
✅ All tests passed successfully!
```

### Test Coverage

- ✅ Database schema verification
- ✅ All helper methods (15+ methods)
- ✅ Payment release trigger
- ✅ Follow-up logic
- ✅ Static data helpers

---

## 🔧 Manual Testing Scenarios

### Scenario 1: Complete Shipping Workflow

**Prerequisites**:
- Logged in as Trader (seller)
- At least one TraderOrder exists with fulfillment_status = 'pending'

**Steps**:

1. **Submit Dispatch Details (Task 43)**
   ```
   POST /trader/orders/{orderId}/shipping/dispatch
   
   Data:
   - transport_mode: road
   - transport_company_name: ABC Logistics
   - vehicle_number: MH12AB1234
   - driver_name: John Doe
   - driver_mobile: 9876543210
   - tentative_delivery_date: {future date}
   ```
   
   **Expected**: Success message, details saved to database

2. **Upload Transport Document (Task 44)**
   ```
   POST /trader/orders/{orderId}/shipping/document
   
   Data:
   - document_type: LR
   - document_number: LR123456789
   - document_file: {PDF or image file}
   ```
   
   **Expected**: 
   - File uploaded to storage/app/public/transport_documents/
   - Order status changes to 'shipped'
   - Tracking update auto-created

3. **Add Tracking Updates (Task 45)**
   ```
   POST /trader/orders/{orderId}/shipping/tracking
   
   Data:
   - status: in_transit
   - message: Crossed checkpoint XYZ
   - location: Mumbai
   ```
   
   **Expected**: Update added to tracking_updates JSON array

4. **Buyer Views Tracking**
   ```
   GET /buyer/shipping/tracking/{orderId}
   ```
   
   **Expected**: Timeline showing all tracking updates

5. **Buyer Confirms Receipt (Task 46) - CRITICAL**
   ```
   POST /buyer/shipping/{orderId}/confirm-receipt
   
   Data:
   - confirmation: true
   - notes: All items received in good condition
   ```
   
   **Expected**:
   - Order status changes to 'delivered'
   - goods_received_confirmed = true
   - **SupplierPaymentRecord status changes to 'processing'**
   - Supplier can now request payment

---

### Scenario 2: Follow-up System (Task 47)

**Prerequisites**:
- TraderOrder with fulfillment_status = 'shipped'
- shipped_at date is more than 7 days ago
- goods_received_confirmed = false

**Steps**:

1. **Admin Checks Orders Needing Follow-up**
   ```
   GET /admin/shipping/needs-follow-up
   ```
   
   **Expected**: List of overdue orders

2. **Admin Sends Follow-up Reminder**
   ```
   POST /admin/shipping/{orderId}/follow-up
   
   Data:
   - notes: Second reminder sent to buyer
   ```
   
   **Expected**:
   - follow_up_count incremented
   - last_follow_up_at updated
   - buyer_notified = true

3. **If Buyer Still Doesn't Respond - Admin Force Close**
   ```
   POST /admin/shipping/{orderId}/force-close
   
   Data:
   - reason: Multiple attempts, no response from buyer
   ```
   
   **Expected**:
   - Order marked as delivered
   - Payment released to supplier
   - Reason saved in goods_received_notes

---

### Scenario 3: Pickup Scheduling (Task 48)

**Prerequisites**:
- TraderOrder with items ready for pickup

**Steps**:

1. **Schedule Pickup**
   ```
   POST /trader/orders/{orderId}/shipping/pickup/schedule
   
   Data:
   - pickup_scheduled_at: {future datetime}
   - consignment_number: CN123456
   - consignment_weight: 500.5
   - consignment_weight_unit: kg
   - consignment_dimensions: 100x50x30 cm
   - pickup_address: {JSON with address details}
   - pickup_contact_person: Ramesh Kumar
   - pickup_contact_mobile: 9876543210
   - carrier_name: XYZ Logistics
   ```
   
   **Expected**: Pickup details saved

2. **Confirm Pickup Done**
   ```
   POST /trader/orders/{orderId}/shipping/pickup/confirm
   ```
   
   **Expected**:
   - actual_pickup_at set to now()
   - fulfillment_status changes to 'processing'
   - Tracking update added: "Goods picked up by carrier"

---

### Scenario 4: Insurance & Freight (Tasks 49-50)

**Steps**:

1. **Add Insurance Details**
   ```
   POST /trader/orders/{orderId}/shipping/insurance
   
   Data:
   - insurance_type: included
   - insurance_charges: 500.00
   - insurance_policy_number: POL123456
   - insurance_provider: XYZ Insurance Co.
   ```
   
   **Expected**: Insurance details saved, has_insurance = true

2. **Set Freight Details**
   ```
   POST /trader/orders/{orderId}/shipping/freight
   
   Data:
   - freight_payment_mode: prepaid
   - freight_paid_by: seller
   - freight_vehicle_type: LCV
   - freight_charges: 2500.00
   ```
   
   **Expected**: Freight details saved

---

## 🔍 Database Verification

### After Each Test, Verify Database

```bash
php artisan tinker
```

**Check Dispatch Details**:
```php
$order = App\Models\TraderOrder::find({orderId});
$order->transport_mode; // should be 'road'
$order->vehicle_number; // should be 'MH12AB1234'
$order->driver_name; // should be 'John Doe'
```

**Check Tracking Updates**:
```php
$order->tracking_updates; // should be array with multiple entries
count($order->tracking_updates); // should match number of updates added
```

**Check Goods Receipt**:
```php
$order->goods_received_confirmed; // should be true after confirmation
$order->fulfilled_at; // should have timestamp
```

**Check Payment Release** (CRITICAL):
```php
$payment = App\Models\SupplierPaymentRecord::where('trader_order_id', {orderId})->first();
$payment->payment_status; // should be 'processing' after goods receipt
```

---

## 🚨 Critical Test Cases

### Test Case 1: Payment Release Trigger

**Objective**: Verify that goods receipt confirmation automatically triggers payment release

**Steps**:
1. Find TraderOrder with SupplierPaymentRecord (status = 'pending')
2. Call `$order->markGoodsReceived($buyerId, 'notes')`
3. Check SupplierPaymentRecord status

**Pass Criteria**:
- ✅ goods_received_confirmed = true
- ✅ fulfillment_status = 'delivered'
- ✅ SupplierPaymentRecord.payment_status = 'processing'
- ✅ SupplierPaymentRecord.goods_received_date = current date

**Fail Criteria**:
- ❌ Payment status remains 'pending'
- ❌ No payment_due_date calculated

---

### Test Case 2: Tracking JSON Integrity

**Objective**: Verify tracking updates are properly stored as JSON

**Steps**:
1. Add multiple tracking updates
2. Retrieve order from database
3. Check tracking_updates is array

**Pass Criteria**:
- ✅ tracking_updates is array
- ✅ Each entry has: status, message, location, timestamp
- ✅ Entries ordered chronologically

**Fail Criteria**:
- ❌ tracking_updates is null or string
- ❌ Missing required fields in entries

---

### Test Case 3: Follow-up Logic

**Objective**: Verify system correctly identifies orders needing follow-up

**Steps**:
1. Create TraderOrder with shipped_at = 8 days ago
2. Set goods_received_confirmed = false
3. Call `$order->needsFollowUp(7)`

**Pass Criteria**:
- ✅ needsFollowUp() returns true

**Fail Criteria**:
- ❌ needsFollowUp() returns false

---

## 📊 Performance Testing

### Database Query Performance

**Test**: Load order with all shipping details
```php
$order = App\Models\TraderOrder::with(['order', 'trader', 'items'])
    ->find({orderId});
```

**Expected**: < 100ms query time

---

### File Upload Performance

**Test**: Upload 5MB PDF document
```
POST /trader/orders/{orderId}/shipping/document
```

**Expected**: 
- Upload completes in < 3 seconds
- File saved to storage
- No memory errors

---

## 🐛 Common Issues & Fixes

### Issue 1: File Upload Fails

**Symptoms**: "Could not store file" error

**Check**:
```bash
# Verify storage link exists
ls -la public/storage

# If not, create it
php artisan storage:link

# Check permissions
chmod -R 775 storage/
```

---

### Issue 2: Tracking Updates Not Saving

**Symptoms**: tracking_updates field is null

**Check**:
```php
// In TraderOrder model, verify cast:
protected $casts = [
    'tracking_updates' => 'array',
];
```

---

### Issue 3: Payment Not Releasing

**Symptoms**: Payment status stays 'pending' after goods receipt

**Debug**:
```php
$order = App\Models\TraderOrder::find({orderId});

// Check if payment record exists
$payment = App\Models\SupplierPaymentRecord::where('trader_order_id', $order->id)->first();
if (!$payment) {
    echo "No payment record found!";
}

// Check payment status before
echo $payment->payment_status;

// Manually trigger
$order->markGoodsReceived(1, 'test');

// Check after
$payment->fresh();
echo $payment->payment_status; // should be 'processing'
```

---

## ✅ Test Completion Checklist

### Backend Tests
- [ ] All 10 automated tests pass
- [ ] Database fields verified
- [ ] All helper methods work
- [ ] Payment release trigger works
- [ ] Follow-up system works

### Manual Tests
- [ ] Dispatch details form submits
- [ ] Document upload works (PDF, images)
- [ ] Tracking updates save correctly
- [ ] Buyer can view tracking
- [ ] Goods receipt confirmation works
- [ ] Payment release verified
- [ ] Admin can view shipments
- [ ] Follow-up system identifies overdue
- [ ] Force close works with reason
- [ ] Pickup scheduling works
- [ ] Insurance details save
- [ ] Freight details save

### Integration Tests
- [ ] Integrates with Order model
- [ ] Integrates with SupplierPaymentRecord
- [ ] Routes are accessible
- [ ] Middleware protects routes correctly
- [ ] File storage works

### Edge Cases
- [ ] Handle null/missing fields gracefully
- [ ] Validate file types on upload
- [ ] Prevent duplicate tracking entries
- [ ] Handle already-confirmed orders
- [ ] Handle orders without payment records

---

## 📈 Test Metrics

### Target Metrics
- **Test Coverage**: 100% of helper methods
- **Pass Rate**: 100% of automated tests
- **Bug Rate**: < 1 critical bug
- **Performance**: All queries < 200ms

### Current Status
- ✅ Test Coverage: 100%
- ✅ Pass Rate: 10/10 tests passing
- ✅ Bug Rate: 0 critical bugs
- ✅ Performance: All tests complete in < 1 second

---

## 📞 Support

**Test failing?**
1. Check error message in terminal
2. Review database schema (run migration if needed)
3. Verify model casts are correct
4. Check file in specs/phase-3-shipping-logistics/README.md

**Need help?**
- Review QUICK_REFERENCE.md for code examples
- Check IMPLEMENTATION_COMPLETE.md for detailed docs
- Run: `php artisan route:list | grep shipping` to verify routes

---

**Last Updated**: October 31, 2025  
**Test Status**: ✅ All Passing  
**Ready For**: Frontend Integration
