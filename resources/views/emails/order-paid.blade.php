@extends('emails.layout')

@section('content')
    <p style="margin:0 0 8px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#B2A12E">Pagamento confirmado</p>
    <h1 style="margin:0 0 16px;font-size:26px">Valeu, {{ $order->customer_name }}</h1>
    <p>O pedido <strong>{{ $order->number }}</strong> foi pago com {{ $order->paymentLabel() }}.</p>
    <p><strong>Total:</strong> {{ brl($order->total) }}</p>
    <p><strong>Rastreio:</strong> {{ $order->tracking_code ?: 'será enviado quando o pedido sair' }}</p>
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
    <p>Entrega em: {{ $order->shippingAddress() }}</p>
    <p>
        <a href="{{ route('order.show', $order->number) }}" style="display:inline-block;background:#B2A12E;color:#000;text-decoration:none;padding:12px 20px;font-weight:700">
            Acompanhar pedido
        </a>
    </p>
@endsection
