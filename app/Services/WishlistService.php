<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class WishlistService
{
    public function ids(): array
    {
        return array_values(array_unique(session('wishlist', [])));
    }

    public function has(int $productId): bool
    {
        return in_array($productId, $this->ids(), true);
    }

    public function toggle(int $productId): bool
    {
        $ids = $this->ids();

        if (in_array($productId, $ids, true)) {
            $ids = array_values(array_diff($ids, [$productId]));
            session(['wishlist' => $ids]);

            return false;
        }

        $ids[] = $productId;
        session(['wishlist' => $ids]);

        return true;
    }

    public function products(): Collection
    {
        $ids = $this->ids();

        if ($ids === []) {
            return collect();
        }

        return Product::with('images')
            ->whereIn('id', $ids)
            ->get();
    }

    public function count(): int
    {
        return count($this->ids());
    }
}
