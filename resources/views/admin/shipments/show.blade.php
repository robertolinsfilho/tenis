@extends('layouts.admin')

@section('title', 'Envio '.$shipment->number)

@section('content')
    <div class="page-head">
        <h1 class="page-title">Envio {{ $shipment->number }}</h1>
        <div class="page-actions">
            <a class="btn btn-back" href="{{ route('admin.shipments.index') }}">Voltar</a>
            <button class="btn" type="button" onclick="window.print()">Imprimir</button>
        </div>
    </div>
    <div class="panel">
        <h2 class="panel-title">Dados do envio</h2>
        <div class="panel-body">
            <p><strong>Pedido</strong> <a href="{{ route('admin.orders.show', $shipment->order) }}">{{ $shipment->order->number }}</a></p>
            <p><strong>Transportadora</strong> {{ $shipment->carrier }}</p>
            <p><strong>Rastreio</strong> {{ $shipment->tracking_code }}</p>
            <p><strong>Destinatário</strong> {{ $shipment->order->customer_name }} — {{ $shipment->order->shippingAddress() }}</p>
        </div>
    </div>
    <div class="panel">
        <h2 class="panel-title">Itens enviados</h2>
        <table class="admin-grid">
            <thead><tr><th>Produto</th><th>Tamanho</th><th>Qtd</th></tr></thead>
            <tbody>
                @foreach ($shipment->order->items as $item)
                    <tr>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->size }}</td>
                        <td>{{ $item->quantity }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
