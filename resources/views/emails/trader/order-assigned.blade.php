@extends('emails.layouts.master')

@section('content')
<h2>New Order Received</h2>

<p>Dear {{ $trader->business_name }},</p>

<p>You have received a new order! Please review the details below and prepare for fulfillment.</p>

<div class="success-box">
    <strong>Order Number:</strong> {{ $traderOrder->supplier_po_number }}<br>
    <strong>Order Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($traderOrder->created_at) }}<br>
    <strong>Total Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($traderOrder->total_amount) }}
</div>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Order Items</h3>

<table class="email-table">
    <thead>
        <tr>
            <th style="text-align: left;">Product</th>
            <th style="text-align: right;">Quantity</th>
            <th style="text-align: right;">Price</th>
            <th style="text-align: right;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td style="text-align: left;">{{ $item->product->name ?? 'Product' }}</td>
            <td style="text-align: right;">{{ $item->quantity }} {{ $item->uom ?? '' }}</td>
            <td style="text-align: right;">{{ \App\Helpers\EmailHelper::formatCurrency($item->unit_price) }}</td>
            <td style="text-align: right;">{{ \App\Helpers\EmailHelper::formatCurrency($item->total) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Shipping Address</h3>

@if($traderOrder->shipping_address)
<div style="padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    @php
        $address = is_string($traderOrder->shipping_address) ? json_decode($traderOrder->shipping_address, true) : $traderOrder->shipping_address;
    @endphp
    <p style="margin: 0;">
        {{ $address['contact_name'] ?? '' }}<br>
        {{ $address['address_line_1'] ?? '' }}<br>
        @if(!empty($address['address_line_2']))
        {{ $address['address_line_2'] }}<br>
        @endif
        {{ $address['city'] ?? '' }}, {{ $address['state'] ?? '' }} {{ $address['pincode'] ?? '' }}<br>
        Phone: {{ $address['phone'] ?? '' }}
    </p>
</div>
@endif

<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
    <tr>
        <td align="center" style="padding: 20px 0;">
            <a href="{{ route('trader.seller-orders.show', $traderOrder->id) }}" class="email-button" style="display: inline-block; padding: 14px 32px; background-color: #10B981; color: #ffffff !important; text-decoration: none; border-radius: 6px; font-weight: 600;">
                View Order Details
            </a>
        </td>
    </tr>
</table>

<p>Please process this order promptly to maintain good service levels.</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
