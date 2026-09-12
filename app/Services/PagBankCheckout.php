<?php

namespace App\Services;

use App\Exceptions\PagBankException;
use App\Models\Order;
use App\Support\Cpf;
use App\Support\Money;

class PagBankCheckout
{
    public function __construct(private PagBankClient $client) {}

    /**
     * @return array<string, mixed>
     */
    public function createPix(Order $order): array
    {
        $order->loadMissing('items');

        $payload = $this->basePayload($order);
        $payload['qr_codes'] = [[
            'amount' => ['value' => $this->amountCents($order)],
            'expiration_date' => now()->timezone('America/Sao_Paulo')->addHours(2)->format('Y-m-d\TH:i:sP'),
        ]];

        $data = $this->client->createOrder($payload, $order->number.'-pix');
        $qr = $this->qrFrom($data);

        $order->update([
            'pagbank_order_id' => $data['id'] ?? $order->pagbank_order_id,
            'pagbank_qr_text' => $qr['text'],
            'pagbank_qr_image_url' => $qr['image'],
        ]);

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public function payCard(Order $order, string $encryptedCard, int $installments, string $holderName): array
    {
        $order->loadMissing('items');

        if ($encryptedCard === '') {
            throw new PagBankException('Não foi possível criptografar o cartão. Recarregue a página e tente de novo.');
        }

        $payload = $this->basePayload($order);
        $payload['charges'] = [[
            'reference_id' => $order->number,
            'description' => 'Pedido '.$order->number,
            'amount' => [
                'value' => $this->amountCents($order),
                'currency' => 'BRL',
            ],
            'payment_method' => [
                'type' => 'CREDIT_CARD',
                'installments' => max(1, min(12, $installments)),
                'capture' => true,
                'soft_descriptor' => 'VS IMPORTS',
                'card' => [
                    'encrypted' => $encryptedCard,
                    'store' => false,
                ],
                'holder' => [
                    'name' => $holderName !== '' ? $holderName : $order->customer_name,
                    'tax_id' => Cpf::digits($order->tax_id),
                ],
            ],
        ]];

        $data = $this->client->createOrder($payload, $order->number.'-card-'.now()->timestamp);

        $order->update([
            'pagbank_order_id' => $data['id'] ?? $order->pagbank_order_id,
            'pagbank_charge_id' => data_get($data, 'charges.0.id', $order->pagbank_charge_id),
            'payment_installments' => max(1, min(12, $installments)),
        ]);

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function basePayload(Order $order): array
    {
        $phone = $this->phone($order->phone);

        return [
            'reference_id' => $order->number,
            'customer' => [
                'name' => $order->customer_name,
                'email' => $order->email,
                'tax_id' => Cpf::digits($order->tax_id),
                'phones' => [$phone],
            ],
            'items' => $this->items($order),
            'shipping' => [
                'address' => [
                    'street' => $order->address,
                    'number' => $order->number_address ?: 'S/N',
                    'complement' => $order->complement ?: 'N/A',
                    'locality' => $order->neighborhood,
                    'city' => $order->city,
                    'region_code' => $order->state,
                    'country' => 'BRA',
                    'postal_code' => preg_replace('/\D/', '', (string) $order->zip),
                ],
            ],
            'notification_urls' => [url('/webhooks/pagbank')],
        ];
    }

    /**
     * @return list<array{reference_id: string, name: string, quantity: int, unit_amount: int}>
     */
    public function items(Order $order): array
    {
        $pix = $order->payment_method === 'pix';
        $lines = [];

        foreach ($order->items as $item) {
            $unit = $pix ? Money::pix((float) $item->price) : (float) $item->price;
            $description = trim($item->title.($item->size ? ' · '.$item->size : ''));

            $lines[] = [
                'reference_id' => (string) ($item->variant_id ?: $item->id),
                'name' => mb_substr($description !== '' ? $description : 'Produto', 0, 100),
                'quantity' => (int) $item->quantity,
                'unit_amount' => (int) round($unit * 100),
            ];
        }

        if ($lines === []) {
            throw new PagBankException('O pedido não tem itens para cobrar.');
        }

        $sum = 0;
        foreach ($lines as $line) {
            $sum += $line['unit_amount'] * $line['quantity'];
        }

        $target = $this->amountCents($order);
        $diff = $target - $sum;

        if ($diff !== 0) {
            $last = array_key_last($lines);
            $lineTotal = ($lines[$last]['unit_amount'] * $lines[$last]['quantity']) + $diff;

            if ($lineTotal < 1) {
                throw new PagBankException('Total do pedido inválido para o PagBank.');
            }

            $lines[$last]['quantity'] = 1;
            $lines[$last]['unit_amount'] = $lineTotal;
        }

        return $lines;
    }

    public function amountCents(Order $order): int
    {
        return (int) round((float) $order->total * 100);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{text: ?string, image: ?string}
     */
    public function qrFrom(array $data): array
    {
        $qr = $data['qr_codes'][0] ?? $data['qr_code'][0] ?? [];
        $image = null;

        foreach ($qr['links'] ?? [] as $link) {
            if (($link['rel'] ?? '') === 'QRCODE.PNG' || ($link['media'] ?? '') === 'image/png') {
                $image = $link['href'] ?? null;
                break;
            }
        }

        return [
            'text' => $qr['text'] ?? null,
            'image' => $image,
        ];
    }

    /**
     * @return array{country: string, area: string, number: string, type: string}
     */
    public function phone(?string $phone): array
    {
        $digits = preg_replace('/\D/', '', (string) $phone) ?: '';

        if (str_starts_with($digits, '55') && strlen($digits) >= 12) {
            $digits = substr($digits, 2);
        }

        $area = substr($digits, 0, 2) ?: '11';
        $number = substr($digits, 2) ?: '999999999';

        return [
            'country' => '55',
            'area' => $area,
            'number' => $number,
            'type' => 'MOBILE',
        ];
    }
}
