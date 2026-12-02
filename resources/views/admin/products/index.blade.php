@extends('layouts.app')

@section('title', 'Administrar productos')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <h1 class="text-3xl font-bold text-ink">Productos</h1>
        <a href="{{ route('admin.productos.create') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-white bg-brand hover:bg-brand-dark transition-colors px-5 py-2.5 rounded-lg">
            + Nuevo producto
        </a>
    </div>

    <div class="bg-white border border-edge rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-surface text-ink/60 text-xs uppercase tracking-wide">
                <tr>
                    <th class="text-left px-4 py-3">Producto</th>
                    <th class="text-left px-4 py-3">Precio</th>
                    <th class="text-left px-4 py-3">Stock</th>
                    <th class="text-left px-4 py-3">Estado</th>
                    <th class="text-right px-4 py-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-edge">
                @forelse ($products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-10 h-10 rounded-lg object-cover bg-surface">
                                <span class="font-medium text-ink">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-ink/70">${{ number_format((float) $product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-ink/70">{{ $product->stock }}</td>
                        <td class="px-4 py-3">
                            @if ($product->is_active)
                                <span class="text-xs font-medium text-action bg-action-light px-2 py-0.5 rounded-full">Activo</span>
                            @else
                                <span class="text-xs font-medium text-ink/50 bg-surface px-2 py-0.5 rounded-full">Inactivo</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.productos.edit', $product) }}" class="text-brand font-medium hover:text-brand-dark mr-4">Editar</a>
                            <form action="{{ route('admin.productos.destroy', $product) }}" method="POST" class="inline"
                                  onsubmit="return confirm('¿Desactivar este producto?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 font-medium hover:text-rose-600">Desactivar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-ink/50">Todavía no hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
</section>
@endsection
