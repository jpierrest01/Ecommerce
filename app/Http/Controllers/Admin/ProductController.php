<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Lista todos los productos (incluye inactivos) para el panel admin.
     */
    public function index()
    {
        $products = Product::latest()->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($imagePath = $this->resolveImagePath($request)) {
            $data['image_path'] = $imagePath;
        } else {
            return back()->withErrors(['image' => 'Debes subir una imagen o indicar una URL de imagen.'])->withInput();
        }

        Product::create($data);

        return redirect()->route('admin.productos.index')->with('success', 'Producto creado correctamente.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($imagePath = $this->resolveImagePath($request)) {
            $data['image_path'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('admin.productos.index')->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Desactiva el producto en lugar de eliminarlo físicamente,
     * preservando el historial de órdenes que lo referencian.
     */
    public function destroy(Product $product)
    {
        $product->update(['is_active' => false]);

        return back()->with('success', 'Producto desactivado correctamente.');
    }

    private function resolveImagePath(StoreProductRequest|UpdateProductRequest $request): ?string
    {
        if ($request->hasFile('image')) {
            return $request->file('image')->store('products', 'public');
        }

        if ($request->filled('image_url')) {
            return $request->input('image_url');
        }

        return null;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $suffix = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
