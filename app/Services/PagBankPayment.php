<?php

namespace App\Services;

use App\Exceptions\PagBankException;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PagBankPayment
{
    public function __construct(
        private PagBankClient $client,
        private OrderWorkflow $workflow,
        private StoreMailer $mailer,
    ) {}

    public function sync(Order $order): bool
    {
        if ($order->isPaid()) {
            return true;
        }

        if (! $order->pagbank_order_id) {
            return false;
        }

        $remote = $this->client->getOrder($order->pagbank_order_id);

        return $this->confirmFromRemote($order, $remote);
    }

    /**
     * @param  array<string, mixed>  $remote
     */
    public function confirmFromRemote(Order $order, array $remote): bool
    {
        $charge = $this->paidCharge($remote);

        if (! $charge) {
            return false;
        }

        $alreadyPaid = $order->isPaid();

        $paidCents = (int) data_get($charge, 'amount.summary.paid', data_get($charge, 'amount.value', 0));
        $expected = (int) round((float) $order->total * 100);

        if ($paidCents > 0 && $paidCents + 1 < $expected) {
            Log::warning('PagBank amount mismatch', [
                'order' => $order->number,
                'expected' => $expected,
                'paid' => $paidCents,
            ]);

            throw new PagBankException('O valor pago não confere com o pedido.');
        }

        $type = (string) data_get($charge, 'payment_method.type', '');

        DB::transaction(function () use ($order, $charge, $paidCents, $type, $remote) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->paid_at) {
                return;
            }

            $locked->update([
                'paid_at' => now(),
                'paid_amount' => $paidCents > 0 ? round($paidCents / 100, 2) : $locked->total,
                'payment_installments' => data_get($charge, 'payment_method.installments')
                    ? (int) data_get($charge, 'payment_method.installments')
                    : $locked->payment_installments,
                'pagbank_order_id' => $remote['id'] ?? $locked->pagbank_order_id,
                'pagbank_charge_id' => $charge['id'] ?? $locked->pagbank_charge_id,
                'payment_method' => $type === 'PIX' ? 'pix' : ($type === 'CREDIT_CARD' ? 'card' : $locked->payment_method),
            ]);

            $locked->refresh();

            if ($locked->canInvoice()) {
                $this->workflow->invoice($locked);
            } elseif ($locked->normalizedStatus() === 'pending') {
                $locked->update(['status' => 'processing']);
            }

            $locked->addComment('Pagamento PagBank confirmado ('.$locked->paymentLabel().'). '.($charge['id'] ?? ''));
        });

        $fresh = $order->fresh();

        if (! $alreadyPaid && $fresh?->isPaid()) {
            $this->mailer->orderPaid($fresh);
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $remote
     * @return array<string, mixed>|null
     */
    public function paidCharge(array $remote): ?array
    {
        foreach ($remote['charges'] ?? [] as $charge) {
            if (! is_array($charge)) {
                continue;
            }

            if (in_array($charge['status'] ?? '', ['PAID', 'AUTHORIZED'], true)) {
                return $charge;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $remote
     */
    public function chargeMessage(array $remote): ?string
    {
        $charge = $remote['charges'][0] ?? null;

        if (! is_array($charge)) {
            return null;
        }

        $status = $charge['status'] ?? '';

        if (in_array($status, ['DECLINED', 'CANCELED'], true)) {
            return (string) (data_get($charge, 'payment_response.message') ?: 'O cartão foi recusado. Tente outro ou use Pix.');
        }

        return null;
    }
}
