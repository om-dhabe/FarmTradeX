@extends('emails.layouts.master')

@section('content')
<h2>New Product Submission</h2>

<p>Hello Admin,</p>

<p>A new product has been submitted for approval by a trader.</p>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Product Name:</strong> {{ $product->name }}<br>
    <strong>Submitted By:</strong> {{ $trader->name }} ({{ $trader->business_name ?? 'N/A' }})<br>
    <strong>Category:</strong> {{ $product->category->name ?? 'N/A' }} > {{ $product->subCategory->name ?? 'N/A' }}<br>
    <strong>Submission Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($product->created_at) }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Product Details</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <table style="width: 100%;">
        <tr>
            <td style="padding: 5px 0; width: 150px;"><strong>Product ID:</strong></td>
            <td style="padding: 5px 0;">#{{ $product->id }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0;"><strong>SKU:</strong></td>
            <td style="padding: 5px 0;">{{ $product->sku ?? 'Not provided' }}</td>
        </tr>
        @if($product->brand)
        <tr>
            <td style="padding: 5px 0;"><strong>Brand:</strong></td>
            <td style="padding: 5px 0;">{{ $product->brand }}</td>
        </tr>
        @endif
        @if($product->price)
        <tr>
            <td style="padding: 5px 0;"><strong>Price:</strong></td>
            <td style="padding: 5px 0;">{{ \App\Helpers\EmailHelper::formatCurrency($product->price) }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding: 5px 0;"><strong>Status:</strong></td>
            <td style="padding: 5px 0;">
                <span style="display: inline-block; padding: 4px 12px; background-color: #FEF3C7; color: #92400E; border-radius: 4px; font-size: 12px; font-weight: 600;">
                    {{ ucfirst($product->status ?? 'pending') }}
                </span>
            </td>
        </tr>
    </table>
</div>

@if($product->description)
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Product Description</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <p style="margin: 0;">{{ Str::limit($product->description, 200) }}</p>
</div>
@endif

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Trader Information</h3>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Trader:</strong> {{ $trader->name }}<br>
    <strong>Business:</strong> {{ $trader->business_name ?? 'N/A' }}<br>
    <strong>Email:</strong> {{ $trader->email }}<br>
    <strong>Phone:</strong> {{ $trader->phone ?? 'N/A' }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Required Action</h3>

@component('emails.components.info-box', ['type' => 'warning'])
    <p style="margin: 0;">Please review the product details and approve or reject the submission. The trader will be notified of your decision.</p>
@endcomponent

@include('emails.components.button', [
    'url' => $approvalUrl,
    'text' => 'Review Product'
])

<p>This is an automated notification. Please log in to the admin panel to take action.</p>

<p>Best regards,<br>
FarmTradeX System</p>
@endsection
