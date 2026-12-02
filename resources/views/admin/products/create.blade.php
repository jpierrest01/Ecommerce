@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')
<section class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl font-bold text-ink mb-8">Nuevo producto</h1>

    <form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-edge rounded-2xl p-6 space-y-5">
        @include('admin.products._form', ['product' => null])

        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-brand hover:bg-brand-dark transition-colors px-6 py-3 rounded-lg">
            Guardar producto
        </button>
    </form>
</section>
@endsection
