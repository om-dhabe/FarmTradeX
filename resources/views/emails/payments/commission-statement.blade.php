@extends('emails.layouts.master')

@section('content')
<h2>Commission Statement</h2>

<p>Dear {{ $trader->name }},</p>

<p>Your commission statement for the recent order has been generated. Please review the details below.</p>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Payment Record ID:</strong> #{{ $paymentRecord->id }}<br>
    <strong>Order Number:</strong> {{ $paymentRecord->order->order_number ?? 'N/A' }}<br>
    <strong>Statement Date:</strong> {{ \App\Helpers\EmailHelper::formatDate($paymentRecord->created_at) }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Commission Breakdown</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <table style="width: 100%;">
        <tr>
            <td style="padding: 5px 0;"><strong>Order Amount:</strong></td>
            <td style="text-align: right; padding: 5px 0; width: 150px;">{{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->order_amount) }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Commission Rate:</strong></td>
            <td style="text-align: right; padding: 5px 0;">{{ number_format($paymentRecord->commission_percentage, 2) }}%</td>
        </tr>
        <tr>
            <td style="padding: 5px 0; color: #DC2626;"><strong>Commission Amount:</strong></td>
            <td style="text-align: right; padding: 5px 0; color: #DC2626;">- {{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->commission_amount) }}</td>
        </tr>
        <tr style="border-top: 2px solid #E5E7EB;">
            <td style="padding: 10px 0; font-size: 18px;"><strong>Net Payable:</strong></td>
            <td style="text-align: right; padding: 10px 0; font-size: 18px; color: #10B981;"><strong>{{ \App\Helpers\EmailHelper::formatCurrency($paymentRecord->net_payable) }}</strong></td>
        </tr>
    </table>
</div>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Payment Status</h3>

@if($paymentRecord->payment_status === 'paid')
    @component('emails.components.info-box', ['type' => 'success'])
        <strong>Status:</strong> Paid<br>
        @if($paymentRecord->payment_date)
        <strong>Payment Date:</strong> {{ \App\Helpers\EmailHelper::formatDate($paymentRecord->payment_date) }}<br>
        @endif
        @if($paymentRecord->payment_reference)
        <strong>Payment Reference:</strong> {{ $paymentRecord->payment_reference }}
        @endif
    @endcomponent
@elseif($paymentRecord->payment_status === 'processing')
    @component('emails.components.info-box', ['type' => 'info'])
        <strong>Status:</strong> Processing<br>
        <p style="margin: 10px 0 0 0;">Your payment is being processed and will be released soon.</p>
    @endcomponent
@else
    @component('emails.components.info-box', ['type' => 'warning'])
        <strong>Status:</strong> Pending<br>
        @if($paymentRecord->payment_due_date)
        <strong>Expected Payment Date:</strong> {{ \App\Helpers\EmailHelper::formatDate($paymentRecord->payment_due_date) }}
        @endif
    @endcomponent
@endif

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Commission Policy</h3>

<p>The commission is calculated based on the agreed rate for your product category. This amount is deducted from the order total before payment is released to you.</p>

@include('emails.components.button', [
    'url' => $paymentsUrl,
    'text' => 'View Payment Details'
])

<p>If you have any questions about this commission statement, please contact our finance team.</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
