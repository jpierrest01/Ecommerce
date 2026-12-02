@extends('layouts.app')

@section('title', '¡Gracias por tu compra!')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-10">
        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-action-light flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-action" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-ink mb-2">¡Gracias por tu compra!</h1>
        <p class="text-ink/60">Tu pago fue confirmado y tu orden está siendo procesada.</p>
    </div>

    <div class="bg-white border border-edge rounded-2xl p-6 sm:p-8">
        <div class="flex flex-wrap justify-between gap-4 pb-6 mb-6 border-b border-edge">
            <div>
                <p class="text-xs text-ink/50 uppercase tracking-wide">Orden</p>
                <p class="font-semibold text-ink">{{ $order->order_number }}</p>
            </div>
            <div>
                <p class="text-xs text-ink/50 uppercase tracking-wide">Estado</p>
                <p class="font-semibold text-action capitalize">{{ $order->status }}</p>
            </div>
            <div>
                <p class="text-xs text-ink/50 uppercase tracking-wide">Referencia de pago (Stripe)</p>
                <p class="font-mono text-xs text-ink/70">{{ $order->payment_reference }}</p>
            </div>
            <div>
                <p class="text-xs text-ink/50 uppercase tracking-wide">Fecha</p>
                <p class="font-semibold text-ink">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <h2 class="font-semibold text-ink mb-4">Productos comprados</h2>
        <ul class="divide-y divide-edge mb-6">
            @foreach ($order->items as $item)
                <li class="py-3 flex justify-between text-sm">
                    <span class="text-ink/70">{{ $item->quantity }}&times; {{ $item->product->name }}</span>
                    <span class="font-medium text-ink">${{ number_format($item->subtotal(), 0, ',', '.') }}</span>
                </li>
            @endforeach
        </ul>

        <div class="border-t border-edge pt-4 flex justify-between items-center mb-6">
            <span class="font-semibold text-ink">Total pagado</span>
            <span class="text-xl font-extrabold text-ink">${{ number_format((float) $order->total, 0, ',', '.') }}</span>
        </div>

        <div class="text-sm text-ink/60">
            <p class="font-medium text-ink/80 mb-1">Dirección de envío</p>
            <p>{{ $order->shipping_address }}</p>
        </div>
    </div>

    <div class="text-center mt-8">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-brand hover:text-brand-dark">
            Volver al catálogo
        </a>
    </div>
</section>
@endsection
