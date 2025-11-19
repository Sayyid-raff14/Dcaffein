@extends('layouts.app')

@section('title', 'Order Details - Chef')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-receipt"></i> Order #{{ $order->order_number }}</h1>
        <a href="{{ route('chef.orders.index') }}" class="btn btn-secondary">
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
                                    <th>Qty</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->menu->name }}</strong>
                                        </td>
                                        <td><span class="badge bg-primary">{{ $item->quantity }}x</span></td>
                                        <td>
                                            @if($item->notes)
                                                <span class="text-danger">
                                                    <i class="bi bi-exclamation-circle"></i> {{ $item->notes }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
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
                        <form action="{{ route('chef.orders.update-status', $order) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="done">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle"></i> Mark as Done
                            </button>
                        </form>
                    @elseif($order->status === 'done')
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle"></i> Order is ready. Waiting for payment.
                        </div>
                    @else
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle"></i> Order has been paid.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
