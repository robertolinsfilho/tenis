@extends('layouts.store')

@section('title', 'Rastreamento — '.config('store.name'))

@section('content')
    <div class="max-w-xl mx-auto px-4 py-12">
        <h1 class="font-display text-5xl">Rastreamento de pedido</h1>
        <form method="get" class="mt-8 space-y-4">
            <label class="text-sm block">Número do pedido
                <input name="number" value="{{ request('number') }}" placeholder="KCK-20260905-XXXX" class="mt-1 w-full border px-3 py-2">
            </label>
            <label class="text-sm block">E-mail da compra
                <input type="email" name="email" value="{{ request('email') }}" class="mt-1 w-full border px-3 py-2">
            </label>
            <button class="bg-gold text-black px-6 py-3 text-sm uppercase tracking-wide font-semibold">Consultar</button>
        </form>

        @if ($order)
            <div class="mt-10 border p-5">
                <p class="text-sm text-neutral-500">Pedido</p>
                <p class="font-display text-3xl">{{ $order->number }}</p>
                <p class="mt-3 text-sm">Status: <strong>{{ $order->statusLabel() }}</strong></p>
                <p class="text-sm mt-1">Rastreio: <strong>{{ $order->tracking_code }}</strong></p>
                <p class="text-sm mt-1">Entrega: {{ $order->city }}/{{ $order->state }}</p>
                <ul class="mt-4 text-sm space-y-1">
                    @foreach ($order->items as $item)
                        <li>{{ $item->quantity }}x {{ $item->title }} ({{ $item->size }})</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection
