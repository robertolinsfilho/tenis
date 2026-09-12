@extends('layouts.store')

@section('title', 'FAQ — '.config('store.name'))

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-12">
        <h1 class="font-display text-6xl">Perguntas frequentes</h1>
        <div class="mt-8 space-y-6 text-sm leading-relaxed">
            <div>
                <h2 class="font-semibold text-base">Como rastreio meu pedido?</h2>
                <p class="text-neutral-600 mt-1">Use a página de rastreamento com o número do pedido e o e-mail da compra.</p>
            </div>
            <div>
                <h2 class="font-semibold text-base">Quais pagamentos aceitam?</h2>
                <p class="text-neutral-600 mt-1">Pix com 5% de desconto e cartão em 5x sem juros ou em até 12x.</p>
            </div>
            <div>
                <h2 class="font-semibold text-base">Qual o prazo de entrega?</h2>
                <p class="text-neutral-600 mt-1">Frete grátis de 7 a 14 dias. Itens de pronta entrega saem mais rápido.</p>
            </div>
            <div>
                <h2 class="font-semibold text-base">Como funciona a troca?</h2>
                <p class="text-neutral-600 mt-1">Você tem 7 dias corridos após o recebimento, conforme o Código de Defesa do Consumidor.</p>
            </div>
        </div>
    </div>
@endsection
