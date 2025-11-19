@extends('layouts.app')

@section('title', 'Process Payment')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="mb-4"><i class="bi bi-cash"></i> Process Payment</h1>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Order #{{ $order->order_number }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>{{ $item->menu->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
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

            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-credit-card"></i> Payment Details</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('kasir.payments.store', $order) }}" method="POST" id="paymentForm">
                        @csrf

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method *</label>
                            <select class="form-select @error('payment_method') is-invalid @enderror" 
                                    id="payment_method" name="payment_method" required>
                                <option value="">-- Select Payment Method --</option>
                                <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                                <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="paid_amount" class="form-label">Amount Paid *</label>
                            <input type="number" class="form-control @error('paid_amount') is-invalid @enderror" 
                                   id="paid_amount" name="paid_amount" 
                                   value="{{ old('paid_amount', $order->total_amount) }}" 
                                   min="{{ $order->total_amount }}" step="1000" required>
                            <small class="text-muted">Minimum: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</small>
                            @error('paid_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info" id="changeInfo" style="display: none;">
                            <strong>Change:</strong> <span id="changeAmount">Rp 0</span>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success flex-fill">
                                <i class="bi bi-check-circle"></i> Process Payment
                            </button>
                            <a href="{{ route('kasir.orders.show', $order) }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const totalAmount = {{ $order->total_amount }};
const paidAmountInput = document.getElementById('paid_amount');
const changeInfo = document.getElementById('changeInfo');
const changeAmount = document.getElementById('changeAmount');

paidAmountInput.addEventListener('input', function() {
    const paid = parseFloat(this.value) || 0;
    const change = paid - totalAmount;
    
    if (change > 0) {
        changeInfo.style.display = 'block';
        changeAmount.textContent = 'Rp ' + formatNumber(change);
    } else {
        changeInfo.style.display = 'none';
    }
});

function formatNumber(num) {
    return num.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
@endpush
@endsection
