@extends('layouts.admin')

@section('title', 'Clientes')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Clientes</h1>
    </div>
    <form method="get" class="panel">
        <div class="grid-toolbar">
            <input name="q" value="{{ request('q') }}" placeholder="Buscar cliente" style="height:32px;border:1px solid #adadad;padding:0 8px;min-width:220px">
            <button class="btn" type="submit">Buscar</button>
            <span class="spacer"></span>
            <span style="color:#8a837f">{{ $customers->total() }} registro(s) encontrado(s)</span>
        </div>
        @if ($customers->isEmpty())
            <div class="empty">Nenhum registro encontrado.</div>
        @else
            <table class="admin-grid">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Grupo</th>
                        <th>Pedidos</th>
                        <th>Total comprado</th>
                        <th>Cadastro</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        @php $stat = $stats[$customer->email] ?? null; @endphp
                        <tr>
                            <td>{{ $customer->id }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone ?: '—' }}</td>
                            <td>Geral</td>
                            <td>{{ $stat->order_count ?? 0 }}</td>
                            <td>{{ brl($stat->lifetime ?? 0) }}</td>
                            <td>{{ $customer->created_at->format('d/m/Y') }}</td>
                            <td><a href="{{ route('admin.customers.show', $customer) }}">Editar</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $customers->links('pagination.admin') }}
        @endif
    </form>
@endsection
