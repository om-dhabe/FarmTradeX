@extends('emails.layouts.master')

@section('content')
<h2>Order Confirmation</h2>

<p>Dear {{ $buyer->name }},</p>

<p>Thank you for your order! We have received your order and it is being processed.</p>

@component('emails.components.info-box', ['type' => 'success'])
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Order Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($order->created_at) }}<br>
    <strong>Total Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($order->total_amount) }}
@endcomponent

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

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <table style="width: 100%;">
        <tr>
            <td style="text-align: right; padding: 5px 0;"><strong>Subtotal:</strong></td>
            <td style="text-align: right; padding: 5px 0; width: 150px;">{{ \App\Helpers\EmailHelper::formatCurrency($order->subtotal) }}</td>
        </tr>
        @if($order->tax_amount > 0)
        <tr>
            <td style="text-align: right; padding: 5px 0;"><strong>Tax:</strong></td>
            <td style="text-align: right; padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($order->tax_amount) }}</td>
        </tr>
        @endif
        @if($order->shipping_charges > 0)
        <tr>
            <td style="text-align: right; padding: 5px 0;"><strong>Shipping:</strong></td>
            <td style="text-align: right; padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($order->shipping_charges) }}</td>
        </tr>
        @endif
        <tr style="border-top: 2px solid #E5E7EB;">
            <td style="text-align: right; padding: 10px 0; font-size: 18px;"><strong>Total:</strong></td>
            <td style="text-align: right; padding: 10px 0; font-size: 18px; color: #10B981;"><strong>{{ \App\Helpers\EmailHelper::formatCurrency($order->total_amount) }}</strong></td>
        </tr>
    </table>
</div>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Payment Instructions</h3>

@component('emails.components.info-box', ['type' => 'info'])
    <p style="margin: 0;">Please upload your payment receipt to proceed with order processing. Once we verify your payment, your order will be confirmed and sent to our suppliers.</p>
@endcomponent

@include('emails.components.button', [
    'url' => route('buyer.orders.show', $order->id),
    'text' => 'View Order Details'
])

<p>If you have any questions about your order, please don't hesitate to contact our support team.</p>

<p>Thank you for choosing FarmTradeX!</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
