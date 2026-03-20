<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\TraderOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ShippingController extends Controller
{
    /**
     * Task 43: Submit dispatch details
     */
    public function submitDispatch(Request $request, $orderId)
    {
        $order = TraderOrder::where('id', $orderId)
            ->where('trader_id', auth('trader')->id())
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'transport_mode' => 'required|in:road,rail,air,sea,courier',
            'transport_company_name' => 'required|string|max:255',
            'transport_office_contact' => 'nullable|string|max:20',
            'vehicle_number' => 'nullable|string|max:50',
            'container_number' => 'nullable|string|max:50',
            'tanker_id' => 'nullable|string|max:50',
            'driver_name' => 'nullable|string|max:255',
            'driver_mobile' => 'nullable|string|max:20',
            'tentative_delivery_date' => 'nullable|date|after:today',
            'committed_dispatch_date' => 'nullable|date|after_or_equal:today',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $order->updateDispatchDetails($request->only([
            'transport_mode',
            'transport_company_name',
            'transport_office_contact',
            'vehicle_number',
            'container_number',
            'tanker_id',
            'driver_name',
            'driver_mobile',
        ]));

        if ($request->filled('tentative_delivery_date')) {
            $order->update(['tentative_delivery_date' => $request->tentative_delivery_date]);
        }

        // Handle committed dispatch date
        if ($request->filled('committed_dispatch_date')) {
            $order->setCommittedDispatchDate($request->committed_dispatch_date);
        }

        return redirect()->route('trader.seller-orders.show', $orderId)
            ->with('success', 'Dispatch details submitted successfully');
    }

    /**
     * Task 44: Upload transport document
     */
    public function uploadDocument(Request $request, $orderId)
    {
        $order = TraderOrder::where('id', $orderId)
            ->where('trader_id', auth('trader')->id())
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'document_type' => 'required|in:LR,RR,AWB,BL,CD',
            'document_number' => 'required|string|max:100',
            'document_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $path = null;
        // Upload file if provided
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filename = 'transport_doc_' . $orderId . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('transport_documents', $filename, 'public');
        }

        // Update order
        $order->update([
            'transport_document_type' => $request->document_type,
            'transport_document_number' => $request->document_number,
            'transport_document_path' => $path,
        ]);

        // Update fulfillment status to shipped
        $order->update([
            'fulfillment_status' => 'shipped',
            'shipped_at' => now(),
        ]);

        // Record actual dispatch date
        $order->markAsDispatched(now(), $request->dispatch_delay_reason);

        // Add tracking update
        $order->addTrackingUpdate(
            'shipped',
            "Order shipped with {$request->document_type} number: {$request->document_number}",
            null
        );

        return redirect()->route('trader.seller-orders.show', $orderId)
            ->with('success', 'Transport document uploaded successfully');
    }

    /**
     * Task 45: Add tracking update
     */
    public function addTracking(Request $request, $orderId)
    {
        $order = TraderOrder::where('id', $orderId)
            ->where('trader_id', auth('trader')->id())
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'status' => 'required|string|max:50',
            'message' => 'required|string|max:500',
            'location' => 'nullable|string|max:255',
            'timestamp' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $order->addTrackingUpdate(
            $request->status,
            $request->message,
            $request->location,
            $request->timestamp
        );

        return redirect()->route('trader.seller-orders.show', $orderId)
            ->with('success', 'Tracking update added successfully');
    }

    /**
     * Task 48: Schedule pickup
     */
    public function schedulePickup(Request $request, $orderId)
    {
        $order = TraderOrder::where('id', $orderId)
            ->where('trader_id', auth('trader')->id())
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'pickup_scheduled_at' => 'required|date|after:now',
            'consignment_number' => 'nullable|string|max:100',
            'consignment_weight' => 'nullable|numeric|min:0',
            'consignment_weight_unit' => 'nullable|in:kg,ton,quintal',
            'consignment_dimensions' => 'nullable|string|max:100',
            'goods_description' => 'nullable|string|max:500',
            'pickup_address' => 'nullable|array',
            'pickup_contact_person' => 'nullable|string|max:255',
            'pickup_contact_mobile' => 'nullable|string|max:20',
            'carrier_name' => 'nullable|string|max:255',
            'route_details' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $order->schedulePickup($request->all());

        return redirect()->route('trader.seller-orders.show', $orderId)
            ->with('success', 'Pickup scheduled successfully');
    }

    /**
     * Task 48: Confirm pickup done
     */
    public function confirmPickup($orderId)
    {
        $order = TraderOrder::where('id', $orderId)
            ->where('trader_id', auth('trader')->id())
            ->firstOrFail();

        $order->confirmPickup();

        return redirect()->route('trader.seller-orders.show', $orderId)
            ->with('success', 'Pickup confirmed successfully');
    }

    /**
     * Task 49: Add insurance details
     */
    public function addInsurance(Request $request, $orderId)
    {
        $order = TraderOrder::where('id', $orderId)
            ->where('trader_id', auth('trader')->id())
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'insurance_type' => 'required|in:optional,included,extra',
            'insurance_charges' => 'required|numeric|min:0',
            'insurance_policy_number' => 'nullable|string|max:100',
            'insurance_provider' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $order->addInsurance(
            $request->insurance_type,
            $request->insurance_charges,
            $request->insurance_policy_number,
            $request->insurance_provider
        );

        return redirect()->route('trader.seller-orders.show', $orderId)
            ->with('success', 'Insurance details added successfully');
    }

    /**
     * Task 50: Set freight details
     */
    public function setFreightDetails(Request $request, $orderId)
    {
        $order = TraderOrder::where('id', $orderId)
            ->where('trader_id', auth('trader')->id())
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'freight_payment_mode' => 'required|in:prepaid,to_pay',
            'freight_paid_by' => 'required|in:seller,buyer',
            'freight_vehicle_type' => 'nullable|in:SPS,MPS,LCV,MCV,HCV,CON20,CON40,TANKER,WHOLE_LOT',
            'freight_charges' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $order->setFreightDetails(
            $request->freight_payment_mode,
            $request->freight_paid_by,
            $request->freight_vehicle_type
        );

        if ($request->filled('freight_charges')) {
            $order->update(['freight_charges' => $request->freight_charges]);
        }

        return redirect()->route('trader.seller-orders.show', $orderId)
            ->with('success', 'Freight details updated successfully');
    }

    /**
     * View shipping details for order
     */
    public function show($orderId)
    {
        $order = TraderOrder::with(['items.product', 'trader'])
            ->where('id', $orderId)
            ->where('trader_id', auth('trader')->id())
            ->firstOrFail();

        return view('trader.shipping.show', compact('order'));
    }
}
