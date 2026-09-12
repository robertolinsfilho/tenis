<?php

namespace App\Services;

use App\Models\CreditMemo;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Shipment;
use App\Support\IncrementId;
use RuntimeException;

class OrderWorkflow
{
    public function __construct(private StoreMailer $mailer) {}

    public function invoice(Order $order): Invoice
    {
        if (! $order->canInvoice()) {
            throw new RuntimeException('This order cannot be invoiced.');
        }

        $invoice = $order->invoices()->create([
            'number' => IncrementId::next('invoices'),
            'subtotal' => $order->subtotal,
            'discount' => $order->discount,
            'total' => $order->total,
        ]);

        if ($order->normalizedStatus() === 'pending') {
            $order->update(['status' => 'processing']);
        } elseif ($order->status === 'paid') {
            $order->update(['status' => 'processing']);
        }

        $order->addComment('Invoice #'.$invoice->number.' created.');

        return $invoice;
    }

    public function ship(Order $order, ?string $tracking = null, ?string $carrier = null): Shipment
    {
        if (! $order->canShip()) {
            throw new RuntimeException('This order cannot be shipped.');
        }

        $tracking = $tracking ?: ($order->tracking_code ?: 'BR'.random_int(100000000, 999999999));

        $shipment = $order->shipments()->create([
            'number' => IncrementId::next('shipments'),
            'carrier' => $carrier ?: 'Correios',
            'tracking_code' => $tracking,
        ]);

        $order->update([
            'tracking_code' => $tracking,
            'status' => ($order->invoices()->exists() || $order->status === 'paid')
                ? 'complete'
                : 'processing',
        ]);

        $order->addComment('Envio '.$shipment->number.' criado. Rastreio '.$tracking.'.');
        $this->mailer->orderShipped($order->fresh() ?? $order, $shipment);

        return $shipment;
    }

    public function creditMemo(Order $order): CreditMemo
    {
        if (! $order->canCreditMemo()) {
            throw new RuntimeException('A credit memo cannot be created for this order.');
        }

        $memo = $order->creditMemos()->create([
            'number' => IncrementId::next('credit_memos'),
            'total' => $order->total,
        ]);

        $order->update(['status' => 'closed']);
        $order->addComment('Credit memo #'.$memo->number.' created. Refund '.$order->total.'.');

        return $memo;
    }

    public function cancel(Order $order): void
    {
        if (! $order->canCancel()) {
            throw new RuntimeException('This order cannot be canceled.');
        }

        $order->update(['status' => 'canceled']);
        $order->addComment('Order canceled.');
    }

    public function hold(Order $order): void
    {
        if (! $order->canHold()) {
            throw new RuntimeException('This order cannot be put on hold.');
        }

        $order->update([
            'hold_before_status' => $order->normalizedStatus(),
            'status' => 'holded',
        ]);
        $order->addComment('Order put on hold.');
    }

    public function unhold(Order $order): void
    {
        if (! $order->canUnhold()) {
            throw new RuntimeException('This order is not on hold.');
        }

        $order->update([
            'status' => $order->hold_before_status ?: 'processing',
            'hold_before_status' => null,
        ]);
        $order->addComment('Order taken off hold.');
    }

    public function comment(Order $order, string $comment, bool $notify = false): void
    {
        $order->addComment($comment, $notify);

        if ($notify) {
            $this->mailer->orderComment($order, $comment);
        }
    }
}
