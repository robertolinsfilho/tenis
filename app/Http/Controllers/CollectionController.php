<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Product;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function show(Request $request, string $handle)
    {
        $sort = $request->string('ordenar', 'relevancia')->toString();

        if ($handle === 'all') {
            $collection = new Collection([
                'handle' => 'all',
                'title' => 'Todas as coleções',
                'subtitle' => 'Explore o catálogo completo',
            ]);
            $query = Product::query()->with('images');
        } else {
            $collection = Collection::query()->where('handle', $handle)->firstOrFail();
            $query = Product::query()
                ->with('images')
                ->whereIn('id', $collection->products()->select('products.id'));
        }

        match ($sort) {
            'menor-preco' => $query->orderBy('price')->orderBy('title'),
            'maior-preco' => $query->orderByDesc('price')->orderBy('title'),
            'novos' => $query->latest(),
            default => $handle === 'all' ? $query->latest() : $query->orderBy('title'),
        };

        return view('collection', [
            'collection' => $collection,
            'products' => $query->paginate(24)->withQueryString(),
            'sort' => $sort,
        ]);
    }
}
