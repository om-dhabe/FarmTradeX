@extends('emails.layouts.master')

@section('content')
<h2>New Trader Registration</h2>

<p>Hello Admin,</p>

<p>A new trader has registered on the FarmTradeX platform and requires your review.</p>

@component('emails.components.info-box', ['type' => 'info'])
    <strong>Trader Name:</strong> {{ $trader->name }}<br>
    <strong>Business Name:</strong> {{ $trader->business_name ?? 'Not provided' }}<br>
    <strong>Email:</strong> {{ $trader->email }}<br>
    <strong>Phone:</strong> {{ $trader->phone ?? 'Not provided' }}<br>
    <strong>Registration Date:</strong> {{ \App\Helpers\EmailHelper::formatDateTime($trader->created_at) }}
@endcomponent

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Trader Details</h3>

<div style="margin: 20px 0; padding: 15px; background-color: #F9FAFB; border-radius: 6px;">
    <table style="width: 100%;">
        <tr>
            <td style="padding: 5px 0; width: 150px;"><strong>User Type:</strong></td>
            <td style="padding: 5px 0;">{{ $trader->user_type_name }}</td>
        </tr>
        @if($trader->business_type)
        <tr>
            <td style="padding: 5px 0;"><strong>Business Type:</strong></td>
            <td style="padding: 5px 0;">{{ ucfirst($trader->business_type) }}</td>
        </tr>
        @endif
        @if($trader->city)
        <tr>
            <td style="padding: 5px 0;"><strong>City:</strong></td>
            <td style="padding: 5px 0;">{{ $trader->city }}</td>
        </tr>
        @endif
        @if($trader->state)
        <tr>
            <td style="padding: 5px 0;"><strong>State:</strong></td>
            <td style="padding: 5px 0;">{{ $trader->state->state_name ?? 'N/A' }}</td>
        </tr>
        @endif
        @if($trader->country)
        <tr>
            <td style="padding: 5px 0;"><strong>Country:</strong></td>
            <td style="padding: 5px 0;">{{ $trader->country->country_name ?? 'N/A' }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding: 5px 0;"><strong>Status:</strong></td>
            <td style="padding: 5px 0;">
                <span style="display: inline-block; padding: 4px 12px; background-color: #FEF3C7; color: #92400E; border-radius: 4px; font-size: 12px; font-weight: 600;">
                    {{ ucfirst($trader->status ?? 'pending') }}
                </span>
            </td>
        </tr>
    </table>
</div>

<h3 style="margin-top: 30px; margin-bottom: 15px; color: #111827;">Required Action</h3>

@component('emails.components.info-box', ['type' => 'warning'])
    <p style="margin: 0;">Please review the trader's profile and approve or reject their registration. The trader will be notified of your decision.</p>
@endcomponent

@include('emails.components.button', [
    'url' => $approvalUrl,
    'text' => 'Review Trader Profile'
])

<p>This is an automated notification. Please log in to the admin panel to take action.</p>

<p>Best regards,<br>
FarmTradeX System</p>
@endsection
