<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'FarmTradeX')</title>
    <style>
        /* Reset styles */
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            color: #374151;
            background-color: #f3f4f6;
        }
        
        table {
            border-collapse: collapse;
            width: 100%;
        }
        
        img {
            border: 0;
            outline: none;
            text-decoration: none;
            display: block;
        }
        
        /* Container */
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        
        /* Header */
        .email-header {
            background-color: #10B981;
            padding: 30px 40px;
            text-align: center;
        }
        
        .email-header img {
            max-width: 180px;
            height: auto;
            margin: 0 auto;
        }
        
        .email-header h1 {
            color: #ffffff;
            font-size: 24px;
            margin: 15px 0 0 0;
            font-weight: 600;
        }
        
        /* Body */
        .email-body {
            padding: 40px;
        }
        
        .email-body h2 {
            color: #111827;
            font-size: 20px;
            margin: 0 0 20px 0;
            font-weight: 600;
        }
        
        .email-body p {
            margin: 0 0 15px 0;
            color: #4B5563;
        }
        
        /* Button */
        .email-button {
            display: inline-block;
            padding: 14px 32px;
            background-color: #10B981;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 20px 0;
            text-align: center;
        }
        
        .email-button:hover {
            background-color: #059669;
        }
        
        /* Table */
        .email-table {
            width: 100%;
            margin: 20px 0;
            border: 1px solid #E5E7EB;
            border-radius: 6px;
            overflow: hidden;
        }
        
        .email-table th {
            background-color: #F9FAFB;
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: #111827;
            border-bottom: 1px solid #E5E7EB;
        }
        
        .email-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #E5E7EB;
            color: #4B5563;
        }
        
        .email-table tr:last-child td {
            border-bottom: none;
        }
        
        /* Info box */
        .info-box {
            background-color: #EFF6FF;
            border-left: 4px solid #3B82F6;
            padding: 16px;
            margin: 20px 0;
            border-radius: 4px;
        }
        
        .success-box {
            background-color: #ECFDF5;
            border-left: 4px solid #10B981;
            padding: 16px;
            margin: 20px 0;
            border-radius: 4px;
        }
        
        .warning-box {
            background-color: #FEF3C7;
            border-left: 4px solid #F59E0B;
            padding: 16px;
            margin: 20px 0;
            border-radius: 4px;
        }
        
        .error-box {
            background-color: #FEE2E2;
            border-left: 4px solid #EF4444;
            padding: 16px;
            margin: 20px 0;
            border-radius: 4px;
        }
        
        /* Footer */
        .email-footer {
            background-color: #F9FAFB;
            padding: 30px 40px;
            text-align: center;
            border-top: 1px solid #E5E7EB;
        }
        
        .email-footer p {
            margin: 5px 0;
            font-size: 14px;
            color: #6B7280;
        }
        
        .email-footer a {
            color: #10B981;
            text-decoration: none;
        }
        
        /* Responsive */
        @media only screen and (max-width: 600px) {
            .email-header,
            .email-body,
            .email-footer {
                padding: 20px !important;
            }
            
            .email-button {
                display: block;
                width: 100%;
            }
            
            .email-table th,
            .email-table td {
                padding: 8px !important;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f3f4f6; padding: 20px 0;">
        <tr>
            <td align="center">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" class="email-container">
                    <!-- Header -->
                    <tr>
                        <td class="email-header">
                            <img src="{{ asset('images/logo.png') }}" alt="FarmTradeX" style="max-width: 180px;">
                            @if(isset($headerTitle))
                            <h1>{{ $headerTitle }}</h1>
                            @endif
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td class="email-body">
                            @yield('content')
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td class="email-footer">
                            <p><strong>FarmTradeX</strong></p>
                            <p>Your trusted agricultural marketplace</p>
                            <p>
                                <a href="{{ config('app.url') }}">Visit Website</a> | 
                                <a href="{{ config('app.url') }}/contact">Contact Support</a>
                            </p>
                            <p style="margin-top: 15px; font-size: 12px;">
                                © {{ date('Y') }} FarmTradeX. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
