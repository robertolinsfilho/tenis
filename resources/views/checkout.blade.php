@extends('layouts.store')

@section('title', 'Checkout — '.config('store.name'))

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-10 grid lg:grid-cols-[1.2fr_.8fr] gap-10">
        <div>
            <h1 class="font-display text-5xl">Checkout</h1>
            @if (! empty($testMode))
                <div class="mt-4 border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    Modo teste. Nenhum valor é cobrado. Depois de finalizar, use <strong>Simular pagamento</strong>.
                </div>
            @endif
            @if (! $paymentsReady)
                <div class="mt-4 border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    O pagamento InfinitePay ainda não está ligado. Fale com a loja para concluir a compra.
                </div>
            @endif
            <form action="{{ route('checkout.store') }}" method="post" class="mt-8 space-y-4" x-data="checkoutForm()">
                @csrf
                <div class="grid md:grid-cols-2 gap-4">
                    <label class="text-sm">Nome completo
                        <input name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required class="mt-1 w-full border px-3 py-2">
                    </label>
                    <label class="text-sm">E-mail
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required class="mt-1 w-full border px-3 py-2">
                    </label>
                    <label class="text-sm">Telefone
                        <input name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required class="mt-1 w-full border px-3 py-2">
                    </label>
                    <label class="text-sm">CPF
                        <input name="tax_id" value="{{ old('tax_id') }}" required placeholder="000.000.000-00" class="mt-1 w-full border px-3 py-2">
                    </label>
                    <label class="text-sm">CEP
                        <input name="zip" x-model="zip" @blur="lookupCep" value="{{ old('zip') }}" required placeholder="00000-000" class="mt-1 w-full border px-3 py-2">
                        <span class="text-xs text-neutral-500" x-show="cepStatus" x-text="cepStatus"></span>
                    </label>
                    <label class="text-sm md:col-span-2">Endereço
                        <input name="address" x-model="address" value="{{ old('address') }}" required class="mt-1 w-full border px-3 py-2">
                    </label>
                    <label class="text-sm">Número
                        <input name="number_address" value="{{ old('number_address') }}" required class="mt-1 w-full border px-3 py-2">
                    </label>
                    <label class="text-sm">Complemento
                        <input name="complement" value="{{ old('complement') }}" class="mt-1 w-full border px-3 py-2">
                    </label>
                    <label class="text-sm">Bairro
                        <input name="neighborhood" x-model="neighborhood" value="{{ old('neighborhood') }}" required class="mt-1 w-full border px-3 py-2">
                    </label>
                    <label class="text-sm">Cidade
                        <input name="city" x-model="city" value="{{ old('city') }}" required class="mt-1 w-full border px-3 py-2">
                    </label>
                    <label class="text-sm">UF
                        <input name="state" x-model="state" value="{{ old('state') }}" maxlength="2" required class="mt-1 w-full border px-3 py-2 uppercase">
                    </label>
                </div>

                <fieldset class="mt-6">
                    <legend class="text-sm font-medium mb-2">Pagamento · InfinitePay</legend>
                    <label class="flex items-center gap-3 border p-3 mb-2">
                        <input type="radio" name="payment_method" value="pix" @checked(old('payment_method', 'pix') === 'pix')>
                        <span>Pix · 5% OFF · {{ brl($pixTotal) }}</span>
                    </label>
                    <label class="flex items-center gap-3 border p-3">
                        <input type="radio" name="payment_method" value="card" @checked(old('payment_method') === 'card')>
                        <span>Cartão · 5x de {{ brl(installment_price($subtotal)) }} sem juros ou em até 12x</span>
                    </label>
                    <p class="mt-2 text-xs text-neutral-500">{{ ! empty($testMode) ? 'Em modo teste o pagamento é só simulado nesta loja.' : 'Você vai para o checkout seguro da InfinitePay para concluir Pix ou cartão.' }}</p>
                </fieldset>

                @if ($errors->any())
                    <div class="text-sm text-red-600">{{ $errors->first() }}</div>
                @endif

                <button type="submit" @disabled(! $paymentsReady) class="bg-gold text-black px-8 py-3 uppercase tracking-wide text-sm font-semibold disabled:opacity-40">Ir para o pagamento</button>
            </form>
        </div>

        <aside class="bg-neutral-50 border border-gold/30 p-6 h-fit">
            <h2 class="font-display text-3xl">Resumo</h2>
            <div class="mt-4 space-y-3 text-sm">
                @foreach ($items as $item)
                    <div class="flex justify-between gap-3">
                        <span>{{ $item['qty'] }}x {{ $item['product']->title }} ({{ $item['variant']->sizeLabel() }})</span>
                        <span>{{ brl($item['subtotal']) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t mt-4 pt-4 space-y-1 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>{{ brl($subtotal) }}</span></div>
                <div class="flex justify-between"><span>Frete</span><span>Grátis</span></div>
                <div class="flex justify-between font-semibold text-base pt-2"><span>Total no Pix</span><span>{{ brl($pixTotal) }}</span></div>
            </div>
        </aside>
    </div>

    <script>
        function checkoutForm() {
            return {
                zip: @json(old('zip', '')),
                address: @json(old('address', '')),
                neighborhood: @json(old('neighborhood', '')),
                city: @json(old('city', '')),
                state: @json(old('state', '')),
                cepStatus: '',
                async lookupCep() {
                    const cep = (this.zip || '').replace(/\D/g, '');
                    if (cep.length !== 8) return;
                    this.cepStatus = 'Buscando CEP...';
                    try {
                        const res = await fetch('https://viacep.com.br/ws/' + cep + '/json/');
                        const data = await res.json();
                        if (data.erro) {
                            this.cepStatus = 'CEP não encontrado.';
                            return;
                        }
                        this.address = data.logradouro || this.address;
                        this.neighborhood = data.bairro || this.neighborhood;
                        this.city = data.localidade || this.city;
                        this.state = data.uf || this.state;
                        this.cepStatus = 'Endereço preenchido.';
                    } catch (e) {
                        this.cepStatus = 'Não foi possível consultar o CEP.';
                    }
                }
            }
        }
    </script>
@endsection
