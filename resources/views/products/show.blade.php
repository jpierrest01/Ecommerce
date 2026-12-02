@extends('layouts.app')

@section('title', $product->name)

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="text-sm text-ink/50 mb-6">
        <a href="{{ route('home') }}" class="hover:text-brand">Catálogo</a>
        <span class="mx-2">/</span>
        <span class="text-ink">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <div class="aspect-square bg-surface rounded-2xl overflow-hidden border border-edge">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        </div>

        <div class="flex flex-col gap-5">
            <div>
                @if ($product->stock > 0)
                    <span class="inline-block text-xs font-medium text-action bg-action-light px-2.5 py-1 rounded-full mb-3">
                        En stock: {{ $product->stock }} unidades
                    </span>
                @else
                    <span class="inline-block text-xs font-medium text-rose-600 bg-rose-50 px-2.5 py-1 rounded-full mb-3">
                        Agotado
                    </span>
                @endif
                <h1 class="text-3xl font-bold text-ink">{{ $product->name }}</h1>
            </div>

            <p class="text-3xl font-extrabold text-ink">
                ${{ number_format((float) $product->price, 0, ',', '.') }}
            </p>

            <p class="text-ink/70 leading-relaxed">{{ $product->description }}</p>

            @if ($product->stock > 0)
                <form
                    x-data="{ quantity: 1, loading: false, max: {{ $product->stock }} }"
                    @submit.prevent="
                        loading = true;
                        fetch($el.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                'Accept': 'application/json',
                            },
                            body: new FormData($el),
                        })
                        .then(async (r) => { const data = await r.json(); return { ok: r.ok, data }; })
                        .then(({ ok, data }) => {
                            if (ok) { $store.cart.count = data.cartCount; }
                            $store.toast.notify(data.message, ok ? 'success' : 'error');
                        })
                        .catch(() => $store.toast.notify('No se pudo agregar el producto.', 'error'))
                        .finally(() => loading = false);
                    "
                    action="{{ route('cart.store', $product) }}" method="POST"
                    class="flex items-center gap-4 pt-2">
                    @csrf
                    <div class="inline-flex items-center border border-edge rounded-lg overflow-hidden">
                        <button type="button" @click="quantity = Math.max(1, quantity - 1)"
                                class="w-10 h-10 flex items-center justify-center text-ink/60 hover:bg-surface">&minus;</button>
                        <input type="number" name="quantity" x-model.number="quantity" min="1" :max="max"
                               class="w-14 h-10 text-center border-0 focus:ring-0">
                        <button type="button" @click="quantity = Math.min(max, quantity + 1)"
                                class="w-10 h-10 flex items-center justify-center text-ink/60 hover:bg-surface">&plus;</button>
                    </div>

                    <button type="submit" :disabled="loading"
                            class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-action hover:bg-action-dark disabled:opacity-50 transition-colors px-6 py-3 rounded-lg">
                        <span x-show="!loading">Agregar al carrito</span>
                        <span x-show="loading" x-cloak>Agregando…</span>
                    </button>
                </form>
            @else
                <button disabled class="w-full text-sm font-semibold text-ink/40 bg-surface px-6 py-3 rounded-lg cursor-not-allowed">
                    Producto agotado
                </button>
            @endif
        </div>
    </div>
</section>
@endsection
