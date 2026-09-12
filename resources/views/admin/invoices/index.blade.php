@extends('layouts.admin')

@section('title', 'Faturas')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Faturas</h1>
    </div>

    <form method="get" class="panel">
        <div class="grid-toolbar">
            <input name="q" value="{{ request('q') }}" placeholder="Buscar fatura" style="height:32px;border:1px solid #adadad;padding:0 8px;min-width:220px">
            <button class="btn" type="submit">Buscar</button>
            <span class="spacer"></span>
            <span style="color:#8a837f">{{ $invoices->total() }} registro(s) encontrado(s)</span>
        </div>
        @if ($invoices->isEmpty())
            <div class="empty">Nenhum registro encontrado.</div>
        @else
            <table class="admin-grid">
                <thead>
                    <tr>
                        <th>Fatura</th>
                        <th>Data</th>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->number }}</td>
                            <td>{{ $invoice->created_at->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('admin.orders.show', $invoice->order) }}">{{ $invoice->order->number }}</a></td>
                            <td>{{ $invoice->order->customer_name }}</td>
                            <td><span class="status status-{{ $invoice->order->normalizedStatus() }}">{{ $invoice->order->statusLabel() }}</span></td>
                            <td>{{ brl($invoice->total) }}</td>
                            <td><a href="{{ route('admin.invoices.show', $invoice) }}">Ver</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $invoices->links('pagination.admin') }}
        @endif
    </form>
@endsection
