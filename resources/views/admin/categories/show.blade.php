@extends('layouts.admin')

@section('title', $category->title)

@section('content')
    <form method="post" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')
        <div class="page-head">
            <h1 class="page-title">{{ $category->title }}</h1>
            <div class="page-actions">
                <a class="btn btn-back" href="{{ route('admin.categories.index') }}">Voltar</a>
                <a class="btn" href="{{ route('collection.show', $category->handle) }}" target="_blank">Ver na loja</a>
                <button class="btn btn-primary" type="submit">Salvar</button>
            </div>
        </div>
        <div class="panel">
            <h2 class="panel-title">Informações gerais</h2>
            <div class="panel-body form-grid">
                <label>Nome</label>
                <input name="title" value="{{ old('title', $category->title) }}" required>
                <label>Subtítulo</label>
                <input name="subtitle" value="{{ old('subtitle', $category->subtitle) }}">
                <label>Posição</label>
                <input name="position" type="number" value="{{ old('position', $category->position) }}">
                <label>Mostrar na home</label>
                <div><input type="checkbox" name="is_home" value="1" @checked(old('is_home', $category->is_home))></div>
                <label>Descrição</label>
                <textarea name="description">{{ old('description', $category->description) }}</textarea>
            </div>
        </div>
    </form>

    <div class="panel">
        <h2 class="panel-title">Produtos da categoria</h2>
        <table class="admin-grid">
            <thead><tr><th></th><th>Nome</th><th>SKU</th><th>Preço</th></tr></thead>
            <tbody>
                @foreach ($category->products as $product)
                    <tr>
                        <td>@if ($product->coverUrl())<img class="thumb" src="{{ $product->coverUrl() }}" alt="">@endif</td>
                        <td><a href="{{ route('admin.products.show', $product) }}">{{ $product->title }}</a></td>
                        <td>{{ $product->handle }}</td>
                        <td>{{ brl($product->price) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
