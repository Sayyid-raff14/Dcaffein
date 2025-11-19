<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt - Order #{{ $order->order_number }}</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 0;
        }
        body {
            font-family: 'Courier New', monospace;
            font-size: 10px;
            margin: 0;
            padding: 5mm;
            width: 70mm;
            line-height: 1.3;
        }
        .header {
            text-align: center;
            margin-bottom: 8px;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
        }
        .header h2 {
            margin: 0 0 3px 0;
            font-size: 16px;
            font-weight: bold;
        }
        .header p {
            margin: 1px 0;
            font-size: 9px;
        }
        .info-section {
            margin-bottom: 8px;
            font-size: 9px;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }
        .items-section {
            margin-bottom: 8px;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
        }
        .item-row {
            margin: 3px 0;
        }
        .item-name {
            font-weight: bold;
        }
        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 9px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-section {
            margin-top: 8px;
            font-size: 10px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        .grand-total {
            font-size: 12px;
            font-weight: bold;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 5px 0;
            margin: 8px 0;
        }
        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 9px;
            border-top: 1px dashed #000;
            padding-top: 8px;
        }
        .separator {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>D'Caffein</h2>
        <p>Jl. Otto Iskandar No. 12, Sukabumi</p>
        <p>Telp: (021) 1235-23456</p>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span>No. Order</span>
            <span>{{ $order->order_number }}</span>
        </div>
        <div class="info-row">
            <span>Tanggal</span>
            <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="info-row">
            <span>Kasir</span>
            <span>{{ $order->user->name ?? 'N/A' }}</span>
        </div>
        @if($order->table_number)
        <div class="info-row">
            <span>Meja</span>
            <span>{{ $order->table_number }}</span>
        </div>
        @endif
        @if($order->customer_name)
        <div class="info-row">
            <span>Customer</span>
            <span>{{ $order->customer_name }}</span>
        </div>
        @endif
    </div>

    <div class="items-section">
        @foreach($order->orderItems as $item)
        <div class="item-row">
            <div class="item-name">{{ $item->menu->name }}</div>
            <div class="item-detail">
                <span>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="total-section">
        <div class="total-row">
            <span>Subtotal</span>
            <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Metode Bayar</span>
            <span>{{ ucfirst($order->payment_method) }}</span>
        </div>
        <div class="total-row">
            <span>Bayar</span>
            <span>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
        </div>
        @if($order->paid_amount > $order->total_amount)
        <div class="total-row">
            <span>Kembali</span>
            <span>Rp {{ number_format($order->paid_amount - $order->total_amount, 0, ',', '.') }}</span>
        </div>
        @endif
        
        <div class="grand-total">
            <div class="total-row">
                <span><strong>TOTAL</strong></span>
                <span><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></span>
            </div>
        </div>
    </div>

    <div class="footer">
        <p><strong>Terima Kasih</strong></p>
        <p>Selamat Menikmati!</p>
    </div>
</body>
</html>
