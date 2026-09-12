@extends('layouts.admin')

@section('title', 'Configuração')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Loja / Configuração</h1>
    </div>

    <div class="panel">
        <h2 class="panel-title">Geral / Informações da loja</h2>
        <div class="panel-body form-grid">
            <label>Nome da loja</label>
            <input value="{{ $store['name'] }}" disabled>
            <label>Slogan</label>
            <input value="{{ $store['tagline'] }}" disabled>
            <label>E-mail</label>
            <input value="{{ $store['email'] }}" disabled>
            <label>WhatsApp</label>
            <input value="{{ $store['whatsapp'] }}" disabled>
        </div>
    </div>

    <div class="panel">
        <h2 class="panel-title">Vendas / Formas de pagamento</h2>
        <div class="panel-body form-grid">
            <label>Desconto Pix</label>
            <input value="{{ ($store['pix_discount'] * 100) }}%" disabled>
            <label>Sem juros</label>
            <input value="{{ $store['interest_free_installments'] }}x sem juros" disabled>
            <label>Parcelas no cartão</label>
            <input value="até {{ $store['installments'] }}x" disabled>
            <label>Frete grátis a partir de</label>
            <input value="{{ brl($store['free_shipping_from']) }}" disabled>
            <label>InfinitePay</label>
            <input value="{{ $infinitepayReady ? 'configurado · '.$infinitepayHandle : 'não configurado' }}{{ ! empty($infinitepayTest) ? ' · modo teste' : '' }}" disabled>
            <label>PagBank</label>
            <input value="{{ $pagbankReady ? ($pagbankSandbox ? 'configurado · sandbox' : 'configurado · produção') : 'não configurado' }}" disabled>
        </div>
    </div>

    <div class="panel">
        <h2 class="panel-title">E-mail</h2>
        <div class="panel-body form-grid">
            <label>Status</label>
            <input value="{{ $mailReady ? 'pronto para enviar' : 'ainda não configurado (SMTP)' }}" disabled>
            <label>Serviço</label>
            <input value="{{ $mailer }}" disabled>
            <label>Remetente</label>
            <input value="{{ $mailFrom }}" disabled>
            <label>Avisos da loja</label>
            <input value="{{ $store['notify_email'] }}" disabled>
        </div>
        <form method="post" action="{{ route('admin.config.test-mail') }}" class="panel-body" style="display:flex;gap:8px;align-items:end;flex-wrap:wrap;border-top:1px solid #eee">
            @csrf
            <div class="field">
                <label>Enviar teste para</label>
                <input name="email" type="email" required placeholder="seu@email.com" value="{{ old('email', auth('admin')->user()->email) }}" style="height:32px;border:1px solid #adadad;padding:0 8px;min-width:240px">
            </div>
            <button class="btn btn-primary" type="submit">Enviar e-mail de teste</button>
        </form>
        <p class="panel-body" style="color:#8a837f;padding-top:0">
            O cliente recebe e-mail ao criar o pedido (Pix), quando o pagamento confirma e quando o pedido é enviado.
            No pedido, a opção “Avisar o cliente por e-mail” também usa este serviço.
        </p>
    </div>
@endsection
