@extends('layouts.store')

@section('title', 'Busca — '.config('store.name'))

@section('content')
    <div class="max-w-[1400px] mx-auto px-4 py-10">
        <h1 class="font-display text-5xl">Busca</h1>
        <p class="text-neutral-500 mt-2">
            @if ($q !== '')
                Resultados para “{{ $q }}” · {{ $products->total() }} produtos
            @else
                Digite o que você procura
            @endif
        </p>
        <form action="{{ route('search') }}" class="mt-6 max-w-xl">
            <input type="search" name="q" value="{{ $q }}" placeholder="Estou procurando por…" class="w-full border px-4 py-3">
        </form>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 gap-y-10 mt-10">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product, 'compact' => true])
            @endforeach
        </div>
        <div class="mt-10">{{ $products->links('vendor.pagination.store') }}</div>
    </div>
@endsection
