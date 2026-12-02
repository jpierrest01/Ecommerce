<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Lista las órdenes con eager loading de usuario y productos comprados.
     */
    public function index()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Permite cambiar el estado de la orden (pending, paid, shipped, cancelled).
     */
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'paid', 'shipped', 'cancelled'])],
        ]);

        $order->update($data);

        return back()->with('success', 'Estado de la orden actualizado.');
    }
}
