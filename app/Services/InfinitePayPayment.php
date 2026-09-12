<?php

namespace App\Services;

use App\Exceptions\InfinitePayException;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InfinitePayPayment
{
    public function __construct(
        private InfinitePayClient $client,
        private OrderWorkflow $workflow,
        private StoreMailer $mailer,
    ) {}

    /**
     * @param  array<string, mixed>  $callback
     */
    public function confirm(Order $order, array $callback, bool $verify = true): bool
    {
        $slug = $this->string($callback['slug'] ?? $callback['invoice_slug'] ?? $order->infinitepay_slug);
        $transactionNsu = $this->string($callback['transaction_nsu'] ?? $order->infinitepay_transaction_nsu);

        if ($slug === '' || $transactionNsu === '') {
            throw new InfinitePayException('Dados de pagamento incompletos.');
        }

        $alreadyPaid = $order->isPaid();

        if ($alreadyPaid) {
            return true;
        }

        $check = $verify
            ? $this->client->paymentCheck($order->number, $transactionNsu, $slug)
            : $callback;

        if (! ($check['paid'] ?? false)) {
            return false;
        }

        $amountCents = (int) ($check['amount'] ?? $callback['amount'] ?? 0);
        $expectedCents = (int) round((float) $order->total * 100);

        if ($amountCents > 0 && $amountCents + 1 < $expectedCents) {
            Log::warning('InfinitePay amount mismatch', [
                'order' => $order->number,
                'expected' => $expectedCents,
                'amount' => $amountCents,
            ]);

            throw new InfinitePayException('O valor pago não confere com o pedido.');
        }

        $capture = $this->string($check['capture_method'] ?? $callback['capture_method'] ?? '');
        $paidAmount = isset($check['paid_amount'])
            ? round(((int) $check['paid_amount']) / 100, 2)
            : (isset($callback['paid_amount']) ? round(((int) $callback['paid_amount']) / 100, 2) : $order->total);

        DB::transaction(function () use ($order, $slug, $transactionNsu, $callback, $capture, $paidAmount, $check) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->paid_at) {
                return;
            }

            $locked->update([
                'paid_at' => now(),
                'paid_amount' => $paidAmount,
                'payment_installments' => isset($check['installments']) ? (int) $check['installments'] : (isset($callback['installments']) ? (int) $callback['installments'] : null),
                'infinitepay_slug' => $slug,
                'infinitepay_transaction_nsu' => $transactionNsu,
                'infinitepay_receipt_url' => $this->string($callback['receipt_url'] ?? $locked->infinitepay_receipt_url) ?: null,
                'infinitepay_capture_method' => $capture !== '' ? $capture : $locked->infinitepay_capture_method,
                'payment_method' => $capture === 'credit_card' ? 'card' : ($capture === 'pix' ? 'pix' : $locked->payment_method),
            ]);

            $locked->refresh();

            if ($locked->canInvoice()) {
                $this->workflow->invoice($locked);
            } elseif (in_array($locked->normalizedStatus(), ['pending'], true)) {
                $locked->update(['status' => 'processing']);
            }

            $locked->addComment('Pagamento InfinitePay confirmado ('.$locked->paymentLabel().'). NSU '.$transactionNsu.'.');
        });

        $fresh = $order->fresh();

        if (! $alreadyPaid && $fresh?->isPaid()) {
            $this->mailer->orderPaid($fresh);
        }

        return true;
    }

    private function string(mixed $value): string
    {
        return is_string($value) ? trim($value) : (is_numeric($value) ? (string) $value : '');
    }
}
