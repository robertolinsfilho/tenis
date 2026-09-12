<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        return view('cart', [
            'items' => $this->cart->items(),
            'subtotal' => $this->cart->subtotal(),
            'pixTotal' => $this->cart->pixTotal(),
            'discount' => $this->cart->discount(),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $this->cart->add((int) $data['variant_id'], (int) ($data['qty'] ?? 1));

        return back()->with('success', 'Produto adicionado ao carrinho.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer'],
            'qty' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        $this->cart->update((int) $data['variant_id'], (int) $data['qty']);

        return back();
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer'],
        ]);

        $this->cart->remove((int) $data['variant_id']);

        return back()->with('success', 'Item removido do carrinho.');
    }
}
