<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Show sales report.
     */
    public function sales(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $orders = Order::with('orderItems.menu', 'user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'paid')
            ->latest()
            ->get();

        $summary = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total_amount'),
            'average_order' => $orders->avg('total_amount'),
        ];

        return view('manager.reports.sales', compact('orders', 'summary', 'startDate', 'endDate'));
    }

    /**
     * Show financial report.
     */
    public function financial(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $payments = Payment::with('order')
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->latest('payment_date')
            ->get();

        $summary = [
            'total_transactions' => $payments->count(),
            'total_amount' => $payments->sum('amount'),
            'cash_payments' => $payments->where('payment_method', 'cash')->sum('amount'),
            'card_payments' => $payments->where('payment_method', 'card')->sum('amount'),
            'qris_payments' => $payments->where('payment_method', 'qris')->sum('amount'),
        ];

        return view('manager.reports.financial', compact('payments', 'summary', 'startDate', 'endDate'));
    }

    /**
     * Export sales report to PDF.
     */
    public function exportSalesPdf(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $orders = Order::with('orderItems.menu')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'paid')
            ->latest()
            ->get();

        $summary = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total_amount'),
            'average_order' => $orders->avg('total_amount'),
        ];

        $pdf = Pdf::loadView('manager.reports.sales-pdf', compact('orders', 'summary', 'startDate', 'endDate'));
        
        return $pdf->download("sales-report-{$startDate}-to-{$endDate}.pdf");
    }

    /**
     * Export financial report to PDF.
     */
    public function exportFinancialPdf(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $payments = Payment::with('order')
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->latest('payment_date')
            ->get();

        $summary = [
            'total_transactions' => $payments->count(),
            'total_amount' => $payments->sum('amount'),
            'cash_payments' => $payments->where('payment_method', 'cash')->sum('amount'),
            'card_payments' => $payments->where('payment_method', 'card')->sum('amount'),
            'qris_payments' => $payments->where('payment_method', 'qris')->sum('amount'),
        ];

        $pdf = Pdf::loadView('manager.reports.financial-pdf', compact('payments', 'summary', 'startDate', 'endDate'));
        
        return $pdf->download("financial-report-{$startDate}-to-{$endDate}.pdf");
    }
}
