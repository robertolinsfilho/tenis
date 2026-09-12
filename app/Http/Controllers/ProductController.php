<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(string $handle)
    {
        $product = Product::query()
            ->with(['images', 'variants', 'collections'])
            ->where('handle', $handle)
            ->firstOrFail();

        $related = Product::query()
            ->with('images')
            ->where('id', '!=', $product->id)
            ->where(function ($query) use ($product) {
                $query->where('vendor', $product->vendor);

                if ($product->type) {
                    $query->orWhere('type', $product->type);
                }
            })
            ->limit(8)
            ->get();

        return view('product', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}
