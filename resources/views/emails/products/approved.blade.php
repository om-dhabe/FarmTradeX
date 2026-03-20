@extends('emails.layouts.master')

@section('content')
<h1 style="color: #2d3748; font-size: 24px; font-weight: bold; margin-bottom: 20px;">
    Product Approved - {{ $product->name }}
</h1>

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    Dear {{ $trader->company_name ?? $trader->name }},
</p>

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    Great news! Your product listing has been approved and is now live on FarmTradeX. Buyers can now discover and purchase your product.
</p>

@component('emails.components.info-box')
    <strong>Product Details:</strong>
    <table style="width: 100%; margin: 10px 0;">
        <tr>
            <td style="padding: 5px 0; color: #718096;">Product Name:</td>
            <td style="padding: 5px 0; font-weight: bold;">{{ $product->name }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0; color: #718096;">Category:</td>
            <td style="padding: 5px 0;">{{ $product->category->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 5px 0; color: #718096;">Status:</td>
            <td style="padding: 5px 0; color: #38a169; font-weight: bold;">✓ Live & Visible to Buyers</td>
        </tr>
    </table>
@endcomponent

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    <strong>What's Next?</strong>
</p>

<ul style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px; padding-left: 20px;">
    <li>Monitor your inventory levels regularly</li>
    <li>Keep your product information up to date</li>
    <li>Respond promptly to buyer inquiries</li>
    <li>Fulfill orders quickly to maintain good ratings</li>
</ul>

@component('emails.components.button', ['url' => $productUrl])
    View Product Details
@endcomponent

<p style="color: #4a5568; font-size: 14px; line-height: 1.6; margin-top: 30px;">
    Thank you for being a valued seller on FarmTradeX!
</p>
@endsection
