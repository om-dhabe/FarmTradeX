@extends('emails.layouts.master')

@section('content')
<h2>Order Processing Update</h2>

<p>Dear {{ $buyer->name }},</p>

<p>Your order <strong>{{ $order->order_number }}</strong> has been processed and assigned to our suppliers for fulfillment.</p>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Total Suppliers:</strong> {{ $traderOrders->count() }}<br>
    <strong>Status:</strong> Processing
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Supplier Orders</h3>

<table class="email-table">
    <thead>
        <tr>
            <th style="text-align: left;">Supplier Order #</th>
            <th style="text-align: left;">Seller</th>
            <th style="text-align: right;">Items</th>
            <th style="text-align: right;">Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach($traderOrders as $traderOrder)
        <tr>
            <td style="text-align: left;">{{ $traderOrder->supplier_po_number ?? 'TBD' }}</td>
            <td style="text-align: left;">Verified Seller</td>
            <td style="text-align: right;">{{ $traderOrder->items->count() }}</td>
            <td style="text-align: right;">{{ \App\Helpers\EmailHelper::formatCurrency($traderOrder->total_amount) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<p>Each supplier will now process their portion of your order. You will receive shipping notifications as each supplier ships their items.</p>

@include('emails.components.button', [
    'url' => route('buyer.orders.show', $order->id),
    'text' => 'Track Your Order'
])

<p>Thank you for your patience!</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
