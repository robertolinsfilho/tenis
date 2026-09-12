@extends('layouts.admin')

@section('title', 'Adicionar produto')

@section('content')
    <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="page-head">
            <h1 class="page-title">Adicionar produto</h1>
            <div class="page-actions">
                <a class="btn btn-back" href="{{ route('admin.products.index') }}">Voltar</a>
                <button class="btn btn-primary" type="submit">Salvar produto</button>
            </div>
        </div>

        @if ($errors->any())
            <div class="panel"><div class="panel-body" style="color:#b42318">{{ $errors->first() }}</div></div>
        @endif

        <div class="panel">
            <h2 class="panel-title">Informações do produto</h2>
            <div class="panel-body form-grid">
                <label>Nome</label>
                <input name="title" value="{{ old('title') }}" required>
                <label>SKU</label>
                <input name="handle" value="{{ old('handle') }}" placeholder="gerado pelo nome se ficar vazio">
                <label>Preço</label>
                <input name="price" type="text" inputmode="decimal" value="{{ old('price') }}" required placeholder="399,90">
                <label>De (preço anterior)</label>
                <input name="compare_at" type="text" inputmode="decimal" value="{{ old('compare_at') }}">
                <label>Marca</label>
                <input name="vendor" value="{{ old('vendor') }}">
                <label>Tipo</label>
                <input name="type" value="{{ old('type') }}" placeholder="Tênis, Camisa de futebol…">
                <label>Produto ativo</label>
                <div><input type="checkbox" name="available" value="1" @checked(old('available', true))></div>
                <label>Descrição</label>
                <textarea name="description">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="panel">
            <h2 class="panel-title">Tamanhos</h2>
            <div class="panel-body form-grid">
                <label>Tamanhos</label>
                <input name="sizes" value="{{ old('sizes', '38, 39, 40, 41, 42, 43') }}" placeholder="38, 39, 40 ou P, M, G">
            </div>
        </div>

        <div class="panel">
            <h2 class="panel-title">Imagens</h2>
            <div class="panel-body form-grid">
                <label>Fotos</label>
                <div x-data>
                    <p style="margin:0 0 10px;color:#8a837f">Cada campo envia uma foto. Use “Adicionar outra foto” para incluir mais de uma.</p>
                    <div x-ref="slots">
                        <input type="file" name="images[]" accept="image/*" style="display:block;margin-bottom:8px">
                        <input type="file" name="images[]" accept="image/*" style="display:block;margin-bottom:8px">
                        <input type="file" name="images[]" accept="image/*" style="display:block;margin-bottom:8px">
                    </div>
                    <button class="btn" type="button" @click="const i = document.createElement('input'); i.type = 'file'; i.name = 'images[]'; i.accept = 'image/*'; i.style.display = 'block'; i.style.marginBottom = '8px'; $refs.slots.appendChild(i)">Adicionar outra foto</button>
                </div>
                <label>ou URLs</label>
                <textarea name="image_urls" placeholder="Uma URL por linha">{{ old('image_urls') }}</textarea>
            </div>
        </div>

        <div class="panel">
            <h2 class="panel-title">Categorias</h2>
            <div class="panel-body" style="display:flex;flex-wrap:wrap;gap:10px 18px">
                @forelse ($collections as $collection)
                    <label style="display:flex;align-items:center;gap:6px">
                        <input type="checkbox" name="collections[]" value="{{ $collection->id }}" @checked(collect(old('collections', []))->contains($collection->id))>
                        {{ $collection->title }}
                    </label>
                @empty
                    <p>Nenhuma categoria cadastrada.</p>
                @endforelse
            </div>
        </div>
    </form>
@endsection
