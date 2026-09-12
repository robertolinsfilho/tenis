<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CreditMemo;
use Illuminate\Http\Request;

class CreditMemoController extends Controller
{
    public function index(Request $request)
    {
        $memos = CreditMemo::query()
            ->with('order')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where('number', 'like', $term)
                    ->orWhereHas('order', fn ($order) => $order->where('number', 'like', $term));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.credit-memos.index', ['memos' => $memos]);
    }

    public function show(CreditMemo $memo)
    {
        $memo->load(['order.items']);

        return view('admin.credit-memos.show', ['memo' => $memo]);
    }
}
