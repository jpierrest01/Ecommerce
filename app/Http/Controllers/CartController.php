<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    /**
     * Muestra el carrito de compras actual (basado en sesión).
     */
    public function index()
    {
        return view('cart.index', [
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }

    /**
     * Agrega un producto al carrito, validando disponibilidad de stock.
     */
    public function store(Request $request, Product $product)
    {
        $request->validate(['quantity' => ['nullable', 'integer', 'min:1']]);
        $quantity = (int) $request->input('quantity', 1);

        if (! $product->is_active || $product->stock < 1) {
            $message = 'Este producto no está disponible actualmente.';

            if ($request->wantsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withErrors(['stock' => $message]);
        }

        $this->cart->add($product, $quantity);

        $message = "«{$product->name}» se agregó al carrito.";

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'cartCount' => $this->cart->count(),
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Actualiza la cantidad de un producto en el carrito.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        if ($data['quantity'] > $product->stock) {
            return back()->withErrors(['stock' => "Solo quedan {$product->stock} unidades de {$product->name}."]);
        }

        $this->cart->update($product, $data['quantity']);

        return back()->with('success', 'Carrito actualizado.');
    }

    /**
     * Elimina un producto del carrito.
     */
    public function destroy(Product $product)
    {
        $this->cart->remove($product);

        return back()->with('success', 'Producto eliminado del carrito.');
    }
}
