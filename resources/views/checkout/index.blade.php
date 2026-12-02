@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-bold text-ink mb-8">Finalizar compra</h1>

    @if (! $stripeConfigured)
        <div class="mb-6 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-800">
            <p class="font-semibold mb-1">Stripe aún no está configurado.</p>
            <p>
                Para procesar pagos de prueba, obtén tus llaves gratuitas en
                <a href="https://dashboard.stripe.com/test/apikeys" target="_blank" class="underline font-medium">dashboard.stripe.com/test/apikeys</a>
                y agrégalas en tu archivo <code class="bg-amber-100 px-1 rounded">.env</code> como
                <code class="bg-amber-100 px-1 rounded">STRIPE_KEY=pk_test_...</code> y
                <code class="bg-amber-100 px-1 rounded">STRIPE_SECRET=sk_test_...</code>.
                Podrás completar el formulario igualmente; la orden quedará guardada como pendiente.
            </p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <form action="{{ route('checkout.store') }}" method="POST" class="bg-white border border-edge rounded-2xl p-6 space-y-5">
                @csrf

                @auth
                    <div class="text-sm text-ink/70 bg-surface rounded-lg p-3">
                        Sesión iniciada como <span class="font-semibold">{{ auth()->user()->name }}</span> ({{ auth()->user()->email }}).
                    </div>
                @else
                    <div>
                        <h2 class="font-semibold text-ink mb-3">Crea tu cuenta para continuar</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ink/70 mb-1">Nombre completo</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink/70 mb-1">Correo electrónico</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink/70 mb-1">Contraseña</label>
                            <input type="password" name="password" required
                                   class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink/70 mb-1">Confirmar contraseña</label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-ink/70 mb-1">Teléfono (opcional)</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                   class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
                        </div>
                    </div>

                    <p class="text-xs text-ink/50">
                        ¿Ya tienes una cuenta? <a href="{{ route('login') }}" class="text-brand font-medium">Inicia sesión</a> antes de continuar.
                    </p>
                @endauth

                <div>
                    <label class="block text-sm font-medium text-ink/70 mb-1">Dirección de envío</label>
                    <textarea name="shipping_address" rows="3" required
                              class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand"
                    >{{ old('shipping_address', auth()->user()?->address ?? '') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-action hover:bg-action-dark transition-colors px-6 py-3 rounded-lg">
                    Ir a pagar con Stripe
                </button>
            </form>
        </div>

        <aside class="bg-surface border border-edge rounded-2xl p-6 h-fit">
            <h2 class="font-semibold text-ink mb-4">Resumen del pedido</h2>
            <ul class="space-y-3 mb-4">
                @foreach ($items as $item)
                    <li class="flex justify-between text-sm">
                        <span class="text-ink/70">{{ $item['quantity'] }}&times; {{ $item['product']->name }}</span>
                        <span class="font-medium text-ink">${{ number_format((float) $item['subtotal'], 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="border-t border-edge pt-4 flex justify-between items-center">
                <span class="font-semibold text-ink">Total</span>
                <span class="text-xl font-extrabold text-ink">${{ number_format((float) $total, 0, ',', '.') }}</span>
            </div>
        </aside>
    </div>
</section>
@endsection
