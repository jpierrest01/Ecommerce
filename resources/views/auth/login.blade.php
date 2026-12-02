@extends('layouts.app')

@section('title', 'Ingresar')

@section('content')
<section class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-2xl font-bold text-ink mb-8 text-center">Ingresa a tu cuenta</h1>

    <form action="{{ route('login') }}" method="POST" class="bg-white border border-edge rounded-2xl p-6 space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-ink/70 mb-1">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
        </div>

        <div>
            <label class="block text-sm font-medium text-ink/70 mb-1">Contraseña</label>
            <input type="password" name="password" required
                   class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
        </div>

        <label class="flex items-center gap-2 text-sm text-ink/60">
            <input type="checkbox" name="remember" class="rounded border-edge text-brand focus:ring-brand">
            Recordarme
        </label>

        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-brand hover:bg-brand-dark transition-colors px-6 py-3 rounded-lg">
            Ingresar
        </button>

        <p class="text-xs text-ink/50 text-center">
            ¿No tienes cuenta? Se crea automáticamente al completar tu primera compra en el
            <a href="{{ route('home') }}" class="text-brand font-medium">checkout</a>.
        </p>
    </form>
</section>
@endsection
