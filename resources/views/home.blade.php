@extends('layouts.store')

@section('content')
    <section class="relative bg-white border-b border-gold/20">
        @php
            $heroSlides = [
                ['src' => 'images/hero/on-1.png', 'alt' => 'On Running CloudTec'],
                ['src' => 'images/hero/on-2.png', 'alt' => 'On Running Cloudmonster'],
                ['src' => 'images/hero/on-3.png', 'alt' => 'On Running Cloud'],
            ];
        @endphp
        <div class="max-w-[1400px] mx-auto px-4 pt-6 md:pt-10">
            <div class="hero-band overflow-hidden">
                <div class="hero-track flex w-max">
                    @for ($loopIndex = 0; $loopIndex < 4; $loopIndex++)
                        @foreach ($heroSlides as $slide)
                            <a href="{{ route('collection.show', 'on-running-cloudtilt') }}" class="hero-slide shrink-0">
                                <img src="{{ asset($slide['src']) }}" alt="{{ $slide['alt'] }}">
                            </a>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>

        <div class="max-w-[1400px] mx-auto px-4 pt-8 pb-14 md:pt-10 md:pb-20">
            <p class="text-xs tracking-[0.3em] uppercase text-gold">Nova temporada</p>
            <h1 class="font-display text-6xl md:text-8xl leading-none mt-3">Os sneakers<br>que você quer.</h1>
            <p class="mt-5 text-neutral-600 max-w-xl">Catálogo com os modelos mais pedidos: Nike, Jordan, New Balance, Adidas e muito mais. 5% OFF no Pix e frete grátis.</p>
            <div class="mt-8 flex gap-3">
                <a href="{{ route('collection.show', 'frontpage') }}" class="bg-gold text-black px-6 py-3 text-sm uppercase tracking-wide font-semibold">Mais vendidos</a>
            </div>
            <div class="mt-6 flex flex-wrap gap-2">
                @foreach (['5% OFF no Pix', '5x sem juros ou 12x', 'Frete grátis', 'Troca em 7 dias'] as $perk)
                    <span class="border border-gold/40 px-3 py-1.5 text-[11px] uppercase tracking-wide">{{ $perk }}</span>
                @endforeach
            </div>
        </div>
    </section>

    @foreach ($sections as $section)
        @if ($section['products']->isNotEmpty())
            <section class="max-w-[1400px] mx-auto px-4 mt-14">
                <div class="flex items-end justify-between gap-4 mb-6">
                    <div>
                        <h2 class="font-display text-4xl md:text-5xl tracking-wide">{{ $section['title'] }}</h2>
                        @if ($section['subtitle'])
                            <p class="text-neutral-500 mt-1">{{ $section['subtitle'] }}</p>
                        @endif
                    </div>
                    <a href="{{ route('collection.show', $section['handle']) }}" class="text-sm text-gold underline underline-offset-4">Ver tudo</a>
                </div>
                <div class="flex gap-4 overflow-x-auto no-scrollbar snap-x pb-2">
                    @foreach ($section['products'] as $product)
                        <div class="min-w-[220px] max-w-[220px] md:min-w-[260px] md:max-w-[260px] snap-start">
                            @include('partials.product-card', ['product' => $product, 'compact' => true])
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($section['handle'] === 'new-balance-204l')
            <section class="max-w-[1400px] mx-auto px-4 mt-16">
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                    @foreach ($brands as $brand)
                        <a href="{{ route('collection.show', $brand['handle']) }}" class="bg-neutral-50 border border-gold/30 hover:bg-gold hover:text-black transition aspect-[4/3] flex items-center justify-center text-center px-3">
                            <span class="font-display text-2xl md:text-3xl leading-none">{{ $brand['title'] }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach

    <section class="max-w-[1400px] mx-auto px-4 mt-16">
        <div class="mb-8">
            <h2 class="font-display text-4xl md:text-5xl">Os Nike preferidos</h2>
            <p class="text-neutral-500 mt-1">A marca do swoosh continua entregando hits</p>
        </div>
        <div class="grid md:grid-cols-3 gap-10">
            @foreach ($nikeFavorites as $block)
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-display text-3xl">{{ $block['title'] }}</h3>
                        <a href="{{ route('collection.show', $block['handle']) }}" class="text-sm text-gold underline">Ver tudo</a>
                    </div>
                    <div class="space-y-5">
                        @foreach ($block['products'] as $product)
                            @include('partials.product-card', ['product' => $product, 'compact' => true])
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="max-w-[1400px] mx-auto px-4 mt-20 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="font-display text-5xl">Sobre a VS IMPORTS</h2>
            <div class="w-16 h-px bg-gold my-4"></div>
            <p class="mt-4 text-neutral-600 leading-relaxed">A VS IMPORTS nasceu para quem vive sneakers de verdade. Selecionamos os modelos que estão em alta e montamos uma loja rápida, transparente e fácil de comprar — do Pix ao rastreio.</p>
            <p class="mt-3 text-neutral-600 leading-relaxed">Prioridade no atendimento, envio para todo o Brasil e uma experiência de compra simples do início ao fim.</p>
            <a href="{{ route('about') }}" class="inline-block mt-6 text-gold underline underline-offset-4">Saiba mais</a>
        </div>
        <div class="bg-black text-white p-8 md:p-12">
            <p class="font-display text-6xl text-gold">1.200+</p>
            <p class="text-white/70 mt-2">modelos no catálogo para montar o seu próximo fit.</p>
        </div>
    </section>

    <section class="max-w-[1400px] mx-auto px-4 mt-16">
        <h2 class="font-display text-4xl mb-6">Perguntas frequentes</h2>
        <div class="divide-y divide-gold/20 border-y border-gold/20" x-data="{ open: null }">
            @foreach ([
                ['Como rastreio meu pedido?', 'Assim que o pedido é despachado, você recebe o código de rastreio por e-mail. Também dá para consultar em Rastreamento de Pedido.'],
                ['Quais formas de pagamento vocês aceitam?', 'Pix com 5% de desconto e cartão em 5x sem juros ou em até 12x.'],
                ['Qual o prazo de entrega?', 'Frete grátis de 7 a 14 dias. Pronta entrega sai mais rápido, em média de 1 a 7 dias úteis.'],
                ['Posso trocar?', 'Sim. Você tem 7 dias corridos após o recebimento para solicitar troca ou devolução.'],
            ] as $i => $faq)
                <div>
                    <button class="w-full text-left py-4 font-medium flex justify-between gap-4" @click="open = open === {{ $i }} ? null : {{ $i }}">
                        {{ $faq[0] }}
                        <span>+</span>
                    </button>
                    <p class="pb-4 text-neutral-600 text-sm" x-show="open === {{ $i }}" x-cloak>{{ $faq[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
