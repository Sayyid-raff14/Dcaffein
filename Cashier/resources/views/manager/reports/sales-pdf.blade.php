<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sales Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .summary-box {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }
        .summary-box table {
            width: 100%;
        }
        .summary-box td {
            padding: 5px 0;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .data-table th,
        .data-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .data-table th {
            background-color: #343a40;
            color: white;
        }
        .data-table tfoot {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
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
        <h1>D'Caffein</h1>
        <h2>Sales Report</h2>
        <p>Period: {{ $startDate }} to {{ $endDate }}</p>
        <p>Generated: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <div class="summary-box">
        <h3 style="margin-top: 0;">Summary</h3>
        <table>
            <tr>
                <td width="50%"><strong>Total Orders:</strong></td>
                <td>{{ $summary['total_orders'] }}</td>
            </tr>
            <tr>
                <td><strong>Total Revenue:</strong></td>
                <td>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Average Order Value:</strong></td>
                <td>Rp {{ number_format($summary['average_order'], 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <h3>Order Details</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="15%">Order #</th>
                <th width="20%">Date</th>
                <th width="20%">Customer</th>
                <th width="10%">Items</th>
                <th width="15%">Cashier</th>
                <th width="20%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>#{{ $order->order_number }}</td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $order->customer_name ?? 'Guest' }}</td>
                    <td class="text-center">{{ $order->orderItems->count() }}</td>
                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                    <td class="text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No orders found in this period.</td>
                </tr>
            @endforelse
        </tbody>
        @if($orders->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right">TOTAL:</td>
                    <td class="text-right">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>This is a computer-generated report from D'Caffein Management System</p>
    </div>
</body>
</html>
