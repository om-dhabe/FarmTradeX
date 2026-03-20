<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3B82F6;
        }
        .header h1 {
            margin: 0;
            color: #3B82F6;
            font-size: 24px;
        }
        .metadata {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #F3F4F6;
            border-radius: 4px;
        }
        .metadata p {
            margin: 5px 0;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #E5E7EB;
            color: #1F2937;
            font-weight: bold;
            padding: 10px;
            text-align: left;
            border: 1px solid #D1D5DB;
        }
        td {
            padding: 8px;
            border: 1px solid #D1D5DB;
        }
        tr:nth-child(even) {
            background-color: #F9FAFB;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #6B7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
    </div>

    @if(!empty($metadata))
    <div class="metadata">
        @foreach($metadata as $key => $value)
            <p><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> {{ $value }}</p>
        @endforeach
    </div>
    @endif

    <table>
        <thead>
            <tr>
                @foreach($headers as $header)
                    <th>{{ ucfirst(str_replace('_', ' ', $header)) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
                <tr>
                    @foreach($headers as $header)
                        <td>{{ is_array($row) ? ($row[$header] ?? '') : ($row->$header ?? '') }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Generated on {{ date('d-m-Y H:i:s') }} | FarmTradeX Reports</p>
    </div>
</body>
</html>
