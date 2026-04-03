<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt - {{ $package->tracking_code }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
            margin: -20px -20px 20px -20px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
            display: block;
        }
        .content {
            padding: 20px;
        }
        .title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #1E3A8A;
            margin-bottom: 30px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table th,
        .info-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .info-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #1E3A8A;
            width: 40%;
        }
        .info-table td {
            font-weight: 500;
        }
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .status-registered { background: #e5e7eb; color: #374151; }
        .status-approved { background: #dbeafe; color: #1d4ed8; }
        .status-transit { background: #bfdbfe; color: #1e40af; }
        .status-held { background: #fecaca; color: #991b1b; }
        .status-pickup { background: #fef3c7; color: #92400e; }
        .status-delivered { background: #bbf7d0; color: #166534; }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #1E3A8A;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <svg class="logo" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M30 85L60 35L90 85H75L60 55L45 85H30Z" fill="white"/>
            <rect x="25" y="85" width="70" height="10" rx="2" fill="white"/>
            <circle cx="40" cy="70" r="6" fill="#F97316"/>
            <circle cx="60" cy="70" r="6" fill="#F97316"/>
            <circle cx="80" cy="70" r="6" fill="#F97316"/>
        </svg>
        <h1>XP CARGOES</h1>
        <p>Fast. Easy. Convenient.</p>
    </div>

    <div class="content">
        <div class="title">SHIPMENT RECEIPT</div>

        <table class="info-table">
            <tr>
                <th>Tracking Code</th>
                <td>{{ $package->tracking_code }}</td>
            </tr>
            <tr>
                <th>Height</th>
                <td>{{ $package->height }} cm</td>
            </tr>
            <tr>
                <th>Width</th>
                <td>{{ $package->width }} cm</td>
            </tr>
            <tr>
                <th>Length</th>
                <td>{{ $package->length }} cm</td>
            </tr>
            <tr>
                <th>Type of Goods</th>
                <td>{{ $package->type_of_goods }}</td>
            </tr>
            <tr>
                <th>Origin Location</th>
                <td>{{ $package->origin_location }}</td>
            </tr>
            <tr>
                <th>Delivery Mode</th>
                <td>{{ $package->delivery_mode }}</td>
            </tr>
            <tr>
                <th>Amount Paid</th>
                <td>${{ number_format($package->fees_paid, 2) }}</td>
            </tr>
            <tr>
                <th>Shipment Status</th>
                <td>
                    <span class="status 
                        @if($package->status === 'Delivered') status-delivered
                        @elseif($package->status === 'In Transit') status-transit
                        @elseif($package->status === 'Held') status-held
                        @elseif($package->status === 'Ready for Pickup') status-pickup
                        @elseif($package->status === 'Approved by Courier') status-approved
                        @else status-registered
                        @endif">
                        {{ $package->status }}
                    </span>
                </td>
            </tr>
        </table>

        <div class="footer">
            <p>This is a computer-generated receipt. No signature required.</p>
            <p>Generated on {{ now()->format('M d, Y - h:i A') }}</p>
            <p>XP Cargoes - Trusted by businesses worldwide</p>
        </div>
    </div>
</body>
</html>