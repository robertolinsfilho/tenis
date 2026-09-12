@extends('layouts.admin')

@section('title', $customer->name)

@section('content')
    <form method="post" action="{{ route('admin.customers.update', $customer) }}">
        @csrf
        @method('PUT')
        <div class="page-head">
            <h1 class="page-title">{{ $customer->name }}</h1>
            <div class="page-actions">
                <a class="btn btn-back" href="{{ route('admin.customers.index') }}">Voltar</a>
                <button class="btn btn-primary" type="submit">Salvar cliente</button>
            </div>
        </div>
        <div class="two">
            <div class="panel">
                <h2 class="panel-title">Dados da conta</h2>
                <div class="panel-body form-grid">
                    <label>Nome</label>
                    <input name="name" value="{{ old('name', $customer->name) }}" required>
                    <label>E-mail</label>
                    <input value="{{ $customer->email }}" disabled>
                    <label>Telefone</label>
                    <input name="phone" value="{{ old('phone', $customer->phone) }}">
                    <label>Grupo</label>
                    <input value="Geral" disabled>
                </div>
            </div>
            <div class="panel">
                <h2 class="panel-title">Total comprado</h2>
                <div class="panel-body">
                    <p style="font-size:28px;margin:0">{{ brl($lifetime) }}</p>
                    <p style="color:#8a837f">{{ $orders->count() }} pedido(s)</p>
                </div>
            </div>
        </div>
    </form>

    <div class="panel">
        <h2 class="panel-title">Pedidos</h2>
        @if ($orders->isEmpty())
            <div class="empty">Nenhum registro encontrado.</div>
        @else
            <table class="admin-grid">
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Data</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->number }}</td>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td>{{ $order->customer_name }}</td>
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
