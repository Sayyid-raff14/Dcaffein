@extends('layouts.app')

@section('title', 'Financial Report')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-cash-coin"></i> Financial Report</h1>
        <a href="{{ route('manager.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('manager.reports.financial') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                        <a href="{{ route('manager.reports.financial.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
                           class="btn btn-danger">
                            <i class="bi bi-file-pdf"></i> Export PDF
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2">Total Transactions</h6>
                    <h2 class="card-title mb-0">{{ $summary['total_transactions'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2">Total Amount</h6>
                    <h4 class="card-title mb-0">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2">Cash</h6>
                    <h5 class="card-title mb-0">Rp {{ number_format($summary['cash_payments'], 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2">Card</h6>
                    <h5 class="card-title mb-0">Rp {{ number_format($summary['card_payments'], 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2">QRIS</h6>
                    <h5 class="card-title mb-0">Rp {{ number_format($summary['qris_payments'], 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-list"></i> Payment Transactions ({{ $startDate }} to {{ $endDate }})</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Payment Method</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_date->format('d M Y H:i') }}</td>
                                <td><strong>#{{ $payment->order->order_number }}</strong></td>
                                <td>{{ $payment->order->customer_name ?? 'Guest' }}</td>
                                <td>
                                    <span class="badge 
                                        @if($payment->payment_method === 'cash') bg-info
                                        @elseif($payment->payment_method === 'card') bg-warning
                                        @else bg-danger
                                        @endif">
                                        {{ ucfirst($payment->payment_method) }}
                                    </span>
                                </td>
                                <td class="text-end text-success">
                                    <strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No payments found in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($payments->count() > 0)
                        <tfoot>
                            <tr class="table-active">
                                <th colspan="4" class="text-end">TOTAL:</th>
                                <th class="text-end text-success">
                                    Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
