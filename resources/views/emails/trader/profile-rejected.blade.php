@extends('emails.layouts.master')

@section('content')
<h1 style="color: #2d3748; font-size: 24px; font-weight: bold; margin-bottom: 20px;">
    Profile Submission - Action Required
</h1>

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    Dear {{ $trader->company_name ?? $trader->name }},
</p>

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    Thank you for your interest in becoming a seller on FarmTradeX. After reviewing your profile submission, we need some additional information or corrections before we can approve your account.
</p>

@component('emails.components.info-box')
    <strong>Reason for Review:</strong>
    <p style="margin: 10px 0; color: #e53e3e;">
        {{ $reason }}
    </p>
@endcomponent

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    <strong>What You Need to Do:</strong>
</p>

<ul style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px; padding-left: 20px;">
    <li>Review the reason mentioned above</li>
    <li>Update your profile with the required information</li>
    <li>Resubmit your profile for approval</li>
</ul>

@component('emails.components.button', ['url' => $resubmitUrl])
    Update Your Profile
@endcomponent

<p style="color: #4a5568; font-size: 14px; line-height: 1.6; margin-top: 30px;">
    If you have any questions about the review or need assistance, please don't hesitate to contact our support team.
</p>

<p style="color: #4a5568; font-size: 14px; line-height: 1.6;">
    We look forward to having you as part of the FarmTradeX marketplace!
</p>
@endsection
