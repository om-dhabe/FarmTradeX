@extends('emails.layouts.master')

@section('content')
<h2>Payment Receipt - Payment Verified</h2>

<p>Dear {{ $buyer->name }},</p>

<p>Great news! Your payment has been verified and your order is now confirmed.</p>

@component('emails.components.info-box', ['type' => 'success'])
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Receipt ID:</strong> {{ $transactionDetails['receipt_id'] ?? 'N/A' }}<br>
    <strong>Amount Received:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($transactionDetails['amount_received'] ?? 0) }}<br>
    <strong>Payment Reference:</strong> {{ $transactionDetails['payment_reference'] ?? 'N/A' }}<br>
    <strong>Verified On:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($transactionDetails['verified_at'] ?? now()) }}<br>
    <strong>Verified By:</strong> {{ $transactionDetails['verified_by'] ?? 'Admin' }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Order Summary</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <table style="width: 100%;">
        <tr>
            <td style="padding: 5px 0;"><strong>Order Total:</strong></td>
            <td style="text-align: right; padding: 5px 0; width: 150px;">{{ \App\Helpers\EmailHelper::formatCurrency($order->total_amount) }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Amount Paid:</strong></td>
            <td style="text-align: right; padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($transactionDetails['amount_received'] ?? 0) }}</td>
        </tr>
        <tr style="border-top: 2px solid #E5E7EB;">
            <td style="padding: 10px 0; font-size: 18px;"><strong>Status:</strong></td>
            <td style="text-align: right; padding: 10px 0; font-size: 18px; color: #10B981;"><strong>PAID</strong></td>
        </tr>
    </table>
</div>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">What Happens Next?</h3>

@component('emails.components.info-box', ['type' => 'info'])
    <p style="margin: 0;">Your order has been sent to our suppliers for fulfillment. You will receive updates as your order is processed and shipped.</p>
@endcomponent

@include('emails.components.button', [
    'url' => $orderUrl,
    'text' => 'View Order Status'
])

<p>Thank you for your payment and for choosing FarmTradeX!</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
