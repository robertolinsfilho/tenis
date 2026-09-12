<?php

namespace App\Services;

use App\Mail\NewOrderAdminMail;
use App\Mail\OrderCommentMail;
use App\Mail\OrderCreatedMail;
use App\Mail\OrderPaidMail;
use App\Mail\OrderShippedMail;
use App\Mail\TestMail;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class StoreMailer
{
    public function ready(): bool
    {
        $mailer = (string) config('mail.default');
        $from = (string) config('mail.from.address');

        if ($from === '' || $from === 'hello@example.com') {
            return false;
        }

        if (in_array($mailer, ['log', 'array'], true)) {
            return false;
        }

        if ($mailer === 'smtp') {
            return filled(config('mail.mailers.smtp.host'))
                && filled(config('mail.mailers.smtp.username'));
        }

        return true;
    }

    public function orderCreated(Order $order): void
    {
        $this->send($order->email, new OrderCreatedMail($order->loadMissing('items')));
    }

    public function orderPaid(Order $order): void
    {
        $order->loadMissing('items');
        $this->send($order->email, new OrderPaidMail($order));

        $admin = (string) config('store.notify_email');

        if ($admin !== '' && strcasecmp($admin, $order->email) !== 0) {
            $this->send($admin, new NewOrderAdminMail($order));
        }
    }

    public function orderShipped(Order $order, Shipment $shipment): void
    {
        $this->send($order->email, new OrderShippedMail($order->loadMissing('items'), $shipment));
    }

    public function orderComment(Order $order, string $comment): void
    {
        $this->send($order->email, new OrderCommentMail($order, $comment));
    }

    public function test(string $to): void
    {
        Mail::to($to)->send(new TestMail);
    }

    private function send(string $to, object $mailable): void
    {
        if ($to === '') {
            return;
        }

        try {
            Mail::to($to)->send($mailable);
        } catch (Throwable $e) {
            Log::warning('Falha ao enviar e-mail da loja', [
                'to' => $to,
                'mailable' => $mailable::class,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
