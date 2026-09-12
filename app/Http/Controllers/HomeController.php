<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        $sections = collect(config('store.home'))->map(function (array $section) {
            $collection = Collection::query()->where('handle', $section['handle'])->first();

            return [
                'handle' => $section['handle'],
                'title' => $collection?->title ?: $section['title'],
                'subtitle' => $collection?->subtitle ?: $section['subtitle'],
                'products' => $collection
                    ? $collection->products()->with('images')->limit(12)->get()
                    : collect(),
            ];
        });

        $nikeFavorites = [
            [
                'title' => 'Air Jordan',
                'handle' => 'jordan',
                'products' => $this->collectionProducts('jordan', 3),
            ],
            [
                'title' => 'Nike Dunk',
                'handle' => 'dunk',
                'products' => $this->collectionProducts('dunk', 3),
            ],
            [
                'title' => 'Air Force 1',
                'handle' => 'air-force-1',
                'products' => $this->collectionProducts('air-force-1', 3),
            ],
        ];

        return view('home', [
            'sections' => $sections,
            'brands' => config('store.brands'),
            'nikeFavorites' => $nikeFavorites,
        ]);
    }

    private function collectionProducts(string $handle, int $limit)
    {
        $collection = Collection::query()->where('handle', $handle)->first();

        if (! $collection) {
            return Product::query()->with('images')->limit($limit)->get();
        }

        return $collection->products()->with('images')->limit($limit)->get();
    }
}
