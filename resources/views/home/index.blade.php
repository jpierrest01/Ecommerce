@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-ink">Nuestro catálogo</h1>
        <p class="text-ink/60 mt-1">Productos seleccionados, disponibles para envío inmediato.</p>
    </div>

    @if ($products->isEmpty())
        <div class="text-center py-20 border border-dashed border-edge rounded-2xl">
            <p class="text-ink/60">Todavía no hay productos disponibles. Vuelve pronto.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    @endif
</section>
@endsection
