<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packing Slip - {{ $traderOrder->trader_order_number }}</title>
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
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 14px;
            color: #666;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            padding: 5px;
            background-color: #f0f0f0;
            border-left: 3px solid #333;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-box {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .info-box h3 {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #0066cc;
        }

        .info-box p {
            margin: 3px 0;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table thead {
            background-color: #f5f5f5;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            font-weight: bold;
            font-size: 11px;
        }

        table td {
            font-size: 11px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals {
            float: right;
            width: 300px;
            margin-top: 10px;
        }

        .totals table {
            margin-bottom: 0;
        }

        .totals table td {
            border: none;
            border-bottom: 1px solid #ddd;
            padding: 5px;
        }

        .totals table tr:last-child td {
            font-weight: bold;
            font-size: 13px;
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
        }

        .footer {
            clear: both;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .barcode {
            text-align: center;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
            font-size: 16px;
            letter-spacing: 2px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }

        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-btn:hover {
            background-color: #0052a3;
        }
    </style>
</head>

<body>
    <button class="print-btn no-print" onclick="window.print()">Print Packing Slip</button>

    <div class="header">
        <h1>PACKING SLIP</h1>
        <p>FarmTradeX Agricultural Trading Platform</p>
    </div>

    <div class="barcode">
        {{ $traderOrder->trader_order_number }}
    </div>

    <div class="info-grid">
        <!-- Seller Info -->
        <div class="info-box">
            <h3>FROM (SELLER)</h3>
            <p><strong>{{ $traderOrder->trader->business_name }}</strong></p>
            <p>{{ $traderOrder->trader->address_line_1 ?? '' }}</p>
            @if ($traderOrder->trader->address_line_2)
                <p>{{ $traderOrder->trader->address_line_2 }}</p>
            @endif
            <p>{{ $traderOrder->trader->city ?? '' }}, {{ $traderOrder->trader->state ?? '' }}
                {{ $traderOrder->trader->zip_code ?? '' }}</p>
            <p>Phone: {{ $traderOrder->trader->phone ?? 'N/A' }}</p>
            <p>Email: {{ $traderOrder->trader->email ?? 'N/A' }}</p>
        </div>

        <!-- Buyer Shipping Info -->
        <div class="info-box">
            <h3>TO (BUYER SHIPPING ADDRESS)</h3>
            <p><strong>{{ $traderOrder->buyer_details['business_name'] ?? 'N/A' }}</strong></p>
            <p>{{ $traderOrder->shipping_address['address_line_1'] ?? 'N/A' }}</p>
            @if (isset($traderOrder->shipping_address['address_line_2']) && $traderOrder->shipping_address['address_line_2'])
                <p>{{ $traderOrder->shipping_address['address_line_2'] }}</p>
            @endif
            <p>{{ $traderOrder->shipping_address['city'] ?? '' }}, {{ $traderOrder->shipping_address['state'] ?? '' }}
                {{ $traderOrder->shipping_address['zip_code'] ?? '' }}</p>
            <p>{{ $traderOrder->shipping_address['country'] ?? 'India' }}</p>
            <p>Contact: {{ $traderOrder->buyer_details['phone'] ?? 'N/A' }}</p>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Order Information</div>
        <table>
            <tr>
                <td width="25%"><strong>Trader Order #:</strong></td>
                <td width="25%">{{ $traderOrder->trader_order_number }}</td>
                <td width="25%"><strong>Parent Order #:</strong></td>
                <td width="25%">{{ $traderOrder->parentOrder->order_number }}</td>
            </tr>
            <tr>
                <td><strong>Order Date:</strong></td>
                <td>{{ $traderOrder->created_at->format('d M Y') }}</td>
                <td><strong>Fulfillment Status:</strong></td>
                <td>{{ ucfirst($traderOrder->fulfillment_status) }}</td>
            </tr>
            @if ($traderOrder->tracking_number)
                <tr>
                    <td><strong>Tracking Number:</strong></td>
                    <td>{{ $traderOrder->tracking_number }}</td>
                    <td><strong>Courier:</strong></td>
                    <td>{{ $traderOrder->courier_name }}</td>
                </tr>
            @endif
        </table>
    </div>

    <div class="section">
        <div class="section-title">Items to Ship</div>
        <table>
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="40%">Product Description</th>
                    <th width="15%">Inventory/Variant</th>
                    <th width="10%" class="text-center">Qty</th>
                    <th width="15%" class="text-right">Unit Price</th>
                    <th width="15%" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($traderOrder->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->product_name }}</strong>
                            @if ($item->product && $item->product->sku)
                                <br><small>SKU: {{ $item->product->sku }}</small>
                            @endif
                        </td>
                        <td>{{ $item->inventory_display_name }}</td>
                        <td class="text-center"><strong>{{ $item->quantity }}</strong></td>
                        <td class="text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-right">₹{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="totals">
        <table>
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">₹{{ number_format($traderOrder->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td>Tax Amount:</td>
                <td class="text-right">₹{{ number_format($traderOrder->tax_amount, 2) }}</td>
            </tr>
            <tr>
                <td>TOTAL:</td>
                <td class="text-right">₹{{ number_format($traderOrder->total_amount, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p><strong>FarmTradeX Agricultural Trading Platform</strong></p>
        <p>This is a computer-generated packing slip and does not require a signature.</p>
        <p>For any queries, please contact FarmTradeX Support.</p>
        <p style="margin-top: 10px;">Generated on: {{ now()->format('d M Y, h:i A') }}</p>
    </div>

    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>

</html>
