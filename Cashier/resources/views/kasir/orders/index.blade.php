@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-receipt"></i> Orders</h1>
        <a href="{{ route('kasir.orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Order
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('kasir.orders.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">Filter by Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="ordered" {{ request('status') === 'ordered' ? 'selected' : '' }}>Ordered</option>
                        <option value="done" {{ request('status') === 'done' ? 'selected' : '' }}>Done</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                        <a href="{{ route('kasir.orders.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3">
        @forelse($orders as $order)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong>#{{ $order->order_number }}</strong>
                        <span class="badge 
                            @if($order->status === 'ordered') bg-warning
                            @elseif($order->status === 'done') bg-info
                            @else bg-success
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="card-body">
                        <p class="mb-1">
                            <i class="bi bi-person"></i> 
                            <strong>{{ $order->customer_name ?? 'Guest' }}</strong>
                        </p>
                        @if($order->table_number)
                            <p class="mb-1">
                                <i class="bi bi-table"></i> Table: {{ $order->table_number }}
                            </p>
                        @endif
                        <p class="mb-1">
                            <i class="bi bi-cart"></i> {{ $order->orderItems->count() }} items
                        </p>
                        <p class="mb-1">
                            <i class="bi bi-clock"></i> {{ $order->created_at->format('d M Y H:i') }}
                        </p>
                        <hr>
                        <h5 class="text-success mb-0">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</h5>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex gap-2">
                            <a href="{{ route('kasir.orders.show', $order) }}" class="btn btn-sm btn-info flex-fill">
                                <i class="bi bi-eye"></i> View
                            </a>
                            @if($order->status === 'done')
                                <a href="{{ route('kasir.payments.create', $order) }}" class="btn btn-sm btn-success flex-fill">
                                    <i class="bi bi-cash"></i> Pay
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> No orders found.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
