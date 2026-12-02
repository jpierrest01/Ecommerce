@extends('layouts.app')

@section('title', 'Pago cancelado')

@section('content')
<section class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
    <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-amber-50 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
        </svg>
    </div>
    <h1 class="text-2xl font-bold text-ink mb-2">Tu pago fue cancelado</h1>
    <p class="text-ink/60 mb-8">
        La orden <span class="font-semibold text-ink">{{ $order->order_number }}</span> quedó guardada como pendiente.
        Puedes reintentar el pago cuando quieras; tus productos siguen reservados en tu carrito de órdenes.
    </p>

    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('checkout.index') }}"
           class="inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-action hover:bg-action-dark transition-colors px-6 py-3 rounded-lg">
            Reintentar pago
        </a>
        <a href="{{ route('home') }}"
           class="inline-flex items-center justify-center gap-2 text-sm font-semibold text-ink bg-surface border border-edge hover:border-brand transition-colors px-6 py-3 rounded-lg">
            Volver al catálogo
        </a>
    </div>
</section>
@endsection
