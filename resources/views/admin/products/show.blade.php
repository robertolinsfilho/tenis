@extends('layouts.admin')

@section('title', $product->title)

@section('content')
    <form method="post" action="{{ route('admin.products.update', $product) }}">
        @csrf
        @method('PUT')
        <div class="page-head">
            <h1 class="page-title">{{ $product->title }}</h1>
            <div class="page-actions">
                <a class="btn btn-back" href="{{ route('admin.products.index') }}">Voltar</a>
                <a class="btn" href="{{ route('product.show', $product->handle) }}" target="_blank">Ver na loja</a>
                <button class="btn btn-primary" type="submit">Salvar</button>
            </div>
        </div>

        <div class="panel">
            <h2 class="panel-title">Informações do produto</h2>
            <div class="panel-body form-grid">
                <label>Nome</label>
                <input name="title" value="{{ old('title', $product->title) }}" required>
                <label>SKU</label>
                <input name="handle" value="{{ old('handle', $product->handle) }}" required>
                <label>Preço</label>
                <input name="price" type="text" inputmode="decimal" value="{{ old('price', $product->price) }}" required>
                <label>De (preço anterior)</label>
                <input name="compare_at" type="text" inputmode="decimal" value="{{ old('compare_at', $product->compare_at) }}">
                <label>Marca</label>
                <input name="vendor" value="{{ old('vendor', $product->vendor) }}">
                <label>Tipo</label>
                <input name="type" value="{{ old('type', $product->type) }}">
                <label>Produto ativo</label>
                <div><input type="checkbox" name="available" value="1" @checked(old('available', $product->available))></div>
                <label>Descrição</label>
                <textarea name="description">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <div class="panel">
            <h2 class="panel-title">Tamanhos</h2>
            <p class="panel-body" style="padding-bottom:0;color:#8a837f">O preço do produto é aplicado em todos os tamanhos ao salvar.</p>
            <table class="admin-grid">
                <thead><tr><th>ID</th><th>Tamanho</th><th>Preço</th><th>Ativo</th></tr></thead>
                <tbody>
                    @foreach ($product->variants as $variant)
                        <tr>
                            <td>{{ $variant->id }}</td>
                            <td>{{ $variant->sizeLabel() }}</td>
                            <td>{{ brl($product->price) }}</td>
                            <td>
                                <input type="checkbox" name="variants[{{ $variant->id }}][available]" value="1" @checked($variant->available && $product->available)>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </form>

    <div class="panel">
        <h2 class="panel-title">Imagens</h2>
        <div class="panel-body">
            @if ($errors->has('images'))
                <p style="color:#b42318;margin-top:0">{{ $errors->first('images') }}</p>
            @endif
            <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:16px">
                @forelse ($product->images as $image)
                    <div style="width:140px;border:1px solid #e3e3e3;background:#fff;padding:8px">
                        <img src="{{ $image->url }}" alt="" style="width:100%;height:110px;object-fit:contain;display:block">
                        <form method="post" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" onsubmit="return confirm('Remover esta foto?')" style="margin-top:8px">
                            @csrf
                            @method('DELETE')
                            <button class="btn" type="submit" style="width:100%">Remover</button>
                        </form>
                    </div>
                @empty
                    <p style="margin:0;color:#8a837f">Sem imagens.</p>
                @endforelse
            </div>
            <form method="post" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data">
                @csrf
                <div class="form-grid" x-data>
                    <label>Adicionar fotos</label>
                    <div>
                        <div x-ref="slots">
                            <input type="file" name="images[]" accept="image/*" style="display:block;margin-bottom:8px">
                            <input type="file" name="images[]" accept="image/*" style="display:block;margin-bottom:8px">
                        </div>
                        <button class="btn" type="button" @click="const i = document.createElement('input'); i.type = 'file'; i.name = 'images[]'; i.accept = 'image/*'; i.style.display = 'block'; i.style.marginBottom = '8px'; $refs.slots.appendChild(i)">Adicionar outra foto</button>
                    </div>
                    <label>ou URLs</label>
                    <textarea name="image_urls" placeholder="Uma URL por linha"></textarea>
                </div>
                <div style="margin-top:14px">
                    <button class="btn btn-primary" type="submit">Salvar fotos</button>
                </div>
            </form>
        </div>
    </div>

    <div class="panel">
        <h2 class="panel-title">Categorias</h2>
        <div class="panel-body">
            @forelse ($product->collections as $collection)
                <a href="{{ route('admin.categories.show', $collection) }}">{{ $collection->title }}</a>@if (! $loop->last), @endif
            @empty
                <p>Este produto não está em nenhuma categoria.</p>
            @endforelse
        </div>
    </div>
@endsection
