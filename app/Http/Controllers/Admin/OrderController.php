<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Orders', [
            'orders' => Order::query()
                ->latest()
                ->paginate(20)
                ->through(fn (Order $order) => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'product_name' => $order->product_name,
                    'size' => $order->size,
                    'color' => $order->color,
                    'quantity' => $order->quantity,
                    'total' => $order->total,
                    'delivery_zone_name' => $order->delivery_zone_name,
                    'delivery_address' => $order->delivery_address,
                    'delivery_fee' => $order->delivery_fee,
                    'customer_name' => $order->customer_name,
                    'customer_phone' => $order->customer_phone,
                    'mpesa_phone' => $order->mpesa_phone,
                    'mpesa_receipt' => $order->mpesa_receipt,
                    'status' => $order->status,
                    'paid_at' => $order->paid_at?->toIso8601String(),
                    'created_at' => $order->created_at?->toIso8601String(),
                ]),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:pending_payment,paid,processing,shipped,delivered,cancelled,failed'],
        ]);

        $order->update([
            'status' => $data['status'],
            'paid_at' => $data['status'] === 'paid' && ! $order->paid_at ? now() : $order->paid_at,
        ]);

        return back()->with('success', 'Order updated.');
    }
}
