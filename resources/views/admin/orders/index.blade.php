@extends('layouts.admin')

@section('title', 'Pedidos')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Pedidos</h1>
        <div class="page-actions">
            <a class="btn" href="{{ route('admin.orders.export', request()->query()) }}">Exportar</a>
        </div>
    </div>

    <form method="get" class="panel">
        <div class="grid-toolbar">
            <input name="q" value="{{ request('q') }}" placeholder="Buscar por pedido ou cliente" style="height:32px;border:1px solid #adadad;padding:0 8px;min-width:220px">
            <button class="btn" type="submit">Buscar</button>
            <button class="btn" type="button" @click="filters = !filters">Filtros</button>
            <span class="spacer"></span>
            <span style="color:#8a837f">{{ $orders->total() }} registro(s) encontrado(s)</span>
            <select name="limit" onchange="this.form.submit()" style="height:32px;border:1px solid #adadad">
                @foreach ([20, 30, 50, 100, 200] as $n)
                    <option value="{{ $n }}" @selected(request('limit', 20) == $n)>{{ $n }}</option>
                @endforeach
            </select>
        </div>

        <div class="filters" :class="{ open: filters }" @if(request()->hasAny(['id','increment_id','bill_to','email','status','created_from','created_to','total_from','total_to'])) style="display:grid" @endif>
            <div class="field"><label>ID</label><input name="id" value="{{ request('id') }}"></div>
            <div class="field"><label>Pedido</label><input name="increment_id" value="{{ request('increment_id') }}"></div>
            <div class="field"><label>Cliente</label><input name="bill_to" value="{{ request('bill_to') }}"></div>
            <div class="field"><label>E-mail</label><input name="email" value="{{ request('email') }}"></div>
            <div class="field">
                <label>Status</label>
                <select name="status">
                    <option value="">Qualquer</option>
                    @foreach (['pending','processing','complete','holded','canceled','closed'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $statuses[$status] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Data de</label><input type="date" name="created_from" value="{{ request('created_from') }}"></div>
            <div class="field"><label>Data até</label><input type="date" name="created_to" value="{{ request('created_to') }}"></div>
            <div class="field"><label>Total de</label><input name="total_from" value="{{ request('total_from') }}"></div>
            <div class="field"><label>Total até</label><input name="total_to" value="{{ request('total_to') }}"></div>
            <div class="field" style="align-self:end;display:flex;gap:8px">
                <button class="btn btn-primary" type="submit">Aplicar filtros</button>
                <a class="btn" href="{{ route('admin.orders.index') }}">Limpar</a>
            </div>
        </div>
    </form>

    <form method="post" action="{{ route('admin.orders.mass') }}" class="panel">
        @csrf
        <div class="grid-toolbar">
            <select name="mass_action" required>
                <option value="">Ações</option>
                <option value="hold">Colocar em espera</option>
                <option value="unhold">Retirar da espera</option>
                <option value="cancel">Cancelar</option>
            </select>
            <button class="btn" type="submit">Aplicar</button>
        </div>

        @if ($orders->isEmpty())
            <div class="empty">Nenhum registro encontrado.</div>
        @else
            <table class="admin-grid">
                <thead>
                    <tr>
                        <th><input type="checkbox" onclick="document.querySelectorAll('[name=\'selected[]\']').forEach(c => c.checked = this.checked)"></th>
                        <th>ID</th>
                        <th>Data</th>
                        <th>Cliente</th>
                        <th>Entrega</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>E-mail</th>
                        <th>Pagamento</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><input type="checkbox" name="selected[]" value="{{ $order->id }}"></td>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ brl($order->total) }}</td>
                            <td><span class="status status-{{ $order->normalizedStatus() }}">{{ $order->statusLabel() }}</span></td>
                            <td>{{ $order->email }}</td>
                            <td>{{ $order->paymentLabel() }}</td>
                            <td><a href="{{ route('admin.orders.show', $order) }}">Ver</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $orders->onEachSide(1)->links('pagination.admin') }}
        @endif
    </form>
@endsection
