@extends('layouts.store')

@section('title', 'Sobre — '.config('store.name'))

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-12">
        <h1 class="font-display text-6xl">Sobre a VS IMPORTS</h1>
        <div class="w-16 h-px bg-gold my-6"></div>
        <div class="mt-6 space-y-4 text-neutral-600 leading-relaxed">
            <p>A VS IMPORTS é uma loja de sneakers feita para quem acompanha lançamento, hype e clássico no mesmo feed.</p>
            <p>Montamos o catálogo com os modelos mais pedidos — Nike, Jordan, New Balance, Adidas, Onitsuka e colaborações — com Pix, parcelamento e envio para todo o Brasil.</p>
            <p>Seleção de importados, atendimento direto e uma experiência de compra simples do início ao fim.</p>
        </div>
    </div>
@endsection
