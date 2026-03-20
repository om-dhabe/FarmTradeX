<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Payment Receipt - {{ $receipt->receipt_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3e50;
        }

        .receipt-info {
            margin-bottom: 20px;
        }

        .receipt-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .receipt-info td {
            padding: 5px;
        }

        .receipt-info .label {
            font-weight: bold;
            width: 40%;
        }

        .amount-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .amount-table th,
        .amount-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .amount-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .amount-table .total-row {
            background-color: #e3f2fd;
            font-weight: bold;
            font-size: 14px;
        }

        .amount-table .text-right {
            text-align: right;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
        }

        .status-verified {
            background-color: #d4edda;
            color: #155724;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>PAYMENT RECEIPT</h1>
        <p>FarmTradeX Platform</p>
    </div>

    <div class="receipt-info">
        <table>
            <tr>
                <td class="label">Receipt Number:</td>
                <td><strong>{{ $receipt->receipt_number }}</strong></td>
                <td class="label">Receipt Date:</td>
                <td>{{ $receipt->receipt_date->format('d M Y') }}</td>
            </tr>
            <tr>
                <td class="label">Order Number:</td>
                <td>{{ $receipt->order ? $receipt->order->order_number : 'N/A' }}</td>
                <td class="label">PO Number:</td>
                <td>{{ $receipt->provisionalPo ? $receipt->provisionalPo->po_number : 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Payment Mode:</td>
                <td>{{ strtoupper(str_replace('_', ' ', $receipt->payment_mode)) }}</td>
                <td class="label">Reference Number:</td>
                <td><strong>{{ $receipt->reference_number }}</strong></td>
            </tr>
            @if ($receipt->bank_name)
                <tr>
                    <td class="label">Bank Name:</td>
                    <td>{{ $receipt->bank_name }}</td>
                    <td class="label">Instrument Date:</td>
                    <td>{{ $receipt->instrument_date ? $receipt->instrument_date->format('d M Y') : 'N/A' }}</td>
                </tr>
            @endif
            <tr>
                <td class="label">Status:</td>
                <td colspan="3">
                    <span
                        class="status-badge status-{{ $receipt->isVerified() ? 'verified' : ($receipt->isPending() ? 'pending' : 'rejected') }}">
                        {{ $receipt->statusLabel }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <table class="amount-table">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Order Subtotal</td>
                <td class="text-right">INR {{ number_format($receipt->order_subtotal, 2) }}</td>
            </tr>

            <tr class="total-row">
                <td>Amount Received</td>
                <td class="text-right">INR {{ number_format($receipt->received_amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    @if ($receipt->remarks)
        <div style="margin-top: 20px; padding: 10px; background-color: #f8f9fa; border-left: 4px solid #007bff;">
            <strong>Remarks:</strong> {{ $receipt->remarks }}
        </div>
    @endif

    @if ($receipt->verification_remarks)
        <div
            style="margin-top: 20px; padding: 10px; background-color: {{ $receipt->isVerified() ? '#d4edda' : '#f8d7da' }}; border-left: 4px solid {{ $receipt->isVerified() ? '#28a745' : '#dc3545' }};">
            <strong>Verification Remarks:</strong> {{ $receipt->verification_remarks }}
        </div>
    @endif

    @if ($receipt->verified_at)
        <div style="margin-top: 20px; font-size: 10px; color: #666;">
            <p><strong>Verified On:</strong> {{ $receipt->verified_at->format('d M Y H:i:s') }}</p>
        </div>
    @endif

    <div class="footer">
        <p>This is a computer-generated receipt and does not require a signature.</p>
        <p>Generated on: {{ now()->format('d M Y H:i:s') }}</p>
        <p>&copy; {{ date('Y') }} FarmTradeX Platform. All rights reserved.</p>
    </div>
</body>

</html>
