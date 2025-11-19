@extends('layouts.app')

@section('title', 'New Order')

@section('content')
<div class="container">
    <h1 class="mb-4"><i class="bi bi-plus-circle"></i> New Order</h1>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('kasir.orders.store') }}" method="POST" id="orderForm">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-cup-hot"></i> Select Menu Items</h5>
                    </div>
                    <div class="card-body">
                        @foreach($menus as $categoryName => $categoryMenus)
                            <h6 class="text-primary mb-3">{{ $categoryName }}</h6>
                            <div class="row g-3 mb-4">
                                @foreach($categoryMenus as $menu)
                                    <div class="col-md-6">
                                        <div class="card menu-item" data-id="{{ $menu->id }}" 
                                             data-name="{{ $menu->name }}" data-price="{{ $menu->price }}">
                                            <div class="card-body p-3">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-1">{{ $menu->name }}</h6>
                                                        <p class="text-success mb-0">
                                                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                                                        </p>
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-primary add-item">
                                                        <i class="bi bi-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-cart"></i> Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Customer Name</label>
                            <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                                   id="customer_name" name="customer_name" value="{{ old('customer_name') }}">
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="table_number" class="form-label">Table Number</label>
                            <input type="text" class="form-control @error('table_number') is-invalid @enderror" 
                                   id="table_number" name="table_number" value="{{ old('table_number') }}">
                            @error('table_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <div id="orderItems">
                            <p class="text-muted text-center">No items added yet</p>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <strong>Total:</strong>
                            <h4 class="text-success mb-0" id="totalAmount">Rp 0</h4>
                        </div>

                        <button type="submit" class="btn btn-success w-100" id="submitBtn" disabled>
                            <i class="bi bi-check-circle"></i> Create Order
                        </button>
                        <a href="{{ route('kasir.orders.index') }}" class="btn btn-secondary w-100 mt-2">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
let orderItems = [];

document.querySelectorAll('.add-item').forEach(btn => {
    btn.addEventListener('click', function() {
        const card = this.closest('.menu-item');
        const menuId = card.dataset.id;
        const menuName = card.dataset.name;
        const menuPrice = parseFloat(card.dataset.price);

        // Check if item already exists
        const existingItem = orderItems.find(item => item.menu_id === menuId);
        
        if (existingItem) {
            existingItem.quantity++;
        } else {
            orderItems.push({
                menu_id: menuId,
                name: menuName,
                price: menuPrice,
                quantity: 1,
                notes: ''
            });
        }

        updateOrderSummary();
    });
});

function updateOrderSummary() {
    const container = document.getElementById('orderItems');
    const submitBtn = document.getElementById('submitBtn');
    
    if (orderItems.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">No items added yet</p>';
        submitBtn.disabled = true;
        document.getElementById('totalAmount').textContent = 'Rp 0';
        return;
    }

    submitBtn.disabled = false;
    
    let html = '';
    let total = 0;

    orderItems.forEach((item, index) => {
        const subtotal = item.price * item.quantity;
        total += subtotal;

        html += `
            <div class="mb-3 p-2 border rounded">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <strong>${item.name}</strong>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeItem(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="decreaseQty(${index})">-</button>
                    <input type="number" class="form-control form-control-sm text-center" style="width: 60px;" 
                           value="${item.quantity}" readonly>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="increaseQty(${index})">+</button>
                </div>
                <small class="text-muted">Rp ${formatNumber(item.price)} x ${item.quantity} = Rp ${formatNumber(subtotal)}</small>
                <input type="hidden" name="items[${index}][menu_id]" value="${item.menu_id}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
                <input type="hidden" name="items[${index}][notes]" value="${item.notes}">
            </div>
        `;
    });

    container.innerHTML = html;
    document.getElementById('totalAmount').textContent = 'Rp ' + formatNumber(total);
}

function increaseQty(index) {
    orderItems[index].quantity++;
    updateOrderSummary();
}

function decreaseQty(index) {
    if (orderItems[index].quantity > 1) {
        orderItems[index].quantity--;
        updateOrderSummary();
    }
}

function removeItem(index) {
    orderItems.splice(index, 1);
    updateOrderSummary();
}

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
@endpush
@endsection
