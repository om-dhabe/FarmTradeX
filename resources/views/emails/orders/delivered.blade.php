@extends('emails.layouts.master')

@section('content')
<h2>Order Delivered Successfully</h2>

<p>Dear {{ $buyer->name }},</p>

<p>Congratulations! Your order <strong>{{ $order->order_number }}</strong> has been delivered successfully.</p>

@component('emails.components.info-box', ['type' => 'success'])
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Delivery Date:</strong> {{ \App\Helpers\EmailHelper::formatDate(now()) }}<br>
    <strong>Total Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($order->total_amount) }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">We Value Your Feedback</h3>

<p>We hope you're satisfied with your purchase. Your feedback helps us improve our service and helps other buyers make informed decisions.</p>

@include('emails.components.button', [
    'url' => route('buyer.orders.show', $order->id),
    'text' => 'View Order & Leave Feedback'
])

<div style="margin: 30px 0; padding: 20px; background-color: #F9FAFB; border-radius: 6px; text-align: center;">
    <p style="margin: 0 0 10px 0; font-size: 16px; color: #111827;"><strong>Need Help?</strong></p>
    <p style="margin: 0; color: #6B7280;">If you have any issues with your order, please contact our support team.</p>
</div>

<p>Thank you for choosing FarmTradeX! We look forward to serving you again.</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
