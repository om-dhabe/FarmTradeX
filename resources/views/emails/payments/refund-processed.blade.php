@extends('emails.layouts.master')

@section('content')
<h2>Refund Processed Successfully</h2>

<p>Dear {{ $buyer->name }},</p>

<p>Your refund has been processed successfully. The amount will be credited to your account within 5-7 business days.</p>

@component('emails.components.info-box', ['type' => 'success'])
    <strong>Refund Number:</strong> {{ $refund->refund_number }}<br>
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Refund Date:</strong> {{ \App\Helpers\EmailHelper::formatDate($refund->refund_date) }}<br>
    <strong>Refund Method:</strong> {{ ucwords(str_replace('_', ' ', $refund->refund_method)) }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Refund Breakdown</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <table style="width: 100%;">
        <tr>
            <td style="padding: 5px 0;"><strong>Original Amount:</strong></td>
            <td style="text-align: right; padding: 5px 0; width: 150px;">{{ \App\Helpers\EmailHelper::formatCurrency($refund->original_amount) }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Refund Amount:</strong></td>
            <td style="text-align: right; padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($refund->refund_amount) }}</td>
        </tr>
        @if($refund->penalty_amount > 0)
        <tr>
            <td style="padding: 5px 0; color: #DC2626;"><strong>Penalty:</strong></td>
            <td style="text-align: right; padding: 5px 0; color: #DC2626;">- {{ \App\Helpers\EmailHelper::formatCurrency($refund->penalty_amount) }}</td>
        </tr>
        @endif
        @if($refund->processing_fee > 0)
        <tr>
            <td style="padding: 5px 0; color: #DC2626;"><strong>Processing Fee:</strong></td>
            <td style="text-align: right; padding: 5px 0; color: #DC2626;">- {{ \App\Helpers\EmailHelper::formatCurrency($refund->processing_fee) }}</td>
        </tr>
        @endif
        <tr style="border-top: 2px solid #E5E7EB;">
            <td style="padding: 10px 0; font-size: 18px;"><strong>Net Refund:</strong></td>
            <td style="text-align: right; padding: 10px 0; font-size: 18px; color: #10B981;"><strong>{{ \App\Helpers\EmailHelper::formatCurrency($refund->net_refund) }}</strong></td>
        </tr>
    </table>
</div>

@if($refund->refund_reference)
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Transaction Details</h3>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Transaction Reference:</strong> {{ $refund->refund_reference }}<br>
    <strong>Processing Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($refund->processed_at) }}
@endcomponent
@endif

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">What Happens Next?</h3>

<p>The refund amount of <strong>{{ \App\Helpers\EmailHelper::formatCurrency($refund->net_refund) }}</strong> will be credited to your original payment method within 5-7 business days.</p>

@if($refund->refund_method === 'bank_transfer')
<p>If you paid via bank transfer, the amount will be credited to the bank account you provided.</p>
@endif

@include('emails.components.button', [
    'url' => $orderUrl,
    'text' => 'View Order Details'
])

<p>If you don't receive the refund within the specified timeframe, please contact our support team.</p>

<p>We apologize for any inconvenience caused and thank you for your understanding.</p>

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
