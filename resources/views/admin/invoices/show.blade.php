@extends('layouts.admin')

@section('title', 'Fatura '.$invoice->number)

@section('content')
    <div class="page-head">
        <h1 class="page-title">Fatura {{ $invoice->number }}</h1>
        <div class="page-actions">
            <a class="btn btn-back" href="{{ route('admin.invoices.index') }}">Voltar</a>
            <button class="btn" type="button" onclick="window.print()">Imprimir</button>
        </div>
    </div>

    <div class="panel">
        <h2 class="panel-title">Pedido e conta</h2>
        <div class="panel-body two">
            <div>
                <p><strong>Pedido</strong> <a href="{{ route('admin.orders.show', $invoice->order) }}">{{ $invoice->order->number }}</a></p>
                <p><strong>Data da fatura</strong> {{ $invoice->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Status</strong> {{ $invoice->order->statusLabel() }}</p>
            </div>
            <div>
                <p><strong>Cliente</strong> {{ $invoice->order->customer_name }}</p>
                <p><strong>E-mail</strong> {{ $invoice->order->email }}</p>
                <p><strong>Pagamento</strong> {{ $invoice->order->paymentLabel() }}</p>
            </div>
        </div>
    </div>

    <div class="panel">
        <h2 class="panel-title">Itens faturados</h2>
        <table class="admin-grid">
            <thead><tr><th>Produto</th><th>Tamanho</th><th>Preço</th><th>Qtd</th><th>Subtotal</th></tr></thead>
            <tbody>
                @foreach ($invoice->order->items as $item)
                    <tr>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->size }}</td>
                        <td>{{ brl($item->price) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ brl($item->price * $item->quantity) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
