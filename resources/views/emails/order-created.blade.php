@extends('emails.layout')

@section('content')
    <p style="margin:0 0 8px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#B2A12E">Pedido criado</p>
    <h1 style="margin:0 0 16px;font-size:26px">Olá, {{ $order->customer_name }}</h1>
    <p>Recebemos o pedido <strong>{{ $order->number }}</strong>. {{ $order->payment_method === 'pix' ? 'Pague o Pix para confirmar a compra.' : 'Estamos confirmando o pagamento do cartão.' }}</p>
    <p><strong>Total:</strong> {{ brl($order->total) }}</p>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:16px 0;border-top:1px solid #eee">
        @foreach ($order->items as $item)
            <tr>
                <td style="padding:10px 0;border-bottom:1px solid #eee;font-size:14px">
                    {{ $item->quantity }}x {{ $item->title }} · tam. {{ $item->size }}
                </td>
                <td style="padding:10px 0;border-bottom:1px solid #eee;font-size:14px;text-align:right">
                    {{ brl($item->price * $item->quantity) }}
                </td>
            </tr>
        @endforeach
    </table>
    <p>
        <a href="{{ route('checkout.pay', $order->number) }}" style="display:inline-block;background:#B2A12E;color:#000;text-decoration:none;padding:12px 20px;font-weight:700">
            Ver pagamento
        </a>
    </p>
@endsection
