@extends('layouts.admin')

@section('title', 'Categorias')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Categorias</h1>
    </div>
    <form method="get" class="panel">
        <div class="grid-toolbar">
            <input name="q" value="{{ request('q') }}" placeholder="Buscar categoria" style="height:32px;border:1px solid #adadad;padding:0 8px;min-width:220px">
            <button class="btn" type="submit">Buscar</button>
            <span class="spacer"></span>
            <span style="color:#8a837f">{{ $categories->total() }} registro(s) encontrado(s)</span>
        </div>
        <table class="admin-grid">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>URL</th>
                    <th>Produtos</th>
                    <th>Na home</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->title }}</td>
                        <td>{{ $category->handle }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td>{{ $category->is_home ? 'Sim' : 'Não' }}</td>
                        <td><a href="{{ route('admin.categories.show', $category) }}">Editar</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $categories->links('pagination.admin') }}
    </form>
@endsection
