<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $orders = Order::query()->whereNotIn('status', ['canceled']);

        $lifetimeSales = (clone $orders)->sum('total');
        $averageOrder = (clone $orders)->avg('total') ?: 0;
        $orderCount = (clone $orders)->count();

        $lastOrders = Order::query()
            ->withCount('items')
            ->latest()
            ->limit(5)
            ->get();

        $bestsellers = OrderItem::query()
            ->select('title', DB::raw('SUM(quantity) as qty'), DB::raw('SUM(price * quantity) as revenue'))
            ->groupBy('title')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        $from = Carbon::now()->subDays(6)->startOfDay();
        $chart = collect(range(0, 6))->map(function (int $i) use ($from) {
            $day = $from->copy()->addDays($i);

            $dayOrders = Order::query()
                ->whereDate('created_at', $day->toDateString())
                ->whereNotIn('status', ['canceled']);

            return [
                'label' => $day->format('d/m'),
                'orders' => (clone $dayOrders)->count(),
                'amount' => (float) (clone $dayOrders)->sum('total'),
            ];
        });

        return view('admin.dashboard', [
            'lifetimeSales' => $lifetimeSales,
            'averageOrder' => $averageOrder,
            'orderCount' => $orderCount,
            'customerCount' => User::query()->where('is_admin', false)->count(),
            'productCount' => Product::query()->count(),
            'lastOrders' => $lastOrders,
            'bestsellers' => $bestsellers,
            'chart' => $chart,
        ]);
    }
}
