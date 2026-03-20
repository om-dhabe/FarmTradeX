@extends('emails.layouts.master')

@section('content')
<h2>Refund Request Received</h2>

<p>Hello Admin,</p>

<p>A new refund request has been submitted and requires your review.</p>

@component('emails.components.info-box', ['type' => 'warning'])
    <strong>⏰ ACTION REQUIRED</strong><br>
    <strong>Refund Number:</strong> {{ $refund->refund_number }}<br>
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Refund Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($refund->refund_amount) }}<br>
    <strong>Request Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($refund->requested_at ?? $refund->created_at) }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Refund Details</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <table style="width: 100%;">
        <tr>
            <td style="padding: 5px 0; width: 150px;"><strong>Refund ID:</strong></td>
            <td style="padding: 5px 0;">#{{ $refund->id }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Refund Type:</strong></td>
            <td style="padding: 5px 0;">{{ ucwords(str_replace('_', ' ', $refund->refund_type)) }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Original Amount:</strong></td>
            <td style="padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($refund->original_amount) }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Refund Amount:</strong></td>
            <td style="padding: 5px 0; color: #DC2626; font-weight: 600;">{{ \App\Helpers\EmailHelper::formatCurrency($refund->refund_amount) }}</td>
        </tr>
        @if($refund->penalty_amount > 0)
        <tr>
            <td style="padding: 5px 0;"><strong>Penalty:</strong></td>
            <td style="padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($refund->penalty_amount) }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding: 5px 0;"><strong>Net Refund:</strong></td>
            <td style="padding: 5px 0; font-weight: 600;">{{ \App\Helpers\EmailHelper::formatCurrency($refund->net_refund) }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>Status:</strong></td>
            <td style="padding: 5px 0;">
                <span style="display: inline-block; padding: 4px 12px; background-color: #FEF3C7; color: #92400E; border-radius: 4px; font-size: 12px; font-weight: 600;">
                    {{ ucfirst($refund->status) }}
                </span>
            </td>
        </tr>
    </table>
</div>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Refund Reason</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #FEF2F2; border-left: 4px solid #EF4444; border-radius: 6px;">
    <p style="margin: 0; color: #991B1B;">{{ $refund->refund_reason ?? 'No reason provided' }}</p>
</div>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Order Information</h3>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Order Number:</strong> {{ $order->order_number }}<br>
    <strong>Order Date:</strong> {{ \App\Helpers\EmailHelper::formatDate($order->created_at) }}<br>
    <strong>Order Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($order->total_amount) }}<br>
    <strong>Order Status:</strong> {{ ucfirst($order->status ?? 'N/A') }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Buyer Information</h3>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Buyer:</strong> {{ $order->buyer->name ?? 'N/A' }}<br>
    <strong>Business:</strong> {{ $order->buyer->business_name ?? 'N/A' }}<br>
    <strong>Email:</strong> {{ $order->buyer->email ?? 'N/A' }}<br>
    <strong>Phone:</strong> {{ $order->buyer->phone ?? 'N/A' }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Required Action</h3>

@component('emails.components.info-box', ['type' => 'error'])
    <p style="margin: 0;"><strong>⚠️ Urgent:</strong> Please review the refund request and approve or reject it. The buyer is waiting for your decision.</p>
@endcomponent

@include('emails.components.button', [
    'url' => $approvalUrl,
    'text' => 'Review Refund Request'
])

<p><strong>Note:</strong> Please verify the refund reason and order status before approving the refund.</p>

<p>This is an automated notification. Please log in to the admin panel to take action.</p>

<p>Best regards,<br>
FarmTradeX System</p>
@endsection
