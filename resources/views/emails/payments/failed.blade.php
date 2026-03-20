@extends('emails.layouts.master')

@section('content')
<h2>Payment Verification Failed</h2>

<p>Dear {{ $buyer->name }},</p>

<p>We were unable to verify your payment for the following order. Please review the details below and resubmit your payment proof.</p>

@component('emails.components.info-box', ['type' => 'error'])
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Order Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($order->total_amount) }}<br>
    <strong>Status:</strong> Payment Verification Failed
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Reason for Rejection</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #FEF2F2; border-left: 4px solid #EF4444; border-radius: 6px;">
    <p style="margin: 0; color: #991B1B;">{{ $failureReason }}</p>
</div>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">What You Need to Do</h3>

@component('emails.components.info-box', ['type' => 'warning'])
    <p style="margin: 0 0 10px 0;"><strong>Please resubmit your payment proof with the following:</strong></p>
    <ul style="margin: 0; padding-left: 20px;">
        <li>Clear image or PDF of payment receipt</li>
        <li>Correct payment reference number</li>
        <li>Matching payment amount</li>
        <li>Valid payment date</li>
    </ul>
@endcomponent

@include('emails.components.button', [
    'url' => $retryUrl,
    'text' => 'Resubmit Payment Proof'
])

<p>If you believe this is an error or need assistance, please contact our support team immediately.</p>

<p><strong>Important:</strong> Your order will remain on hold until payment is verified.</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
