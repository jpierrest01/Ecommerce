@extends('layouts.app')

@section('title', 'Tu carrito')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-bold text-ink mb-8">Tu carrito</h1>

    @if ($items->isEmpty())
        <div class="text-center py-20 border border-dashed border-edge rounded-2xl">
            <p class="text-ink/60 mb-4">Tu carrito está vacío.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white bg-brand hover:bg-brand-dark px-5 py-2.5 rounded-lg transition-colors">
                Ver catálogo
            </a>
        </div>
    @else
        <div class="bg-white border border-edge rounded-2xl divide-y divide-edge">
            @foreach ($items as $item)
                <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center gap-4">
                    <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}"
                         class="w-20 h-20 object-cover rounded-xl bg-surface shrink-0">

                    <div class="flex-1 min-w-0">
                        <a href="{{ route('products.show', $item['product']) }}" class="font-semibold text-ink hover:text-brand transition-colors">
                            {{ $item['product']->name }}
                        </a>
                        <p class="text-sm text-ink/50">${{ number_format((float) $item['product']->price, 0, ',', '.') }} c/u</p>
                    </div>

                    <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}"
                               class="w-16 h-10 text-center border border-edge rounded-lg">
                        <button type="submit" class="text-sm font-medium text-brand hover:text-brand-dark transition-colors">
                            Actualizar
                        </button>
                    </form>

                    <p class="font-bold text-ink w-28 text-right">
                        ${{ number_format((float) $item['subtotal'], 0, ',', '.') }}
                    </p>

                    <form action="{{ route('cart.destroy', $item['product']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-ink/40 hover:text-rose-500 transition-colors" aria-label="Eliminar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface border border-edge rounded-2xl p-6">
            <div>
                <p class="text-sm text-ink/60">Total</p>
                <p class="text-2xl font-extrabold text-ink">${{ number_format((float) $total, 0, ',', '.') }}</p>
            </div>
            <a href="{{ route('checkout.index') }}"
               class="inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-action hover:bg-action-dark transition-colors px-6 py-3 rounded-lg">
                Ir a pagar
            </a>
        </div>
    @endif
</section>
@endsection
