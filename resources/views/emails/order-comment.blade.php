@extends('emails.layout')

@section('content')
    <p style="margin:0 0 8px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#B2A12E">Atualização do pedido</p>
    <h1 style="margin:0 0 16px;font-size:26px">Pedido {{ $order->number }}</h1>
    <p>Olá, {{ $order->customer_name }}. Temos uma atualização sobre o seu pedido:</p>
    <p style="background:#f7f7f7;padding:16px;border-left:4px solid #B2A12E">{{ $comment }}</p>
    <p>
        <a href="{{ route('order.show', $order->number) }}" style="display:inline-block;background:#B2A12E;color:#000;text-decoration:none;padding:12px 20px;font-weight:700">
            Ver pedido
        </a>
    </p>
@endsection
