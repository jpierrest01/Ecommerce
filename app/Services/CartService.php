<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Gestiona el carrito de compras basado en sesión, permitiendo navegar
 * y agregar productos sin necesidad de iniciar sesión.
 */
class CartService
{
    private const SESSION_KEY = 'cart';

    /**
     * Agrega una cantidad de un producto al carrito, respetando el stock.
     */
    public function add(Product $product, int $quantity): void
    {
        $cart = $this->raw();
        $current = $cart[$product->id] ?? 0;
        $cart[$product->id] = max(1, min($product->stock, $current + max(1, $quantity)));

        session([self::SESSION_KEY => $cart]);
    }

    /**
     * Actualiza la cantidad de un producto, eliminándolo si es menor a 1.
     */
    public function update(Product $product, int $quantity): void
    {
        $cart = $this->raw();

        if ($quantity < 1) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($product->stock, $quantity);
        }

        session([self::SESSION_KEY => $cart]);
    }

    public function remove(Product $product): void
    {
        $cart = $this->raw();
        unset($cart[$product->id]);

        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Devuelve los ítems del carrito con su producto, cantidad y subtotal.
     *
     * @return Collection<int, array{product: Product, quantity: int, subtotal: float}>
     */
    public function items(): Collection
    {
        $cart = $this->raw();

        if (empty($cart)) {
            return collect();
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)
            ->map(function ($quantity, $productId) use ($products) {
                $product = $products->get((int) $productId);

                if (! $product) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => (int) $quantity,
                    'subtotal' => (float) $product->price * (int) $quantity,
                ];
            })
            ->filter()
            ->values();
    }

    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    public function total(): float
    {
        return (float) $this->items()->sum('subtotal');
    }

    /**
     * @return array<int, int>
     */
    private function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }
}
