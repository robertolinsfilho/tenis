<?php

namespace App\Services;

use App\Models\ProductVariant;
use App\Support\Money;
use Illuminate\Support\Collection;

class CartService
{
    public function raw(): array
    {
        return session('cart', []);
    }

    public function add(int $variantId, int $qty = 1): void
    {
        $cart = $this->raw();
        $cart[$variantId] = ($cart[$variantId] ?? 0) + max(1, $qty);
        session(['cart' => $cart]);
    }

    public function update(int $variantId, int $qty): void
    {
        $cart = $this->raw();

        if ($qty <= 0) {
            unset($cart[$variantId]);
        } else {
            $cart[$variantId] = $qty;
        }

        session(['cart' => $cart]);
    }

    public function remove(int $variantId): void
    {
        $cart = $this->raw();
        unset($cart[$variantId]);
        session(['cart' => $cart]);
    }

    public function clear(): void
    {
        session()->forget('cart');
    }

    public function items(): Collection
    {
        $cart = $this->raw();

        if ($cart === []) {
            return collect();
        }

        $variants = ProductVariant::with('product.images')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        return collect($cart)
            ->map(function (int $qty, int|string $variantId) use ($variants) {
                $variant = $variants->get((int) $variantId);

                if (! $variant || ! $variant->product) {
                    return null;
                }

                return [
                    'variant' => $variant,
                    'product' => $variant->product,
                    'qty' => $qty,
                    'subtotal' => $variant->price * $qty,
                ];
            })
            ->filter()
            ->values();
    }

    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    public function subtotal(): float
    {
        return (float) $this->items()->sum('subtotal');
    }

    public function pixTotal(): float
    {
        return Money::pix($this->subtotal());
    }

    public function discount(): float
    {
        return round($this->subtotal() - $this->pixTotal(), 2);
    }
}
