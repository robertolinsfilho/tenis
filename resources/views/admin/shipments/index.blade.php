@extends('layouts.admin')

@section('title', 'Envios')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Envios</h1>
    </div>
    <form method="get" class="panel">
        <div class="grid-toolbar">
            <input name="q" value="{{ request('q') }}" placeholder="Buscar envio" style="height:32px;border:1px solid #adadad;padding:0 8px;min-width:220px">
            <button class="btn" type="submit">Buscar</button>
            <span class="spacer"></span>
            <span style="color:#8a837f">{{ $shipments->total() }} registro(s) encontrado(s)</span>
        </div>
        @if ($shipments->isEmpty())
            <div class="empty">Nenhum registro encontrado.</div>
        @else
            <table class="admin-grid">
                <thead>
                    <tr>
                        <th>Envio</th>
                        <th>Data</th>
                        <th>Pedido</th>
                        <th>Destinatário</th>
                        <th>Qtd</th>
                        <th>Rastreio</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($shipments as $shipment)
                        <tr>
                            <td>{{ $shipment->number }}</td>
                            <td>{{ $shipment->created_at->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('admin.orders.show', $shipment->order) }}">{{ $shipment->order->number }}</a></td>
                            <td>{{ $shipment->order->customer_name }}</td>
                            <td>{{ $shipment->order->items->sum('quantity') }}</td>
                            <td>{{ $shipment->tracking_code }}</td>
                            <td><a href="{{ route('admin.shipments.show', $shipment) }}">Ver</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $shipments->links('pagination.admin') }}
        @endif
    </form>
@endsection
