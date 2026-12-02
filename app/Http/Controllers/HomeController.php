<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Muestra el catálogo público: productos activos y con stock disponible.
     */
    public function index()
    {
        $products = Product::query()
            ->available()
            ->latest()
            ->paginate(12);

        return view('home.index', compact('products'));
    }
}
