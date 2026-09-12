<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TestMail extends Mailable
{
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Teste de e-mail — '.config('store.name'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.test');
    }
}
