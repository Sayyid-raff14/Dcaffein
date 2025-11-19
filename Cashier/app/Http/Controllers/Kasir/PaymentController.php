<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    /**
     * Show payment form.
     */
    public function create(Order $order)
    {
        if ($order->status === 'paid') {
            return redirect()->route('kasir.orders.show', $order)
                ->with('error', 'This order has already been paid.');
        }

        $order->load('orderItems.menu');
        return view('kasir.payments.create', compact('order'));
    }

    /**
     * Process payment.
     */
    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,card,qris',
            'paid_amount' => 'required|numeric|min:' . $order->total_amount,
        ]);

        // Create payment record
        Payment::create([
            'order_id' => $order->id,
            'amount' => $validated['paid_amount'],
            'payment_method' => $validated['payment_method'],
            'payment_date' => now(),
        ]);

        // Update order
        $order->update([
            'status' => 'paid',
            'paid_amount' => $validated['paid_amount'],
            'payment_method' => $validated['payment_method'],
        ]);

        ActivityLog::log("Processed payment for order #{$order->order_number}");

        return redirect()->route('kasir.payments.receipt', $order)
            ->with('success', 'Payment processed successfully.');
    }

    /**
     * Show receipt.
     */
    public function receipt(Order $order)
    {
        if ($order->status !== 'paid') {
            return redirect()->route('kasir.orders.show', $order)
                ->with('error', 'This order has not been paid yet.');
        }

        $order->load('orderItems.menu', 'payment');
        return view('kasir.payments.receipt', compact('order'));
    }

    /**
     * Print receipt as PDF.
     */
    public function printReceipt(Order $order)
    {
        if ($order->status !== 'paid') {
            return redirect()->route('kasir.orders.show', $order)
                ->with('error', 'This order has not been paid yet.');
        }

        $order->load('orderItems.menu', 'payment');
        
        $pdf = Pdf::loadView('kasir.payments.receipt-pdf', compact('order'));
        
        return $pdf->download("receipt-{$order->order_number}.pdf");
    }
}
