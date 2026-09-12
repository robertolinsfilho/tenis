@extends('layouts.store')

@section('title', 'Carrinho — '.config('store.name'))

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-10">
        <h1 class="font-display text-5xl">Carrinho de compras</h1>

        @if ($items->isEmpty())
            <p class="mt-6 text-neutral-500">Seu carrinho está vazio no momento.</p>
            <a href="{{ route('home') }}" class="inline-block mt-4 underline">Continuar comprando</a>
        @else
            <div class="mt-8 space-y-6">
                @foreach ($items as $item)
                    <div class="flex gap-4 border-b border-gold/20 pb-6">
                        <a href="{{ route('product.show', $item['product']->handle) }}" class="w-24 h-24 bg-neutral-100 shrink-0 overflow-hidden">
                            <img src="{{ $item['product']->coverUrl() }}" alt="" class="w-full h-full object-contain p-1">
                        </a>
                        <div class="flex-1">
                            <a href="{{ route('product.show', $item['product']->handle) }}" class="font-medium">{{ $item['product']->title }}</a>
                            <p class="text-sm text-neutral-500 mt-1">Tamanho {{ $item['variant']->sizeLabel() }}</p>
                            <p class="mt-2">{{ brl($item['variant']->price) }}</p>
                            <div class="flex items-center gap-3 mt-3">
                                <form action="{{ route('cart.update') }}" method="post">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="variant_id" value="{{ $item['variant']->id }}">
                                    <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="10" class="w-16 border px-2 py-1" onchange="this.form.submit()">
                                </form>
                                <form action="{{ route('cart.remove') }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="variant_id" value="{{ $item['variant']->id }}">
                                    <button class="text-sm underline">Remover</button>
                                </form>
                            </div>
                        </div>
                        <p class="font-semibold">{{ brl($item['subtotal']) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 max-w-sm ml-auto space-y-2 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>{{ brl($subtotal) }}</span></div>
                <div class="flex justify-between text-gold"><span>Desconto Pix (5%)</span><span>- {{ brl($discount) }}</span></div>
                <div class="flex justify-between text-lg font-semibold pt-2 border-t border-gold/30"><span>Total no Pix</span><span class="text-gold">{{ brl($pixTotal) }}</span></div>
                <p class="text-neutral-500">ou {{ brl($subtotal) }} no cartão em 5x de {{ brl(installment_price($subtotal)) }} sem juros, ou em até 12x</p>
                <a href="{{ route('checkout.create') }}" class="block text-center bg-gold text-black py-3 uppercase tracking-wide mt-4 font-semibold">Finalizar compra</a>
            </div>
        @endif
    </div>
@endsection
