@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-receipt"></i> Order #{{ $order->order_number }}</h1>
        <a href="{{ route('kasir.orders.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->menu->name }}</strong>
                                            @if($item->notes)
                                                <br><small class="text-muted">Note: {{ $item->notes }}</small>
                                            @endif
                                        </td>
                                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th class="text-success">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Order Info</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Order Number:</strong><br>
                        #{{ $order->order_number }}
                    </p>
                    <p class="mb-2">
                        <strong>Customer:</strong><br>
                        {{ $order->customer_name ?? 'Guest' }}
                    </p>
                    @if($order->table_number)
                        <p class="mb-2">
                            <strong>Table:</strong><br>
                            {{ $order->table_number }}
                        </p>
                    @endif
                    <p class="mb-2">
                        <strong>Status:</strong><br>
                        <span class="badge 
                            @if($order->status === 'ordered') bg-warning
                            @elseif($order->status === 'done') bg-info
                            @else bg-success
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                    <p class="mb-2">
                        <strong>Created:</strong><br>
                        {{ $order->created_at->format('d M Y H:i') }}
                    </p>
                    <p class="mb-2">
                        <strong>Cashier:</strong><br>
                        {{ $order->user->name ?? 'N/A' }}
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-gear"></i> Actions</h5>
                </div>
                <div class="card-body">
                    @if($order->status === 'ordered')
                        <form action="{{ route('kasir.orders.update-status', $order) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="done">
                            <button type="submit" class="btn btn-info w-100">
                                <i class="bi bi-check-circle"></i> Mark as Done
                            </button>
                        </form>
                    @endif

                    @if($order->status === 'done')
                        <a href="{{ route('kasir.payments.create', $order) }}" class="btn btn-success w-100 mb-2">
                            <i class="bi bi-cash"></i> Process Payment
                        </a>
                    @endif

                    @if($order->status === 'paid')
                        <a href="{{ route('kasir.payments.receipt', $order) }}" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-file-text"></i> View Receipt
                        </a>
                        <a href="{{ route('kasir.payments.print', $order) }}" class="btn btn-danger w-100 mb-2">
                            <i class="bi bi-printer"></i> Print PDF
                        </a>
                    @endif

                    @if($order->status !== 'paid')
                        <form action="{{ route('kasir.orders.destroy', $order) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this order?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-trash"></i> Delete Order
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
