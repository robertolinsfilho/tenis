@extends('layouts.store')

@section('title', 'Minha conta — '.config('store.name'))

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-10">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-5xl">Olá, {{ auth()->user()->name }}</h1>
                <p class="text-neutral-500 mt-1">{{ auth()->user()->email }}</p>
            </div>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button class="underline text-sm">Sair</button>
            </form>
        </div>

        <h2 class="font-display text-3xl mt-10">Pedidos</h2>
        <div class="mt-4 space-y-4">
            @forelse ($orders as $order)
                <a href="{{ route('order.show', $order->number) }}" class="block border border-gold/30 p-4 hover:bg-gold/10">
                    <div class="flex justify-between text-sm">
                        <span class="font-semibold">{{ $order->number }}</span>
                        <span>{{ brl($order->total) }}</span>
                    </div>
                    <p class="text-neutral-500 text-sm mt-1">{{ $order->created_at->format('d/m/Y') }} · {{ $order->items->count() }} item(ns) · {{ $order->isPaid() ? $order->paymentLabel() : 'Aguardando pagamento' }}</p>
                </a>
            @empty
                <p class="text-neutral-500">Você ainda não fez pedidos.</p>
            @endforelse
        </div>
    </div>
@endsection
