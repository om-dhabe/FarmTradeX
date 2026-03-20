@extends('emails.layouts.master')

@section('content')
<h2>Payment Verification Required</h2>

<p>Hello Admin,</p>

<p>A buyer has uploaded payment proof and is awaiting verification.</p>

@component('emails.components.info-box', ['type' => 'warning'])
    <strong>⏰ ACTION REQUIRED</strong><br>
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Receipt Number:</strong> {{ $paymentReceipt->receipt_number ?? 'N/A' }}<br>
    <strong>Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($paymentReceipt->received_amount ?? $order->total_amount) }}<br>
    <strong>Submitted:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($paymentReceipt->submitted_at ?? now()) }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Payment Details</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <table style="width: 100%;">
        <tr>
            <td style="padding: 5px 0; width: 150px;"><strong>Payment Mode:</strong></td>
            <td style="padding: 5px 0;">{{ ucwords(str_replace('_', ' ', $paymentReceipt->payment_mode ?? 'N/A')) }}</td>
        </tr>
        @if($paymentReceipt->reference_number)
        <tr>
            <td style="padding: 5px 0;"><strong>Reference Number:</strong></td>
            <td style="padding: 5px 0;">{{ $paymentReceipt->reference_number }}</td>
        </tr>
        @endif
        @if($paymentReceipt->bank_name)
        <tr>
            <td style="padding: 5px 0;"><strong>Bank Name:</strong></td>
            <td style="padding: 5px 0;">{{ $paymentReceipt->bank_name }}</td>
        </tr>
        @endif
        @if($paymentReceipt->instrument_date)
        <tr>
            <td style="padding: 5px 0;"><strong>Payment Date:</strong></td>
            <td style="padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatDate($paymentReceipt->instrument_date) }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding: 5px 0;"><strong>Order Total:</strong></td>
            <td style="padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($order->total_amount) }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Amount Received:</strong></td>
            <td style="padding: 5px 0; color: #10B981; font-weight: 600;">{{ \App\Helpers\EmailHelper::formatCurrency($paymentReceipt->received_amount ?? 0) }}</td>
        </tr>
    </table>
</div>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Buyer Information</h3>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Buyer:</strong> {{ $buyer->name }}<br>
    <strong>Business:</strong> {{ $buyer->business_name ?? 'N/A' }}<br>
    <strong>Email:</strong> {{ $buyer->email }}<br>
    <strong>Phone:</strong> {{ $buyer->phone ?? 'N/A' }}
@endcomponent

@if($paymentReceipt->remarks)
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Buyer Remarks</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <p style="margin: 0;">{{ $paymentReceipt->remarks }}</p>
</div>
@endif

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Required Action</h3>

@component('emails.components.info-box', ['type' => 'error'])
    <p style="margin: 0;"><strong>⚠️ Urgent:</strong> Please verify the payment proof and approve or reject the payment. The buyer is waiting for confirmation to proceed with their order.</p>
@endcomponent

@include('emails.components.button', [
    'url' => $verificationUrl,
    'text' => 'Verify Payment Now'
])

<p><strong>Note:</strong> You can download the payment proof document from the verification page.</p>

<p>This is an automated notification. Please log in to the admin panel to take action.</p>

<p>Best regards,<br>
FarmTradeX System</p>
@endsection
