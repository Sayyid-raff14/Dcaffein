<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class GuestOrderController extends Controller
{
    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'customer_name' => 'required|string|max:255',
                'table_number' => 'required|string|max:50',
                'order_items' => 'required|string',
            ]);

            // Decode order items
            $orderItems = json_decode($validated['order_items'], true);
            
            if (empty($orderItems) || !is_array($orderItems)) {
                return back()->with('error', 'Tidak ada item dalam pesanan.');
            }

            DB::beginTransaction();

            // Create order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_name' => $validated['customer_name'],
                'table_number' => $validated['table_number'],
                'status' => 'ordered',
                'total_amount' => 0,
                'user_id' => null,
            ]);

            $totalAmount = 0;
            
            // Create order items
            foreach ($orderItems as $item) {
                $subtotal = floatval($item['price']) * intval($item['quantity']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => intval($item['menu_id']),
                    'quantity' => intval($item['quantity']),
                    'price' => floatval($item['price']),
                    'subtotal' => $subtotal,
                ]);
                
                $totalAmount += $subtotal;
            }

            // Update order total amount
            $order->update(['total_amount' => $totalAmount]);

            DB::commit();

            return redirect()
                ->route('home')
                ->with('success', 'Pesanan berhasil dibuat! Nomor pesanan: ' . $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }
    }
}
