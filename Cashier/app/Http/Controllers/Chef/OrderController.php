<?php

namespace App\Http\Controllers\Chef;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders for chef.
     */
    public function index(Request $request)
    {
        $query = Order::with('orderItems.menu')->latest();

        // Filter by status - chef mainly sees ordered and done orders
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // By default, show only ordered orders (pending preparation)
            $query->whereIn('status', ['ordered', 'done']);
        }

        $orders = $query->paginate(10);

        return view('chef.orders.index', compact('orders'));
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load('orderItems.menu', 'user');
        return view('chef.orders.show', compact('order'));
    }

    /**
     * Update order status (chef can mark as done).
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:ordered,done',
        ]);

        $order->update(['status' => $validated['status']]);

        ActivityLog::log("Chef updated order #{$order->order_number} status to {$validated['status']}");

        return back()->with('success', 'Order status updated successfully.');
    }
}
