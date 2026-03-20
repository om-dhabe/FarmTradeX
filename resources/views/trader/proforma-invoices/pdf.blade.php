@extends('layouts.pdf')

@section('content')
    <div style="font-family: Arial, sans-serif; font-size: 12px; line-height: 1.4;">
        <!-- Header -->
        <div style="border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px;">
            <div style="display: table; width: 100%;">
                <div style="display: table-cell; width: 50%; vertical-align: top;">
                    <h2 style="margin: 0; color: #333;">TRANSPORT CHALLAN</h2>
                    <p style="margin: 5px 0; color: #666;">Challan #{{ $proformaInvoice->invoice_number }}</p>
                </div>
                <div style="display: table-cell; width: 50%; vertical-align: top; text-align: right;">
                    <p style="margin: 0;"><strong>Date:</strong> {{ $proformaInvoice->invoice_date->format('d M, Y') }}</p>
                    <p style="margin: 0;"><strong>Valid Until:</strong> {{ $proformaInvoice->valid_until->format('d M, Y') }}
                    </p>
                    <p style="margin: 0;"><strong>Order Ref:</strong>
                        {{ $proformaInvoice->traderOrder->trader_order_number ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- From/To Section -->
        <div style="display: table; width: 100%; margin-bottom: 30px;">
            <div style="display: table-cell; width: 50%; vertical-align: top; padding-right: 20px;">
                <h4 style="margin: 0 0 10px 0; color: #333; border-bottom: 1px solid #ddd; padding-bottom: 5px;">From
                    (Seller)</h4>
                <p style="margin: 0;">
                    <strong>{{ $proformaInvoice->trader->business_name ?? $proformaInvoice->trader->name }}</strong>
                </p>
                <p style="margin: 0;">{{ $proformaInvoice->trader->email }}</p>
                <p style="margin: 0;">{{ $proformaInvoice->trader->mobile }}</p>
                @if ($proformaInvoice->trader->address)
                    <p style="margin: 0;">{{ $proformaInvoice->trader->address }}</p>
                @endif
                @if ($proformaInvoice->trader->city || $proformaInvoice->trader->state || $proformaInvoice->trader->pincode)
                    <p style="margin: 0;">
                        @if ($proformaInvoice->trader->city){{ $proformaInvoice->trader->city }}@endif
                        @if ($proformaInvoice->trader->state), {{ $proformaInvoice->trader->state }}@endif
                        @if ($proformaInvoice->trader->pincode) {{ $proformaInvoice->trader->pincode }}@endif
                    </p>
                @endif
                @if ($proformaInvoice->trader->gst_number)
                    <p style="margin: 0;"><strong>GST:</strong> {{ $proformaInvoice->trader->gst_number }}</p>
                @endif
            </div>
            <div style="display: table-cell; width: 50%; vertical-align: top; padding-left: 20px;">
                <h4 style="margin: 0 0 10px 0; color: #333; border-bottom: 1px solid #ddd; padding-bottom: 5px;">To (Buyer)
                </h4>
                <p style="margin: 0;">
                    <strong>{{ $proformaInvoice->buyer->business_name ?? $proformaInvoice->buyer->name }}</strong>
                </p>
                <p style="margin: 0;">{{ $proformaInvoice->buyer->email }}</p>
                <p style="margin: 0;">{{ $proformaInvoice->buyer->mobile }}</p>
                @if ($proformaInvoice->buyer->address)
                    <p style="margin: 0;">{{ $proformaInvoice->buyer->address }}</p>
                @endif
                @if ($proformaInvoice->buyer->city || $proformaInvoice->buyer->state || $proformaInvoice->buyer->pincode)
                    <p style="margin: 0;">
                        @if ($proformaInvoice->buyer->city){{ $proformaInvoice->buyer->city }}@endif
                        @if ($proformaInvoice->buyer->state), {{ $proformaInvoice->buyer->state }}@endif
                        @if ($proformaInvoice->buyer->pincode) {{ $proformaInvoice->buyer->pincode }}@endif
                    </p>
                @endif
                @if ($proformaInvoice->buyer->gst_number)
                    <p style="margin: 0;"><strong>GST:</strong> {{ $proformaInvoice->buyer->gst_number }}</p>
                @endif
            </div>
        </div>

        <!-- Items Table -->
        <h4 style="margin: 0 0 15px 0; color: #333;">Order Items</h4>
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left; font-weight: bold;">#</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left; font-weight: bold;">Product</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: right; font-weight: bold;">Unit Price</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: center; font-weight: bold;">Quantity</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: right; font-weight: bold;">Tax</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: right; font-weight: bold;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($proformaInvoice->traderOrder->items as $item)
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $loop->iteration }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">
                            <strong>{{ $item->product->product_name }}</strong><br>
                            <small style="color: #666;">Code: {{ $item->product->product_code }}</small>
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">INR
                            {{ number_format((float) $item->unit_price, 2) }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $item->quantity }}
                            {{ $item->unit ?? 'units' }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">INR
                            {{ number_format((float) $item->tax_amount, 2) }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">INR
                            {{ number_format((float) $item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Section -->
        <div style="display: table; width: 100%; margin-bottom: 30px;">
            <div style="display: table-cell; width: 50%; vertical-align: top; padding-right: 20px;">
                @if ($proformaInvoice->notes)
                    <div style="margin-bottom: 20px;">
                        <h5 style="margin: 0 0 10px 0; color: #333;">Notes:</h5>
                        <p style="margin: 0; font-size: 11px;">{{ $proformaInvoice->notes }}</p>
                    </div>
                @endif

                @if ($proformaInvoice->terms_conditions)
                    <div>
                        <h5 style="margin: 0 0 10px 0; color: #333;">Terms & Conditions:</h5>
                        <p style="margin: 0; font-size: 11px;">{!! nl2br(e($proformaInvoice->terms_conditions)) !!}</p>
                    </div>
                @endif
            </div>
            <div style="display: table-cell; width: 50%; vertical-align: top; padding-left: 20px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 5px 10px 5px 0; text-align: right; font-weight: bold;">Subtotal:</td>
                        <td style="padding: 5px 0; text-align: right; border-bottom: 1px solid #ddd;">INR
                            {{ number_format((float) $proformaInvoice->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px 10px 5px 0; text-align: right; font-weight: bold;">Tax Amount:</td>
                        <td style="padding: 5px 0; text-align: right; border-bottom: 1px solid #ddd;">INR
                            {{ number_format((float) $proformaInvoice->tax_amount, 2) }}</td>
                    </tr>
                    @if ($proformaInvoice->shipping_charges > 0)
                        <tr>
                            <td style="padding: 5px 10px 5px 0; text-align: right; font-weight: bold;">Shipping Charges:
                            </td>
                            <td style="padding: 5px 0; text-align: right; border-bottom: 1px solid #ddd;">INR
                                {{ number_format((float) $proformaInvoice->shipping_charges, 2) }}</td>
                        </tr>
                    @endif
                    @if ($proformaInvoice->other_charges > 0)
                        <tr>
                            <td style="padding: 5px 10px 5px 0; text-align: right; font-weight: bold;">Other Charges:</td>
                            <td style="padding: 5px 0; text-align: right; border-bottom: 1px solid #ddd;">INR
                                {{ number_format((float) $proformaInvoice->other_charges, 2) }}</td>
                        </tr>
                    @endif
                    <tr style="background-color: #f8f9fa;">
                        <td style="padding: 8px 10px 8px 0; text-align: right; font-weight: bold; font-size: 14px;">Total
                            Amount:</td>
                        <td
                            style="padding: 8px 0; text-align: right; font-weight: bold; font-size: 14px; border-top: 2px solid #333;">
                            INR {{ number_format((float) $proformaInvoice->total_amount, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div
            style="border-top: 1px solid #ddd; padding-top: 20px; margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
            <p style="margin: 0;">This is a computer generated transport challan. Valid until
                {{ $proformaInvoice->valid_until->format('d M, Y') }}.</p>
            <p style="margin: 0;">Generated on {{ now()->format('d M, Y H:i:s') }}</p>
        </div>
    </div>
@endsection
