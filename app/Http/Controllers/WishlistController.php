<?php

namespace App\Http\Controllers;

use App\Services\WishlistService;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct(private WishlistService $wishlist) {}

    public function index()
    {
        return view('wishlist', [
            'products' => $this->wishlist->products(),
        ]);
    }

    public function toggle(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $added = $this->wishlist->toggle((int) $data['product_id']);

        return back()->with('success', $added ? 'Adicionado à lista de desejos.' : 'Removido da lista de desejos.');
    }
}
