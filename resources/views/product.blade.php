@extends('layouts.store')

@section('title', $product->title.' — '.config('store.name'))

@section('content')
    <div class="max-w-[1400px] mx-auto px-4 py-8" x-data="{ image: '{{ $product->coverUrl() }}' }">
        <p class="text-xs text-neutral-500 mb-4">
            <a href="{{ route('home') }}" class="hover:underline">Início</a>
            <span class="mx-1">/</span>
            <a href="{{ route('collection.show', 'all') }}" class="hover:underline">Loja</a>
            <span class="mx-1">/</span>
            {{ $product->vendor }}
        </p>

        <div class="grid lg:grid-cols-2 gap-10">
            <div>
                <div class="bg-neutral-100 border border-neutral-200 aspect-square overflow-hidden">
                    <img :src="image" alt="{{ $product->title }}" class="w-full h-full object-contain p-6">
                </div>
                <div class="grid grid-cols-5 gap-2 mt-3">
                    @foreach ($product->images as $image)
                        <button type="button" @click="image = '{{ $image->url }}'" class="bg-neutral-100 aspect-square overflow-hidden border border-transparent hover:border-gold">
                            <img src="{{ $image->url }}" alt="" class="w-full h-full object-contain p-1">
                        </button>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="text-xs uppercase tracking-widest text-neutral-500">{{ $product->vendor }}</p>
                <h1 class="font-display text-4xl md:text-5xl mt-2 leading-none">{{ $product->title }}</h1>

                @if ($product->discountPercent())
                    <span class="inline-block mt-4 bg-red-600 text-white text-xs font-semibold px-2 py-1">-{{ $product->discountPercent() }}%</span>
                @endif

                <div class="mt-5">
                    @if ($product->compare_at && $product->compare_at > $product->price)
                        <p class="text-neutral-400 line-through">{{ brl($product->compare_at) }}</p>
                    @endif
                    <p class="text-3xl font-semibold">{{ brl($product->price) }}</p>
                    <p class="text-sm text-neutral-600 mt-1">
                        {{ brl($product->pixPrice()) }} no <strong>Pix</strong>
                        ou <strong>5x</strong> de <strong>{{ brl($product->installment()) }}</strong> sem juros
                        <span class="block">ou em até 12x</span>
                    </p>
                </div>

                <form action="{{ route('cart.add') }}" method="post" class="mt-8">
                    @csrf
                    <p class="text-sm font-medium mb-2">Tamanho</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($product->variants as $index => $variant)
                            <label class="cursor-pointer">
                                <input type="radio" name="variant_id" value="{{ $variant->id }}" class="peer sr-only" @checked($index === 0) @disabled(! $variant->available)>
                                <span class="inline-flex min-w-12 justify-center px-3 py-2 border border-gold/40 text-sm peer-checked:bg-gold peer-checked:text-black peer-disabled:opacity-30">
                                    {{ $variant->sizeLabel() }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div class="flex gap-3 mt-6">
                        <label class="text-sm">
                            <span class="sr-only">Quantidade</span>
                            <input type="number" name="qty" value="1" min="1" max="10" class="w-20 border px-3 py-3">
                        </label>
                        <button class="flex-1 bg-gold text-black py-3 uppercase tracking-wide text-sm font-semibold">Adicionar ao carrinho</button>
                    </div>
                </form>

                <form action="{{ route('wishlist.toggle') }}" method="post" class="mt-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button class="text-sm underline underline-offset-4">Adicionar à lista de desejos</button>
                </form>

                <ul class="mt-8 space-y-2 text-sm text-neutral-600">
                    <li>5% OFF via Pix</li>
                    <li>Envio em até 5 dias para todo o Brasil</li>
                    <li>5x sem juros ou em até 12x no cartão</li>
                    <li>Troque ou devolva com facilidade</li>
                </ul>

                <div class="mt-8 text-sm leading-relaxed text-neutral-600">
                    {{ $product->description }}
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-16">
                <h2 class="font-display text-4xl mb-6">Você também pode gostar</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($related as $item)
                        @include('partials.product-card', ['product' => $item, 'compact' => true])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
