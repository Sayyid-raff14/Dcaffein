@extends('layouts.app')

@section('title', 'D\'Caffein - Menu')

@push('styles')
<style>
    .order-summary {
        position: fixed;
        top: 80px;
        right: 20px;
        width: 320px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        z-index: 1000;
        max-height: calc(100vh - 120px);
        overflow-y: auto;
    }
    .menu-item-quantity {
        width: 80px;
        display: inline-block;
    }
    .order-item {
        border-bottom: 1px solid #eee;
        padding: 10px 0;
    }
    .order-item:last-child {
        border-bottom: none;
    }
</style>
@endpush

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
    <div class="container">
        <!-- Order Summary Sidebar -->
        <div class="order-summary p-3 d-none" id="orderSummary">
            <h5 class="mb-3"><i class="bi bi-cart-check"></i> Pesanan Anda</h5>
            <div id="orderItems">
                <!-- Order items will be added here dynamically -->
                <p class="text-muted text-center my-3">Belum ada pesanan</p>
            </div>
            <hr>
            <div class="d-flex justify-content-between fw-bold mb-3">
                <span>Total:</span>
                <span id="orderTotal">Rp 0</span>
            </div>
            <form id="orderForm" action="{{ route('guest.orders.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="customer_name" class="form-label">Nama Pemesan</label>
                    <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                </div>
                <div class="mb-3">
                    <label for="table_number" class="form-label">Nomor Meja</label>
                    <input type="text" class="form-control" id="table_number" name="table_number" required>
                </div>
                <input type="hidden" name="order_items" id="orderItemsInput">
                <button type="submit" class="btn btn-primary w-100" id="submitOrderBtn">Pesan Sekarang</button>
            </form>
        </div>

        <!-- Hero Section -->
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold">
                <i class="bi bi-cup-hot text-warning"></i> Welcome to D'Caffein
            </h1>
            <p class="text-muted mb-1">
                <i class="bi bi-geo-alt-fill text-danger"></i> Jl. Otto Iskandar No. 12, Sukabumi
            </p>
            <p class="text-muted mb-3">
                <i class="bi bi-telephone-fill text-primary"></i> Telp: (021) 1235-23456
            </p>
            <p class="lead text-muted">Nikmati berbagai pilihan menu kopi, makanan, dan cemilan terbaik kami</p>
            <button class="btn btn-primary" id="viewOrderBtn">
                <i class="bi bi-cart"></i> Lihat Pesanan (<span id="cartCount">0</span>)
            </button>
        </div>

    <!-- Menu Categories -->
    @foreach($categories as $category)
        @if($category->menus->count() > 0)
            <div class="mb-5">
                <div class="d-flex align-items-center mb-3">
                    <h2 class="mb-0">
                        @if($category->type === 'minuman')
                            <i class="bi bi-cup-straw text-primary"></i>
                        @elseif($category->type === 'makanan')
                            <i class="bi bi-egg-fried text-danger"></i>
                        @else
                            <i class="bi bi-basket text-success"></i>
                        @endif
                        {{ $category->name }}
                    </h2>
                    <span class="badge bg-secondary ms-2">{{ $category->type }}</span>
                </div>
                
                <div class="row g-4">
                    @foreach($category->menus as $menu)
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100 shadow-sm">
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top" alt="{{ $menu->name }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $menu->name }}</h5>
                                    @if($menu->description)
                                        <p class="card-text text-muted small">{{ Str::limit($menu->description, 60) }}</p>
                                    @endif
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="h5 mb-0 text-success">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                        @if($menu->is_available)
                                            <div class="input-group input-group-sm" style="width: 120px;">
                                                <button type="button" class="btn btn-outline-secondary minus-btn" data-menu-id="{{ $menu->id }}">-</button>
                                                <input type="number" class="form-control text-center quantity-input" 
                                                       data-menu-id="{{ $menu->id }}" 
                                                       data-price="{{ $menu->price }}"
                                                       data-name="{{ $menu->name }}"
                                                       value="0" min="0" max="20">
                                                <button type="button" class="btn btn-outline-primary plus-btn" data-menu-id="{{ $menu->id }}">+</button>
                                            </div>
                                        @else
                                            <span class="badge bg-danger">Habis</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach

    @if($categories->sum(fn($c) => $c->menus->count()) === 0)
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle"></i> Belum ada menu tersedia saat ini.
        </div>
    @endif
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const orderSummary = document.getElementById('orderSummary');
        const viewOrderBtn = document.getElementById('viewOrderBtn');
        const orderItems = document.getElementById('orderItems');
        const orderTotal = document.getElementById('orderTotal');
        const cartCount = document.getElementById('cartCount');
        const orderForm = document.getElementById('orderForm');
        const orderItemsInput = document.getElementById('orderItemsInput');
        
        let cart = [];
        
        // Tampilkan/sembunyikan order summary
        viewOrderBtn.addEventListener('click', function() {
            orderSummary.classList.toggle('d-none');
        });
        
        // Handle plus button click
        document.querySelectorAll('.plus-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.previousElementSibling;
                input.stepUp();
                updateCart(parseInt(input.dataset.menuId), parseInt(input.value), input.dataset.name, parseFloat(input.dataset.price));
                updateCartUI();
            });
        });
        
        // Handle minus button click
        document.querySelectorAll('.minus-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.nextElementSibling;
                input.stepDown();
                updateCart(parseInt(input.dataset.menuId), parseInt(input.value), input.dataset.name, parseFloat(input.dataset.price));
                updateCartUI();
            });
        });
        
        // Handle quantity input change
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                updateCart(parseInt(this.dataset.menuId), parseInt(this.value), this.dataset.name, parseFloat(this.dataset.price));
                updateCartUI();
            });
        });
        
        // Update cart data
        function updateCart(menuId, quantity, name, price) {
            if (quantity <= 0) {
                // Remove item if quantity is 0 or less
                cart = cart.filter(item => item.menuId !== menuId);
            } else {
                // Check if item already exists in cart
                const existingItem = cart.find(item => item.menuId === menuId);
                
                if (existingItem) {
                    // Update quantity if item exists
                    existingItem.quantity = quantity;
                } else {
                    // Add new item to cart
                    cart.push({
                        menuId,
                        name,
                        price,
                        quantity
                    });
                }
            }
            
            // Update cart count
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            cartCount.textContent = totalItems;
            
            // Show/hide order summary if cart is not empty
            if (totalItems > 0) {
                orderSummary.classList.remove('d-none');
            }
        }
        
        // Update cart UI
        function updateCartUI() {
            // Clear current items
            orderItems.innerHTML = '';
            
            if (cart.length === 0) {
                orderItems.innerHTML = '<p class="text-muted text-center my-3">Belum ada pesanan</p>';
                orderTotal.textContent = 'Rp 0';
                return;
            }
            
            let total = 0;
            const orderItemsData = [];
            
            // Add each item to the order summary
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                
                const itemElement = document.createElement('div');
                itemElement.className = 'order-item';
                itemElement.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">${item.name}</h6>
                            <small class="text-muted">Rp ${item.price.toLocaleString('id-ID')} x ${item.quantity}</small>
                        </div>
                        <span class="fw-bold">Rp ${itemTotal.toLocaleString('id-ID')}</span>
                    </div>
                `;
                orderItems.appendChild(itemElement);
                
                // Add to order items data for form submission
                orderItemsData.push({
                    menu_id: item.menuId,
                    quantity: item.quantity,
                    price: item.price
                });
            });
            
            // Update total
            orderTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;
            
            // Update hidden input with order items
            orderItemsInput.value = JSON.stringify(orderItemsData);
        }
        
        // Handle form submission
        orderForm.addEventListener('submit', function(e) {
            if (cart.length === 0) {
                e.preventDefault();
                alert('Silakan tambahkan setidaknya satu item ke pesanan Anda');
                return false;
            }
            
            // Validate customer name and table number
            const customerName = document.getElementById('customer_name').value.trim();
            const tableNumber = document.getElementById('table_number').value.trim();
            
            if (!customerName) {
                e.preventDefault();
                alert('Silakan masukkan nama pemesan');
                return false;
            }
            
            if (!tableNumber) {
                e.preventDefault();
                alert('Silakan masukkan nomor meja');
                return false;
            }
            
            // Form will submit normally
            return true;
        });
    });
</script>
@endpush

@endsection
