<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Services\CartService;
use App\Services\StripeCheckoutService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly StripeCheckoutService $stripe,
    ) {
    }

    /**
     * Muestra el resumen del carrito y el formulario de envío/registro.
     */
    public function index()
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('info', 'Tu carrito está vacío.');
        }

        return view('checkout.index', [
            'items' => $items,
            'total' => $this->cart->total(),
            'stripeConfigured' => $this->stripe->isConfigured(),
        ]);
    }

    /**
     * Registra (si aplica) al cliente, crea la orden en estado "pending"
     * y redirige a Stripe Checkout para completar el pago de prueba.
     */
    public function store(CheckoutRequest $request)
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('info', 'Tu carrito está vacío.');
        }

        foreach ($items as $item) {
            if ($item['quantity'] > $item['product']->stock) {
                return back()->withErrors([
                    'stock' => "No hay suficiente stock de «{$item['product']->name}».",
                ]);
            }
        }

        $data = $request->validated();

        if (Auth::check()) {
            $user = Auth::user();
            $user->update(['address' => $data['shipping_address']]);
        } else {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'] ?? null,
                'address' => $data['shipping_address'],
                'role' => 'customer',
            ]);

            Auth::login($user);
        }

        $order = DB::transaction(function () use ($items, $user, $data) {
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-'.now()->format('Y').'-'.strtoupper(Str::random(6)),
                'total' => $this->cart->total(),
                'status' => 'pending',
                'payment_method' => 'stripe',
                'shipping_address' => $data['shipping_address'],
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['product']->price,
                ]);
            }

            return $order;
        });

        if (! $this->stripe->isConfigured()) {
            return redirect()->route('checkout.index')->withErrors([
                'stripe' => 'Stripe no está configurado todavía. Agrega STRIPE_KEY y STRIPE_SECRET '
                    .'(sk_test_... desde https://dashboard.stripe.com/test/apikeys) en tu archivo .env '
                    .'para habilitar los pagos de prueba. Tu orden quedó guardada como pendiente.',
            ]);
        }

        try {
            $session = $this->stripe->createCheckoutSession($order->load('items.product', 'user'));
        } catch (RuntimeException $exception) {
            return redirect()->route('checkout.index')->withErrors(['stripe' => $exception->getMessage()]);
        }

        $order->update(['payment_reference' => $session['id']]);

        return redirect()->away($session['url']);
    }
}
