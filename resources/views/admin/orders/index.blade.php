@extends('layouts.app')

@section('title', 'Administrar órdenes')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-bold text-ink mb-8">Órdenes</h1>

    <div class="bg-white border border-edge rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-surface text-ink/60 text-xs uppercase tracking-wide">
                <tr>
                    <th class="text-left px-4 py-3">Orden</th>
                    <th class="text-left px-4 py-3">Cliente</th>
                    <th class="text-left px-4 py-3">Total</th>
                    <th class="text-left px-4 py-3">Pago (Stripe)</th>
                    <th class="text-left px-4 py-3">Estado</th>
                    <th class="text-right px-4 py-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-edge">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.ordenes.show', $order) }}" class="font-medium text-brand hover:text-brand-dark">
                                {{ $order->order_number }}
                            </a>
                            <p class="text-xs text-ink/40">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </td>
                        <td class="px-4 py-3 text-ink/70">
                            {{ $order->user->name }}
                            <p class="text-xs text-ink/40">{{ $order->user->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-ink/70">${{ number_format((float) $order->total, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-xs font-mono text-ink/50">{{ $order->payment_reference ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span @class([
                                'text-xs font-medium px-2 py-0.5 rounded-full capitalize',
                                'text-amber-700 bg-amber-50' => $order->status === 'pending',
                                'text-action bg-action-light' => $order->status === 'paid',
                                'text-brand bg-brand-light' => $order->status === 'shipped',
                                'text-rose-600 bg-rose-50' => $order->status === 'cancelled',
                            ])>
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.ordenes.show', $order) }}" class="text-brand font-medium hover:text-brand-dark">Ver detalle</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-ink/50">Todavía no hay órdenes registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $orders->links() }}
    </div>
</section>
@endsection
