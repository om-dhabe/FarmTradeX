@extends('emails.layouts.master')

@section('content')
<h2>Shipment Confirmation</h2>

<p>Dear {{ $trader->business_name }},</p>

<p>This confirms that you have marked order <strong>{{ $traderOrder->supplier_po_number }}</strong> as shipped.</p>

@component('emails.components.info-box', ['type' => 'success'])
    <strong>Order Number:</strong> {{ $traderOrder->supplier_po_number }}<br>
    <strong>Tracking Number:</strong> {{ $traderOrder->tracking_number ?? 'N/A' }}<br>
    <strong>Courier:</strong> {{ $traderOrder->courier_name ?? 'N/A' }}<br>
    <strong>Shipped Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($traderOrder->shipped_at ?? now()) }}
@endcomponent

<p>The buyer has been notified of the shipment. Please ensure timely delivery.</p>

@include('emails.components.button', [
    'url' => route('trader.seller-orders.show', $traderOrder->id),
    'text' => 'View Order'
])

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
