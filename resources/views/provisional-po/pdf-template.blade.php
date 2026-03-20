<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provisional Purchase Order - {{ $provisionalPO->po_number }}</title>
    <style>
        @page {
            margin: 15mm 15mm 15mm 15mm;
            size: A4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
            margin-top: 10px;
        }

        td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        .font-large {
            font-size: 15pt;
        }

        .font-medium {
            font-size: 12pt;
        }

        .font-small {
            font-size: 10pt;
        }

        .header-cell {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .amount-row {
            font-weight: bold;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 72pt;
            color: rgba(200, 0, 0, 0.15);
            font-weight: bold;
            z-index: -1;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Watermark for Provisional PO -->
        @if ($provisionalPO->status === 1)
            <div class="watermark">PROVISIONAL</div>
        @endif

        <table>
            <thead>
                <!-- Header Section -->
                <tr>
                    <td colspan="6" rowspan="3">
                        <span class="font-small">
                            <strong>Firm Name:</strong> {{ $buyerDetails['firm_name'] ?? 'N/A' }}<br><br>
                            @if (isset($statutoryDetails['firm_type']))
                                <strong>Firm Type:</strong>
                                @switch($statutoryDetails['firm_type'])
                                    @case(1)
                                        Sole Proprietor
                                    @break

                                    @case(2)
                                        Partnership
                                    @break

                                    @case(3)
                                        Co-Op Society
                                    @break

                                    @case(4)
                                        PLC
                                    @break

                                    @case(5)
                                        PPL
                                    @break

                                    @case(6)
                                        Farmer Cluster
                                    @break

                                    @default
                                        Other
                                @endswitch
                                <br>
                            @endif
                            @if (isset($statutoryDetails['gst_number']))
                                <strong>GST No:</strong> {{ $statutoryDetails['gst_number'] }}<br>
                            @endif
                            @if (isset($statutoryDetails['pan_number']))
                                <strong>PAN No:</strong> {{ $statutoryDetails['pan_number'] }}<br>
                            @endif
                        </span>
                    </td>
                    <td colspan="6" class="text-center">
                        <i><span class="font-large"><strong>{{ $provisionalPO->status === 1 ? 'PROVISIONAL' : '' }}
                                    PURCHASE ORDER</strong></span></i>
                    </td>
                </tr>

                <tr>
                    <td colspan="6">
                        <strong><i><span class="font-small">PO Number:
                                    {{ $provisionalPO->po_number }}</span></i></strong>
                    </td>
                </tr>

                <tr>
                    <td colspan="6">
                        <strong><i><span class="font-small">PO Date:
                                    {{ $provisionalPO->po_date->format('d-M-Y') }}</span></i></strong>
                    </td>
                </tr>

                <!-- Address Section -->
                <tr>
                    <td colspan="6">
                        <span class="font-medium"><strong>Billing Address:</strong></span><br>
                        <span class="font-small">
                            @if (isset($billingAddress['country']))
                                Country: {{ $billingAddress['country'] }}<br>
                            @endif
                            @if (isset($billingAddress['state']))
                                State: {{ $billingAddress['state'] }}<br>
                            @endif
                            @if (isset($billingAddress['city']))
                                City: {{ $billingAddress['city'] }}<br>
                            @endif
                            @if (isset($billingAddress['building']))
                                Building: {{ $billingAddress['building'] }}<br>
                            @endif
                            @if (isset($billingAddress['street']))
                                Street: {{ $billingAddress['street'] }}<br>
                            @endif
                            @if (isset($billingAddress['landmark']) && $billingAddress['landmark'])
                                Landmark: {{ $billingAddress['landmark'] }}<br>
                            @endif
                            @if (isset($billingAddress['address_line_1']))
                                Address Line 1: {{ $billingAddress['address_line_1'] }}<br>
                            @endif
                            @if (isset($billingAddress['address_line_2']) && $billingAddress['address_line_2'])
                                Address Line 2: {{ $billingAddress['address_line_2'] }}<br>
                            @endif
                            @if (isset($billingAddress['zip_code']))
                                Zip / Pin Code: {{ $billingAddress['zip_code'] }}<br>
                            @endif
                        </span>
                    </td>

                    <td colspan="6">
                        <span class="font-medium"><strong>Shipping Address:</strong></span><br>
                        <span class="font-small">
                            @if (isset($shippingAddress['country']))
                                Country: {{ $shippingAddress['country'] }}<br>
                            @endif
                            @if (isset($shippingAddress['state']))
                                State: {{ $shippingAddress['state'] }}<br>
                            @endif
                            @if (isset($shippingAddress['city']))
                                City: {{ $shippingAddress['city'] }}<br>
                            @endif
                            @if (isset($shippingAddress['building']))
                                Building: {{ $shippingAddress['building'] }}<br>
                            @endif
                            @if (isset($shippingAddress['street']))
                                Street: {{ $shippingAddress['street'] }}<br>
                            @endif
                            @if (isset($shippingAddress['landmark']) && $shippingAddress['landmark'])
                                Landmark: {{ $shippingAddress['landmark'] }}<br>
                            @endif
                            @if (isset($shippingAddress['address_line_1']))
                                Address Line 1: {{ $shippingAddress['address_line_1'] }}<br>
                            @endif
                            @if (isset($shippingAddress['address_line_2']) && $shippingAddress['address_line_2'])
                                Address Line 2: {{ $shippingAddress['address_line_2'] }}<br>
                            @endif
                            @if (isset($shippingAddress['zip_code']))
                                Zip / Pin Code: {{ $shippingAddress['zip_code'] }}<br>
                            @endif
                        </span>
                    </td>
                </tr>

                <!-- Items Table Header -->
                <tr class="header-cell">
                    <td class="text-center" style="width: 5%;"><span class="font-medium">Sr.No</span></td>
                    <td class="text-center" style="width: 15%;"><span class="font-medium">Supplier</span></td>
                    <td class="text-center" style="width: 20%;"><span class="font-medium">Inventory Details</span></td>
                    <td class="text-center" style="width: 15%;"><span class="font-medium">Product</span></td>
                    <td class="text-center" style="width: 8%;"><span class="font-medium">Quantity</span></td>
                    <td class="text-center" style="width: 8%;"><span class="font-medium">GST %</span></td>
                    <td class="text-center" style="width: 12%;"><span class="font-medium">Unit Rate (Rs.)</span></td>
                    <td class="text-center" style="width: 12%;"><span class="font-medium">Amount (Rs.)</span></td>
                </tr>
            </thead>

            <tbody>
                @php
                    $srNo = 1;
                    $grandTotal = 0;
                    $grandTax = 0;
                @endphp

                @foreach ($itemsByTrader as $traderId => $traderData)
                    @foreach ($traderData['items'] as $item)
                        <tr>
                            <td class="text-center">{{ $srNo++ }}</td>
                            <td class="text-center font-small">
                                Verified Seller
                            </td>
                            <td class="text-center font-small">{{ $item->inventory_display_name }}</td>
                            <td class="text-center font-small">
                                {{ $item->product_name }}<br>
                                <small>Code: {{ $item->product_code }}</small>
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-center">{{ number_format($item->tax_rate, 2) }}%</td>
                            <td class="text-right">Rs. {{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-right">Rs. {{ number_format($item->total, 2) }}</td>
                        </tr>

                        @php
                            $grandTotal += $item->subtotal;
                            $grandTax += $item->tax_amount;
                        @endphp
                    @endforeach

                    <!-- Trader Subtotal -->
                    <tr style="background-color: #f8f8f8;">
                        <td colspan="7" class="text-right font-small"><strong>Subtotal for
                                Verified Seller</strong></td>
                        <td class="text-right"><strong>Rs. {{ number_format($traderData['total'], 2) }}</strong>
                        </td>
                    </tr>
                @endforeach
            </tbody>

            <!-- Summary Section -->
            <tfoot>
                <tr>
                    <td colspan="6" rowspan="3" class="text-center">
                        <span class="font-small">
                            <strong>Important Note:</strong><br>
                            This is a PROVISIONAL Purchase Order.<br>
                            It will be converted to a CONFIRMED Purchase Order upon payment completion.<br>
                            Valid until:
                            {{ $provisionalPO->expires_at ? $provisionalPO->expires_at->format('d-M-Y H:i') : 'Same Day' }}<br>
                        </span>
                    </td>
                    <td class="text-right">
                        <span class="font-small">Total Before Tax</span>
                    </td>
                    <td class="text-right">
                        <span>Rs. {{ number_format($grandTotal, 2) }}</span>
                    </td>
                </tr>

                <tr>
                    <td class="text-right">
                        <span class="font-small">Tax Amount</span>
                    </td>
                    <td class="text-right">
                        <span>Rs. {{ number_format($grandTax, 2) }}</span>
                    </td>
                </tr>

                <tr>
                    <td class="text-right">
                        <span class="font-small"><strong>Total After Tax</strong></span>
                    </td>
                    <td class="text-right amount-row">
                        <strong><span>Rs. {{ number_format($provisionalPO->total_amount, 2) }}</span></strong>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td colspan="8" class="text-center font-small">
                        <br>
                        <strong>FarmTradeX Agricultural Commodity Trading Platform</strong><br>
                        Generated on: {{ $generatedAt->format('d-M-Y H:i:s') }}<br>
                        For queries, contact: support@farmtradex.com
                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- Terms and Conditions (Optional - for second page) -->
        <div class="page-break"></div>

        <h3 style="text-align: center; margin-top: 20px;">Terms and Conditions</h3>
        <div style="margin-top: 20px; font-size: 9pt; line-height: 1.6;">
            <ol style="padding-left: 20px;">
                <li>This Provisional Purchase Order is valid only for same-day payment.</li>
                <li>Upon payment confirmation, this will be converted to a Confirmed Purchase Order.</li>
                <li>All prices are inclusive of GST as mentioned.</li>
                <li>Delivery timelines will be communicated after order confirmation.</li>
                <li>Products will be dispatched directly from respective suppliers.</li>
                <li>Each supplier's items will be shipped separately.</li>
                <li>Any discrepancies must be reported within 24 hours of receipt.</li>
                <li>For cancellations or modifications, contact support before payment.</li>
                <li>Once payment is made, the order becomes non-cancellable.</li>
                <li>Quality certificates and product specifications will be provided by suppliers.</li>
            </ol>

            <div style="margin-top: 30px;">
                <strong>Buyer Details:</strong><br>
                Name: {{ $buyerDetails['name'] ?? $buyer->name }}<br>
                Contact: {{ $buyerDetails['contact'] ?? $buyer->mobile }}<br>
                Email: {{ $buyerDetails['email'] ?? $buyer->email }}<br>
            </div>

            <div style="margin-top: 30px;">
                <p style="text-align: center;">
                    <strong>This is a computer-generated document and does not require a signature.</strong>
                </p>
            </div>
        </div>
    </div>
</body>

</html>
