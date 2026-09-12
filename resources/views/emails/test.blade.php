@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px;font-size:26px">E-mail de teste</h1>
    <p>Se você recebeu esta mensagem, o envio de e-mail da {{ config('store.name') }} está funcionando.</p>
@endsection
