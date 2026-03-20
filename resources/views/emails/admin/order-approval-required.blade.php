@extends('emails.layouts.master')

@section('content')
<h2>Order Approval Required</h2>

<p>Hello Admin,</p>

<p>A new order has been placed and requires your approval before processing.</p>

@component('emails.components.info-box', ['type' => 'warning'])
    <strong>⏰ ACTION REQUIRED</strong><br>
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Order Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($order->created_at) }}<br>
    <strong>Order Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($order->total_amount) }}<br>
    <strong>Status:</strong> Pending Approval
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Order Summary</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <table style="width: 100%;">
        <tr>
            <td style="padding: 5px 0; width: 150px;"><strong>Order ID:</strong></td>
            <td style="padding: 5px 0;">#{{ $order->id }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Total Items:</strong></td>
            <td style="padding: 5px 0;">{{ $order->items->count() ?? 0 }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Subtotal:</strong></td>
            <td style="padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($order->subtotal) }}</td>
        </tr>
        @if($order->tax_amount > 0)
        <tr>
            <td style="padding: 5px 0;"><strong>Tax:</strong></td>
            <td style="padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($order->tax_amount) }}</td>
        </tr>
        @endif
        @if($order->shipping_charges > 0)
        <tr>
            <td style="padding: 5px 0;"><strong>Shipping:</strong></td>
            <td style="padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($order->shipping_charges) }}</td>
        </tr>
        @endif
        <tr style="border-top: 2px solid #E5E7EB;">
            <td style="padding: 10px 0; font-size: 16px;"><strong>Total Amount:</strong></td>
            <td style="padding: 10px 0; font-size: 16px; color: #10B981; font-weight: 600;">{{ \App\Helpers\EmailHelper::formatCurrency($order->total_amount) }}</td>
        </tr>
    </table>
</div>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Buyer Information</h3>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Buyer:</strong> {{ $order->buyer->name ?? 'N/A' }}<br>
    <strong>Business:</strong> {{ $order->buyer->business_name ?? 'N/A' }}<br>
    <strong>Email:</strong> {{ $order->buyer->email ?? 'N/A' }}<br>
    <strong>Phone:</strong> {{ $order->buyer->phone ?? 'N/A' }}
@endcomponent

@if($order->items && $order->items->count() > 0)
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
        @foreach($order->items->take(5) as $item)
        <tr>
            <td style="text-align: left;">{{ $item->product->name ?? 'Product' }}</td>
            <td style="text-align: right;">{{ $item->quantity }} {{ $item->uom ?? '' }}</td>
            <td style="text-align: right;">{{ \App\Helpers\EmailHelper::formatCurrency($item->unit_price) }}</td>
            <td style="text-align: right;">{{ \App\Helpers\EmailHelper::formatCurrency($item->total) }}</td>
        </tr>
        @endforeach
        @if($order->items->count() > 5)
        <tr>
            <td colspan="4" style="text-align: center; color: #6B7280; font-style: italic;">
                ... and {{ $order->items->count() - 5 }} more items
            </td>
        </tr>
        @endif
    </tbody>
</table>
@endif

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Required Action</h3>

@component('emails.components.info-box', ['type' => 'error'])
    <p style="margin: 0;"><strong>⚠️ Urgent:</strong> Please review the order details and approve or reject the order. The buyer is waiting for confirmation.</p>
@endcomponent

@include('emails.components.button', [
    'url' => $approvalUrl,
    'text' => 'Review Order Now'
])

<p>This is an automated notification. Please log in to the admin panel to take action.</p>

<p>Best regards,<br>
FarmTradeX System</p>
@endsection
