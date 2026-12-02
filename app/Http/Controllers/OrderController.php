<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Muestra el comprobante de compra de una orden pagada.
     * Solo el dueño de la orden o un administrador pueden verla.
     */
    public function receipt(Order $order)
    {
        $user = Auth::user();

        abort_unless($user && ($user->id === $order->user_id || $user->isAdmin()), 403);

        $order->load(['items.product', 'user']);

        return view('orders.thanks', compact('order'));
    }
}
