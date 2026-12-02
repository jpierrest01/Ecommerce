<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Comparte el contador del carrito con todas las vistas para el navbar.
        View::composer('*', function ($view): void {
            $view->with('cartCount', $this->app->make(CartService::class)->count());
        });
    }
}
