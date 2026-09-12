@extends('layouts.admin')

@section('title', 'Produtos')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Produtos</h1>
        <div class="page-actions">
            <a class="btn btn-primary" href="{{ route('admin.products.create') }}">Adicionar produto</a>
        </div>
    </div>

    <form method="get" class="panel">
        <div class="grid-toolbar">
            <input name="q" value="{{ request('q') }}" placeholder="Buscar por nome ou SKU" style="height:32px;border:1px solid #adadad;padding:0 8px;min-width:220px">
            <button class="btn" type="submit">Buscar</button>
            <button class="btn" type="button" @click="filters = !filters">Filtros</button>
            <span class="spacer"></span>
            <span style="color:#8a837f">{{ $products->total() }} registro(s) encontrado(s)</span>
            <select name="limit" onchange="this.form.submit()" style="height:32px;border:1px solid #adadad">
                @foreach ([20, 30, 50, 100] as $n)
                    <option value="{{ $n }}" @selected(request('limit', 20) == $n)>{{ $n }}</option>
                @endforeach
            </select>
        </div>
        <div class="filters" :class="{ open: filters }">
            <div class="field"><label>ID</label><input name="id" value="{{ request('id') }}"></div>
            <div class="field"><label>Nome</label><input name="name" value="{{ request('name') }}"></div>
            <div class="field"><label>SKU</label><input name="sku" value="{{ request('sku') }}"></div>
            <div class="field">
                <label>Status</label>
                <select name="status">
                    <option value="">Qualquer</option>
                    <option value="enabled" @selected(request('status') === 'enabled')>Ativo</option>
                    <option value="disabled" @selected(request('status') === 'disabled')>Inativo</option>
                </select>
            </div>
            <div class="field"><label>Preço de</label><input name="price_from" value="{{ request('price_from') }}"></div>
            <div class="field"><label>Preço até</label><input name="price_to" value="{{ request('price_to') }}"></div>
            <div class="field" style="align-self:end;display:flex;gap:8px">
                <button class="btn btn-primary" type="submit">Aplicar filtros</button>
                <a class="btn" href="{{ route('admin.products.index') }}">Limpar</a>
            </div>
        </div>
    </form>

    <form method="post" action="{{ route('admin.products.mass') }}" class="panel" x-data="{ action: '{{ old('mass_action', '') }}', applySearch: false }"
          @submit="if (action === 'change_price') { return confirm(applySearch ? 'Alterar o preço de todos os {{ $products->total() }} produtos desta busca?' : 'Alterar o preço dos produtos selecionados?'); }">
        @csrf
        @foreach (['q', 'id', 'name', 'sku', 'status', 'price_from', 'price_to'] as $field)
            <input type="hidden" name="{{ $field }}" value="{{ request($field) }}">
        @endforeach
        <div class="grid-toolbar" style="flex-wrap:wrap">
            <select name="mass_action" x-model="action" required>
                <option value="">Ações</option>
                <option value="enable">Ativar</option>
                <option value="disable">Desativar</option>
                <option value="change_price">Alterar preço</option>
            </select>
            <label x-show="action === 'change_price'" x-cloak style="display:flex;align-items:center;gap:8px">
                Novo preço
                <input name="price" type="text" inputmode="decimal" placeholder="399,90" value="{{ old('price') }}" style="height:32px;border:1px solid #adadad;padding:0 8px;width:120px" :required="action === 'change_price'">
            </label>
            <label style="display:flex;align-items:center;gap:8px;color:#41362f">
                <input type="checkbox" name="apply_to_search" value="1" x-model="applySearch">
                Aplicar a todos os {{ $products->total() }} resultados da busca
            </label>
            <button class="btn" type="submit">Aplicar</button>
        </div>
        @if ($products->isEmpty())
            <div class="empty">Nenhum registro encontrado.</div>
        @else
            <table class="admin-grid">
                <thead>
                    <tr>
                        <th><input type="checkbox" title="Selecionar todos desta página" onclick="document.querySelectorAll('[name=\'selected[]\']').forEach(c => c.checked = this.checked)"></th>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>SKU</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Status</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td><input type="checkbox" name="selected[]" value="{{ $product->id }}"></td>
                            <td>{{ $product->id }}</td>
                            <td>
                                @if ($product->coverUrl())
                                    <img class="thumb" src="{{ $product->coverUrl() }}" alt="">
                                @endif
                            </td>
                            <td><a href="{{ route('admin.products.show', $product) }}">{{ $product->title }}</a></td>
                            <td>{{ $product->type ?: 'Produto simples' }}</td>
                            <td>{{ $product->handle }}</td>
                            <td>{{ brl($product->price) }}</td>
                            <td>{{ $product->variants->where('available', true)->count() }} / {{ $product->variants->count() }}</td>
                            <td><span class="status {{ $product->available ? 'status-complete' : 'status-canceled' }}">{{ $product->available ? 'Ativo' : 'Inativo' }}</span></td>
                            <td><a href="{{ route('admin.products.show', $product) }}">Editar</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $products->links('pagination.admin') }}
        @endif
    </form>
@endsection
