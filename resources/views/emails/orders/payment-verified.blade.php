@extends('emails.layouts.master')

@section('content')
<h2>Payment Confirmed</h2>

<p>Dear {{ $buyer->name }},</p>

<p>Great news! We have verified your payment for order <strong>{{ $order->order_number }}</strong>.</p>

@component('emails.components.info-box', ['type' => 'success'])
    <strong>Payment Status:</strong> Verified<br>
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Amount Paid:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($order->total_amount) }}<br>
    @if($paymentReceipt)
    <strong>Transaction Reference:</strong> {{ $paymentReceipt->transaction_id ?? 'N/A' }}
    @endif
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">What's Next?</h3>

<p>Your order is now being processed and will be sent to our suppliers for fulfillment. You will receive another email once your order has been split and assigned to suppliers.</p>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <p style="margin: 0;"><strong>Expected Timeline:</strong></p>
    <ul style="margin: 10px 0; padding-left: 20px;">
        <li>Order processing: 1-2 business days</li>
        <li>Supplier fulfillment: 3-5 business days</li>
        <li>Delivery: 5-7 business days</li>
    </ul>
</div>

@include('emails.components.button', [
    'url' => route('buyer.orders.show', $order->id),
    'text' => 'Track Your Order'
])

<p>Thank you for your payment and for choosing FarmTradeX!</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
