<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderShippedMail extends Mailable
{
    public function __construct(public Order $order, public Shipment $shipment) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pedido '.$this->order->number.' enviado',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order-shipped');
    }
}
