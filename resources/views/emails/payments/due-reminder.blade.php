@extends('emails.layouts.master')

@section('content')
<h2>Payment Due Reminder</h2>

<p>Dear {{ $trader->name }},</p>

<p>This is a friendly reminder that you have a payment due. Please review the details below.</p>

@php
    $isOverdue = $paymentRecord->payment_due_date && $paymentRecord->payment_due_date < now();
    $daysUntilDue = $paymentRecord->payment_due_date ? now()->diffInDays($paymentRecord->payment_due_date, false) : 0;
@endphp

@if($isOverdue)
    @component('emails.components.info-box', ['type' => 'error'])
        <strong>⚠️ OVERDUE PAYMENT</strong><br>
        <strong>Payment Record ID:</strong> #{{ $paymentRecord->id }}<br>
        <strong>Amount Due:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->net_payable) }}<br>
        <strong>Due Date:</strong> {{ \App\Helpers\EmailHelper::formatDate($paymentRecord->payment_due_date) }}<br>
        <strong>Days Overdue:</strong> {{ abs($daysUntilDue) }} days
    @endcomponent
@else
    @component('emails.components.info-box', ['type' => 'warning'])
        <strong>Payment Record ID:</strong> #{{ $paymentRecord->id }}<br>
        <strong>Amount Due:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->net_payable) }}<br>
        <strong>Due Date:</strong> {{ \App\Helpers\EmailHelper::formatDate($paymentRecord->payment_due_date) }}<br>
        <strong>Days Until Due:</strong> {{ $daysUntilDue }} days
    @endcomponent
@endif

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Payment Details</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <table style="width: 100%;">
        <tr>
            <td style="padding: 5px 0;"><strong>Order Amount:</strong></td>
            <td style="text-align: right; padding: 5px 0; width: 150px;">{{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->order_amount) }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Commission ({{ number_format($paymentRecord->commission_percentage, 2) }}%):</strong></td>
            <td style="text-align: right; padding: 5px 0; color: #DC2626;">- {{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->commission_amount) }}</td>
        </tr>
        <tr style="border-top: 2px solid #E5E7EB;">
            <td style="padding: 10px 0; font-size: 18px;"><strong>Amount Due:</strong></td>
            <td style="text-align: right; padding: 10px 0; font-size: 18px; color: {{ $isOverdue ? '#DC2626' : '#F59E0B' }};"><strong>{{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->net_payable) }}</strong></td>
        </tr>
    </table>
</div>

@if($paymentRecord->order)
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Order Information</h3>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Order Number:</strong> {{ $paymentRecord->order->order_number }}<br>
    <strong>Order Date:</strong> {{ \App\Helpers\EmailHelper::formatDate($paymentRecord->order->created_at) }}<br>
    @if($paymentRecord->goods_received_date)
    <strong>Goods Received:</strong> {{ \App\Helpers\EmailHelper::formatDate($paymentRecord->goods_received_date) }}
    @endif
@endcomponent
@endif

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Payment Instructions</h3>

@if($isOverdue)
<p style="color: #DC2626; font-weight: bold;">⚠️ This payment is overdue. Please make the payment immediately to avoid any service disruption.</p>
@else
<p>Please ensure payment is made by the due date to maintain good standing with FarmTradeX.</p>
@endif

<p>If you have already made this payment, please disregard this reminder and contact our finance team to update the payment status.</p>

@include('emails.components.button', [
    'url' => $paymentsUrl,
    'text' => 'View Payment Details'
])

<p>If you have any questions or need assistance with payment, please contact our finance team immediately.</p>

<p>Best regards,<br>
The FarmTradeX Finance Team</p>
@endsection
