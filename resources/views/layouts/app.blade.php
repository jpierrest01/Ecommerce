<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Catálogo') · MiTienda</title>

    <!-- Tailwind CSS vía CDN (Play CDN, sin paso de build) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        surface: '#F8FAFC',
                        ink: '#0F172A',
                        edge: '#E2E8F0',
                        brand: { DEFAULT: '#4F46E5', dark: '#4338CA', light: '#EEF2FF' },
                        action: { DEFAULT: '#10B981', dark: '#059669', light: '#ECFDF5' },
                    },
                },
            },
        };
    </script>

    <!-- Alpine.js vía CDN para micro-interacciones (toasts, contador de carrito) -->
    <script defer src="https://unpkg.com/alpinejs@3.14.1/dist/cdn.min.js"></script>

    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen flex flex-col bg-white text-ink antialiased"
      x-data
      x-init="
        Alpine.store('cart').count = {{ (int) ($cartCount ?? 0) }};
        @if (session('success')) Alpine.store('toast').notify(@js(session('success')), 'success'); @endif
        @if (session('info')) Alpine.store('toast').notify(@js(session('info')), 'info'); @endif
        @if ($errors->any()) Alpine.store('toast').notify(@js($errors->first()), 'error'); @endif
      ">

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('cart', { count: 0 });
            Alpine.store('toast', {
                show: false,
                message: '',
                type: 'success',
                timer: null,
                notify(message, type = 'success') {
                    this.message = message;
                    this.type = type;
                    this.show = true;
                    clearTimeout(this.timer);
                    this.timer = setTimeout(() => { this.show = false; }, 4500);
                },
            });
        });
    </script>

    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-edge">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-ink shrink-0">
                Mi<span class="text-brand">Tienda</span>
            </a>

            <div class="hidden md:flex items-center gap-6 text-sm font-medium text-ink/80">
                <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Catálogo</a>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.productos.index') }}" class="hover:text-brand transition-colors">Productos (Admin)</a>
                        <a href="{{ route('admin.ordenes.index') }}" class="hover:text-brand transition-colors">Órdenes (Admin)</a>
                    @endif
                @endauth
            </div>

            <div class="flex items-center gap-3 sm:gap-4">
                @auth
                    <span class="hidden sm:inline text-sm text-ink/60">Hola, {{ Str::of(auth()->user()->name)->before(' ') }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-ink/70 hover:text-brand transition-colors">
                            Salir
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-ink/70 hover:text-brand transition-colors">
                        Ingresar
                    </a>
                @endauth

                <a href="{{ route('cart.index') }}"
                   class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-surface border border-edge hover:border-brand transition-colors"
                   aria-label="Ver carrito">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.980-4.804 2.558-7.608a1.125 1.125 0 0 0-1.11-1.317H5.21m1.21 8.925-.843-7.608M7.5 14.25l-1.29-5.925" />
                    </svg>
                    <span x-text="$store.cart.count"
                          class="absolute -top-1.5 -right-1.5 min-w-[1.25rem] h-5 px-1 rounded-full bg-action text-white text-xs font-semibold flex items-center justify-center">
                    </span>
                </a>
            </div>
        </nav>
    </header>

    <!-- Toast global -->
    <div x-data x-cloak
         x-show="$store.toast.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-20 right-4 z-50 w-full max-w-sm">
        <div class="rounded-lg shadow-lg border p-4 bg-white flex items-start gap-3"
             :class="{
                'border-action': $store.toast.type === 'success',
                'border-brand': $store.toast.type === 'info',
                'border-rose-400': $store.toast.type === 'error',
             }">
            <span class="text-lg leading-none"
                  :class="{
                    'text-action': $store.toast.type === 'success',
                    'text-brand': $store.toast.type === 'info',
                    'text-rose-500': $store.toast.type === 'error',
                  }"
                  x-text="$store.toast.type === 'error' ? '⚠' : ($store.toast.type === 'info' ? 'ℹ' : '✔')"></span>
            <p class="text-sm text-ink flex-1" x-text="$store.toast.message"></p>
            <button type="button" @click="$store.toast.show = false" class="text-ink/40 hover:text-ink">&times;</button>
        </div>
    </div>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-edge bg-surface mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col md:flex-row justify-between gap-2 text-sm text-ink/60">
            <p>&copy; {{ date('Y') }} MiTienda. Proyecto de demostración con Stripe en modo de pruebas.</p>
            <p>Tarjeta de prueba: 4242 4242 4242 4242 · cualquier fecha futura y CVC.</p>
        </div>
    </footer>
</body>
</html>
