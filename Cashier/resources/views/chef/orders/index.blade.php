@extends('layouts.app')

@section('title', 'Orders - Chef')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-receipt"></i> Orders</h1>
        <div class="badge bg-primary fs-6">Chef View</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('chef.orders.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">Filter by Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Ordered & Done</option>
                        <option value="ordered" {{ request('status') === 'ordered' ? 'selected' : '' }}>Ordered (Pending)</option>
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
                        <a href="{{ route('chef.orders.index') }}" class="btn btn-secondary">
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
                <div class="card h-100 {{ $order->status === 'ordered' ? 'border-warning' : '' }}">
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
                        <div class="mb-2">
                            <strong>Items:</strong>
                            <ul class="mb-0 mt-1">
                                @foreach($order->orderItems as $item)
                                    <li>{{ $item->quantity }}x {{ $item->menu->name }}
                                        @if($item->notes)
                                            <br><small class="text-muted">Note: {{ $item->notes }}</small>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex gap-2">
                            <a href="{{ route('chef.orders.show', $order) }}" class="btn btn-sm btn-info flex-fill">
                                <i class="bi bi-eye"></i> View
                            </a>
                            @if($order->status === 'ordered')
                                <form action="{{ route('chef.orders.update-status', $order) }}" method="POST" class="flex-fill">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="done">
                                    <button type="submit" class="btn btn-sm btn-success w-100">
                                        <i class="bi bi-check-circle"></i> Done
                                    </button>
                                </form>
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
