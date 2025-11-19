@extends('layouts.app')

@section('title', 'Receipt')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="text-center mb-3">
                <a href="{{ route('kasir.payments.print', $order) }}" class="btn btn-danger">
                    <i class="bi bi-printer"></i> Print PDF
                </a>
                <a href="{{ route('kasir.orders.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Orders
                </a>
            </div>

            <div class="card" id="receipt">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h2><i class="bi bi-cup-hot"></i> D'Caffein</h2>
                        <p class="mb-0">Jl. Otto Iskandar No. 12, Sukabumi</p>
                        <p class="mb-0">Telp: (021) 1235-23456</p>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <div class="row">
                            <div class="col-6">
                                <strong>Order #:</strong>
                            </div>
                            <div class="col-6 text-end">
                                {{ $order->order_number }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <strong>Date:</strong>
                            </div>
                            <div class="col-6 text-end">
                                {{ $order->created_at->format('d M Y H:i') }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <strong>Customer:</strong>
                            </div>
                            <div class="col-6 text-end">
                                {{ $order->customer_name ?? 'Guest' }}
                            </div>
                        </div>
                        @if($order->table_number)
                            <div class="row">
                                <div class="col-6">
                                    <strong>Table:</strong>
                                </div>
                                <div class="col-6 text-end">
                                    {{ $order->table_number }}
                                </div>
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-6">
                                <strong>Cashier:</strong>
                            </div>
                            <div class="col-6 text-end">
                                {{ $order->user->name ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <hr>

                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->menu->name }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <hr>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Subtotal:</strong>
                        </div>
                        <div class="col-6 text-end">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Payment Method:</strong>
                        </div>
                        <div class="col-6 text-end">
                            {{ ucfirst($order->payment_method) }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Paid:</strong>
                        </div>
                        <div class="col-6 text-end">
                            Rp {{ number_format($order->paid_amount, 0, ',', '.') }}
                        </div>
                    </div>

                    @if($order->paid_amount > $order->total_amount)
                        <div class="row mb-2">
                            <div class="col-6">
                                <strong>Change:</strong>
                            </div>
                            <div class="col-6 text-end">
                                Rp {{ number_format($order->paid_amount - $order->total_amount, 0, ',', '.') }}
                            </div>
                        </div>
                    @endif

                    <hr>

                    <div class="row">
                        <div class="col-6">
                            <h5>TOTAL:</h5>
                        </div>
                        <div class="col-6 text-end">
                            <h5 class="text-success">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</h5>
                        </div>
                    </div>

                    <hr>

                    <div class="text-center">
                        <p class="mb-1"><strong>Thank You!</strong></p>
                        <p class="mb-0 text-muted small">Please come again</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
