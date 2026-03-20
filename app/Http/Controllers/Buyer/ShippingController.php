<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\TraderOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShippingController extends Controller
{
    /**
     * Task 46: Confirm goods received
     */
    public function confirmReceipt(Request $request, $orderId)
    {
        // Buyer confirming receipt of their order
        $order = TraderOrder::with('order')
            ->where('id', $orderId)
            ->whereHas('order', function ($query) {
                $query->where('buyer_id', auth('web')->id());
            })
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'notes' => 'nullable|string|max:500',
            'confirmation' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Mark goods as received
        $order->markGoodsReceived(
            auth('web')->id(),
            $request->notes
        );

        return redirect()->route('buyer.orders.show', $order->order_id)
            ->with('success', 'Goods receipt confirmed successfully. Payment will be released to supplier.');
    }

    /**
     * View tracking details for buyer
     */
    public function viewTracking($orderId)
    {
        $order = TraderOrder::with(['order', 'trader'])
            ->where('id', $orderId)
            ->whereHas('order', function ($query) {
                $query->where('buyer_id', auth('web')->id());
            })
            ->firstOrFail();

        return view('buyer.shipping.tracking', compact('order'));
    }

    /**
     * Task 47: Check pending receipts (for follow-up)
     */
    public function pendingReceipts()
    {
        $pendingOrders = TraderOrder::with(['order', 'trader', 'items.product'])
            ->whereHas('order', function ($query) {
                $query->where('buyer_id', auth('web')->id());
            })
            ->where('fulfillment_status', 'shipped')
            ->where('goods_received_confirmed', false)
            ->orderBy('shipped_at', 'asc')
            ->get();

        return view('buyer.shipping.pending_receipts', compact('pendingOrders'));
    }
}
