@props(['product'])

<div class="group bg-white border border-edge rounded-2xl overflow-hidden flex flex-col hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
    <a href="{{ route('products.show', $product) }}" class="block aspect-square bg-surface overflow-hidden">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
    </a>

    <div class="p-4 flex flex-col flex-1 gap-2">
        <div class="flex items-start justify-between gap-2">
            <a href="{{ route('products.show', $product) }}" class="font-semibold text-ink leading-snug hover:text-brand transition-colors line-clamp-2">
                {{ $product->name }}
            </a>
            @if ($product->stock > 0)
                <span class="shrink-0 text-xs font-medium text-action bg-action-light px-2 py-0.5 rounded-full">Disponible</span>
            @else
                <span class="shrink-0 text-xs font-medium text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full">Agotado</span>
            @endif
        </div>

        <p class="text-sm text-ink/60 line-clamp-2">{{ $product->description }}</p>

        <div class="mt-auto pt-2 flex items-center justify-between gap-3">
            <span class="text-lg font-bold text-ink">${{ number_format((float) $product->price, 0, ',', '.') }}</span>

            <form
                x-data="{ loading: false }"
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
                action="{{ route('cart.store', $product) }}" method="POST">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" :disabled="loading || {{ $product->stock > 0 ? 'false' : 'true' }}"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-white bg-action hover:bg-action-dark disabled:opacity-50 disabled:cursor-not-allowed transition-colors px-3 py-2 rounded-lg">
                    <span x-show="!loading">{{ $product->stock > 0 ? 'Agregar' : 'Sin stock' }}</span>
                    <span x-show="loading" x-cloak>Agregando…</span>
                </button>
            </form>
        </div>
    </div>
</div>
