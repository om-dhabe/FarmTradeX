@extends('emails.layouts.master')

@section('content')
<h1 style="color: #2d3748; font-size: 24px; font-weight: bold; margin-bottom: 20px;">
    Product Submission - Action Required
</h1>

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    Dear {{ $trader->company_name ?? $trader->name }},
</p>

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    Thank you for submitting your product "{{ $product->name }}" to FarmTradeX. After reviewing your listing, we need some corrections before we can approve it for sale.
</p>

@component('emails.components.info-box')
    <strong>Product:</strong> {{ $product->name }}<br>
    <strong>Category:</strong> {{ $product->category->name ?? 'N/A' }}<br><br>
    <strong style="color: #e53e3e;">Reason for Rejection:</strong>
    <p style="margin: 10px 0; color: #e53e3e;">
        {{ $reason }}
    </p>
@endcomponent

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    <strong>Required Actions:</strong>
</p>

<ul style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px; padding-left: 20px;">
    <li>Review the rejection reason carefully</li>
    <li>Make the necessary corrections to your product listing</li>
    <li>Ensure all product information is accurate and complete</li>
    <li>Resubmit your product for approval</li>
</ul>

@component('emails.components.button', ['url' => $editUrl])
    Edit Product Listing
@endcomponent

<p style="color: #4a5568; font-size: 14px; line-height: 1.6; margin-top: 30px;">
    If you have questions about the rejection or need clarification, please contact our support team.
</p>

<p style="color: #4a5568; font-size: 14px; line-height: 1.6;">
    We appreciate your cooperation in maintaining quality standards on FarmTradeX!
</p>
@endsection
