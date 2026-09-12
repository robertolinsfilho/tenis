<?php

namespace App\Http\Controllers;

use App\Exceptions\InfinitePayException;
use App\Models\Order;
use App\Services\CartService;
use App\Services\InfinitePayCheckout;
use App\Services\InfinitePayClient;
use App\Services\InfinitePayPayment;
use App\Services\StoreMailer;
use App\Support\Cpf;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private InfinitePayClient $infinitePay,
        private InfinitePayCheckout $checkout,
        private InfinitePayPayment $payment,
        private StoreMailer $mailer,
    ) {}

    public function create()
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        return view('checkout', [
            'items' => $items,
            'subtotal' => $this->cart->subtotal(),
            'pixTotal' => $this->cart->pixTotal(),
            'discount' => $this->cart->discount(),
            'paymentsReady' => $this->infinitePay->configured(),
            'testMode' => $this->infinitePay->testing(),
            'maxInstallments' => (int) config('store.installments', 12),
            'interestFree' => (int) config('store.interest_free_installments', 5),
        ]);
    }

    public function store(Request $request)
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        if (! $this->infinitePay->configured()) {
            return back()->withInput()->withErrors([
                'payment_method' => 'InfinitePay ainda não está configurada. Informe a InfiniteTag (INFINITEPAY_HANDLE).',
            ]);
        }

        $request->merge([
            'state' => strtoupper((string) $request->input('state')),
            'zip' => preg_replace('/\D/', '', (string) $request->input('zip')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'tax_id' => Cpf::digits($request->input('tax_id')),
        ]);

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120', function (string $attribute, mixed $value, \Closure $fail) {
                if (count(preg_split('/\s+/', trim((string) $value)) ?: []) < 2) {
                    $fail('Informe nome e sobrenome.');
                }
            }],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'tax_id' => ['required', 'string', 'size:11', function (string $attribute, mixed $value, \Closure $fail) {
                if (! Cpf::isValid((string) $value)) {
                    $fail('CPF inválido.');
                }
            }],
            'zip' => ['required', 'string', 'min:8', 'max:8'],
            'address' => ['required', 'string', 'max:180'],
            'number_address' => ['required', 'string', 'max:20'],
            'complement' => ['nullable', 'string', 'max:80'],
            'neighborhood' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:80'],
            'state' => ['required', 'string', 'size:2'],
            'payment_method' => ['required', 'in:pix,card'],
        ]);

        $subtotal = $this->cart->subtotal();
        $discount = $data['payment_method'] === 'pix' ? $this->cart->discount() : 0;
        $total = $data['payment_method'] === 'pix' ? $this->cart->pixTotal() : $subtotal;

        $order = DB::transaction(function () use ($data, $items, $subtotal, $discount, $total) {
            $order = Order::create([
                ...$data,
                'user_id' => auth()->id(),
                'number' => 'KCK-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'tracking_code' => 'BR'.random_int(100000000, 999999999),
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'variant_id' => $item['variant']->id,
                    'title' => $item['product']->title,
                    'size' => $item['variant']->sizeLabel(),
                    'quantity' => $item['qty'],
                    'price' => $item['variant']->price,
                ]);
            }

            $order->addComment('Pedido criado. Aguardando pagamento InfinitePay ('.$order->paymentLabel().').');

            return $order;
        });

        if (! $this->infinitePay->testing()) {
            try {
                $link = $this->checkout->createLink($order->fresh() ?? $order);
            } catch (InfinitePayException $e) {
                $order->delete();

                return back()->withInput()->withErrors([
                    'payment_method' => $e->getMessage(),
                ]);
            } catch (\Throwable $e) {
                report($e);
                $order->delete();

                return back()->withInput()->withErrors([
                    'payment_method' => 'Não foi possível abrir o pagamento. Tente de novo.',
                ]);
            }
        }

        $this->mailer->orderCreated($order->fresh() ?? $order);
        $this->cart->clear();

        if ($this->infinitePay->testing()) {
            return redirect()->route('checkout.pay', $order->number);
        }

        return redirect()->away($link['url']);
    }

    public function show(string $number)
    {
        $order = Order::query()
            ->with('items')
            ->where('number', $number)
            ->firstOrFail();

        if (! $order->isPaid()) {
            return redirect()->route('checkout.pay', $order->number);
        }

        return view('order-success', [
            'order' => $order,
            'pixTotal' => Money::pix($order->subtotal),
        ]);
    }

    public function pay(string $number)
    {
        $order = Order::query()->with('items')->where('number', $number)->firstOrFail();

        if ($order->isPaid()) {
            return redirect()->route('order.show', $order->number);
        }

        if (! $this->infinitePay->testing() && ! $order->infinitepay_checkout_url && $this->infinitePay->configured()) {
            try {
                $this->checkout->createLink($order);
                $order->refresh();
            } catch (InfinitePayException $e) {
                return redirect()->route('checkout.create')->with('error', $e->getMessage());
            }
        }

        return view('checkout-pay', [
            'order' => $order,
            'testMode' => $this->infinitePay->testing(),
        ]);
    }

    public function simulate(string $number)
    {
        if (! $this->infinitePay->testing()) {
            abort(404);
        }

        $order = Order::query()->where('number', $number)->firstOrFail();

        if ($order->isPaid()) {
            return redirect()->route('order.show', $order->number);
        }

        $cents = (int) round((float) $order->total * 100);

        $this->payment->confirm($order, [
            'slug' => $order->infinitepay_slug ?: 'teste',
            'transaction_nsu' => 'TEST-'.$order->number,
            'paid' => true,
            'amount' => $cents,
            'paid_amount' => $cents,
            'capture_method' => $order->payment_method === 'card' ? 'credit_card' : 'pix',
        ], verify: false);

        return redirect()->route('order.show', $order->number);
    }

    public function returned(Request $request, string $number)
    {
        $order = Order::query()->where('number', $number)->firstOrFail();

        if ($order->isPaid()) {
            return redirect()->route('order.show', $order->number);
        }

        try {
            $this->payment->confirm($order, $request->query());
            $order->refresh();
        } catch (InfinitePayException) {
            // Webhook may still confirm the payment.
        }

        if ($order->isPaid()) {
            return redirect()->route('order.show', $order->number);
        }

        return redirect()->route('checkout.pay', $order->number)
            ->with('error', 'Ainda não confirmamos o pagamento. Se você já pagou, aguarde alguns segundos.');
    }

    public function refreshLink(string $number)
    {
        $order = Order::query()->where('number', $number)->firstOrFail();

        if ($order->isPaid()) {
            return redirect()->route('order.show', $order->number);
        }

        try {
            $this->checkout->createLink($order);
        } catch (InfinitePayException $e) {
            return redirect()->route('checkout.pay', $order->number)->with('error', $e->getMessage());
        }

        $order->refresh();

        if ($order->infinitepay_checkout_url) {
            return redirect()->away($order->infinitepay_checkout_url);
        }

        return redirect()->route('checkout.pay', $order->number);
    }

    public function status(string $number)
    {
        $order = Order::query()->where('number', $number)->firstOrFail();

        return response()->json([
            'paid' => $order->isPaid(),
            'redirect' => $order->isPaid() ? route('order.show', $order->number) : null,
        ]);
    }
}
