<?php

namespace App\Providers;

use App\Models\Collection;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
        $this->app->singleton(WishlistService::class);
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (app()->runningInConsole() || request()->is('admin') || request()->is('admin/*')) {
                $view->with([
                    'storeNav' => config('store.nav'),
                    'cartCount' => 0,
                    'cartItems' => collect(),
                    'cartSubtotal' => 0,
                    'wishlistCount' => 0,
                    'wishlistIds' => [],
                ]);

                return;
            }

            $cart = app(CartService::class);
            $wishlist = app(WishlistService::class);

            $view->with([
                'storeNav' => $this->storeNav(),
                'cartCount' => $cart->count(),
                'cartItems' => $cart->items(),
                'cartSubtotal' => $cart->subtotal(),
                'wishlistCount' => $wishlist->count(),
                'wishlistIds' => $wishlist->ids(),
            ]);
        });
    }

    private function storeNav(): array
    {
        $titles = Collection::query()->pluck('title', 'handle');

        $map = function (array $items) use (&$map, $titles): array {
            return array_map(function (array $item) use ($map, $titles) {
                if (isset($titles[$item['handle']])) {
                    $item['title'] = $titles[$item['handle']];
                }

                if (! empty($item['children'])) {
                    $item['children'] = $map($item['children']);
                }

                return $item;
            }, $items);
        };

        return $map(config('store.nav'));
    }
}
