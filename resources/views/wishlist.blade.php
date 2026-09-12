@extends('layouts.store')

@section('title', 'Lista de desejos — '.config('store.name'))

@section('content')
    <div class="max-w-[1400px] mx-auto px-4 py-10">
        <h1 class="font-display text-5xl">Lista de desejos</h1>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 gap-y-10 mt-10">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product, 'compact' => true])
            @empty
                <p class="col-span-full text-neutral-500">Sua lista está vazia. Explore a loja e salve os pares favoritos.</p>
            @endforelse
        </div>
    </div>
@endsection
