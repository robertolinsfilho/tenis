@extends('emails.layout')

@section('content')
    <p style="margin:0 0 8px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#B2A12E">Novo pedido pago</p>
    <h1 style="margin:0 0 16px;font-size:26px">{{ $order->number }}</h1>
    <p><strong>Cliente:</strong> {{ $order->customer_name }}</p>
    <p><strong>E-mail:</strong> {{ $order->email }}</p>
    <p><strong>Telefone:</strong> {{ $order->phone }}</p>
    <p><strong>Pagamento:</strong> {{ $order->paymentLabel() }}</p>
    <p><strong>Total:</strong> {{ brl($order->total) }}</p>
    <p><strong>Endereço:</strong> {{ $order->shippingAddress() }}</p>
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
        <a href="{{ route('admin.orders.show', $order) }}" style="display:inline-block;background:#B2A12E;color:#000;text-decoration:none;padding:12px 20px;font-weight:700">
            Abrir no admin
        </a>
    </p>
@endsection
