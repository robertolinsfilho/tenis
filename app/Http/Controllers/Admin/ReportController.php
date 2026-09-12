<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $from = $request->date('from') ?: now()->subDays(30)->toDateString();
        $to = $request->date('to') ?: now()->toDateString();

        $rows = Order::query()
            ->selectRaw('DATE(created_at) as day, COUNT(*) as orders, SUM(subtotal) as subtotal, SUM(discount) as discount, SUM(total) as total')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->whereNotIn('status', ['canceled'])
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return view('admin.reports.sales', [
            'rows' => $rows,
            'from' => $from,
            'to' => $to,
            'totals' => [
                'orders' => $rows->sum('orders'),
                'subtotal' => $rows->sum('subtotal'),
                'discount' => $rows->sum('discount'),
                'total' => $rows->sum('total'),
            ],
        ]);
    }

    public function products()
    {
        $rows = OrderItem::query()
            ->select('title', DB::raw('SUM(quantity) as qty'), DB::raw('SUM(price * quantity) as revenue'))
            ->groupBy('title')
            ->orderByDesc('qty')
            ->limit(50)
            ->get();

        return view('admin.reports.products', ['rows' => $rows]);
    }
}
