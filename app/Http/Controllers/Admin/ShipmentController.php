<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $shipments = Shipment::query()
            ->with(['order.items'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where('number', 'like', $term)
                    ->orWhere('tracking_code', 'like', $term)
                    ->orWhereHas('order', fn ($order) => $order->where('number', 'like', $term));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.shipments.index', ['shipments' => $shipments]);
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['order.items']);

        return view('admin.shipments.show', ['shipment' => $shipment]);
    }
}
