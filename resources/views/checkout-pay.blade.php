@extends('layouts.store')

@section('title', 'Pagar pedido '.$order->number.' — '.config('store.name'))

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-10 grid lg:grid-cols-[1.2fr_.8fr] gap-10" x-data="checkoutPay()">
        <div>
            <p class="text-xs uppercase tracking-widest text-gold-dark">Checkout</p>
            <h1 class="font-display text-5xl mt-2">Conclua o pagamento</h1>
            @if (! empty($testMode))
                <div class="mt-4 border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    Modo teste. Clique em <strong>Simular pagamento aprovado</strong> para concluir o pedido sem cobrar.
                </div>
            @endif
            <p class="mt-4 text-neutral-600">Pedido <strong>{{ $order->number }}</strong> · {{ $order->payment_method === 'pix' ? 'Pix com 5% OFF' : 'Cartão' }}.</p>
            <p class="mt-2 text-sm text-neutral-500" x-text="statusText">{{ ! empty($testMode) ? 'Pagamento de teste nesta loja.' : 'Você será enviado ao checkout da InfinitePay para pagar com Pix ou cartão.' }}</p>

            @if (session('error'))
                <p class="mt-4 text-sm text-red-600">{{ session('error') }}</p>
            @endif

            <div class="mt-8 border border-gold/30 p-6 space-y-4">
                <p class="text-lg font-semibold">{{ brl($order->total) }}</p>
                @if (! empty($testMode))
                    <form method="post" action="{{ route('checkout.pay.simulate', $order->number) }}">
                        @csrf
                        <button class="bg-gold text-black px-8 py-3 uppercase tracking-wide text-sm font-semibold">Simular pagamento aprovado</button>
                    </form>
                @elseif ($order->infinitepay_checkout_url)
                    <a href="{{ $order->infinitepay_checkout_url }}" class="inline-block bg-gold text-black px-8 py-3 uppercase tracking-wide text-sm font-semibold">Pagar na InfinitePay</a>
                    <form method="post" action="{{ route('checkout.pay.refresh', $order->number) }}">
                        @csrf
                        <button class="underline text-sm">Gerar novo link de pagamento</button>
                    </form>
                @endif
            </div>
        </div>

        <aside class="bg-neutral-50 border border-gold/30 p-6 h-fit">
            <h2 class="font-display text-3xl">Resumo</h2>
            <div class="mt-4 space-y-3 text-sm">
                @foreach ($order->items as $item)
                    <div class="flex justify-between gap-3">
                        <span>{{ $item->quantity }}x {{ $item->title }} ({{ $item->size }})</span>
                        <span>{{ brl($item->price * $item->quantity) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t mt-4 pt-4 space-y-1 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>{{ brl($order->subtotal) }}</span></div>
                @if ($order->discount > 0)
                    <div class="flex justify-between"><span>Desconto Pix</span><span>− {{ brl($order->discount) }}</span></div>
                @endif
                <div class="flex justify-between font-semibold text-base pt-2"><span>Total</span><span>{{ brl($order->total) }}</span></div>
            </div>
            <p class="mt-4 text-xs text-neutral-500">{{ $order->shippingAddress() }}</p>
        </aside>
    </div>

    <script>
        function checkoutPay() {
            return {
                statusText: 'Aguardando o pagamento na InfinitePay…',
                init() {
                    this.poll();
                },
                async poll() {
                    try {
                        const res = await fetch(@json(route('checkout.status', $order->number)), {
                            headers: { 'Accept': 'application/json' }
                        });
                        const data = await res.json();
                        if (data.paid && data.redirect) {
                            this.statusText = 'Pagamento confirmado. Redirecionando…';
                            window.location.href = data.redirect;
                            return;
                        }
                    } catch (e) {}
                    setTimeout(() => this.poll(), 4000);
                }
            }
        }
    </script>
@endsection
