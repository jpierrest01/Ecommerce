<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use App\Services\StripeCheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaymentController extends Controller
{
    public function __construct(
        private readonly StripeCheckoutService $stripe,
        private readonly CartService $cart,
    ) {
    }

    /**
     * Retorno exitoso desde Stripe Checkout: verifica el pago contra la API
     * de Stripe y, si está pagado, marca la orden como "paid", descuenta
     * stock y vacía el carrito.
     */
    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        abort_unless($sessionId, 400, 'Falta la referencia de la sesión de pago.');

        $order = Order::where('payment_reference', $sessionId)->firstOrFail();

        if ($order->status === 'paid') {
            return redirect()->route('gracias', $order);
        }

        try {
            $session = $this->stripe->retrieveSession($sessionId);
        } catch (RuntimeException $exception) {
            return redirect()->route('checkout.index')->withErrors(['stripe' => $exception->getMessage()]);
        }

        if (($session['payment_status'] ?? null) !== 'paid') {
            return redirect()->route('pago.cancelado', $order)
                ->withErrors(['payment' => 'El pago no pudo ser confirmado por Stripe.']);
        }

        DB::transaction(function () use ($order) {
            $order->load('items');
            $order->update(['status' => 'paid']);

            foreach ($order->items as $item) {
                $item->product()->decrement('stock', $item->quantity);
            }
        });

        $this->cart->clear();

        return redirect()->route('gracias', $order);
    }

    /**
     * Retorno de cancelación: la orden permanece "pending" y se ofrece
     * la opción de reintentar el pago.
     */
    public function cancelled(Order $order)
    {
        return view('checkout.cancelled', compact('order'));
    }
}
