<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Financial Report</title>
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
        .payment-methods {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .payment-method {
            display: table-cell;
            width: 33.33%;
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
            background-color: #f8f9fa;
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
        <h2>Financial Report</h2>
        <p>Period: {{ $startDate }} to {{ $endDate }}</p>
        <p>Generated: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <div class="summary-box">
        <h3 style="margin-top: 0;">Summary</h3>
        <table>
            <tr>
                <td width="50%"><strong>Total Transactions:</strong></td>
                <td>{{ $summary['total_transactions'] }}</td>
            </tr>
            <tr>
                <td><strong>Total Amount:</strong></td>
                <td>Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <h3>Payment Methods Breakdown</h3>
    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 33.33%; padding: 10px; text-align: center; border: 1px solid #ddd; background-color: #f8f9fa;">
                <strong>Cash</strong><br>
                Rp {{ number_format($summary['cash_payments'], 0, ',', '.') }}
            </td>
            <td style="width: 33.33%; padding: 10px; text-align: center; border: 1px solid #ddd; background-color: #f8f9fa;">
                <strong>Card</strong><br>
                Rp {{ number_format($summary['card_payments'], 0, ',', '.') }}
            </td>
            <td style="width: 33.33%; padding: 10px; text-align: center; border: 1px solid #ddd; background-color: #f8f9fa;">
                <strong>QRIS</strong><br>
                Rp {{ number_format($summary['qris_payments'], 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <h3>Transaction Details</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="20%">Date</th>
                <th width="15%">Order #</th>
                <th width="25%">Customer</th>
                <th width="20%">Payment Method</th>
                <th width="20%" class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date->format('d M Y H:i') }}</td>
                    <td>#{{ $payment->order->order_number }}</td>
                    <td>{{ $payment->order->customer_name ?? 'Guest' }}</td>
                    <td class="text-center">{{ ucfirst($payment->payment_method) }}</td>
                    <td class="text-right">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No payments found in this period.</td>
                </tr>
            @endforelse
        </tbody>
        @if($payments->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="4" class="text-right">TOTAL:</td>
                    <td class="text-right">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>This is a computer-generated report from D'Caffein Management System</p>
    </div>
</body>
</html>
