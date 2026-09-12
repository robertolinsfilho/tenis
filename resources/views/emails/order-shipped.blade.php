@extends('emails.layout')

@section('content')
    <p style="margin:0 0 8px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#B2A12E">Pedido enviado</p>
    <h1 style="margin:0 0 16px;font-size:26px">Seu pedido saiu para entrega</h1>
    <p>O pedido <strong>{{ $order->number }}</strong> foi despachado.</p>
    <p><strong>Transportadora:</strong> {{ $shipment->carrier }}</p>
    <p><strong>Rastreio:</strong> {{ $shipment->tracking_code }}</p>
    <p>Entrega em: {{ $order->shippingAddress() }}</p>
    <p>
        <a href="{{ route('track') }}" style="display:inline-block;background:#B2A12E;color:#000;text-decoration:none;padding:12px 20px;font-weight:700">
            Acompanhar pedido
        </a>
    </p>
@endsection
