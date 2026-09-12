<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function index(Request $request)
    {
        $order = null;

        if ($request->filled(['number', 'email'])) {
            $order = Order::query()
                ->with('items')
                ->where('number', strtoupper(trim((string) $request->query('number'))))
                ->whereRaw('LOWER(email) = ?', [strtolower(trim((string) $request->query('email')))])
                ->first();

            if (! $order) {
                return back()->with('error', 'Pedido não encontrado. Confira o número e o e-mail.');
            }
        }

        return view('track', ['order' => $order]);
    }
}
