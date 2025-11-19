<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'today');

        // Get date range based on period
        $dateRange = $this->getDateRange($period);

        // Sales statistics
        $stats = [
            'total_orders' => Order::whereBetween('created_at', $dateRange)->count(),
            'completed_orders' => Order::whereBetween('created_at', $dateRange)
                ->where('status', 'paid')->count(),
            'total_revenue' => Order::whereBetween('created_at', $dateRange)
                ->where('status', 'paid')->sum('total_amount'),
            'pending_orders' => Order::where('status', '!=', 'paid')->count(),
        ];

        // Top selling items
        $topItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->whereBetween('orders.created_at', $dateRange)
            ->where('orders.status', 'paid')
            ->select('menus.name', DB::raw('SUM(order_items.quantity) as total_quantity'), DB::raw('SUM(order_items.subtotal) as total_sales'))
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();

        // Daily sales chart data
        $dailySales = Order::whereBetween('created_at', $dateRange)
            ->where('status', 'paid')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('manager.dashboard', compact('stats', 'topItems', 'dailySales', 'period'));
    }

    private function getDateRange($period)
    {
        return match($period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            default => [now()->startOfDay(), now()->endOfDay()],
        };
    }
}
