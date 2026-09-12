@extends('layouts.admin')

@section('title', 'Pedido '.$order->number)

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Pedido {{ $order->number }}</h1>
            <p style="margin:6px 0 0;color:#8a837f">
                {{ $order->created_at->format('d/m/Y H:i') }}
                · <span class="status status-{{ $order->normalizedStatus() }}">{{ $order->statusLabel() }}</span>
            </p>
        </div>
        <div class="page-actions">
            <a class="btn btn-back" href="{{ route('admin.orders.index') }}">Voltar</a>
            @if ($order->canCancel())
                <form method="post" action="{{ route('admin.orders.cancel', $order) }}" onsubmit="return confirm('Cancelar este pedido?')">@csrf<button class="btn" type="submit">Cancelar</button></form>
            @endif
            @if ($order->canHold())
                <form method="post" action="{{ route('admin.orders.hold', $order) }}">@csrf<button class="btn" type="submit">Em espera</button></form>
            @endif
            @if ($order->canUnhold())
                <form method="post" action="{{ route('admin.orders.unhold', $order) }}">@csrf<button class="btn" type="submit">Retirar espera</button></form>
            @endif
            @if ($order->canInvoice())
                <form method="post" action="{{ route('admin.orders.invoice', $order) }}">@csrf<button class="btn btn-primary" type="submit">Faturar</button></form>
            @endif
            @if ($order->canShip())
                <form method="post" action="{{ route('admin.orders.ship', $order) }}">
                    @csrf
                    <input type="hidden" name="carrier" value="Correios">
                    <input type="hidden" name="tracking_code" value="{{ $order->tracking_code }}">
                    <button class="btn btn-primary" type="submit">Enviar</button>
                </form>
            @endif
            @if ($order->canCreditMemo())
                <form method="post" action="{{ route('admin.orders.credit-memo', $order) }}" onsubmit="return confirm('Criar reembolso do valor total?')">@csrf<button class="btn" type="submit">Reembolsar</button></form>
            @endif
        </div>
    </div>

    <div class="tabs no-print">
        <a class="{{ $tab === 'information' ? 'is-on' : '' }}" href="{{ route('admin.orders.show', [$order, 'tab' => 'information']) }}">Informações</a>
        <a class="{{ $tab === 'invoices' ? 'is-on' : '' }}" href="{{ route('admin.orders.show', [$order, 'tab' => 'invoices']) }}">Faturas</a>
        <a class="{{ $tab === 'creditmemos' ? 'is-on' : '' }}" href="{{ route('admin.orders.show', [$order, 'tab' => 'creditmemos']) }}">Reembolsos</a>
        <a class="{{ $tab === 'shipments' ? 'is-on' : '' }}" href="{{ route('admin.orders.show', [$order, 'tab' => 'shipments']) }}">Envios</a>
        <a class="{{ $tab === 'comments' ? 'is-on' : '' }}" href="{{ route('admin.orders.show', [$order, 'tab' => 'comments']) }}">Comentários</a>
    </div>

    @if ($tab === 'information')
        <div class="two" style="margin-top:16px">
            <div class="panel">
                <h2 class="panel-title">Pedido e conta</h2>
                <div class="panel-body">
                    <p><strong>Pedido</strong> {{ $order->number }}</p>
                    <p><strong>Data</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Status</strong> {{ $order->statusLabel() }}</p>
                    <p><strong>Loja</strong> Loja padrão</p>
                    <p><strong>Cliente</strong>
                        @if ($order->user_id)
                            <a href="{{ route('admin.customers.show', $order->user_id) }}">{{ $order->customer_name }}</a>
                        @else
                            {{ $order->customer_name }} (visitante)
                        @endif
                    </p>
                    <p><strong>E-mail</strong> {{ $order->email }}</p>
                    <p><strong>Telefone</strong> {{ $order->phone ?: '—' }}</p>
                </div>
            </div>
            <div class="panel">
                <h2 class="panel-title">Endereços</h2>
                <div class="panel-body two">
                    <div>
                        <strong>Cobrança</strong>
                        <p>{{ $order->customer_name }}<br>{{ $order->shippingAddress() }}<br>T: {{ $order->phone }}</p>
                    </div>
                    <div>
                        <strong>Entrega</strong>
                        <p>{{ $order->customer_name }}<br>{{ $order->shippingAddress() }}<br>T: {{ $order->phone }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="two">
            <div class="panel">
                <h2 class="panel-title">Pagamento e envio</h2>
                <div class="panel-body two">
                    <div>
                        <strong>Pagamento</strong>
                        <p>{{ $order->paymentLabel() }}{{ $order->isPaid() ? '' : ' · não pago' }}</p>
                        @if ($order->paid_at)
                            <p>Pago em {{ $order->paid_at->format('d/m/Y H:i') }}</p>
                        @endif
                        @if ($order->payment_installments)
                            <p>{{ $order->payment_installments }}x</p>
                        @endif
                        @if ($order->infinitepay_slug)
                            <p>InfinitePay {{ $order->infinitepay_slug }}</p>
                        @endif
                        @if ($order->infinitepay_transaction_nsu)
                            <p>NSU {{ $order->infinitepay_transaction_nsu }}</p>
                        @endif
                        @if ($order->pagbank_order_id)
                            <p>PagBank {{ $order->pagbank_order_id }}</p>
                        @endif
                        @if ($order->pagbank_charge_id)
                            <p>Cobrança {{ $order->pagbank_charge_id }}</p>
                        @endif
                        @if ($order->tax_id)
                            <p>CPF {{ $order->tax_id }}</p>
                        @endif
                    </div>
                    <div>
                        <strong>Frete</strong>
                        <p>Frete padrão — grátis<br>Rastreio: {{ $order->tracking_code ?: '—' }}</p>
                    </div>
                </div>
            </div>
            <div class="panel">
                <h2 class="panel-title">Totais</h2>
                <div class="panel-body">
                    <p>Subtotal <strong style="float:right">{{ brl($order->subtotal) }}</strong></p>
                    <p>Desconto <strong style="float:right">{{ brl($order->discount) }}</strong></p>
                    <p>Frete <strong style="float:right">{{ brl(0) }}</strong></p>
                    <p style="font-size:16px;margin-top:12px">Total <strong style="float:right">{{ brl($order->total) }}</strong></p>
                    <p>Total pago <strong style="float:right">{{ $order->invoices->isNotEmpty() ? brl($order->invoices->sum('total')) : brl(0) }}</strong></p>
                    <p>Total reembolsado <strong style="float:right">{{ brl($order->creditMemos->sum('total')) }}</strong></p>
                </div>
            </div>
        </div>

        <div class="panel">
            <h2 class="panel-title">Itens do pedido</h2>
            <table class="admin-grid">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>SKU</th>
                        <th>Tamanho</th>
                        <th>Preço</th>
                        <th>Qtd</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>
                                @if ($item->product)
                                    <a href="{{ route('admin.products.show', $item->product) }}">{{ $item->title }}</a>
                                @else
                                    {{ $item->title }}
                                @endif
                            </td>
                            <td>{{ $item->product?->handle ?: '—' }}</td>
                            <td>{{ $item->size }}</td>
                            <td>{{ brl($item->price) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ brl($item->price * $item->quantity) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="panel">
            <h2 class="panel-title">Observações</h2>
            <div class="panel-body">
                <form method="post" action="{{ route('admin.orders.comment', $order) }}">
                    @csrf
                    <div class="field">
                        <label>Comentário</label>
                        <textarea name="comment" required></textarea>
                    </div>
                    <label style="display:flex;gap:8px;align-items:center;margin:10px 0">
                        <input type="checkbox" name="is_customer_notified" value="1"> Avisar o cliente por e-mail
                    </label>
                    <button class="btn btn-primary" type="submit">Salvar comentário</button>
                </form>
            </div>
        </div>
    @elseif ($tab === 'invoices')
        <div class="panel" style="margin-top:16px">
            @forelse ($order->invoices as $invoice)
                <table class="admin-grid">
                    <thead><tr><th>Fatura</th><th>Data</th><th>Pedido</th><th>Cliente</th><th>Valor</th><th></th></tr></thead>
                    <tbody>
                        <tr>
                            <td>{{ $invoice->number }}</td>
                            <td>{{ $invoice->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $order->number }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ brl($invoice->total) }}</td>
                            <td><a href="{{ route('admin.invoices.show', $invoice) }}">Ver</a></td>
                        </tr>
                    </tbody>
                </table>
            @empty
                <div class="empty">Nenhum registro encontrado.</div>
            @endforelse
        </div>
    @elseif ($tab === 'creditmemos')
        <div class="panel" style="margin-top:16px">
            @forelse ($order->creditMemos as $memo)
                <table class="admin-grid">
                    <thead><tr><th>Reembolso</th><th>Data</th><th>Valor</th><th></th></tr></thead>
                    <tbody>
                        <tr>
                            <td>{{ $memo->number }}</td>
                            <td>{{ $memo->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ brl($memo->total) }}</td>
                            <td><a href="{{ route('admin.credit-memos.show', $memo) }}">Ver</a></td>
                        </tr>
                    </tbody>
                </table>
            @empty
                <div class="empty">Nenhum registro encontrado.</div>
            @endforelse
        </div>
    @elseif ($tab === 'shipments')
        <div class="panel" style="margin-top:16px">
            @if ($order->canShip())
                <div class="panel-body no-print">
                    <form method="post" action="{{ route('admin.orders.ship', $order) }}" class="two">
                        @csrf
                        <div class="field"><label>Transportadora</label><input name="carrier" value="Correios"></div>
                        <div class="field"><label>Código de rastreio</label><input name="tracking_code" value="{{ $order->tracking_code }}"></div>
                        <div><button class="btn btn-primary" type="submit">Criar envio</button></div>
                    </form>
                </div>
            @endif
            @forelse ($order->shipments as $shipment)
                <table class="admin-grid">
                    <thead><tr><th>Envio</th><th>Data</th><th>Transportadora</th><th>Rastreio</th><th></th></tr></thead>
                    <tbody>
                        <tr>
                            <td>{{ $shipment->number }}</td>
                            <td>{{ $shipment->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $shipment->carrier }}</td>
                            <td>{{ $shipment->tracking_code }}</td>
                            <td><a href="{{ route('admin.shipments.show', $shipment) }}">Ver</a></td>
                        </tr>
                    </tbody>
                </table>
            @empty
                <div class="empty">Nenhum registro encontrado.</div>
            @endforelse
        </div>
    @else
        <div class="panel" style="margin-top:16px">
            <div class="panel-body">
                @forelse ($order->comments as $comment)
                    <div class="comment">
                        <strong>{{ $comment->created_at->format('d/m/Y H:i') }}</strong>
                        · {{ $comment->status }}
                        · Cliente {{ $comment->is_customer_notified ? 'avisado' : 'não avisado' }}
                        @if ($comment->comment)
                            <p>{{ $comment->comment }}</p>
                        @endif
                    </div>
                @empty
                    <div class="empty">Nenhum registro encontrado.</div>
                @endforelse
            </div>
        </div>
    @endif
@endsection
