@extends('layouts.store')

@section('title', $collection->title.' — '.config('store.name'))

@section('content')
    <div class="max-w-[1400px] mx-auto px-4 py-10">
        <p class="text-xs uppercase tracking-widest text-neutral-500">Coleção</p>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mt-2">
            <div>
                <h1 class="font-display text-5xl md:text-6xl">{{ $collection->title }}</h1>
                @if ($collection->subtitle)
                    <p class="text-neutral-500 mt-2">{{ $collection->subtitle }}</p>
                @endif
                <p class="text-sm text-neutral-500 mt-2">{{ $products->total() }} produtos</p>
            </div>
            <form method="get" class="text-sm">
                <select name="ordenar" onchange="this.form.submit()" class="px-3 py-2">
                    <option value="relevancia" @selected($sort === 'relevancia')>Relevância</option>
                    <option value="menor-preco" @selected($sort === 'menor-preco')>Menor preço</option>
                    <option value="maior-preco" @selected($sort === 'maior-preco')>Maior preço</option>
                    <option value="novos" @selected($sort === 'novos')>Mais novos</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 gap-y-10 mt-10">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product, 'compact' => true])
            @empty
                <p class="col-span-full text-neutral-500">Nenhum produto nesta coleção ainda.</p>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $products->links('vendor.pagination.store') }}
        </div>
    </div>
@endsection
