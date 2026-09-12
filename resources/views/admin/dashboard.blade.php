@extends('layouts.admin')

@section('title', 'Painel')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Painel</h1>
    </div>

    <div class="kpis">
        <div class="kpi">
            <span>Vendas totais</span>
            <b>{{ brl($lifetimeSales) }}</b>
        </div>
        <div class="kpi">
            <span>Ticket médio</span>
            <b>{{ brl($averageOrder) }}</b>
        </div>
        <div class="kpi">
            <span>Pedidos</span>
            <b>{{ $orderCount }}</b>
        </div>
        <div class="kpi">
            <span>Clientes</span>
            <b>{{ $customerCount }}</b>
        </div>
        <div class="kpi">
            <span>Produtos</span>
            <b>{{ $productCount }}</b>
        </div>
    </div>

    @php
        $maxAmount = max(1, $chart->max('amount'));
        $maxOrders = max(1, $chart->max('orders'));
    @endphp

    <div class="dash-grid">
        <div class="panel">
            <h2 class="panel-title">Faturamento (últimos 7 dias)</h2>
            <div class="panel-body">
                <div class="chart">
                    @foreach ($chart as $point)
                        <div class="chart-col">
                            <div class="chart-bar" style="height: {{ max(2, ($point['amount'] / $maxAmount) * 150) }}px" title="{{ brl($point['amount']) }} · {{ $point['orders'] }} pedidos"></div>
                            <small>{{ $point['label'] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="panel">
            <h2 class="panel-title">Mais vendidos</h2>
            @if ($bestsellers->isEmpty())
                <div class="empty">Nenhum registro encontrado.</div>
            @else
                <table class="admin-grid">
                    <thead>
                        <tr><th>Produto</th><th>Qtd</th><th>Receita</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($bestsellers as $row)
                            <tr>
                                <td>{{ $row->title }}</td>
                                <td>{{ $row->qty }}</td>
                                <td>{{ brl($row->revenue) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div class="panel">
        <h2 class="panel-title">Últimos pedidos</h2>
        @if ($lastOrders->isEmpty())
            <div class="empty">Nenhum registro encontrado.</div>
        @else
            <table class="admin-grid">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Itens</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lastOrders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}">{{ $order->customer_name }}</a>
                                <div style="color:#8a837f;font-size:12px">{{ $order->number }}</div>
                            </td>
                            <td>{{ $order->items_count }}</td>
                            <td>{{ brl($order->total) }}</td>
                            <td><span class="status status-{{ $order->normalizedStatus() }}">{{ $order->statusLabel() }}</span></td>
                            <td><a href="{{ route('admin.orders.show', $order) }}">Ver</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
