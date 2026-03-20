@extends('emails.layouts.master')

@section('content')
<h2>Delivery Confirmed</h2>

<p>Dear {{ $trader->business_name }},</p>

<p>Great news! Your order <strong>{{ $traderOrder->supplier_po_number }}</strong> has been successfully delivered.</p>

@component('emails.components.info-box', ['type' => 'success'])
    <strong>Order Number:</strong> {{ $traderOrder->supplier_po_number }}<br>
    <strong>Delivery Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($traderOrder->delivered_at ?? now()) }}<br>
    <strong>Amount:</strong> {{ \App\Helpers\EmailHelper::formatCurrency($traderOrder->total_amount) }}
@endcomponent

<p>Payment processing will begin shortly. Thank you for your excellent service!</p>

@include('emails.components.button', [
    'url' => route('trader.seller-orders.show', $traderOrder->id),
    'text' => 'View Order'
])

<p>Best regards,<br>
The FarmTradeX Team</p>
@endsection
