@extends('emails.layouts.master')

@section('content')
<h2>Payment Released</h2>

<p>Dear {{ $trader->business_name }},</p>

<p>Your payment has been released! Please find the details below.</p>

@component('emails.components.info-box', ['type' => 'success'])
    <strong>Payment Reference:</strong> {{ $paymentRecord->payment_reference ?? 'N/A' }}<br>
    <strong>Payment Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($paymentRecord->payment_date ?? now()) }}<br>
    <strong>Gross Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->gross_amount ?? 0) }}<br>
    <strong>Commission:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->commission_amount ?? 0) }}<br>
    <strong>Net Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->net_amount ?? 0) }}
@endcomponent

<p>The payment should reflect in your account within 2-3 business days.</p>

<p>Thank you for being a valued partner!</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
