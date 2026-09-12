<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderWorkflow;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function __construct(private OrderWorkflow $workflow) {}

    public function index(Request $request)
    {
        $orders = $this->filtered($request)
            ->withCount('items')
            ->latest()
            ->paginate((int) $request->input('limit', 20))
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['items.product.images', 'invoices', 'shipments', 'creditMemos', 'comments', 'user']);

        return view('admin.orders.show', [
            'order' => $order,
            'tab' => request('tab', 'information'),
        ]);
    }

    public function invoice(Order $order)
    {
        try {
            $this->workflow->invoice($order);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Fatura criada.');
    }

    public function ship(Request $request, Order $order)
    {
        $data = $request->validate([
            'tracking_code' => ['nullable', 'string', 'max:80'],
            'carrier' => ['nullable', 'string', 'max:80'],
        ]);

        try {
            $this->workflow->ship($order, $data['tracking_code'] ?? null, $data['carrier'] ?? null);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Envio criado.');
    }

    public function creditMemo(Order $order)
    {
        try {
            $this->workflow->creditMemo($order);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Reembolso criado.');
    }

    public function cancel(Order $order)
    {
        try {
            $this->workflow->cancel($order);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pedido cancelado.');
    }

    public function hold(Order $order)
    {
        try {
            $this->workflow->hold($order);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pedido colocado em espera.');
    }

    public function unhold(Order $order)
    {
        try {
            $this->workflow->unhold($order);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pedido retirado da espera.');
    }

    public function comment(Request $request, Order $order)
    {
        $data = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
            'is_customer_notified' => ['sometimes', 'boolean'],
        ]);

        $this->workflow->comment($order, $data['comment'], $request->boolean('is_customer_notified'));

        return back()->with('success', 'Comentário adicionado.');
    }

    public function mass(Request $request)
    {
        $data = $request->validate([
            'selected' => ['required', 'array'],
            'selected.*' => ['integer', 'exists:orders,id'],
            'mass_action' => ['required', 'in:cancel,hold,unhold'],
        ]);

        $count = 0;

        foreach (Order::query()->whereIn('id', $data['selected'])->get() as $order) {
            try {
                match ($data['mass_action']) {
                    'cancel' => $this->workflow->cancel($order),
                    'hold' => $this->workflow->hold($order),
                    'unhold' => $this->workflow->unhold($order),
                };
                $count++;
            } catch (\RuntimeException) {
                continue;
            }
        }

        return back()->with('success', $count.' pedido(s) atualizado(s).');
    }

    public function export(Request $request): StreamedResponse
    {
        $orders = $this->filtered($request)->with('items')->latest()->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Order #', 'Purchase Date', 'Bill-to Name', 'Email', 'Status', 'Grand Total', 'Payment', 'Items']);

            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->id,
                    $order->number,
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->customer_name,
                    $order->email,
                    $order->statusLabel(),
                    number_format($order->total, 2, '.', ''),
                    $order->paymentLabel(),
                    $order->items->sum('quantity'),
                ]);
            }

            fclose($out);
        }, 'orders.csv', ['Content-Type' => 'text/csv']);
    }

    private function filtered(Request $request)
    {
        return Order::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('number', 'like', $term)
                        ->orWhere('customer_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('id', $term);
                });
            })
            ->when($request->filled('id'), fn ($q) => $q->where('id', $request->integer('id')))
            ->when($request->filled('increment_id'), fn ($q) => $q->where('number', 'like', '%'.$request->string('increment_id').'%'))
            ->when($request->filled('bill_to'), fn ($q) => $q->where('customer_name', 'like', '%'.$request->string('bill_to').'%'))
            ->when($request->filled('email'), fn ($q) => $q->where('email', 'like', '%'.$request->string('email').'%'))
            ->when($request->filled('status'), function ($query) use ($request) {
                $status = $request->string('status')->toString();
                if ($status === 'processing') {
                    $query->whereIn('status', ['processing', 'paid']);
                } else {
                    $query->where('status', $status);
                }
            })
            ->when($request->filled('created_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('created_from')))
            ->when($request->filled('created_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('created_to')))
            ->when($request->filled('total_from'), fn ($q) => $q->where('total', '>=', $request->input('total_from')))
            ->when($request->filled('total_to'), fn ($q) => $q->where('total', '<=', $request->input('total_to')));
    }
}
