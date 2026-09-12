<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::query()
            ->where('is_admin', false)
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term);
                });
            })
            ->when($request->filled('email'), fn ($q) => $q->where('email', 'like', '%'.$request->string('email').'%'))
            ->when($request->filled('name'), fn ($q) => $q->where('name', 'like', '%'.$request->string('name').'%'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $emails = $customers->pluck('email');
        $stats = Order::query()
            ->selectRaw('email, COUNT(*) as order_count, SUM(total) as lifetime')
            ->whereIn('email', $emails)
            ->groupBy('email')
            ->get()
            ->keyBy('email');

        return view('admin.customers.index', [
            'customers' => $customers,
            'stats' => $stats,
        ]);
    }

    public function show(User $customer)
    {
        abort_if($customer->is_admin, 404);

        $orders = Order::query()
            ->with('items')
            ->where(function ($query) use ($customer) {
                $query->where('user_id', $customer->id)
                    ->orWhere('email', $customer->email);
            })
            ->latest()
            ->get();

        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $orders,
            'lifetime' => $orders->whereNotIn('status', ['canceled'])->sum('total'),
        ]);
    }

    public function update(Request $request, User $customer)
    {
        abort_if($customer->is_admin, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $customer->update($data);

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('success', 'Cliente salvo.');
    }
}
