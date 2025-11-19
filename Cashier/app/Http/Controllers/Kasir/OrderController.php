<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = Order::with('orderItems.menu')->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10);

        return view('kasir.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order.
     */
    public function create()
    {
        $menus = Menu::with('category')
            ->where('is_available', true)
            ->get()
            ->groupBy('category.name');

        return view('kasir.orders.create', compact('menus'));
    }

    /**
     * Store a newly created order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'table_number' => 'nullable|string|max:50',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_name' => $validated['customer_name'] ?? 'Guest',
                'table_number' => $validated['table_number'],
                'status' => 'ordered',
                'user_id' => auth()->id(),
            ]);

            $totalAmount = 0;

            // Create order items
            foreach ($validated['items'] as $item) {
                $menu = Menu::findOrFail($item['menu_id']);
                $subtotal = $menu->price * $item['quantity'];
                $totalAmount += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'subtotal' => $subtotal,
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            // Update order total
            $order->update(['total_amount' => $totalAmount]);

            ActivityLog::log("Created order #{$order->order_number}");

            DB::commit();

            return redirect()->route('kasir.orders.show', $order)
                ->with('success', 'Order created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create order: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load('orderItems.menu', 'user');
        return view('kasir.orders.show', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:ordered,done,paid',
        ]);

        $order->update(['status' => $validated['status']]);

        ActivityLog::log("Updated order #{$order->order_number} status to {$validated['status']}");

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Cancel an order.
     */
    public function destroy(Order $order)
    {
        if ($order->status === 'paid') {
            return back()->with('error', 'Cannot delete paid orders.');
        }

        $orderNumber = $order->order_number;
        $order->delete();

        ActivityLog::log("Deleted order #{$orderNumber}");

        return redirect()->route('kasir.orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}
