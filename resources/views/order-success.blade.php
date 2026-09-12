@extends('layouts.store')

@section('title', 'Pedido '.$order->number.' — '.config('store.name'))

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-12">
        @if ($order->isPaid())
            <p class="text-xs uppercase tracking-widest text-emerald-700">Pagamento confirmado</p>
            <h1 class="font-display text-5xl mt-2">Valeu, {{ $order->customer_name }}</h1>
            <p class="mt-4 text-neutral-600">Seu pedido <strong>{{ $order->number }}</strong> foi pago. Guarde o código de rastreio <strong>{{ $order->tracking_code }}</strong>.</p>
        @else
            <p class="text-xs uppercase tracking-widest text-amber-700">Aguardando pagamento</p>
            <h1 class="font-display text-5xl mt-2">Quase lá, {{ $order->customer_name }}</h1>
            <p class="mt-4 text-neutral-600">O pedido <strong>{{ $order->number }}</strong> está reservado. Conclua o pagamento na InfinitePay para confirmarmos a compra.</p>
            @if (session('error'))
                <p class="mt-3 text-sm text-red-600">{{ session('error') }}</p>
            @endif
            <form method="post" action="{{ route('checkout.pay', $order->number) }}" class="mt-6">
                @csrf
                <button class="bg-gold text-black px-8 py-3 uppercase tracking-wide text-sm font-semibold">Pagar agora</button>
            </form>
        @endif

        <div class="mt-8 border divide-y">
            @foreach ($order->items as $item)
                <div class="flex justify-between p-4 text-sm">
                    <span>{{ $item->quantity }}x {{ $item->title }} · tam. {{ $item->size }}</span>
                    <span>{{ brl($item->price * $item->quantity) }}</span>
                </div>
            @endforeach
        </div>
        <div class="mt-4 flex justify-between font-semibold">
            <span>Total ({{ $order->payment_method === 'pix' ? 'Pix' : 'Cartão' }})</span>
            <span>{{ brl($order->total) }}</span>
        </div>
        @if ($order->infinitepay_receipt_url)
            <a href="{{ $order->infinitepay_receipt_url }}" target="_blank" rel="noopener" class="inline-block mt-6 underline">Ver comprovante</a>
        @endif
        <a href="{{ route('track') }}" class="inline-block mt-8 underline">Acompanhar pedido</a>
    </div>
@endsection
