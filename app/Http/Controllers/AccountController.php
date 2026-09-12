<?php

namespace App\Http\Controllers;

use App\Models\Order;

class AccountController extends Controller
{
    public function __invoke()
    {
        $orders = Order::query()
            ->with('items')
            ->where(function ($query) {
                $query->where('user_id', auth()->id())
                    ->orWhere('email', auth()->user()->email);
            })
            ->latest()
            ->get();

        return view('account', ['orders' => $orders]);
    }
}
