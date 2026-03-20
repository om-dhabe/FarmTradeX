@extends('emails.layouts.master')

@section('content')
<h2>Order Cancellation Notice</h2>

<p>Dear {{ $trader->business_name }},</p>

<p>Order <strong>{{ $traderOrder->supplier_po_number }}</strong> has been cancelled.</p>

@component('emails.components.info-box', ['type' => 'warning'])
    <strong>Order Number:</strong> {{ $traderOrder->supplier_po_number }}<br>
    <strong>Cancellation Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime(now()) }}<br>
    @if($reason)
    <strong>Reason:</strong> {{ $reason }}
    @endif
@endcomponent

<p>If you have any questions about this cancellation, please contact our support team.</p>

@include('emails.components.button', [
    'url' => route('trader.seller-orders.show', $traderOrder->id),
    'text' => 'View Order Details'
])

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
