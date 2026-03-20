@extends('emails.layouts.master')

@section('content')
<h2>Your Order Has Been Shipped</h2>

<p>Dear {{ $buyer->name }},</p>

<p>Great news! Part of your order <strong>{{ $order->order_number }}</strong> has been shipped.</p>

@component('emails.components.info-box', ['type' => 'success'])
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Order Reference:</strong> {{ $traderOrder->supplier_po_number ?? 'N/A' }}<br>
    <strong>Tracking Number:</strong> {{ $traderOrder->tracking_number ?? 'Will be updated soon' }}<br>
    <strong>Courier:</strong> {{ $traderOrder->courier_name ?? 'N/A' }}<br>
    @if($traderOrder->expected_delivery_date)
    <strong>Expected Delivery:</strong> {{ \App\Helpers\EmailHelper::formatDate($traderOrder->expected_delivery_date) }}
    @endif
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Shipped Items</h3>

<table class="email-table">
    <thead>
        <tr>
            <th style="text-align: left;">Product</th>
            <th style="text-align: right;">Quantity</th>
        </tr>
    </thead>
    <tbody>
        @foreach($traderOrder->items as $item)
        <tr>
            <td style="text-align: left;">{{ $item->product->name ?? 'Product' }}</td>
            <td style="text-align: right;">{{ $item->quantity }} {{ $item->uom ?? '' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@include('emails.components.button', [
    'url' => route('buyer.orders.show', $order->id),
    'text' => 'Track Shipment'
])

<p>You will receive another email once this shipment is delivered.</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
