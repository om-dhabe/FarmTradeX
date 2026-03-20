@extends('emails.layouts.master')

@section('content')
<h1 style="color: #2d3748; font-size: 24px; font-weight: bold; margin-bottom: 20px;">
    ⚠️ Low Stock Alert - {{ $product->name }}
</h1>

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    Dear {{ $trader->company_name ?? $trader->name }},
</p>

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    This is an automated alert to inform you that one of your products is running low on stock. Please restock soon to avoid missing out on potential sales.
</p>

@component('emails.components.info-box')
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
            <td style="padding: 5px 0; color: #718096;">Current Stock:</td>
            <td style="padding: 5px 0; color: #e53e3e; font-weight: bold; font-size: 18px;">{{ $currentStock }} units</td>
        </tr>
    </table>
@endcomponent

<p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
    <strong>Recommended Actions:</strong>
</p>

<ul style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 20px; padding-left: 20px;">
    <li>Update your inventory with new stock</li>
    <li>If restocking will take time, consider temporarily hiding the product</li>
    <li>Notify buyers of any expected delays</li>
    <li>Review your reorder point settings to avoid future stockouts</li>
</ul>

@component('emails.components.button', ['url' => $inventoryUrl])
    Update Inventory
@endcomponent

<p style="color: #4a5568; font-size: 14px; line-height: 1.6; margin-top: 30px;">
    <strong>Tip:</strong> Maintaining adequate stock levels helps you avoid lost sales and keeps your seller rating high.
</p>
@endsection
