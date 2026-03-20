@extends('emails.layouts.master')

@section('content')
<h1 style="color: #2d3748; font-size: 24px; font-weight: bold; margin-bottom: 20px;">
    Congratulations! Your Profile Has Been Approved
</h1>

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    Dear {{ $trader->company_name ?? $trader->name }},
</p>

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    We're excited to inform you that your seller profile on FarmTradeX has been approved! You can now start listing your products and reaching thousands of buyers across India.
</p>

@component('emails.components.info-box')
    <strong>What's Next?</strong>
    <ul style="margin: 10px 0; padding-left: 20px;">
        <li>Log in to your seller dashboard</li>
        <li>Add your products with detailed descriptions and pricing</li>
        <li>Set up your inventory and shipping preferences</li>
        <li>Start receiving orders from buyers</li>
    </ul>
@endcomponent

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    <strong>Your Login Credentials:</strong><br>
    Email: {{ $trader->email }}<br>
    <small style="color: #718096;">Use the password you created during registration</small>
</p>

@component('emails.components.button', ['url' => $loginUrl])
    Access Your Dashboard
@endcomponent

<p style="color: #4a5568; font-size: 14px; line-height: 1.6; margin-top: 30px;">
    If you have any questions or need assistance, our support team is here to help.
</p>

<p style="color: #4a5568; font-size: 14px; line-height: 1.6;">
    Welcome to the FarmTradeX family!
</p>
@endsection
