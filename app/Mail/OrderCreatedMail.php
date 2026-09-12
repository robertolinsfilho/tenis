<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderCreatedMail extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pedido '.$this->order->number.' criado — '.config('store.name'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order-created');
    }
}
