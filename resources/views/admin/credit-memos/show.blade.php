@extends('layouts.admin')

@section('title', 'Reembolso '.$memo->number)

@section('content')
    <div class="page-head">
        <h1 class="page-title">Reembolso {{ $memo->number }}</h1>
        <div class="page-actions">
            <a class="btn btn-back" href="{{ route('admin.credit-memos.index') }}">Voltar</a>
        </div>
    </div>
    <div class="panel">
        <h2 class="panel-title">Dados do reembolso</h2>
        <div class="panel-body">
            <p><strong>Pedido</strong> <a href="{{ route('admin.orders.show', $memo->order) }}">{{ $memo->order->number }}</a></p>
            <p><strong>Cliente</strong> {{ $memo->order->customer_name }}</p>
            <p><strong>Valor</strong> {{ brl($memo->total) }}</p>
            <p><strong>Data</strong> {{ $memo->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>
    <div class="panel">
        <h2 class="panel-title">Itens reembolsados</h2>
        <table class="admin-grid">
            <thead><tr><th>Produto</th><th>Tamanho</th><th>Qtd</th><th>Valor</th></tr></thead>
            <tbody>
                @foreach ($memo->order->items as $item)
                    <tr>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->size }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ brl($item->price * $item->quantity) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
