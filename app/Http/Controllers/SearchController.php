<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->with('images')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.$q.'%';
                $query->where(function ($inner) use ($like) {
                    $inner->where('title', 'like', $like)
                        ->orWhere('vendor', 'like', $like)
                        ->orWhere('type', 'like', $like)
                        ->orWhere('handle', 'like', $like)
                        ->orWhere('tags', 'like', $like);
                });
            }, function ($query) {
                $query->latest();
            })
            ->paginate(24)
            ->withQueryString();

        return view('search', [
            'q' => $q,
            'products' => $products,
        ]);
    }
}
