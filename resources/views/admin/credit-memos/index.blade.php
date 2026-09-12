@extends('layouts.admin')

@section('title', 'Reembolsos')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Reembolsos</h1>
    </div>
    <form method="get" class="panel">
        <div class="grid-toolbar">
            <input name="q" value="{{ request('q') }}" placeholder="Buscar reembolso" style="height:32px;border:1px solid #adadad;padding:0 8px;min-width:220px">
            <button class="btn" type="submit">Buscar</button>
            <span class="spacer"></span>
            <span style="color:#8a837f">{{ $memos->total() }} registro(s) encontrado(s)</span>
        </div>
        @if ($memos->isEmpty())
            <div class="empty">Nenhum registro encontrado.</div>
        @else
            <table class="admin-grid">
                <thead>
                    <tr>
                        <th>Reembolso</th>
                        <th>Data</th>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Valor</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($memos as $memo)
                        <tr>
                            <td>{{ $memo->number }}</td>
                            <td>{{ $memo->created_at->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('admin.orders.show', $memo->order) }}">{{ $memo->order->number }}</a></td>
                            <td>{{ $memo->order->customer_name }}</td>
                            <td>{{ brl($memo->total) }}</td>
                            <td><a href="{{ route('admin.credit-memos.show', $memo) }}">Ver</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $memos->links('pagination.admin') }}
        @endif
    </form>
@endsection
