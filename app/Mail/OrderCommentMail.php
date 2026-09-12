<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderCommentMail extends Mailable
{
    public function __construct(public Order $order, public string $comment) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Atualização do pedido '.$this->order->number,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order-comment');
    }
}
