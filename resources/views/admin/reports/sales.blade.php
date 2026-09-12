@extends('layouts.admin')

@section('title', 'Relatório de pedidos')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Relatório de pedidos</h1>
    </div>
    <form method="get" class="panel">
        <div class="grid-toolbar">
            <div class="field"><label>De</label><input type="date" name="from" value="{{ $from }}"></div>
            <div class="field"><label>Até</label><input type="date" name="to" value="{{ $to }}"></div>
            <button class="btn btn-primary" type="submit">Ver relatório</button>
            <span class="spacer"></span>
            <span>{{ $totals['orders'] }} pedido(s) · {{ brl($totals['total']) }}</span>
        </div>
        <table class="admin-grid">
            <thead>
                <tr>
                    <th>Período</th>
                    <th>Pedidos</th>
                    <th>Subtotal</th>
                    <th>Descontos</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($row->day)->format('d/m/Y') }}</td>
                        <td>{{ $row->orders }}</td>
                        <td>{{ brl($row->subtotal) }}</td>
                        <td>{{ brl($row->discount) }}</td>
                        <td>{{ brl($row->total) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Nenhum registro encontrado.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th>{{ $totals['orders'] }}</th>
                    <th>{{ brl($totals['subtotal']) }}</th>
                    <th>{{ brl($totals['discount']) }}</th>
                    <th>{{ brl($totals['total']) }}</th>
                </tr>
            </tfoot>
        </table>
    </form>
@endsection
