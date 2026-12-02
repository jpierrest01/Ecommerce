@csrf

<div>
    <label class="block text-sm font-medium text-ink/70 mb-1">Nombre</label>
    <input type="text" name="name" value="{{ old('name', $product?->name ?? '') }}" required
           class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
</div>

<div>
    <label class="block text-sm font-medium text-ink/70 mb-1">Descripción</label>
    <textarea name="description" rows="4" required
              class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand"
    >{{ old('description', $product?->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-ink/70 mb-1">Precio</label>
        <input type="number" name="price" step="0.01" min="0" value="{{ old('price', $product?->price ?? '') }}" required
               class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
    </div>
    <div>
        <label class="block text-sm font-medium text-ink/70 mb-1">Stock</label>
        <input type="number" name="stock" min="0" value="{{ old('stock', $product?->stock ?? '') }}" required
               class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-ink/70 mb-1">Imagen (archivo)</label>
    <input type="file" name="image" accept="image/*"
           class="w-full border border-edge rounded-lg px-3 py-2.5 file:mr-3 file:px-3 file:py-1.5 file:rounded-md file:border-0 file:bg-surface file:text-ink/70">
    @if (! empty($product?->image_path))
        <div class="mt-2 flex items-center gap-2">
            <img src="{{ $product->image_url }}" class="w-12 h-12 rounded-lg object-cover bg-surface">
            <span class="text-xs text-ink/50">Imagen actual. Sube una nueva o cambia la URL para reemplazarla.</span>
        </div>
    @endif
</div>

<div>
    <label class="block text-sm font-medium text-ink/70 mb-1">...o URL de imagen externa (ej. Unsplash)</label>
    <input type="url" name="image_url" value="{{ old('image_url', str($product?->image_path ?? '')->startsWith('http') ? $product->image_path : '') }}"
           placeholder="https://images.unsplash.com/..."
           class="w-full border border-edge rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-brand focus:border-brand">
</div>

<label class="flex items-center gap-2 text-sm text-ink/70">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true)) class="rounded border-edge text-brand focus:ring-brand">
    Producto activo (visible en el catálogo)
</label>
