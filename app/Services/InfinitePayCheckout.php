<?php

namespace App\Services;

use App\Exceptions\InfinitePayException;
use App\Models\Order;
use App\Support\Money;

class InfinitePayCheckout
{
    public function __construct(private InfinitePayClient $client) {}

    /**
     * @return array{url: string, slug: ?string}
     */
    public function createLink(Order $order): array
    {
        $order->loadMissing('items');

        $payload = [
            'handle' => $this->client->handle(),
            'order_nsu' => $order->number,
            'redirect_url' => url('/pedido/'.$order->number.'/retorno'),
            'webhook_url' => url('/webhooks/infinitepay'),
            'items' => $this->items($order),
            'customer' => array_filter([
                'name' => $order->customer_name,
                'email' => $order->email,
                'phone_number' => $this->phone($order->phone),
            ]),
            'address' => array_filter([
                'cep' => preg_replace('/\D/', '', (string) $order->zip),
                'street' => $order->address,
                'neighborhood' => $order->neighborhood,
                'number' => $order->number_address,
                'complement' => $order->complement,
            ], fn ($value) => $value !== null && $value !== ''),
        ];

        $link = $this->client->createLink($payload);

        $order->update([
            'infinitepay_checkout_url' => $link['url'],
            'infinitepay_slug' => $link['slug'] ?? $order->infinitepay_slug,
        ]);

        return $link;
    }

    /**
     * @return list<array{quantity: int, price: int, description: string}>
     */
    public function items(Order $order): array
    {
        $pix = $order->payment_method === 'pix';
        $lines = [];

        foreach ($order->items as $item) {
            $unit = $pix ? Money::pix((float) $item->price) : (float) $item->price;
            $description = trim($item->title.($item->size ? ' · '.$item->size : ''));

            $lines[] = [
                'quantity' => (int) $item->quantity,
                'price' => (int) round($unit * 100),
                'description' => mb_substr($description !== '' ? $description : 'Produto', 0, 120),
            ];
        }

        if ($lines === []) {
            throw new InfinitePayException('O pedido não tem itens para cobrar.');
        }

        $sum = 0;
        foreach ($lines as $line) {
            $sum += $line['price'] * $line['quantity'];
        }

        $target = (int) round((float) $order->total * 100);
        $diff = $target - $sum;

        if ($diff === 0) {
            return $lines;
        }

        $last = array_key_last($lines);
        $qty = $lines[$last]['quantity'];
        $lineTotal = ($lines[$last]['price'] * $qty) + $diff;

        if ($lineTotal < 1) {
            throw new InfinitePayException('Total do pedido inválido para a InfinitePay.');
        }

        $lines[$last]['quantity'] = 1;
        $lines[$last]['price'] = $lineTotal;

        return $lines;
    }

    public function phone(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone) ?: '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '55') && strlen($digits) >= 12) {
            return '+'.$digits;
        }

        return '+55'.$digits;
    }
}
