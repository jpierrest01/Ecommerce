@extends('layouts.app')

@section('title', 'Orden '.$order->order_number)

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('admin.ordenes.index') }}" class="text-sm text-ink/50 hover:text-brand">&larr; Volver a órdenes</a>

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-ink">Orden {{ $order->order_number }}</h1>
            <p class="text-ink/60 text-sm mt-1">Creada el {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <form action="{{ route('admin.ordenes.update', $order) }}" method="POST" class="flex items-center gap-2">
            @csrf
            @method('PUT')
            <select name="status" class="border border-edge rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-brand focus:border-brand">
                @foreach (['pending', 'paid', 'shipped', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button type="submit" class="text-sm font-semibold text-white bg-brand hover:bg-brand-dark px-4 py-2 rounded-lg transition-colors">
                Actualizar estado
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
        <div class="bg-white border border-edge rounded-2xl p-5">
            <h2 class="text-sm font-semibold text-ink/50 uppercase tracking-wide mb-3">Cliente</h2>
            <p class="font-medium text-ink">{{ $order->user->name }}</p>
            <p class="text-sm text-ink/60">{{ $order->user->email }}</p>
            @if ($order->user->phone)
                <p class="text-sm text-ink/60">{{ $order->user->phone }}</p>
            @endif
        </div>

        <div class="bg-white border border-edge rounded-2xl p-5">
            <h2 class="text-sm font-semibold text-ink/50 uppercase tracking-wide mb-3">Pago</h2>
            <p class="text-sm text-ink/70">Método: {{ ucfirst($order->payment_method) }}</p>
            <p class="text-sm text-ink/70 break-all">Referencia Stripe: {{ $order->payment_reference ?? '—' }}</p>
            <p class="text-sm text-ink/70 mt-1">Estado: <span class="font-semibold capitalize">{{ $order->status }}</span></p>
        </div>
    </div>

    <div class="bg-white border border-edge rounded-2xl p-5 mb-8">
        <h2 class="text-sm font-semibold text-ink/50 uppercase tracking-wide mb-3">Dirección de envío</h2>
        <p class="text-sm text-ink/70">{{ $order->shipping_address }}</p>
    </div>

    <div class="bg-white border border-edge rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-surface text-ink/60 text-xs uppercase tracking-wide">
                <tr>
                    <th class="text-left px-4 py-3">Producto</th>
                    <th class="text-left px-4 py-3">Cantidad</th>
                    <th class="text-left px-4 py-3">Precio unitario</th>
                    <th class="text-right px-4 py-3">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-edge">
                @foreach ($order->items as $item)
                    <tr>
                        <td class="px-4 py-3 text-ink">{{ $item->product->name }}</td>
                        <td class="px-4 py-3 text-ink/70">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 text-ink/70">${{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-medium text-ink">${{ number_format($item->subtotal(), 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t border-edge">
                    <td colspan="3" class="px-4 py-3 text-right font-semibold text-ink">Total</td>
                    <td class="px-4 py-3 text-right font-extrabold text-ink">${{ number_format((float) $order->total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</section>
@endsection
