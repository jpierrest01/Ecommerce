<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Cliente ligero para Stripe Checkout (modo de pruebas) usando el cliente
 * HTTP nativo de Laravel, sin depender del SDK oficial de Stripe.
 *
 * Documentación: https://stripe.com/docs/api/checkout/sessions
 */
class StripeCheckoutService
{
    /**
     * Indica si las llaves de Stripe ya fueron configuradas en el .env.
     */
    public function isConfigured(): bool
    {
        return filled(config('services.stripe.key')) && filled(config('services.stripe.secret'));
    }

    /**
     * Crea una sesión de Stripe Checkout en modo "payment" para la orden dada
     * y devuelve la respuesta cruda de la API (incluye "id" y "url").
     *
     * @return array<string, mixed>
     */
    public function createCheckoutSession(Order $order): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException(
                'Stripe no está configurado. Agrega STRIPE_KEY y STRIPE_SECRET (sk_test_...) en tu archivo .env.'
            );
        }

        $payload = [
            'mode' => 'payment',
            'success_url' => route('pago.exito').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('pago.cancelado', $order),
            'customer_email' => $order->user->email,
            'client_reference_id' => $order->id,
        ];

        foreach ($order->items as $index => $item) {
            $payload['line_items'][$index] = [
                'quantity' => $item->quantity,
                'price_data' => [
                    'currency' => 'usd',
                    'unit_amount' => (int) round(((float) $item->unit_price) * 100),
                    'product_data' => [
                        'name' => $item->product->name,
                    ],
                ],
            ];
        }

        // Http::asForm() codifica el arreglo anidado con el formato de
        // corchetes (line_items[0][price_data][currency]=usd) que Stripe
        // espera para su API de application/x-www-form-urlencoded.
        $response = Http::asForm()
            ->withToken(config('services.stripe.secret'))
            ->post('https://api.stripe.com/v1/checkout/sessions', $payload);

        if ($response->failed()) {
            throw new RuntimeException(
                'Stripe rechazó la solicitud: '.$response->json('error.message', 'Error desconocido.')
            );
        }

        return $response->json();
    }

    /**
     * Consulta el estado de una sesión de Stripe Checkout ya creada.
     *
     * @return array<string, mixed>
     */
    public function retrieveSession(string $sessionId): array
    {
        $response = Http::withToken(config('services.stripe.secret'))
            ->get("https://api.stripe.com/v1/checkout/sessions/{$sessionId}");

        if ($response->failed()) {
            throw new RuntimeException('No se pudo verificar la sesión de pago con Stripe.');
        }

        return $response->json();
    }
}
